<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class PhonePeService
{
    protected string $clientId;
    protected string $clientSecret;
    protected int    $clientVersion;
    protected string $env;
    protected string $baseUrl;
    protected string $tokenUrl;

    public function __construct()
    {
        $this->clientId      = config('phonepe.client_id');
        $this->clientSecret  = config('phonepe.client_secret');
        $this->clientVersion = (int) config('phonepe.client_version');
        $this->env           = config('phonepe.env', 'UAT');
        $this->baseUrl       = config('phonepe.base_url')[$this->env];
        $this->tokenUrl      = config('phonepe.token_url')[$this->env];
    }

    // -------------------------------------------------------------------------
    // OAuth2 Access Token  (cached for token lifetime - 60 s buffer)
    // -------------------------------------------------------------------------
    public function getAccessToken(): string
    {
        return Cache::remember('phonepe_access_token', now()->addMinutes(14), function () {
            $response = Http::asForm()->post($this->tokenUrl, [
                'client_id'     => $this->clientId,
                'client_secret' => $this->clientSecret,
                'client_version'=> $this->clientVersion,
                'grant_type'    => 'client_credentials',
            ]);

            if (! $response->successful()) {
                Log::error('PhonePe token error', ['body' => $response->body()]);
                throw new Exception('PhonePe: Failed to obtain access token. ' . $response->body());
            }

            $data = $response->json();

            if (empty($data['access_token'])) {
                throw new Exception('PhonePe: access_token missing in response.');
            }

            return $data['access_token'];
        });
    }

    // -------------------------------------------------------------------------
    // Initiate a Payment Order
    // -------------------------------------------------------------------------
    public function initiatePayment(array $params): array
    {
        /*
         * $params = [
         *   'merchant_order_id' => 'ORD_XXXX',   // your unique order ID
         *   'amount'            => 50000,          // amount in PAISE (₹500 = 50000)
         *   'redirect_url'      => 'https://...',  // optional override
         *   'customer_name'     => 'John Doe',
         *   'customer_email'    => 'john@example.com',
         *   'customer_mobile'   => '9999999999',
         * ]
         */

        $token = $this->getAccessToken();

        $payload = [
            'merchantOrderId' => $params['merchant_order_id'],
            'amount'          => (int) $params['amount'],           // paise
            'expireAfter'     => 1200,                              // seconds
            'paymentFlow'     => [
                'type'        => 'PG_CHECKOUT',
                'message'     => 'Payment for Order ' . $params['merchant_order_id'],
                'merchantUrls' => [
                    'redirectUrl' => $params['redirect_url'] ?? config('phonepe.redirect_url'),
                ],
            ],
        ];

        $response = Http::withToken($token)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'X-Merchant-Id' => $this->clientId,
            ])
            ->post("{$this->baseUrl}/checkout/v2/pay", $payload);

        Log::info('PhonePe initiatePayment response', [
            'status' => $response->status(),
            'body'   => $response->json(),
        ]);

        if (! $response->successful()) {
            throw new Exception('PhonePe: Payment initiation failed. ' . $response->body());
        }

        return $response->json();
    }

    // -------------------------------------------------------------------------
    // Check Order Status
    // -------------------------------------------------------------------------
    public function getOrderStatus(string $merchantOrderId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->withHeaders(['X-Merchant-Id' => $this->clientId])
            ->get("{$this->baseUrl}/checkout/v2/order/{$merchantOrderId}/status");

        if (! $response->successful()) {
            throw new Exception('PhonePe: Status check failed. ' . $response->body());
        }

        return $response->json();
    }

    // -------------------------------------------------------------------------
    // Refund a Payment
    // -------------------------------------------------------------------------
    public function refundPayment(array $params): array
    {
        /*
         * $params = [
         *   'merchant_order_id'  => 'ORD_XXXX',
         *   'refund_id'          => 'REF_XXXX',   // your unique refund ID
         *   'amount'             => 10000,         // paise to refund
         * ]
         */

        $token = $this->getAccessToken();

        $payload = [
            'merchantRefundId' => $params['refund_id'],
            'originalMerchantOrderId' => $params['merchant_order_id'],
            'amount' => (int) $params['amount'],
        ];

        $response = Http::withToken($token)
            ->withHeaders([
                'Content-Type'  => 'application/json',
                'X-Merchant-Id' => $this->clientId,
            ])
            ->post("{$this->baseUrl}/checkout/v2/refund", $payload);

        if (! $response->successful()) {
            throw new Exception('PhonePe: Refund failed. ' . $response->body());
        }

        return $response->json();
    }

    // -------------------------------------------------------------------------
    // Verify Webhook Signature
    // -------------------------------------------------------------------------
    public function verifyWebhookSignature(string $rawBody, string $receivedSignature): bool
    {
        $expected = base64_encode(hash_hmac('sha256', $rawBody, $this->clientSecret, true));
        return hash_equals($expected, $receivedSignature);
    }
}
