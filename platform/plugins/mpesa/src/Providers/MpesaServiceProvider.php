<?php

namespace Botble\Mpesa\Providers;

use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Support\ServiceProvider;
use Botble\Payment\Enums\PaymentMethodEnum;
use Botble\Payment\Facades\PaymentMethods;

class MpesaServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this->setNamespace('plugins/mpesa')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['mpesa'])
            ->loadAndPublishTranslations()
            ->loadAndPublishViews()
            ->loadRoutes(['web']);

        // Register M-Pesa as a payment method
        add_filter('payment_methods', [$this, 'registerMpesaMethod'], 10, 1);
        
        // Add M-Pesa to payment method settings
        add_filter(BASE_FILTER_ENUM_ARRAY, [$this, 'addMpesaToEnum'], 10, 2);
        add_filter(BASE_FILTER_ENUM_LABEL, [$this, 'getMpesaLabel'], 10, 2);
        
        // Register M-Pesa HTML for checkout
        add_filter(PAYMENT_FILTER_ADDITIONAL_PAYMENT_METHODS, [$this, 'renderMpesaMethod'], 10, 2);
        
        // Hook to render M-Pesa payment form parameters
        add_filter(PAYMENT_FILTER_PAYMENT_PARAMETERS, [$this, 'getMpesaPaymentParameters'], 10, 1);
        
        // Register M-Pesa assets
        add_filter('payment_method_assets', [$this, 'registerMpesaAssets'], 10, 1);
    }

    /**
     * Register M-Pesa as a payment method
     */
    public function registerMpesaMethod($methods)
    {
        if (get_payment_setting('status', 'mpesa') == 1) {
            $methods['mpesa'] = [
                'name' => get_payment_setting('name', 'mpesa', 'M-Pesa'),
                'description' => get_payment_setting('description', 'mpesa', 'Pay with M-Pesa mobile money'),
            ];
        }
        return $methods;
    }

    /**
     * Add M-Pesa to the payment enum
     */
    public function addMpesaToEnum($data, string $class): array
    {
        if ($class === PaymentMethodEnum::class) {
            $data['MPESA'] = 'mpesa';
        }
        return $data;
    }

    /**
     * Get M-Pesa label
     */
    public function getMpesaLabel($value, string $key): ?string
    {
        if ($key === 'mpesa') {
            return 'M-Pesa';
        }
        return $value;
    }

    /**
     * Render M-Pesa payment method HTML for checkout
     */
    public function renderMpesaMethod($html, array $data)
    {
        if (get_payment_setting('status', 'mpesa') != 1) {
            return $html;
        }

        try {
            // Use a simpler approach for rendering
            $mpesaHtml = $this->getMpesaHtml($data);
            
            // Return the concatenated HTML
            if (is_string($html)) {
                return $html . $mpesaHtml;
            }
            
            return $mpesaHtml;
        } catch (\Exception $e) {
            \Log::error('M-Pesa render error: ' . $e->getMessage());
            return $html;
        }
    }

    /**
     * Get M-Pesa HTML content
     */
    protected function getMpesaHtml($data)
    {
        $name = get_payment_setting('name', 'mpesa', 'M-Pesa');
        $description = get_payment_setting('description', 'mpesa', 'Pay with M-Pesa mobile money. You will receive an STK push on your phone.');
        
        // Create the HTML directly without using complex components
        $html = '
        <li class="list-group-item">
            <input class="magic-radio js_payment_method" type="radio" name="payment_method" id="payment_mpesa" value="mpesa">
            <label for="payment_mpesa" class="text-start">
                ' . e($name) . '
            </label>
            <div class="payment_mpesa_wrap payment_collapse_wrap collapse" style="padding: 15px 0;">
                <p class="text-muted">' . e($description) . '</p>
                <div class="form-group">
                    <label for="mpesa_phone_number">Phone Number</label>
                    <input type="tel" 
                           class="form-control" 
                           name="mpesa_phone_number" 
                           id="mpesa_phone_number" 
                           placeholder="0712345678" 
                           pattern="^(?:254|\+254|0)?(7[0-9]{8})$"
                           title="Please enter a valid Kenyan phone number">
                    <small class="text-muted">Enter your M-Pesa registered phone number</small>
                </div>
            </div>
        </li>
        
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Handle payment method selection for M-Pesa
            const mpesaRadio = document.getElementById("payment_mpesa");
            const mpesaWrap = document.querySelector(".payment_mpesa_wrap");
            
            if (mpesaRadio && mpesaWrap) {
                mpesaRadio.addEventListener("change", function() {
                    if (this.checked) {
                        // Hide other payment wraps
                        document.querySelectorAll(".payment_collapse_wrap").forEach(function(el) {
                            el.classList.remove("show");
                            el.style.display = "none";
                        });
                        // Show M-Pesa wrap
                        mpesaWrap.classList.add("show");
                        mpesaWrap.style.display = "block";
                    }
                });
                
                // Handle other payment methods
                document.querySelectorAll(".js_payment_method:not(#payment_mpesa)").forEach(function(radio) {
                    radio.addEventListener("change", function() {
                        if (this.checked) {
                            mpesaWrap.classList.remove("show");
                            mpesaWrap.style.display = "none";
                        }
                    });
                });
            }
        });
        </script>
        ';
        
        return $html;
    }

    /**
     * Get M-Pesa payment parameters
     */
    public function getMpesaPaymentParameters($parameters)
    {
        if (request()->input('payment_method') === 'mpesa') {
            $parameters['mpesa_phone_number'] = request()->input('mpesa_phone_number');
        }
        return $parameters;
    }

    /**
     * Register M-Pesa assets
     */
    public function registerMpesaAssets($assets)
    {
        // Add any CSS or JS files if needed
        return $assets;
    }
}