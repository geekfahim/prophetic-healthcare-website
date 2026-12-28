@if ($confirmCurrent ?? false)
    <label class="d-block mb-3">
        <span class="form-label">{{ __('admin-users.current_password') }}</span>
        <input class="form-control" name="current_password" type="password" autocomplete="current-password" required>
    </label>
@endif
<label class="d-block mb-3">
    <span class="form-label">{{ __('admin-users.new_password') }}</span>
    <input class="form-control" name="password" type="password" autocomplete="new-password" minlength="12" aria-describedby="admin-password-hint" required>
    <span class="form-text" id="admin-password-hint">{{ __('admin-users.password_hint') }}</span>
</label>
<label class="d-block mb-3">
    <span class="form-label">{{ __('admin-users.confirm_password') }}</span>
    <input class="form-control" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
</label>
