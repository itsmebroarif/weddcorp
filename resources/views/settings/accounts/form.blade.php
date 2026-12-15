@php($account = $account ?? null)
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="name">Nama *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="120"
               value="{{ old('name', $account?->name) }}">
    </div>
    <div class="form-group col-md-6">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" class="form-control" required maxlength="160"
               value="{{ old('email', $account?->email) }}">
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="phone">Telepon</label>
        <input type="text" id="phone" name="phone" class="form-control" maxlength="20"
               value="{{ old('phone', $account?->phone) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="role">Role *</label>
        <select id="role" name="role" class="form-control" required>
            @foreach ($roleOptions as $role)
                <option value="{{ $role->value }}" @selected(old('role', $account?->role?->value) === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@if ($account === null)
    <h6 class="text-muted border-bottom pb-1 mt-2">Password Awal</h6>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
            <small class="text-muted">Minimal 8 karakter.</small>
        </div>
        <div class="form-group col-md-6">
            <label for="password_confirmation">Ulangi Password *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
        </div>
    </div>
@endif
