<?php

namespace App\Modules\Documents\Http\Controllers;

use App\Core\Enums\DocumentType;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\HtmlSanitizer;
use App\Modules\Documents\Http\Requests\StoreDocumentTemplateRequest;
use App\Modules\Documents\Http\Requests\UpdateDocumentTemplateRequest;
use App\Modules\Documents\Models\DocumentTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Template Dokumen + editor HTML (prd.md M4-01).
 */
class DocumentTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('documents.manage');

        $templates = DocumentTemplate::query()
            ->withCount('generatedDocuments')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->query('q').'%');
            })
            ->when($request->filled('type'), function ($query) use ($request): void {
                $query->where('type', $request->query('type'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('document-templates.index', [
            'templates' => $templates,
            'filters' => $request->only(['q', 'type']),
            'types' => DocumentType::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('documents.manage');

        return view('document-templates.create', [
            'types' => DocumentType::cases(),
        ]);
    }

    public function store(StoreDocumentTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['body'] = HtmlSanitizer::sanitize($data['body']);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['created_by'] = $request->user()?->id;

        DocumentTemplate::create($data);

        session()->flash('success', 'Template dokumen berhasil ditambahkan.');

        return redirect()->route('document-templates.index');
    }

    public function edit(DocumentTemplate $documentTemplate): View
    {
        $this->authorize('documents.manage');

        return view('document-templates.edit', [
            'template' => $documentTemplate,
            'types' => DocumentType::cases(),
        ]);
    }

    public function update(DocumentTemplate $documentTemplate, UpdateDocumentTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['body'] = HtmlSanitizer::sanitize($data['body']);
        $data['slug'] = $this->uniqueSlug($data['name'], $documentTemplate);
        $data['is_active'] = $request->boolean('is_active', true);

        $documentTemplate->update($data);

        session()->flash('success', 'Template dokumen berhasil diperbarui.');

        return redirect()->route('document-templates.index');
    }

    public function destroy(DocumentTemplate $documentTemplate): RedirectResponse
    {
        $this->authorize('documents.manage');

        $documentTemplate->delete();

        session()->flash('success', 'Template dokumen berhasil dihapus.');

        return redirect()->route('document-templates.index');
    }

    private function uniqueSlug(string $name, ?DocumentTemplate $ignore = null): string
    {
        $base = Str::slug($name) ?: 'template';
        $slug = $base;
        $suffix = 1;

        while (
            DocumentTemplate::query()
                ->where('slug', $slug)
                ->when($ignore !== null, fn ($query) => $query->where('id', '!=', $ignore->getKey()))
                ->exists()
        ) {
            $suffix++;
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }
}
