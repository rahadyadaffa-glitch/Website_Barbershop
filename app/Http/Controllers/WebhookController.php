<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PaymentService;
use App\Exceptions\InvalidSignatureException;

class WebhookController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleMidtrans(Request $request)
    {
        try {
            $this->paymentService->handleWebhook($request->all());
        } catch (InvalidSignatureException $e) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 200);
        } catch (\Exception $e) {
            // Must return 200 to Midtrans
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 200);
        }

        return response()->json(['status' => 'success'], 200);
    }
}
