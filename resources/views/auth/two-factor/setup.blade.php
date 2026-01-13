@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-lock me-2"></i>{{ t('Enable Two-Factor Authentication') }}
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Instructions -->
                    <div class="alert alert-info">
                        <h5 class="alert-heading">
                            <i class="bi bi-info-circle me-2"></i>{{ t('How to set up 2FA') }}
                        </h5>
                        <ol class="mb-0">
                            <li>{{ t('Install an authenticator app on your phone (Google Authenticator, Authy, Microsoft Authenticator, etc.)') }}</li>
                            <li>{{ t('Scan the QR code below with your authenticator app') }}</li>
                            <li>{{ t('Enter the 6-digit code from your app to verify') }}</li>
                            <li>{{ t('Save your recovery codes in a safe place') }}</li>
                        </ol>
                    </div>

                    <!-- QR Code -->
                    <div class="text-center my-4">
                        <h5 class="mb-3">{{ t('Step 1: Scan this QR Code') }}</h5>
                        <div class="p-4 bg-light rounded d-inline-block">
                            <img src="{{ $qrCodeUrl }}" alt="QR Code" class="img-fluid">
                        </div>
                    </div>

                    <!-- Manual Entry -->
                    <div class="text-center mb-4">
                        <p class="text-muted">{{ t('Or enter this code manually') }}</p>
                        <div class="bg-light p-3 rounded d-inline-block">
                            <code class="fs-5">{{ chunk_split($secret, 4, ' ') }}</code>
                        </div>
                    </div>

                    <hr>

                    <!-- Verification Form -->
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <h5 class="mb-3 text-center">{{ t('Step 2: Verify') }}</h5>

                            <form action="{{ route('two-factor.enable') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="code" class="form-label">{{ t('Verification Code') }} <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
                                           id="code"
                                           name="code"
                                           maxlength="6"
                                           pattern="[0-9]{6}"
                                           placeholder="000000"
                                           autofocus
                                           required>
                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ t('Enter the 6-digit code from your authenticator app') }}</small>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">{{ t('Your Password') }} <span class="text-danger">*</span></label>
                                    <input type="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">{{ t('Confirm your password to enable 2FA') }}</small>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>{{ t('Enable Two-Factor Authentication') }}
                                    </button>
                                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle me-2"></i>{{ t('Cancel') }}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Tips -->
            <div class="card mt-4 border-warning">
                <div class="card-body">
                    <h6 class="text-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ t('Important Security Tips') }}
                    </h6>
                    <ul class="mb-0 small">
                        <li>{{ t('Make sure to save your recovery codes in a secure location') }}</li>
                        <li>{{ t('Do not share your QR code or secret key with anyone') }}</li>
                        <li>{{ t('Keep your authenticator app up to date') }}</li>
                        <li>{{ t('If you lose access to your authenticator app, use a recovery code to log in') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('code').addEventListener('input', function(e) {
    // Only allow numbers
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>
@endsection
