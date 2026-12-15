@php($client = $client ?? null)
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="groom_name">Nama Pria *</label>
        <input type="text" id="groom_name" name="groom_name" class="form-control" required maxlength="120"
               value="{{ old('groom_name', $client?->groom_name) }}" placeholder="cth. Nama mempelai pria">
    </div>
    <div class="form-group col-md-6">
        <label for="bride_name">Nama Wanita *</label>
        <input type="text" id="bride_name" name="bride_name" class="form-control" required maxlength="120"
               value="{{ old('bride_name', $client?->bride_name) }}" placeholder="cth. Nama mempelai wanita">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="phone">Telepon *</label>
        <input type="text" id="phone" name="phone" class="form-control" required
               placeholder="081234567890" value="{{ old('phone', $client?->phone) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control"
               value="{{ old('email', $client?->email) }}" placeholder="cth. nama@email.com">
    </div>
    <div class="form-group col-md-4">
        <label for="wedding_date">Tanggal Nikah *</label>
        <input type="date" id="wedding_date" name="wedding_date" class="form-control" required
               value="{{ old('wedding_date', $client?->wedding_date?->toDateString()) }}" placeholder="cth. 2027-05-15">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-5">
        <label for="venue_name">Venue</label>
        <input type="text" id="venue_name" name="venue_name" class="form-control" maxlength="180"
               value="{{ old('venue_name', $client?->venue_name) }}" placeholder="cth. Gedung Sasana Kriya TMII">
    </div>
    <div class="form-group col-md-2">
        <label for="guest_count">Jumlah Tamu</label>
        <input type="number" id="guest_count" name="guest_count" class="form-control" min="1" max="10000"
               value="{{ old('guest_count', $client?->guest_count ?? 300) }}" placeholder="cth. 500">
    </div>
    <div class="form-group col-md-3">
        <label for="package_id">Paket</label>
        <select id="package_id" name="package_id" class="form-control">
            <option value="">— Tanpa paket —</option>
            @foreach ($packages ?? [] as $package)
                <option value="{{ $package->id }}" @selected((string) old('package_id', $client?->package_id) === (string) $package->id)>
                    {{ $package->name }} ({{ \App\Core\Support\Rupiah::format($package->selling_price) }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="lead_source">Sumber</label>
        <select id="lead_source" name="lead_source" class="form-control">
            @foreach (\App\Core\Enums\LeadSource::cases() as $source)
                <option value="{{ $source->value }}" @selected(old('lead_source', $client?->lead_source?->value ?? 'landing_page') === $source->value)>
                    {{ $source->label() }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="assigned_to">PIC (Koordinator)</label>
        <select id="assigned_to" name="assigned_to" class="form-control">
            <option value="">— Belum ditugaskan —</option>
            @foreach ($users ?? [] as $user)
                <option value="{{ $user->id }}" @selected((string) old('assigned_to', $client?->assigned_to) === (string) $user->id)>
                    {{ $user->name }} ({{ $user->roleLabel() }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-4">
        <label for="preferred_meeting_date">Jadwal Konsultasi</label>
        <input type="datetime-local" id="preferred_meeting_date" name="preferred_meeting_date" class="form-control"
               value="{{ old('preferred_meeting_date', $client?->preferred_meeting_date?->format('Y-m-d\TH:i')) }}" placeholder="cth. tanggal & jam pertemuan">
    </div>
    <div class="form-group col-md-4">
        <label for="notes">Catatan</label>
        <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Tulis catatan tambahan di sini …">{{ old('notes', $client?->notes) }}</textarea>
    </div>
</div>
