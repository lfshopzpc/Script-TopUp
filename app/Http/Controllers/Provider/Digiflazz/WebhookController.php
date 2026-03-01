<?php

namespace App\Http\Controllers\Provider\Digiflazz;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Transaction;

class WebhookController extends Controller
{

    public function handleWebhook(Request $request)
    {
        if ($request->isMethod('POST') && empty($request->getContent())) {
            return response()->json(['status' => 'success', 'message' => 'Ping received']);
        }

        $payload = $request->getContent();

        $signature = $request->header('X-Hub-Signature');
        if (!$signature) {
            return response()->json(['status' => 'error', 'message' => 'Missing signature'], 400);
        }

        $expectedSignature = 'sha1=' . hash_hmac('sha1', $payload, config('services.digiflazz.api_key'));
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 401);
        }

        $data = json_decode($payload, true);

        if (!isset($data['data']['status'], $data['data']['ref_id'])) {
            return response()->json(['status' => 'error', 'message' => 'Invalid payload structure'], 400);
        }

        $event = $request->header('X-Digiflazz-Event') ?? 'unknown';
        
        return match ($event) {
            'update' => $this->handleUpdateEvent($data),
            'create' => $this->handleCreateEvent($data),
            default => $this->handleUpdateEvent($data),
        };
    }

    private function handleCreateEvent(array $data)
    {
        return response()->json(['status' => 'success', 'message' => 'Create event received']);
    }
    
    private function handleUpdateEvent(array $data)
    {
        $status = $data['data']['status'];
        $ref_id = $data['data']['ref_id'];
    
        $transaction = Transaction::where('trx_id', $ref_id)->first();
    
        if (!$transaction) {
            Log::warning('Transaction not found', ['ref_id' => $ref_id]);
            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }
    
        $user = $transaction->user;
    
        $oldStatus = $transaction->trx_status;
    
        DB::beginTransaction();
        try {
            $updateData = match ($status) {
                'Pending' => [
                    'trx_status' => 'Pending',
                    'message' => $data['data']['message'] ?? 'Transaksi Pending'
                ],
                'Sukses' => [
                    'trx_status' => 'Sukses',
                    'sn' => $data['data']['sn'] ?? null,
                    'message' => $data['data']['message'] ?? 'Transaksi berhasil'
                ],
                'Gagal' => [
                    'trx_status' => 'Gagal',
                    'message' => $data['data']['message'] ?? 'Transaksi Gagal'
                ],
                default => [
                    'trx_status' => 'Unknown',
                    'message' => 'Unknown Status'
                ],
            };
    
            $transaction->update($updateData);
    
            if ($status === 'Gagal' && $oldStatus !== 'Gagal') {
                $balanceBefore = $user->balance;
                $balanceAfter  = $balanceBefore + $transaction->total_price;
    
                $user->increment('balance', $transaction->total_price);
    
                $user->walletLogs()->create([
                    'type'           => 'credit',
                    'source'         => 'Refund',
                    'amount'         => $transaction->total_price,
                    'balance_before' => $balanceBefore,
                    'balance_after'  => $balanceAfter,
                    'description'    => 'Refund transaksi ' . $transaction->trx_id,
                    'ref_id'         => $transaction->ref_id,
                ]);
            }
    
            DB::commit();
    
            return response()->json(['status' => 'success', 'message' => 'Transaction updated']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Webhook Digiflazz Error', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'Internal error'], 500);
        }
    }
    
}