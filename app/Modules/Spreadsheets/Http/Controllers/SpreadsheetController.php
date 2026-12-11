<?php

namespace App\Modules\Spreadsheets\Http\Controllers;

use App\Core\Enums\SpreadsheetType;
use App\Core\Exceptions\VersionConflictException;
use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Spreadsheets\Http\Requests\SaveSpreadsheetDataRequest;
use App\Modules\Spreadsheets\Http\Requests\StoreSpreadsheetRequest;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use App\Modules\Spreadsheets\Services\SpreadsheetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Spreadsheet + auto-save grid ber-versi (prd.md M3-01/M3-10).
 */
class SpreadsheetController extends Controller
{
    public function __construct(private readonly SpreadsheetService $spreadsheets) {}

    public function index(Request $request): View
    {
        $this->authorize('spreadsheets.view');

        $spreadsheets = Spreadsheet::query()
            ->with(['client:id,groom_name,bride_name', 'createdBy:id,name'])
            ->when($request->filled('type'), function ($query) use ($request): void {
                $query->where('type', $request->query('type'));
            })
            ->when($request->filled('client_id'), function ($query) use ($request): void {
                $query->where('client_id', $request->query('client_id'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('spreadsheets.index', [
            'spreadsheets' => $spreadsheets,
            'filters' => $request->only(['type', 'client_id']),
            'types' => SpreadsheetType::cases(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('spreadsheets.manage');

        return view('spreadsheets.create', [
            'types' => SpreadsheetType::cases(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
        ]);
    }

    public function store(StoreSpreadsheetRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['grid_data'] = $data['grid_data'] ?? [];
        $data['created_by'] = $request->user()?->id;

        $spreadsheet = Spreadsheet::create($data);

        session()->flash('success', 'Spreadsheet berhasil dibuat.');

        return redirect()->route('spreadsheets.show', $spreadsheet);
    }

    public function show(Spreadsheet $spreadsheet): View
    {
        $this->authorize('spreadsheets.view');

        $spreadsheet->load(['client:id,groom_name,bride_name,uuid', 'createdBy:id,name', 'revisions.changedBy:id,name']);

        return view('spreadsheets.show', [
            'spreadsheet' => $spreadsheet,
        ]);
    }

    /**
     * Auto-save grid (optimistic lock) — selalu JSON.
     */
    public function saveData(Spreadsheet $spreadsheet, SaveSpreadsheetDataRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $sheet = $this->spreadsheets->saveGrid(
                $spreadsheet,
                $validated['grid'],
                (int) $validated['version'],
                $request->user(),
            );
        } catch (VersionConflictException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'current_version' => $exception->currentVersion,
            ], 409);
        }

        return response()->json([
            'version' => $sheet->version,
            'saved_at' => now()->toIso8601String(),
        ]);
    }

    public function destroy(Spreadsheet $spreadsheet): RedirectResponse
    {
        $this->authorize('spreadsheets.manage');

        $spreadsheet->delete();

        session()->flash('success', 'Spreadsheet berhasil dihapus.');

        return redirect()->route('spreadsheets.index');
    }
}
