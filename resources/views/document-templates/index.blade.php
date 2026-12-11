@extends('layouts.app')

@section('title', 'Template Dokumen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Template Dokumen</h1>
            <small class="text-muted">Kelola template surat dengan merge tag <code>&#123;&#123;tag&#125;&#125;</code></small>
        </div>
        @can('documents.manage')
            <a href="{{ route('document-templates.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Template
            </a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Prefix</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($templates ?? [] as $template)
                    <tr>
                        <td class="font-weight-bold">{{ $template->name }}</td>
                        <td><span class="badge badge-info">{{ $template->type?->label() }}</span></td>
                        <td><code>{{ $template->effectivePrefix() }}</code></td>
                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($template->description ?? '', 70) }}</td>
                        <td>
                            <span class="badge badge-{{ $template->is_active ? 'success' : 'secondary' }}">
                                {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            @can('documents.manage')
                                <a href="{{ route('document-templates.edit', $template) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('document-templates.destroy', $template) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus template ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada template.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($templates) && $templates->hasPages())
            <div class="card-footer">{{ $templates->links() }}</div>
        @endif
    </div>

    <div class="card mt-3">
        <div class="card-header"><strong>Daftar Merge Tag</strong></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <h6 class="text-muted">Surat</h6>
                    <code>&#123;&#123;nomor_surat&#125;&#125;</code><br>
                    <code>&#123;&#123;tanggal_surat&#125;&#125;</code>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Klien</h6>
                    <code>&#123;&#123;nama_pria&#125;&#125;</code><br>
                    <code>&#123;&#123;nama_wanita&#125;&#125;</code><br>
                    <code>&#123;&#123;alamat_klien&#125;&#125;</code><br>
                    <code>&#123;&#123;no_hp_klien&#125;&#125;</code><br>
                    <code>&#123;&#123;email_klien&#125;&#125;</code>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Acara</h6>
                    <code>&#123;&#123;tanggal_nikah&#125;&#125;</code><br>
                    <code>&#123;&#123;lokasi_venue&#125;&#125;</code><br>
                    <code>&#123;&#123;jumlah_tamu&#125;&#125;</code>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Paket & Biaya</h6>
                    <code>&#123;&#123;nama_paket&#125;&#125;</code><br>
                    <code>&#123;&#123;total_biaya&#125;&#125;</code><br>
                    <code>&#123;&#123;terbilang_biaya&#125;&#125;</code><br>
                    <code>&#123;&#123;daftar_item_paket&#125;&#125;</code><br>
                    <code>&#123;&#123;tabel_termin_pembayaran&#125;&#125;</code>
                </div>
            </div>
        </div>
    </div>
@endsection
