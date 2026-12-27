@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center">{{ __('كود الدخول') }}</div>

                <div class="card-body text-center">
                    <p>{{ __('تم إنشاء كود الدخول الخاص بك') }}</p>

                    <!-- Random Code Display -->
                    <input id="random-code" type="text" class="form-control text-center mb-3" value="{{ $randomCode }}" readonly>

                    <!-- Copy Button -->
                    <button class="btn btn-primary" onclick="copyCode()">
                        {{ __('نسخ الكود') }}
                    </button>

                    <!-- Copy Success Message -->
                    <p id="copy-message" class="text-success mt-2" style="display: none;">
                        {{ __('تم نسخ الكود!') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyCode() {
    const codeInput = document.getElementById('random-code');

    // Modern clipboard API
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(codeInput.value)
            .then(() => {
                showCopyMessage();
            })
            .catch(err => {
                alert('حدث خطأ أثناء نسخ الكود!');
            });
    } else {
        // Fallback for unsupported browsers
        codeInput.select();
        codeInput.setSelectionRange(0, 99999); // For mobile compatibility

        try {
            document.execCommand('copy');
            showCopyMessage();
        } catch (err) {
            alert('حدث خطأ أثناء نسخ الكود!');
        }
    }
}

function showCopyMessage() {
    const copyMessage = document.getElementById('copy-message');
    copyMessage.style.display = 'block';
    setTimeout(() => {
        copyMessage.style.display = 'none';
    }, 2000); // Hide message after 2 seconds
}

</script>
@endsection
