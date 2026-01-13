@extends('layouts.guest')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-lock me-2"></i>{{ t('Two-Factor Authentication') }}
                    </h4>
                </div>

                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-phone text-primary" style="font-size: 3rem;"></i>
                        <p class="mt-3 text-muted">
                            {{ t('Please enter the 6-digit verification code from your authenticator app') }}
                        </p>
                    </div>

                    <form action="{{ route('two-factor.verify') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="code" class="form-label">{{ t('Verification Code') }}</label>
                            <input type="text"
                                   class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
                                   id="code"
                                   name="code"
                                   maxlength="10"
                                   placeholder="000000"
                                   autofocus
                                   required>
                            @error('code')
                                <div class="invalid-feedback text-center">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted d-block text-center mt-2">
                                {{ t('Enter 6-digit code or 10-character recovery code') }}
                            </small>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>{{ t('Verify') }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small mb-2">{{ t("Can't access your authenticator app?") }}</p>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#recoveryCodeHelp">
                            <i class="bi bi-question-circle me-1"></i>{{ t('Use a recovery code') }}
                        </button>

                        <div class="collapse mt-3" id="recoveryCodeHelp">
                            <div class="alert alert-info small text-start">
                                <h6 class="alert-heading">{{ t('Using Recovery Codes') }}</h6>
                                <p class="mb-0">
                                    {{ t('Enter one of your 10-character recovery codes in the verification field above. Each recovery code can only be used once.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="btn btn-link text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i>{{ t('Back to Login') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Help Section -->
            <div class="card mt-3 border-warning">
                <div class="card-body small">
                    <h6 class="text-warning mb-2">
                        <i class="bi bi-info-circle me-1"></i>{{ t('Need Help?') }}
                    </h6>
                    <p class="mb-1">{{ t('Lost access to your authenticator app?') }}</p>
                    <p class="mb-0 text-muted">
                        {{ t('Contact your system administrator to disable 2FA on your account.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('code').addEventListener('input', function(e) {
    // Allow both numbers (6 digits) and alphanumeric (10 char recovery codes)
    this.value = this.value.toUpperCase().replace(/[^0-9A-Z]/g, '');
});
</script>
@endsection
