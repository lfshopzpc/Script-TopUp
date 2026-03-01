<?php

namespace App\Http\Controllers\Provider\Digiflazz;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Services\ProfitService;

class FetchProductController extends Controller
{
    public function fetchProduct(ProfitService $pricing)
    {
        $endPoint = 'https://api.digiflazz.com/v1/price-list';
        $username = config('services.digiflazz.username');
        $apiKey   = config('services.digiflazz.api_key');
        $signature = sha1($username . $apiKey . 'pricelist');

        $response = Http::post($endPoint, [
            'cmd'      => 'prepaid',
            'username' => $username,
            'sign'     => $signature,
        ]);

        if (!$response->successful()) {
            $errorMessage = $response->json('message') ?? 'Gagal menghubungi Digiflazz.';
            return back()->with('error', $errorMessage);
        }

        $products = $response->json()['data'];

        if (!is_array($products) || !array_is_list($products)) {
            $message =
                data_get($response->json(), 'data.message')
                ?? data_get($response->json(), 'message')
                ?? 'Gagal mengambil data Digiflazz.';
        
            return back()->with('error', $message);
        }

        $saved = 0;

        foreach ($products as $item) {

        if (!is_array($item) || !isset($item['buyer_sku_code'])) {
                continue;
            }
            
            $providerPrice = $item['price'];
            $sellingPrice = $pricing->applyProfit($providerPrice);
            $profit = $sellingPrice - $providerPrice;

            $productName = $this->cleanProductName($item['product_name']);

            Product::updateOrCreate(
                ['code' => $item['buyer_sku_code']],
                [
                    'brand'          => $item['brand'] ?? '-',
                    'product_name'   => $productName,
                    'category'       => $item['category'] ?? '-',
                    'type'           => $item['type'] ?? '-',
                    'provider_price' => $providerPrice,
                    'profit'         => $profit,
                    'selling_price'  => $sellingPrice,
                    'description'    => $item['desc'] ?? null,
                    'provider_name'  => 'Digiflazz',
                    'status' => ($item['seller_product_status'] ?? false) ? 'active' : 'inactive',
                ]
            );

            $saved++;
        }
        
      return back()->with('success', "{$saved} Produk berhasil disinkronkan dari Digiflazz.");
    }

    private function cleanProductName($productName)
    {
        if (preg_match('/(\d.*)/', $productName, $matches)) {
            return trim($matches[1]);
        }
    
        return trim($productName);
    }

}