@extends('layouts.app')

@section('title', 'Spreadsheet — '.($spreadsheet->name ?? ''))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $spreadsheet->name ?? '' }}</h1>
            <span class="badge badge-info">{{ $spreadsheet->type?->label() ?? '' }}</span>
            <span class="badge badge-secondary" id="version-badge">v{{ $spreadsheet->version ?? 1 }}</span>
            @if ($spreadsheet->client ?? null)
                <a href="{{ route('clients.show', $spreadsheet->client) }}" class="ml-2">
                    <i class="fas fa-user mr-1"></i>{{ $spreadsheet->client->fullName() }}
                </a>
            @endif
        </div>
        <div class="d-flex align-items-center">
            <span class="text-muted small mr-3" id="save-status">Tersimpan</span>
            <button type="button" class="btn btn-outline-secondary" id="btn-add-row">
                <i class="fas fa-plus mr-1"></i> Baris
            </button>
            <a href="{{ route('spreadsheets.index') }}" class="btn btn-outline-secondary ml-2">Kembali</a>
        </div>
    </div>

    <div id="conflict-alert" class="alert alert-danger d-none">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        <strong>Konflik versi!</strong> Data ini sudah diubah di tab/layar lain.
        <button type="button" class="btn btn-sm btn-outline-danger ml-2" onclick="location.reload()">Muat Ulang</button>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0" id="grid">
                    <tbody>
                    @php($rows = $spreadsheet->grid_data['data'] ?? [])
                    @forelse ($rows as $rowIndex => $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td contenteditable="true" class="grid-cell" style="min-width: 110px;">{{ $cell['value'] ?? '' }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td contenteditable="true" class="grid-cell" style="min-width: 110px;"></td>
                            <td contenteditable="true" class="grid-cell" style="min-width: 110px;"></td>
                            <td contenteditable="true" class="grid-cell" style="min-width: 110px;"></td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    #grid td { vertical-align: middle; }
    #grid td:focus { outline: 2px solid #007bff; outline-offset: -2px; background: #fffef5; }
    #save-status.saving { color: #fd7e14; }
    #save-status.saved { color: #28a745; }
</style>
@endpush

@push('scripts')
<script>
(function () {
    const grid = document.getElementById('grid');
    if (!grid) return;

    const status = document.getElementById('save-status');
    const versionBadge = document.getElementById('version-badge');
    const conflictAlert = document.getElementById('conflict-alert');
    const url = @json(route('spreadsheets.data', $spreadsheet));
    let version = {{ (int) ($spreadsheet->version ?? 1) }};
    let timer = null;
    let dirty = false;

    function collect() {
        return Array.from(grid.querySelectorAll('tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => ({ value: td.textContent.trim() }))
        );
    }

    async function save() {
        if (!dirty) return;
        dirty = false;
        status.textContent = 'Menyimpan…';
        status.className = 'saving';

        try {
            const response = await fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ grid: collect(), version: version }),
            });

            if (response.status === 409) {
                conflictAlert.classList.remove('d-none');
                status.textContent = 'Konflik versi';
                status.className = '';
                return;
            }

            if (!response.ok) throw new Error('HTTP ' + response.status);

            const data = await response.json();
            version = data.version;
            versionBadge.textContent = 'v' + version;
            status.textContent = 'Tersimpan ' + new Date().toLocaleTimeString('id-ID');
            status.className = 'saved';
        } catch (error) {
            status.textContent = 'Gagal menyimpan — akan dicoba lagi';
            status.className = '';
            dirty = true;
        }
    }

    grid.addEventListener('input', () => {
        dirty = true;
        status.textContent = 'Belum tersimpan…';
        status.className = 'saving';
        clearTimeout(timer);
        timer = setTimeout(save, 1500); // debounce ±1,5 dtk (prd.md M3-03)
    });

    document.getElementById('btn-add-row').addEventListener('click', () => {
        const firstRow = grid.querySelector('tbody tr');
        const cols = firstRow ? firstRow.children.length : 3;
        const tr = document.createElement('tr');
        for (let i = 0; i < cols; i++) {
            const td = document.createElement('td');
            td.contentEditable = 'true';
            td.className = 'grid-cell';
            td.style.minWidth = '110px';
            tr.appendChild(td);
        }
        grid.querySelector('tbody').appendChild(tr);
        tr.querySelector('td').focus();
    });

    window.addEventListener('beforeunload', e => {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
})();
</script>
@endpush
