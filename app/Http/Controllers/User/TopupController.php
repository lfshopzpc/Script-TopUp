<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Topup;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TopupController extends Controller
{

    public function index()
    {
        $topups = Topup::with('paymentMethod')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pages.user.topups.index', compact('topups'));
    }

    public function create()
    {
        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('group')
            ->get();

        return view('pages.user.topups.create', compact('paymentMethods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount'            => 'required|numeric|min:10000',
            'proof_image'       => 'nullable|image|max:2048',
        ]);
    
        $method = PaymentMethod::findOrFail($request->payment_method_id);
    
        $topupId = 'TOPUP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        $feeFlat    = $method->fee_flat;
        $feePercent = $method->fee_percent;
        $amount     = $request->amount;
        $feeTotal   = $feeFlat + ($amount * $feePercent / 100);
        $totalAmount = $amount + $feeTotal;
    
        $paymentCode = null;
        $accountName = null;
        $paymentRef  = null;
    
        if ($method->provider === 'internal') {
    
            $paymentCode = $method->account_number;
            $accountName = $method->account_name;
            $paymentRef  = null;
            $totalAmount = $amount;
    
        } else {
            if ($method->provider === 'tripay') {
                $responseData = $this->createTripayTransaction($method, $topupId, $amount);
            } elseif ($method->provider === 'duitku') {
                $responseData = $this->createDuitkuTransaction($method, $topupId, $amount);
            } elseif ($method->provider === 'paydisini') {
                $responseData = $this->createPaydisiniTransaction($method, $topupId, $amount);
            } else {
                return back()->with('error', 'Metode pembayaran tidak dikenali.');
            }
    
            if (!$responseData['success']) {
                return back()->with('error', $responseData['message'] ?? 'Gagal Membuat Transaksi.');
            }
    
            $data = $responseData['data'];
    
            $paymentCode = $data['payment_code']
                ?? $data['qr_url']
                ?? $data['pay_code']
                ?? $data['pay_url']
                ?? $data['qrcode_url']
                ?? $data['virtual_account']
                ?? $data['checkout_url']
                ?? $data['vaNumber']
                ?? $data['qrString']
                ?? $data['paymentUrl'];
    
            $paymentRef = $data['reference'] ?? null;
            $totalAmount = $data['amount'] ?? $totalAmount;
        }
    
        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('topups', 'public');
        }
    
        Topup::create([
            'topup_id'           => $topupId,
            'user_id'            => Auth::id(),
            'payment_method_id'  => $method->id,
            'amount'             => $amount,
            'fee_flat'           => $feeFlat,
            'fee_percent'        => $feePercent,
            'total_amount'       => $totalAmount,
            'payment_code'       => $paymentCode,
            'account_name'       => $accountName,
            'payment_ref'        => $paymentRef,
            'status'             => 'Pending',
            'note'               => 'Menunggu Pembayaran',
            'proof_image'        => $proofPath,
            'expired_at'         => time() + (24 * 60 * 60),
        ]);
    
        return redirect()
            ->route('user.topup.index')
            ->with('success', 'Topup berhasil dibuat, silahkan melakukan pembayaran.');
    }

    public function show(Topup $topup)
    {
        abort_if($topup->user_id !== Auth::id(), 403);

        $topup->load('paymentMethod');

        $paymentCode = $topup->payment_code;

        return view('pages.user.topups.show', compact('topup'));
    }

    protected function createTripayTransaction($method, $topupId, $amount)
    {
        $merchantCode = config('services.tripay.merchant');
        $apiKey = config('services.tripay.api_key');
        $privateKey = config('services.tripay.private_key');
    
        $payload = [
            'method'        => $method->code,
            'merchant_ref'  => $topupId,
            'amount'        => $amount,
            'customer_name' => 'user',
            'customer_email'=> 'default@email.io',
            'customer_phone'=> '08987654321',
            'order_items'   => [
                [
                    'sku'   => $topupId,
                    'name'  => 'Topup',
                    'price' => $amount,
                    'quantity' => 1,
                ]
            ],
            'return_url'   => '',
            'expired_time' => time() + (24 * 60 * 60),
            'signature' => hash_hmac('sha256', $merchantCode . $topupId . $amount, $privateKey)
        ];
    
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Accept'        => 'application/json',
        ])->post('https://tripay.co.id/api/transaction/create', $payload);
    
        $responseData = $response->json();
    
        return [
            'success' => $responseData['success'] ?? false,
            'data'    => $responseData['data'] ?? null,
            'message' => $responseData['message'] ?? null,
        ];
    }

    protected function createDuitkuTransaction($method, $topupId, $amount)
        {
            $merchant = config('services.duitku.merchant');
            $apiKey = config('services.duitku.api_key');
            $callbackUrl = 'https://arch-sisters-photos-collaborative.trycloudflare.com/api/v1/callback/duitku';
            $returnUrl = env('APP_URL') . "/topup/{$topupId}/show";
        
            $methodWithFee = ['SP', 'NQ', 'DQ', 'GQ', 'SQ'];
            if (in_array($method->code, $methodWithFee)) {
                $amount += $amount * 0.007;
                $amount = round($amount);
            }
        
            $timestamp = time();
            $signature = md5($merchant . $topupId . $amount . $apiKey);
        
            $payload = [
                'merchantCode'     => $merchant,
                'paymentAmount'    => $amount,
                'paymentMethod'    => $method->code,
                'merchantOrderId'  => $topupId,
                'productDetails'   => 'Topup Saldo',
                'email'            => 'default@email.io',
                'phoneNumber'      => '08123456789',
                'itemDetails'      => [
                    [
                        'name'     => 'Topup',
                        'price'    => $amount,
                        'quantity' => 1,
                    ]
                ],
                'customerVaName'   => env('APP_NAME'),
                'callbackUrl'      => $callbackUrl,
                'returnUrl'        => $returnUrl,
                'expiryPeriod'     => 60,
                'signature'        => $signature,
            ];
        
            $response = Http::withHeaders([
                'Content-Type'        => 'application/json',
            ])->post('https://sandbox.duitku.com/webapi/api/merchant/v2/inquiry', $payload);
        
            $responseData = json_decode($response->getBody(), true);
        
            return [
                'success' => $responseData['statusCode'] == '00',
                'data'    => $responseData,
                'message' => $responseData['statusMessage'] ?? 'Failed to create transaction',
            ];
        }

}