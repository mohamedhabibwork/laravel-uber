<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Input Example</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Phone Input Example</h1>
            
            <form method="POST" action="#" class="space-y-4">
                @csrf
                
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Phone Number
                    </label>
                    <x-intl-tel-input 
                        name="phone" 
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        required
                        class="w-full"
                    />
                </div>
                
                <div>
                    <label for="phone_country" class="block text-sm font-medium text-gray-700 mb-2">
                        Country (Auto-detected)
                    </label>
                    <input 
                        type="text" 
                        id="phone_country" 
                        name="phone_country" 
                        readonly 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50"
                    />
                </div>
                
                <div class="pt-4">
                    <button 
                        type="submit" 
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition-colors"
                    >
                        Submit
                    </button>
                </div>
            </form>
            
            <div class="mt-6 p-4 bg-gray-50 rounded-md">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Features:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Automatic country detection based on IP</li>
                    <li>• International phone number validation</li>
                    <li>• Real-time formatting</li>
                    <li>• Country flag display</li>
                    <li>• E.164 format output</li>
                    <li>• Laravel Phone backend validation</li>
                </ul>
            </div>
        </div>
    </div>
    
    @stack('scripts')
    
    <script>
        // Example of getting the formatted phone number
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const phoneInput = document.getElementById('phone');
            const iti = window.intlTelInputInstances['phone'];
            
            if (iti && iti.isValidNumber()) {
                const formattedNumber = iti.getNumber();
                const countryCode = iti.getSelectedCountryData().iso2;
                
                alert(`Valid phone number: ${formattedNumber}\nCountry: ${countryCode}`);
            } else {
                alert('Please enter a valid phone number');
            }
        });
    </script>
</body>
</html> 