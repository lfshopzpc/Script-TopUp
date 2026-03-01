<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'api_id'  => 'required|string',
            'sign'    => 'required|string',
            'ref_id'  => 'required|string',
            'code'    => 'required|string|exists:products,code',
            'target'  => 'required|string',
        ]);

        $clientIp = $request->ip();
        $apiId    = $request->api_id;
        $sign     = $request->sign;
        $refId    = $request->ref_id;

        $user = User::where('api_id', $apiId)->lockForUpdate()->first();

        if (!$user) {
            return response()->json(['error' => 'api_id tidak valid'], 404);
        }

        $allowedIps = json_decode($user->whitelist_ip, true) ?: [];
        if (!empty($allowedIps) && !in_array($clientIp, $allowedIps)) {
            return response()->json(['error' => "IP {$clientIp} tidak diizinkan"], 403);
        }

        $expectedSign = md5($user->api_id . $user->api_key . $refId);
        if ($expectedSign !== $sign) {
            return response()->json(['error' => 'Signature tidak valid'], 401);
        }

        $existing = Transaction::where('ref_id', $refId)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success'      => true,
                'ref_id'       => $existing->ref_id,
                'code_product' => $existing->code_product,
                'target'       => $existing->target_id,
                'price'        => $existing->total_price,
                'status'       => $existing->trx_status,
            ]);
        }

        $product = Product::where('code', $request->code)->first();
        $totalPrice = $product->selling_price;

        if ($user->balance < $totalPrice) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi'
            ], 402);
        }

        DB::beginTransaction();

        try {
            $trxId = 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

            $trx = Transaction::create([
                'trx_id'        => $trxId,
                'ref_id'        => $refId,
                'user_id'       => $user->id,
                'code_product'  => $product->code,
                'product_name'  => $product->product_name,
                'target_id'     => $request->target,
                'price'         => $product->provider_price,
                'profit'        => $product->profit,
                'total_price'   => $totalPrice,
                'trx_status'    => 'Pending',
            ]);

            $username = config('services.digiflazz.username');
            $apiKey   = config('services.digiflazz.key');
            $signDigi = md5($username . $apiKey . $trxId);

            $response = Http::post('https://api.digiflazz.com/v1/transaction', [
                'username'        => $username,
                'buyer_sku_code'  => $product->code,
                'customer_no'     => $request->target,
                'ref_id'          => $trxId,
                'sign'            => $signDigi,
            ]);

            $res = $response->json();
            $status = $res['data']['status'] ?? 'Pending';

            if ($status === 'Sukses' || $status === 'Pending') {

                $balanceBefore = $user->balance;
                $balanceAfter  = $balanceBefore - $totalPrice;

                $user->decrement('balance', $totalPrice);

                $user->walletLogs()->create([
                    'type'           => 'debit',
                    'source'         => 'Transaksi',
                    'amount'         => $totalPrice,
                    'balance_before' => $balanceBefore,
                    'balance_after'  => $balanceAfter,
                    'description'    => 'Pembelian ' . $product->product_name,
                    'ref_id'         => $refId,
                ]);

                $trx->update([
                    'trx_status' => $status,
                    'sn'         => $res['data']['sn'] ?? null,
                    'message'    => $res['data']['message'] ?? null,
                ]);

                DB::commit();

            } elseif ($status === 'Gagal') {

                $trx->update([
                    'trx_status' => 'Gagal',
                    'message'    => $res['data']['message'] ?? 'Transaksi gagal',
                ]);

                DB::commit();

            } else {
                $trx->update([
                    'message' => $res['data']['message'] ?? 'Menunggu proses provider',
                ]);

                DB::commit();
            }

            return response()->json([
                'success' => true,
                'trx_id'  => $trx->trx_id,
                'status'  => $trx->trx_status,
                'message' => $trx->message,
                'sn'      => $trx->sn,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem'
            ], 500);
        }
    }
}