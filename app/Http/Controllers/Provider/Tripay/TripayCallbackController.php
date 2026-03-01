<?php

namespace App\Http\Controllers\Provider\Tripay;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Topup;

class TripayCallbackController extends Controller
{

    private $allowedIps = [
        '95.111.200.230',
        '2a04:3543:1000:2310:ac92:4cff:fe87:63f9',
        '127.0.0.1',
    ];

    public function handle(Request $request)
    {

        if (!$this->isValidIp($request->ip())) {
            Log::warning("Unauthorized Tripay callback attempt from IP: " . $request->ip());
            return response()->json(['success' => false, 'message' => 'Unauthorized IP'], 403);
        }

        $callbackSignature = $request->header('X-Callback-Signature');
        
        $json = json_encode(json_decode($request->getContent(), true), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $signature = hash_hmac('sha256', $json, trim(config('services.tripay.private_key')));
        
        if ($signature !== (string) $callbackSignature) {
            return response()->json(['success' => false, 'message' => 'Invalid signature'], 401);
        }

        if ($request->header('X-Callback-Event') !== 'payment_status') {
            return response()->json(['success' => false, 'message' => 'Unrecognized callback event'], 400);
        }

        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['success' => false, 'message' => 'Invalid JSON'], 400);
        }

        if (!isset($data['is_closed_payment']) || $data['is_closed_payment'] != 1) {
            return response()->json(['success' => false, 'message' => 'Payment not closed'], 400);
        }

        $merchant_ref = $data['merchant_ref'];
        $status = strtoupper($data['status']);

        $topup = Topup::where('topup_id', $merchant_ref)
            ->where('status', 'Pending')
            ->lockForUpdate()
            ->first();

        if (!$topup) {
            return response()->json(['success' => false, 'message' => "No topup found: $merchant_ref"], 404);
        }

        switch ($status) {
            case 'PAID':
                $topup->update([
                  'status' => 'Paid',
                  'note' => 'Pembayaran Berhasil',
                  'paid_at' => now(),
                  ]);

                  $user = $topup->user;
                  $balanceBefore = $user->balance;
                  $user->increment('balance', $topup->amount);
                  $balanceAfter = $balanceBefore + $topup->amount;

                  $user->walletLogs()->create([
                      'type'            => 'credit',
                      'source'          => 'otomatis',
                      'amount'          => $topup->amount,
                      'balance_before'  => $balanceBefore,
                      'balance_after'   => $balanceAfter,
                      'description'     => 'Topup via ' . $topup->paymentMethod->name,
                      'ref_id'          => $topup->topup_id,
                  ]);

                break;
            case 'EXPIRED':
                $topup->update([
                  'status' => 'Expired',
                  ]);
                  
                break;
            case 'FAILED':
                $topup->update([
                  'status' => 'Failed',
                  ]);
                  
                break;
            default:
                return response()->json(['success' => false, 'message' => 'Unknown status'], 400);
        }

        return response()->json(['success' => true]);
    }

}