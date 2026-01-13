@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-key me-2"></i>{{ t('Recovery Codes') }}
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Important Warning -->
                    <div class="alert alert-danger">
                        <h5 class="alert-heading">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ t('Important: Save These Codes!') }}
                        </h5>
                        <p class="mb-0">
                            {{ t('Store these recovery codes in a secure location. Each code can only be used once. If you lose access to your authenticator app, you will need these codes to log in.') }}
                        </p>
                    </div>

                    <!-- Recovery Codes Display -->
                    <div class="bg-dark text-white p-4 rounded mb-4">
                        <div class="row g-3">
                            @foreach($recoveryCodes as $index => $code)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center p-3 bg-secondary rounded">
                                        <span class="badge bg-primary me-3">{{ $index + 1 }}</span>
                                        <code class="text-white fs-5 flex-grow-1 font-monospace">{{ $code }}</code>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-light copy-btn"
                                                data-code="{{ $code }}"
                                                title="{{ t('Copy') }}">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary w-100" onclick="printCodes()">
                                <i class="bi bi-printer me-2"></i>{{ t('Print Codes') }}
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-info w-100" onclick="downloadCodes()">
                                <i class="bi bi-download me-2"></i>{{ t('Download Codes') }}
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#regenerateModal">
                                <i class="bi bi-arrow-clockwise me-2"></i>{{ t('Regenerate Codes') }}
                            </button>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Back Button -->
                    <div class="text-center">
                        <a href="{{ route('profile.edit') }}" class="btn btn-lg btn-success">
                            <i class="bi bi-check-circle me-2"></i>{{ t('I have saved my recovery codes') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Usage Instructions -->
            <div class="card mt-4 border-info">
                <div class="card-body">
                    <h6 class="text-info">
                        <i class="bi bi-info-circle me-2"></i>{{ t('How to Use Recovery Codes') }}
                    </h6>
                    <ul class="mb-0">
                        <li>{{ t('Use a recovery code if you lose access to your authenticator app') }}</li>
                        <li>{{ t('Each recovery code can only be used once') }}</li>
                        <li>{{ t('After using a recovery code, it will be removed from your list') }}</li>
                        <li>{{ t('You can regenerate new codes at any time (this will invalidate old codes)') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Regenerate Modal -->
<div class="modal fade" id="regenerateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('two-factor.regenerate-codes') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ t('Regenerate Recovery Codes') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ t('Regenerating recovery codes will invalidate all existing codes. Make sure you have saved the new codes.') }}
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
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Cancel') }}</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-clockwise me-2"></i>{{ t('Regenerate Codes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden div for printing -->
<div id="printable" style="display: none;">
    <div style="font-family: Arial, sans-serif; padding: 20px;">
        <h2>{{ t('Two-Factor Authentication Recovery Codes') }}</h2>
        <p><strong>{{ config('app.name') }}</strong></p>
        <p>{{ t('Date Generated') }}: {{ now()->format('d/m/Y H:i') }}</p>
        <p style="color: red;"><strong>{{ t('IMPORTANT: Keep these codes in a secure location!') }}</strong></p>
        <hr>
        <ul style="list-style: none; padding: 0;">
            @foreach($recoveryCodes as $index => $code)
                <li style="margin: 10px 0; font-size: 18px;">
                    <strong>{{ $index + 1 }}.</strong> <code style="background: #f0f0f0; padding: 5px 10px; font-size: 16px;">{{ $code }}</code>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<script>
// Copy to clipboard
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const code = this.getAttribute('data-code');
        navigator.clipboard.writeText(code).then(() => {
            const icon = this.querySelector('i');
            icon.className = 'bi bi-check';
            setTimeout(() => {
                icon.className = 'bi bi-clipboard';
            }, 2000);
        });
    });
});

// Print codes
function printCodes() {
    const printContents = document.getElementById('printable').innerHTML;
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload();
}

// Download codes as text file
function downloadCodes() {
    const codes = @json($recoveryCodes);
    let content = '{{ config("app.name") }} - Two-Factor Authentication Recovery Codes\n';
    content += 'Generated: {{ now()->format("d/m/Y H:i") }}\n';
    content += '='.repeat(60) + '\n\n';
    content += 'IMPORTANT: Keep these codes in a secure location!\n';
    content += 'Each code can only be used once.\n\n';
    content += '='.repeat(60) + '\n\n';

    codes.forEach((code, index) => {
        content += `${index + 1}. ${code}\n`;
    });

    const blob = new Blob([content], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '2fa-recovery-codes-{{ now()->format("Ymd-His") }}.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}
</script>
@endsection
