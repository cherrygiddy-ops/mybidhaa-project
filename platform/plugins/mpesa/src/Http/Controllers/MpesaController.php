<?php

namespace Botble\Mpesa\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Mpesa\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends BaseController
{
    protected $mpesaService;

    public function __construct(MpesaService $mpesaService)
    {
        $this->mpesaService = $mpesaService;
    }

    public function processPayment(Request $request)
    {
        try {
            $phoneNumber = $request->input('phone_number');
            $amount = $request->input('amount');
            $orderId = $request->input('order_id');
            $accountReference = $request->input('account_reference', 'Order-' . $orderId);

            $response = $this->mpesaService->stkPush($phoneNumber, $amount, $accountReference, $orderId);

            if ($response['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'STK Push sent successfully. Please check your phone.',
                    'data' => $response['data']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $response['message'] ?? 'Payment initiation failed'
            ], 400);

        } catch (\Exception $e) {
            Log::error('M-Pesa payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred processing your payment'
            ], 500);
        }
    }

    public function callback(Request $request)
    {
        Log::info('M-Pesa Callback', $request->all());

        try {
            $result = $this->mpesaService->handleCallback($request->all());
            
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Success']);
        } catch (\Exception $e) {
            Log::error('M-Pesa callback error: ' . $e->getMessage());
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Failed']);
        }
    }

    public function checkStatus($orderId)
    {
        $status = $this->mpesaService->checkPaymentStatus($orderId);
        
        return response()->json($status);
    }
}
