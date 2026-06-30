<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PhonePeController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $baseUrl;

    public function __construct()
    {
        // Access config/env values
        $this->clientId = env('PHONEPE_CLIENT_ID');
        $this->clientSecret = env('PHONEPE_CLIENT_SECRET');
        $this->baseUrl = env('PHONEPE_BASE_URL');
    }

    // Step 1: Get OAuth Token
    private function getToken()
    {
        $response = Http::asForm()->post("{$this->baseUrl}/v1/oauth/token", [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'client_credentials',
            'client_version' => 1
        ]);

        return $response->json()['access_token'] ?? null;
    }

    // Step 2: Initiate Payment
    public function makePayment(Request $request)
    {
        $token = $this->getToken();
        $orderId = 'ORD' . strtoupper(Str::random(10));

        // 1. Save "PENDING" transaction to Database
        $transaction = Transaction::create([
            'transaction_id' => 'TXN' . time(),
            'merchant_order_id' => $orderId,
            'amount' => $request->amount,
            'status' => 'PENDING'
        ]);

        $payload = [
            "merchantOrderId" => $orderId,
            "amount" => $request->amount * 100, // Amount in paise
            "expireAfter" => 1200,
            "paymentFlow" => [
                "type" => "PG_CHECKOUT",
                "merchantUrls" => [
                    "redirectUrl" => route('phonepe.callback', ['orderId' => $orderId]),
                    "callbackUrl" => route('phonepe.webhook')
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'O-Bearer ' . $token,
            'Content-Type' => 'application/json'
        ])->post("{$this->baseUrl}/checkout/v2/pay", $payload);

        $resData = $response->json();

        if (isset($resData['redirectUrl'])) {
            return redirect()->away($resData['redirectUrl']);
        }

        return back()->with('error', 'Payment initialization failed.');
    }

    // Step 3: Handle Callback & Check Status
    public function callback(Request $request, $orderId)
    {
        $token = $this->getToken();

        $response = Http::withHeaders([
            'Authorization' => 'O-Bearer ' . $token,
            'Content-Type' => 'application/json'
        ])->get("{$this->baseUrl}/checkout/v2/order/{$orderId}/status");

        $data = $response->json();

        $transaction = Transaction::where('merchant_order_id', $orderId)->firstOrFail();

        if (isset($data['state']) && $data['state'] === 'COMPLETED') {
            $transaction->update([
                'status' => 'SUCCESS',
                'raw_response' => $data,
            ]);
            return view('payment-status')->with(['status' => 'Success', 'txn' => $transaction, 'data'=>$data]);
        } else {
            $transaction->update([
                'status' => 'FAILED',
                'raw_response' => $data
            ]);
            return view('payment-status')->with(['status' => 'Failed', 'txn' => $transaction, 'data' => $data]);
        }

    }

    /**
     * WEBHOOK METHOD
     * This runs in the background (Server-to-Server)
     */
    public function webhook(Request $request)
    {
        // PhonePe sends a Base64 encoded JSON in the 'response' field
        $encodedResponse = $request->input('response');
        $decodedResponse = json_decode(base64_decode($encodedResponse), true);

        if (isset($decodedResponse['success']) && $decodedResponse['success'] === true) {
            $orderId = $decodedResponse['data']['merchantOrderId'] ?? null;

            $transaction = Transaction::where('merchant_order_id', $orderId)->first();

            if ($transaction && $transaction->status !== 'SUCCESS') {
                $transaction->update([
                    'status' => 'SUCCESS',
                    'raw_response' => $decodedResponse
                ]);
            }
        }

        // Always return a 200 OK so PhonePe stops retrying
        return response()->json(['status' => 'received']);
    }
}
