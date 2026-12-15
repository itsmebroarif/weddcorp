@extends('layouts.app')

@section('title', 'Dokumen — '.($document->document_number ?? ''))

@push('styles')
<style>{!! \App\Core\Support\DocumentStyles::CSS !!}</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <div>
            <h1 class="h3 mb-1">{{ $document->title ?? '' }}</h1>
            <code>{{ $document->document_number ?? '' }}</code>
            <span class="badge badge-info ml-2">{{ $document->type?->label() ?? '' }}</span>
            <span class="badge badge-{{ ($document->status?->value ?? '') === 'final' ? 'success' : 'secondary' }}">
                {{ $document->status?->label() ?? '' }}
            </span>
        </div>
        <div>
            <a href="{{ route('documents.print', $document) }}" target="_blank" class="btn btn-primary">
                <i class="fas fa-print mr-1"></i> Cetak / Simpan PDF
            </a>
            @can('documents.manage')
                @if ($document->isEditable() ?? false)
                    <form action="{{ route('documents.finalize', $document) }}" method="POST" class="d-inline"
                          data-confirm="Finalisasi dokumen? Setelah final, dokumen terkunci.">
                        @csrf
                        <button class="btn btn-success"><i class="fas fa-lock mr-1"></i> Finalisasi</button>
                    </form>
                @endif
            @endcan
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    @if (($document->status?->value ?? '') !== 'final')
        <div class="alert alert-warning no-print">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            Dokumen masih berstatus <strong>Draft</strong> dan dapat diedit sebelum difinalisasi.
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0 bg-white">
            <main class="doc-paper p-4">
                <header class="doc-letterhead">
                    <div class="doc-letterhead__brand">
                        @if (! empty($company['logo']))
                            <img class="doc-letterhead__logo" src="{{ $company['logo'] }}" alt="">
                        @else
                            <span class="doc-letterhead__fallback">W</span>
                        @endif
                        <div>
                            <div class="doc-letterhead__name">{{ $company['name'] }}</div>
                            <div class="doc-letterhead__meta">{{ $company['address'] }}</div>
                        </div>
                    </div>
                    <div class="doc-letterhead__contact">
                        @if ($company['phone'] !== '' || $company['email'] !== '')
                            <strong>{{ trim($company['phone'].' · '.$company['email'], ' ·') }}</strong>
                        @endif
                    </div>
                </header>

                <div class="doc-content">
                    {!! \App\Core\Support\HtmlSanitizer::sanitize($document->content) !!}
                </div>

                <footer class="doc-footer">
                    <span>{{ $company['name'] }}</span>
                    <span>Dokumen ini dihasilkan oleh WedFlow CRM</span>
                </footer>
            </main>
        </div>
    </div>

    <div class="card mt-3 no-print">
        <div class="card-header"><strong>Metadata</strong></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Klien</span>
                        <a href="{{ $document->client ? route('clients.show', $document->client) : '#' }}">
                            {{ $document->client?->fullName() ?? '—' }}
                        </a>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Template</span>
                        <span>{{ $document->template?->name ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Dibuat oleh</span>
                        <span>{{ $document->createdBy?->name ?? '—' }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Dibuat</span>
                        <span>{{ $document->created_at?->format('d M Y H:i') ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Difinalisasi</span>
                        <span>{{ $document->finalized_at?->format('d M Y H:i') ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">UUID</span>
                        <small class="text-muted">{{ $document->uuid ?? $document->id }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
