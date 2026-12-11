@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Notifikasi</h1>
            <small class="text-muted">
                {{ $unreadCount ?? 0 }} notifikasi belum dibaca
            </small>
        </div>
        @if (($unreadCount ?? 0) > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-check-double mr-1"></i> Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <form method="GET" action="{{ route('notifications.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3">
                <label for="channel">Kanal</label>
                <select id="channel" name="channel" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\NotificationChannel::cases() as $channel)
                        <option value="{{ $channel->value }}" @selected(($filters['channel'] ?? '') === $channel->value)>{{ $channel->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\NotificationStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
            <div class="form-group col-md-2">
                <a href="{{ route('notifications.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications ?? [] as $log)
                <div class="list-group-item {{ $log->read_at === null ? 'bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center flex-wrap">
                                @php($statusClass = match ($log->status?->value) {
                                    'failed' => 'danger',
                                    'sent' => 'success',
                                    'pending' => 'warning',
                                    'read' => 'secondary',
                                    default => 'light',
                                })
                                <span class="badge badge-{{ $statusClass }} mr-2">{{ $log->status?->label() }}</span>
                                <span class="badge badge-info mr-2">{{ $log->channel?->label() }}</span>
                                <strong>{{ $log->subject ?? $log->event }}</strong>
                                <small class="text-muted ml-2">({{ $log->event }})</small>
                            </div>
                            <p class="mb-1 mt-1 text-muted">{{ $log->body }}</p>
                            @if ($log->error_message)
                                <small class="text-danger"><i class="fas fa-exclamation-circle mr-1"></i>{{ $log->error_message }}</small>
                            @endif
                            <div class="small text-muted mt-1">
                                @if ($log->client)
                                    Klien:
                                    <a href="{{ route('clients.show', $log->client) }}">{{ $log->client->fullName() }}</a> &middot;
                                @endif
                                Penerima: {{ $log->recipient ?? '—' }} &middot;
                                {{ $log->created_at?->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-right ml-3">
                            @if ($log->channel?->value !== 'crm_internal' && $log->status?->value === 'failed')
                                <form action="{{ route('notifications.retry', $log) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-warning" title="Kirim ulang">
                                        <i class="fas fa-redo mr-1"></i> Kirim Ulang
                                    </button>
                                </form>
                            @endif
                            @if ($log->read_at === null)
                                <form action="{{ route('notifications.read', $log) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success" title="Tandai dibaca">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center text-muted py-5">Tidak ada notifikasi.</div>
            @endforelse
        </div>
        @if (isset($notifications) && $notifications instanceof \Illuminate\Contracts\Pagination\Paginator && $notifications->hasPages())
            <div class="card-footer">{{ $notifications->links() }}</div>
        @endif
    </div>
@endsection
