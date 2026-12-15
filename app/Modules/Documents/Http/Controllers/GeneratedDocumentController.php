<?php

namespace App\Modules\Documents\Http\Controllers;

use App\Core\Contracts\PdfRenderer;
use App\Core\Enums\DocumentStatus;
use App\Core\Enums\DocumentType;
use App\Core\Exceptions\DomainException;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\HtmlSanitizer;
use App\Modules\Clients\Models\Client;
use App\Modules\Documents\Http\Requests\StoreGeneratedDocumentRequest;
use App\Modules\Documents\Http\Requests\UpdateGeneratedDocumentRequest;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;
use App\Modules\Documents\Services\DocumentNumberGenerator;
use App\Modules\Documents\Services\DocumentParserService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Generate dokumen dari template: draft → final → print (prd.md M4-05/M4-06/M4-07).
 */
class GeneratedDocumentController extends Controller
{
    public function __construct(
        private readonly DocumentParserService $parser,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('documents.manage');

        $documents = GeneratedDocument::query()
            ->with(['client:id,groom_name,bride_name,uuid', 'template:id,name,slug'])
            ->when($request->filled('type'), function ($query) use ($request): void {
                $query->where('type', $request->query('type'));
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->query('status'));
            })
            ->when($request->filled('client_id'), function ($query) use ($request): void {
                $query->where('client_id', $request->query('client_id'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('documents.index', [
            'documents' => $documents,
            'filters' => $request->only(['type', 'status', 'client_id']),
            'types' => DocumentType::cases(),
            'statuses' => DocumentStatus::cases(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
        ]);
    }

    public function show(GeneratedDocument $generatedDocument): View
    {
        $this->authorize('documents.manage');

        $generatedDocument->load(['client:id,groom_name,bride_name,uuid', 'template:id,name,slug,type', 'createdBy:id,name']);

        return view('documents.show', [
            'document' => $generatedDocument,
            'company' => $this->parser->company(),
        ]);
    }

    public function store(StoreGeneratedDocumentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /** @var DocumentTemplate $template */
        $template = DocumentTemplate::query()->findOrFail($validated['template_id']);

        if (! $template->is_active) {
            abort(422, 'Template dokumen tidak aktif.');
        }

        /** @var Client $client */
        $client = Client::query()->findOrFail($validated['client_id']);

        $documentNumber = DocumentNumberGenerator::next($template->effectivePrefix());

        $context = $this->parser->buildContext($client, [
            'nomor_surat' => $documentNumber,
            'tanggal_surat' => Carbon::now()->locale('id')->isoFormat('D MMMM YYYY'),
        ]);

        $content = HtmlSanitizer::sanitize($this->parser->parse($template->body, $context));

        $document = GeneratedDocument::create([
            'document_template_id' => $template->id,
            'client_id' => $client->id,
            'created_by' => $request->user()?->id,
            'document_number' => $documentNumber,
            'type' => $template->type,
            'title' => $validated['title'] ?? ($template->name.' — '.$client->fullName()),
            'content' => $content,
            'data' => $context,
            'status' => DocumentStatus::Draft,
        ]);

        session()->flash('success', 'Dokumen berhasil dibuat dengan nomor '.$documentNumber.'.');

        return redirect()->route('documents.show', $document);
    }

    public function update(GeneratedDocument $generatedDocument, UpdateGeneratedDocumentRequest $request): RedirectResponse
    {
        try {
            if (! $generatedDocument->isEditable()) {
                throw DomainException::because('Dokumen final tidak bisa diedit');
            }

            $data = $request->validated();

            if (array_key_exists('content', $data)) {
                $data['content'] = HtmlSanitizer::sanitize($data['content']);
            }

            $generatedDocument->update($data);
        } catch (DomainException $exception) {
            abort(422, $exception->getMessage());
        }

        session()->flash('success', 'Dokumen berhasil diperbarui.');

        return redirect()->route('documents.show', $generatedDocument);
    }

    public function finalize(GeneratedDocument $generatedDocument): RedirectResponse
    {
        $this->authorize('documents.manage');

        try {
            if ($generatedDocument->status !== DocumentStatus::Draft) {
                throw DomainException::because('Hanya dokumen draft yang bisa difinalisasi.');
            }

            $generatedDocument->update([
                'status' => DocumentStatus::Final,
                'finalized_at' => now(),
            ]);
        } catch (DomainException $exception) {
            abort(422, $exception->getMessage());
        }

        session()->flash('success', 'Dokumen berhasil difinalisasi dan terkunci.');

        return redirect()->route('documents.show', $generatedDocument);
    }

    public function print(GeneratedDocument $generatedDocument): Response
    {
        $this->authorize('documents.manage');

        /** @var PdfRenderer $renderer */
        $renderer = app(PdfRenderer::class);

        return response($renderer->render(HtmlSanitizer::sanitize($generatedDocument->content), [
            'company' => $this->parser->company(),
        ]), 200, [
            'Content-Type' => 'text/html; charset=utf-8',
        ]);
    }
}
