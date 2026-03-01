<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;

class PriceListController extends Controller
{
    public function priceList(Request $request)
    {
        $clientIp = $request->ip();

        $apiId = $request->input('api_id');
        $sign  = $request->input('sign');

        if (!$apiId || !$sign) {
            return response()->json([
                'error' => 'api_id dan sign wajib diisi'
            ], 400);
        }

        $user = User::where('api_id', $apiId)->first();

        if (!$user) {
            return response()->json([
                'error' => 'api_id tidak valid'
            ], 404);
        }

        $allowedIps = json_decode($user->whitelist_ip, true);

        if (!is_array($allowedIps)) {
            $allowedIps = [];
        }

        if (!empty($allowedIps) && !in_array($clientIp, $allowedIps)) {
            return response()->json([
                'error' => "IP {$clientIp} tidak diizinkan"
            ], 403);
        }

        $expectedSign = md5($user->api_id . $user->api_key);

        if ($expectedSign !== $sign) {
            return response()->json([
                'error' => 'Signature tidak valid'
            ], 401);
        }

      $products = Product::where('status', 'active')
          ->select('product_name', 'category', 'code', 'brand', 'selling_price', 'status')
          ->get()
          ->map(function ($item) {
              return [
                  'product_name' => $item->product_name,
                  'category' => $item->category,
                  'brand'  => $item->brand,
                  'code'  => $item->code,
                  'price'  => $item->selling_price,
                  'status'  => $item->status,
              ];
          });
      
      return response()->json([
          'data' => $products
      ]);
    }
}