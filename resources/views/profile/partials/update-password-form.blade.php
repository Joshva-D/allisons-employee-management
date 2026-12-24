<section>
    <h2 class="card-title">
        {{ __('Update Password') }}
    </h2>

    <p class="section-subtitle">
        {{ __('Ensure your account is using a long, random password to stay secure.') }}
    </p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-grid">
            <div class="form-group form-group-full">
                <label for="update_password_current_password" class="form-label">{{ __('Current Password') }}</label>
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    class="form-control"
                    autocomplete="current-password"
                >
                @if ($errors->updatePassword->has('current_password'))
                    <p class="error-text">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            <div class="form-group">
                <label for="update_password_password" class="form-label">{{ __('New Password') }}</label>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    class="form-control"
                    autocomplete="new-password"
                >
                @if ($errors->updatePassword->has('password'))
                    <p class="error-text">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div class="form-group">
                <label for="update_password_password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    class="form-control"
                    autocomplete="new-password"
                >
                @if ($errors->updatePassword->has('password_confirmation'))
                    <p class="error-text">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>
        </div>

        <div class="form-actions" style="align-items: center;">
            <button type="submit" class="btn btn-primary">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <span class="status-text">{{ __('Saved.') }}</span>
            @endif
        </div>
    </form>
</section>
