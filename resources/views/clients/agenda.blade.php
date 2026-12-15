@extends('layouts.app')

@section('title', 'Agenda Kanban — '.($client->fullName() ?? ''))

@push('styles')
<style>
    .kanban-column { border-top: 3px solid var(--crm-accent); }
    .kanban-card { box-shadow: 0 1px 3px rgba(16,24,40,.08); }
    .kanban-card .card-body { padding: .8rem; }
    .kanban-actions form { margin: 0 .25rem .25rem 0; }
    .kanban-actions .btn { min-height: 34px; }
    @media (max-width: 767.98px) {
        .kanban-cards { max-height: none; }
        .kanban-actions .btn { min-height: 40px; font-size: .78rem; }
    }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-1">Agenda Project</h1>
            <small class="text-muted">{{ $client->fullName() }} — papan monitoring agenda &amp; tugas</small>
        </div>
        <div>
            <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            @can('clients.manage')
                <a href="{{ route('clients.agenda.create', $client) }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Tambah Agenda
                </a>
            @endcan
        </div>
    </div>

    <div class="row">
        @foreach ($columns as $column)
            @php($cards = $items[$column->value] ?? collect())
            <div class="col-12 col-md-6 col-lg-4 mb-3">
                <div class="card kanban-column h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <strong>
                            <i class="{{ $column->icon() }} text-{{ $column->color() }} mr-1"></i>
                            {{ $column->label() }}
                        </strong>
                        <span class="badge badge-{{ $column->color() }}">{{ $cards->count() }}</span>
                    </div>
                    <div class="card-body kanban-cards">
                        @forelse ($cards as $item)
                            <div class="card kanban-card mb-2">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <strong class="mr-2">{{ $item->title }}</strong>
                                        @can('clients.manage')
                                            <a href="{{ route('clients.agenda.edit', [$client, $item]) }}"
                                               class="btn btn-sm btn-link p-0 text-muted" title="Ubah agenda">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                    </div>

                                    @if ($item->description)
                                        <p class="small text-muted mb-2">{{ $item->description }}</p>
                                    @endif

                                    <div class="small text-muted">
                                        @if ($item->scheduled_at)
                                            <div class="mb-1"><i class="fas fa-clock mr-1"></i>{{ $item->scheduled_at->isoFormat('D MMM Y, HH:mm') }}</div>
                                        @endif
                                        @if ($item->location)
                                            <div class="mb-1"><i class="fas fa-map-marker-alt mr-1"></i>{{ $item->location }}</div>
                                        @endif
                                        @if ($item->assignedTo)
                                            <div class="mb-1"><i class="fas fa-user mr-1"></i>{{ $item->assignedTo->name }}</div>
                                        @endif
                                    </div>

                                    @can('clients.manage')
                                        <div class="kanban-actions mt-2 d-flex flex-wrap align-items-center">
                                            @if ($item->status->previous())
                                                <form action="{{ route('clients.agenda.status', [$client, $item]) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ $item->status->previous()->value }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Kembalikan">
                                                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($item->status->next())
                                                <form action="{{ route('clients.agenda.status', [$client, $item]) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ $item->status->next()->value }}">
                                                    <button type="submit" class="btn btn-sm btn-{{ $item->status->next()->color() }}">
                                                        {{ $item->status->next()->label() }} <i class="fas fa-arrow-right ml-1"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('clients.agenda.destroy', [$client, $item]) }}" method="POST"
                                                  data-confirm="Hapus agenda &quot;{{ $item->title }}&quot;?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small text-center py-4 mb-0">Belum ada agenda di kolom ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
