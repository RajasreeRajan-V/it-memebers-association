@props([
    'cancelUrl',
    'cancelLabel' => 'Cancel',
    'submitLabel' => 'Save',
    'loadingLabel' => 'Saving...',
])

<div class="tln-form-actions">
    <a href="{{ $cancelUrl }}" class="tln-btn tln-btn-cancel">{{ $cancelLabel }}</a>

    {{ $slot }}

    <button
        type="submit"
        class="tln-btn tln-btn-primary"
        data-tln-submit
        data-loading-text="{{ $loadingLabel }}"
    >
        {{ $submitLabel }}
    </button>
</div>

@once
    <script>
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.querySelector) return;
            const btn = form.querySelector('[data-tln-submit]');
            if (!btn || btn.disabled) return;
            btn.disabled = true;
            const loadingText = btn.getAttribute('data-loading-text');
            if (loadingText) {
                btn.dataset.originalText = btn.textContent.trim();
                btn.textContent = loadingText;
            }
        });
    </script>
@endonce
