@extends('layouts.app')

@section('title', 'Webhook Tester')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Webhook Tester</h1>
            <small class="text-muted">Simulasi lead dari landing page — melihat hasil tiap langkah otomasi</small>
        </div>
        <a href="{{ route('settings.index') }}" class="btn btn-outline-secondary">Kembali ke Pengaturan</a>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong><i class="fas fa-vial mr-1"></i> Payload Simulasi</strong></div>
                <div class="card-body">
                    <form action="{{ route('leads.tester.run') }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="groom_name">Nama Pria *</label>
                                <input type="text" id="groom_name" name="groom_name" class="form-control" required
                                       value="{{ old('groom_name', $defaultPayload['groom_name'] ?? 'Rizky Pratama') }}" placeholder="cth. Nama mempelai pria">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="bride_name">Nama Wanita *</label>
                                <input type="text" id="bride_name" name="bride_name" class="form-control" required
                                       value="{{ old('bride_name', $defaultPayload['bride_name'] ?? 'Nadia Putri') }}" placeholder="cth. Nama mempelai wanita">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="phone">Telepon *</label>
                                <input type="text" id="phone" name="phone" class="form-control" required
                                       placeholder="081234567890"
                                       value="{{ old('phone', $defaultPayload['phone'] ?? '081234567890') }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="{{ old('email', $defaultPayload['email'] ?? 'rizky.nadia@example.com') }}" placeholder="cth. nama@email.com">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="wedding_date">Tanggal Nikah *</label>
                                <input type="date" id="wedding_date" name="wedding_date" class="form-control" required
                                       value="{{ old('wedding_date', $defaultPayload['wedding_date'] ?? now()->addMonths(6)->toDateString()) }}" placeholder="cth. 2027-05-15">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="guest_count">Jumlah Tamu</label>
                                <input type="number" id="guest_count" name="guest_count" class="form-control" min="1" max="10000"
                                       value="{{ old('guest_count', $defaultPayload['guest_count'] ?? 500) }}" placeholder="cth. 500">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="venue_name">Venue</label>
                                <input type="text" id="venue_name" name="venue_name" class="form-control"
                                       value="{{ old('venue_name', $defaultPayload['venue_name'] ?? 'Gedung Sasana Kriya TMII') }}" placeholder="cth. Gedung Sasana Kriya TMII">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="lead_source">Sumber Lead</label>
                                <select id="lead_source" name="lead_source" class="form-control">
                                    @foreach (\App\Core\Enums\LeadSource::cases() as $source)
                                        <option value="{{ $source->value }}" @selected(old('lead_source', $defaultPayload['lead_source'] ?? 'landing_page') === $source->value)>
                                            {{ $source->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="preferred_meeting_date">Jadwal Konsultasi</label>
                            <input type="datetime-local" id="preferred_meeting_date" name="preferred_meeting_date" class="form-control"
                                   value="{{ old('preferred_meeting_date', $defaultPayload['preferred_meeting_date'] ?? now()->addDays(3)->setTime(14, 0)->format('Y-m-d\TH:i')) }}" placeholder="cth. tanggal & jam pertemuan">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-play mr-1"></i> Jalankan Simulasi
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header"><strong>Catatan</strong></div>
                <div class="card-body small text-muted">
                    <ul class="mb-0 pl-3">
                        <li>Simulasi memanggil service yang sama dengan endpoint produksi <code>POST /api/v1/leads/incoming</code>.</li>
                        <li>API key tidak diperlukan di sini (sudah autentikasi sebagai admin).</li>
                        <li>Submit dengan telepon + tanggal sama dalam 10 menit akan terdeteksi <strong>duplikat</strong>.</li>
                        <li>Gagalnya WhatsApp/Calendar tidak membatalkan lead — lihat status tiap langkah.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><strong><i class="fas fa-clipboard-list mr-1"></i> Hasil Langkah Otomasi</strong></div>
                <div class="card-body">
                    @if (! isset($result))
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-flask fa-2x mb-3 d-block"></i>
                            Belum ada simulasi dijalankan. Isi form lalu tekan <strong>Jalankan Simulasi</strong>.
                        </div>
                    @else
                        <div class="alert alert-{{ ($result['duplicate'] ?? false) ? 'warning' : 'success' }}">
                            <strong>
                                {{ ($result['duplicate'] ?? false) ? 'Duplikat terdeteksi — lead lama dipakai ulang.' : 'Lead berhasil diproses!' }}
                            </strong>
                        </div>

                        <div class="form-row mb-3">
                            <div class="form-group col-md-6">
                                <label class="small text-muted">Client UUID</label>
                                <div class="font-monospace small">{{ $result['client_uuid'] ?? '—' }}</div>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="small text-muted">Status</label>
                                <div><span class="badge badge-info">{{ $result['status'] ?? '—' }}</span></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="small text-muted">Portal URL</label>
                            <div class="small">
                                @if (! empty($result['portal_url']))
                                    <a href="{{ $result['portal_url'] }}" target="_blank">{{ $result['portal_url'] }}</a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="small text-muted">Calendar URL</label>
                            <div class="small">
                                @if (! empty($result['calendar_url']))
                                    <a href="{{ $result['calendar_url'] }}" target="_blank">{{ \Illuminate\Support\Str::limit($result['calendar_url'], 90) }}</a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <h6 class="border-bottom pb-1 mt-3">Status Tiap Langkah</h6>
                        <table class="table table-sm mb-0">
                            <thead class="thead-light">
                            <tr><th>Langkah</th><th>Hasil</th></tr>
                            </thead>
                            <tbody>
                            @foreach (($result['automation'] ?? []) as $step => $stepStatus)
                                <tr>
                                    <td><code>{{ $step }}</code></td>
                                    <td>
                                        @php($ok = in_array($stepStatus, ['created', 'sent', 'event_created', 'link_generated', 'duplicate'], true))
                                        <span class="badge badge-{{ $ok ? 'success' : 'danger' }}">{{ $stepStatus }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            @if (isset($result))
                <div class="card mt-3">
                    <div class="card-header"><strong>Raw JSON Response</strong></div>
                    <div class="card-body p-0">
                        <pre class="p-3 mb-0 small" style="max-height: 320px; overflow: auto;">{{ json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
