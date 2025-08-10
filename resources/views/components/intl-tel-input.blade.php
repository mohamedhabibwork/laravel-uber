@props([
    'name' => 'phone',
    'value' => '',
    'placeholder' => 'Enter phone number',
    'required' => false,
    'disabled' => false,
    'class' => '',
    'id' => null,
    'initialCountry' => 'auto',
    'preferredCountries' => ['us', 'gb', 'ca'],
    'onlyCountries' => [],
    'excludeCountries' => [],
    'autoHideDialCode' => true,
    'autoPlaceholder' => 'polite',
    'formatOnDisplay' => true,
    'nationalMode' => false,
    'separateDialCode' => true,
    'utilsScript' => 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js',
])

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
@endpush

<div class="intl-tel-input-wrapper {{ $class }}">
    <input 
        type="tel" 
        name="{{ $name }}" 
        id="{{ $id ?? $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($disabled) disabled @endif
        class="form-input w-full"
        data-intl-tel-input
    />
    
    <input type="hidden" name="{{ $name }}_country" id="{{ $id ?? $name }}_country" />
    
    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('{{ $id ?? $name }}');
    if (!input) return;
    
    const iti = window.intlTelInput(input, {
        initialCountry: '{{ $initialCountry }}',
        preferredCountries: @json($preferredCountries),
        @if(!empty($onlyCountries))
        onlyCountries: @json($onlyCountries),
        @endif
        @if(!empty($excludeCountries))
        excludeCountries: @json($excludeCountries),
        @endif
        autoHideDialCode: {{ $autoHideDialCode ? 'true' : 'false' }},
        autoPlaceholder: '{{ $autoPlaceholder }}',
        formatOnDisplay: {{ $formatOnDisplay ? 'true' : 'false' }},
        nationalMode: {{ $nationalMode ? 'true' : 'false' }},
        separateDialCode: {{ $separateDialCode ? 'true' : 'false' }},
        utilsScript: '{{ $utilsScript }}',
        geoIpLookup: function(callback) {
            fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
        },
    });
    
    // Update hidden country field when country changes
    iti.promise.then(function() {
        const countryInput = document.getElementById('{{ $id ?? $name }}_country');
        if (countryInput) {
            countryInput.value = iti.getSelectedCountryData().iso2;
        }
        
        // Update country on change
        input.addEventListener('countrychange', function() {
            countryInput.value = iti.getSelectedCountryData().iso2;
        });
        
        // Validate on blur
        input.addEventListener('blur', function() {
            const errorDiv = input.parentElement.querySelector('.error-message');
            if (iti.isValidNumber()) {
                errorDiv.classList.add('hidden');
                input.classList.remove('border-red-500');
                input.classList.add('border-green-500');
            } else {
                errorDiv.classList.remove('hidden');
                errorDiv.textContent = 'Please enter a valid phone number';
                input.classList.remove('border-green-500');
                input.classList.add('border-red-500');
            }
        });
        
        // Format on input
        input.addEventListener('input', function() {
            if (iti.isValidNumber()) {
                input.classList.remove('border-red-500');
                input.classList.add('border-green-500');
            } else {
                input.classList.remove('border-green-500');
            }
        });
    });
    
    // Expose iti instance globally for form submission
    window.intlTelInputInstances = window.intlTelInputInstances || {};
    window.intlTelInputInstances['{{ $id ?? $name }}'] = iti;
});
</script>

<style>
.intl-tel-input-wrapper .iti {
    width: 100%;
}

.intl-tel-input-wrapper .iti__flag-container {
    border-radius: 0.375rem 0 0 0.375rem;
}

.intl-tel-input-wrapper input {
    border-radius: 0.375rem;
    padding-left: 90px;
}

.intl-tel-input-wrapper .iti--separate-dial-code input {
    padding-left: 90px;
}

.intl-tel-input-wrapper .iti--auto-hide input {
    padding-left: 6px;
}

.intl-tel-input-wrapper .iti--auto-hide .iti__flag-container:hover input {
    padding-left: 90px;
}
</style> 