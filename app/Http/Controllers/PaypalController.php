<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\Transaction;
use PayPal\Api\RedirectUrls;
use PayPal\Exception\PayPalConnectionException;
use PayPal\Api\PaymentExecution;

class PayPalController extends Controller
{
    private $apiContext;

    public function __construct()
    {
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                config('services.paypal.client_id'),
                config('services.paypal.secret')
            )
        );
        $this->apiContext->setConfig(config('services.paypal.settings'));
    }

    public function createPayment(Request $request)
    {
        $price = $request->input('price');

        // Validasi bahwa price adalah angka dan tidak negatif
        if (!is_numeric($price) || $price < 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Harga tidak valid',
            ], 400);
        }
        $price = (float)$price;
        $price = number_format($price, 2, '.', '');
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');

        $amount = new Amount();
        $amount->setCurrency('USD')
               ->setTotal($price);

        $transaction = new Transaction();
        $transaction->setAmount($amount)
                    ->setDescription('Pembelian buku');

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(route('paypal.success')) // URL setelah pembayaran berhasil
                    ->setCancelUrl(route('paypal.cancel')); // URL setelah pembayaran dibatalkan

        $payment = new Payment();
        $payment->setIntent('sale')
                ->setPayer($payer)
                ->setTransactions([$transaction]) // Transactions harus berupa array
                ->setRedirectUrls($redirectUrls);
        dd($payment->toArray());
        try {
            $payment->create($this->apiContext);
            return response()->json([
                'status' => 'success',
                'redirect_url' => $payment->getApprovalLink(), // Kirim URL redirect ke frontend
            ]);
        } catch (PayPalConnectionException $ex) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pembayaran gagal: ' . $ex->getMessage(),
            ], 500);
        }
    }

    public function success(Request $request)
    {
        $paymentId = $request->input('paymentId');
        $payerId = $request->input('PayerID');

        $payment = Payment::get($paymentId, $this->apiContext);

        $execution = new PaymentExecution();
        $execution->setPayerId($payerId);

        try {
            $payment->execute($execution, $this->apiContext);
            return response()->json([
                'status' => 'success',
                'message' => 'Pembayaran berhasil!',
            ]);
        } catch (PayPalConnectionException $ex) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pembayaran gagal: ' . $ex->getMessage(),
            ], 500);
        }
    }

    public function cancel()
    {
        return response()->json([
            'status' => 'cancelled',
            'message' => 'Pembayaran dibatalkan.',
        ]);
    }
}
