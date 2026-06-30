<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PhonePeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Exception;

class PaymentController extends Controller
{
    public function __construct(protected PhonePeService $phonePe) {}

    // -------------------------------------------------------------------------
    // Show Payment Form
    // -------------------------------------------------------------------------
    public function index()
    {
        return view('payment.index');
    }

    // -------------------------------------------------------------------------
    // Initiate Payment
    // -------------------------------------------------------------------------
    public function initiate(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email',
            'mobile' => 'required|digits:10',
            'amount' => 'required|numeric|min:1',
        ]);

        $merchantOrderId = 'ORD_' . strtoupper(Str::random(12)) . '_' . time();
        $amountPaise     = (int) ($request->amount * 100); // convert ₹ to paise

        // Save the pending payment in DB
        $payment = Payment::create([
            'merchant_order_id' => $merchantOrderId,
            'customer_name'     => $request->name,
            'customer_email'    => $request->email,
            'customer_mobile'   => $request->mobile,
            'amount'            => $request->amount,
            'amount_paise'      => $amountPaise,
            'status'            => 'PENDING',
        ]);

        try {
            $result = $this->phonePe->initiatePayment([
                'merchant_order_id' => $merchantOrderId,
                'amount'            => $amountPaise,
                'customer_name'     => $request->name,
                'customer_email'    => $request->email,
                'customer_mobile'   => $request->mobile,
            ]);

            // PhonePe returns redirectUrl inside the response
            $redirectUrl = $result['redirectUrl']
                ?? $result['data']['instrumentResponse']['redirectInfo']['url']
                ?? null;

            if (! $redirectUrl) {
                throw new Exception('No redirect URL returned by PhonePe.');
            }

            $payment->update(['phonepe_response' => json_encode($result)]);

            return redirect()->away($redirectUrl);

        } catch (Exception $e) {
            Log::error('PhonePe initiate error', ['msg' => $e->getMessage()]);
            $payment->update(['status' => 'FAILED']);
            return redirect()->route('payment.failed')
                ->with('error', 'Payment initiation failed: ' . $e->getMessage());
        }
    }

    // -------------------------------------------------------------------------
    // Callback / Redirect after PhonePe payment
    // -------------------------------------------------------------------------
    public function callback(Request $request)
    {
        $merchantOrderId = $request->query('merchantOrderId')
            ?? $request->input('merchantOrderId');

        if (! $merchantOrderId) {
            return redirect()->route('payment.failed')->with('error', 'Invalid callback.');
        }

        $payment = Payment::where('merchant_order_id', $merchantOrderId)->first();

        if (! $payment) {
            return redirect()->route('payment.failed')->with('error', 'Order not found.');
        }

        try {
            $statusData = $this->phonePe->getOrderStatus($merchantOrderId);

            $state = $statusData['state'] ?? $statusData['data']['state'] ?? 'UNKNOWN';

            $payment->update([
                'status'          => $state,
                'phonepe_order_id'=> $statusData['orderId'] ?? null,
                'phonepe_response'=> json_encode($statusData),
            ]);

            if ($state === 'COMPLETED') {
                return redirect()->route('payment.success')
                    ->with('payment', $payment);
            }

            return redirect()->route('payment.failed')
                ->with('error', 'Payment status: ' . $state);

        } catch (Exception $e) {
            Log::error('PhonePe callback error', ['msg' => $e->getMessage()]);
            return redirect()->route('payment.failed')
                ->with('error', 'Could not verify payment status.');
        }
    }

    // -------------------------------------------------------------------------
    // Webhook (server-to-server notification from PhonePe)
    // -------------------------------------------------------------------------
    public function webhook(Request $request)
    {
        $rawBody   = $request->getContent();
        $signature = $request->header('X-Verify') ?? $request->header('X-VERIFY') ?? '';

        if (! $this->phonePe->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('PhonePe webhook: invalid signature');
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $data = json_decode($rawBody, true);

        Log::info('PhonePe webhook received', $data);

        $merchantOrderId = $data['merchantOrderId'] ?? $data['data']['merchantOrderId'] ?? null;
        $state           = $data['state']           ?? $data['data']['state']           ?? null;

        if ($merchantOrderId && $state) {
            Payment::where('merchant_order_id', $merchantOrderId)
                ->update([
                    'status'           => $state,
                    'phonepe_order_id' => $data['orderId'] ?? null,
                ]);
        }

        return response()->json(['message' => 'OK'], 200);
    }

    // -------------------------------------------------------------------------
    // Check Status (manual / AJAX)
    // -------------------------------------------------------------------------
    public function checkStatus(string $merchantOrderId)
    {
        $payment = Payment::where('merchant_order_id', $merchantOrderId)->firstOrFail();

        try {
            $statusData = $this->phonePe->getOrderStatus($merchantOrderId);
            $state      = $statusData['state'] ?? 'UNKNOWN';
            $payment->update(['status' => $state, 'phonepe_response' => json_encode($statusData)]);

            return response()->json(['status' => $state, 'data' => $statusData]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // -------------------------------------------------------------------------
    // Refund
    // -------------------------------------------------------------------------
    public function refund(Request $request)
    {
        $request->validate([
            'merchant_order_id' => 'required|string',
            'amount'            => 'required|numeric|min:1',
        ]);

        $payment = Payment::where('merchant_order_id', $request->merchant_order_id)->firstOrFail();

        $refundId    = 'REF_' . strtoupper(Str::random(10)) . '_' . time();
        $amountPaise = (int) ($request->amount * 100);

        try {
            $result = $this->phonePe->refundPayment([
                'merchant_order_id' => $request->merchant_order_id,
                'refund_id'         => $refundId,
                'amount'            => $amountPaise,
            ]);

            $payment->update(['status' => 'REFUND_INITIATED']);

            return response()->json(['success' => true, 'refund' => $result]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // -------------------------------------------------------------------------
    // Success / Failed views
    // -------------------------------------------------------------------------
    public function success()
    {
        return view('payment.success', ['payment' => session('payment')]);
    }

    public function failed()
    {
        return view('payment.failed', ['error' => session('error')]);
    }
}
