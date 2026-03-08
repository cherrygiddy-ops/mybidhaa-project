<li class="list-group-item">
    <input class="magic-radio js_payment_method" type="radio" name="payment_method" id="payment_mpesa" value="mpesa">
    <label for="payment_mpesa" class="text-start">{{ $name ?? 'M-Pesa' }}</label>
    <div class="payment_mpesa_wrap payment_collapse_wrap collapse" style="padding: 15px 0;">
        <p class="text-muted">{{ $description ?? 'Pay with M-Pesa mobile money. You will receive an STK push on your phone.' }}</p>
        <div class="form-group mb-3">
            <label for="mpesa_phone_number" class="form-label">{{ __('Phone Number') }}</label>
            <input type="tel" 
                   class="form-control" 
                   name="mpesa_phone_number" 
                   id="mpesa_phone_number" 
                   placeholder="0712345678" 
                   pattern="^(?:254|\+254|0)?(7[0-9]{8})$"
                   title="Please enter a valid Kenyan phone number"
                   required>
            <small class="form-text text-muted">{{ __('Enter your M-Pesa registered phone number') }}</small>
        </div>
    </div>
</li>

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mpesaRadio = document.getElementById('payment_mpesa');
    const mpesaWrap = document.querySelector('.payment_mpesa_wrap');
    const allPaymentMethods = document.querySelectorAll('.js_payment_method');
    const allPaymentWraps = document.querySelectorAll('.payment_collapse_wrap');
    
    if (mpesaRadio && mpesaWrap) {
        mpesaRadio.addEventListener('change', function() {
            if (this.checked) {
                // Hide all payment wraps first
                allPaymentWraps.forEach(wrap => {
                    wrap.classList.remove('show');
                    wrap.style.display = 'none';
                });
                // Show M-Pesa wrap
                mpesaWrap.classList.add('show');
                mpesaWrap.style.display = 'block';
                
                // Make phone number required when M-Pesa is selected
                const phoneInput = document.getElementById('mpesa_phone_number');
                if (phoneInput) {
                    phoneInput.setAttribute('required', 'required');
                }
            }
        });
        
        // Handle other payment methods being selected
        allPaymentMethods.forEach(radio => {
            if (radio.id !== 'payment_mpesa') {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        mpesaWrap.classList.remove('show');
                        mpesaWrap.style.display = 'none';
                        
                        // Remove required from phone number
                        const phoneInput = document.getElementById('mpesa_phone_number');
                        if (phoneInput) {
                            phoneInput.removeAttribute('required');
                        }
                    }
                });
            }
        });
    }
});
</script>
@endpush