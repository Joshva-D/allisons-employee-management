<section>
    <h2 class="card-title">
        {{ __('Delete Account') }}
    </h2>

    <p class="section-subtitle">
        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
    </p>

    <button
        type="button"
        class="btn btn-danger"
        onclick="document.getElementById('delete-account-modal').classList.add('open')"
    >
        {{ __('Delete Account') }}
    </button>

    <div
        id="delete-account-modal"
        class="modal-backdrop {{ $errors->userDeletion->isNotEmpty() ? 'open' : '' }}"
        onclick="if (event.target === this) this.classList.remove('open')"
    >
        <div class="modal-box">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <h2 class="card-title">
                    {{ __('Are you sure you want to delete your account?') }}
                </h2>

                <p class="section-subtitle" style="margin-bottom: 16px;">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>

                <div class="form-group">
                    <label for="delete_account_password" class="form-label">{{ __('Password') }}</label>
                    <input
                        id="delete_account_password"
                        name="password"
                        type="password"
                        class="form-control"
                        placeholder="{{ __('Enter your password') }}"
                        required
                    >
                    @if ($errors->userDeletion->has('password'))
                        <p class="error-text">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div class="modal-actions">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="document.getElementById('delete-account-modal').classList.remove('open')"
                    >
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit" class="btn btn-danger">
                        {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
