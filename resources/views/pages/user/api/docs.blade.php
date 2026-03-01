@extends('layouts.app')

@section('title', 'API Documentation')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">API Documentation</h1>
            <p class="text-sm text-gray-500 mt-1">Complete guide to integrate with our API</p>
        </div>
        <a href="{{ route('user.api-credentials.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand text-white text-sm font-medium rounded-lg hover:bg-brand/90 focus:ring-4 focus:ring-brand/20 transition-all shadow-sm hover:shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
            Manage API Key
        </a>
    </div>

    {{-- Base URL & Authentication Info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- Base URL --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2.5 bg-blue-100 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Base URL</h3>
                    <p class="text-xs text-gray-500">All API requests must use this base</p>
                </div>
            </div>
            <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3">
                <code class="text-sm font-mono text-gray-800 flex-1">{{ url('api/v1') }}</code>
                <button onclick="copyText('{{ url('api/v1') }}')" 
                        class="p-1.5 text-gray-400 hover:text-brand hover:bg-brand/10 rounded transition-all"
                        title="Copy">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Method & Format --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2.5 bg-purple-100 rounded-lg">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Request Format</h3>
                    <p class="text-xs text-gray-500">HTTP Method and Content Type</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-2.5">
                    <span class="text-xs text-gray-500">Method</span>
                    <span class="text-xs font-mono font-semibold text-gray-800">POST</span>
                </div>
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-2.5">
                    <span class="text-xs text-gray-500">Content-Type</span>
                    <span class="text-xs font-mono font-semibold text-gray-800">application/json</span>
                </div>
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-2.5">
                    <span class="text-xs text-gray-500">Response</span>
                    <span class="text-xs font-mono font-semibold text-gray-800">JSON</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Authentication Guide --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-amber-100 rounded-lg">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Authentication & Signature</h3>
                    <p class="text-xs text-gray-500 mt-0.5">How to generate valid API signature</p>
                </div>
            </div>
        </div>
        <div class="p-6 space-y-5">
            <p class="text-sm text-gray-600">
                Setiap request wajib menyertakan <code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono text-gray-800">api_id</code> dan 
                <code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono text-gray-800">sign</code>. 
                Signature dibuat menggunakan hash MD5.
            </p>
            
            <div class="space-y-3">
                {{-- cek-saldo & price-list sign --}}
                <div class="rounded-lg overflow-hidden border border-gray-200">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700">Sign — cek-saldo & price-list</span>
                        <button onclick="copyCode('sign-1')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                    </div>
                    <div class="bg-gray-900 p-4 overflow-x-auto">
<pre id="sign-2" class="text-sm text-gray-100 font-mono">
<span class="text-blue-400">sign</span> = <span class="text-yellow-400">md5</span>(<span class="text-orange-300">api_id</span> + <span class="text-orange-300">api_key</span>)
</pre>
                    </div>
                </div>

                {{-- transaction sign --}}
                <div class="rounded-lg overflow-hidden border border-gray-200">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700">Sign — transaction</span>
                        <button onclick="copyCode('sign-2')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                    </div>
                    <div class="bg-gray-900 p-4 overflow-x-auto">
<pre id="sign-2" class="text-sm text-gray-100 font-mono">
<span class="text-blue-400">sign</span> = <span class="text-yellow-400">md5</span>(<span class="text-orange-300">api_id</span> + <span class="text-orange-300">api_key</span> + <span class="text-orange-300">ref_id</span>)
</pre>
                    </div>
                </div>

                {{-- PHP Example --}}
                <div class="rounded-lg overflow-hidden border border-gray-200">
                    <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-700">PHP Example</span>
                        <button onclick="copyCode('sign-php')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                    </div>
                    <div class="bg-gray-900 p-4 overflow-x-auto">
                        <pre id="sign-php" class="text-sm font-mono text-white"><span class="text-green-400">// cek-saldo & price-list</span>
<span class="text-blue-400">$sign</span> = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$api_id</span> . <span class="text-blue-400">$api_key</span>);

<span class="text-green-400">// transaction</span>
<span class="text-blue-400">$sign</span> = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$api_id</span> . <span class="text-blue-400">$api_key</span> . <span class="text-blue-400">$ref_id</span>);</pre>
                    </div>
                </div>
            </div>

            {{-- Error Codes --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                @foreach([
                    ['400', 'Bad Request', 'red'],
                    ['401', 'Invalid Sign', 'orange'],
                    ['403', 'IP Blocked', 'amber'],
                    ['404', 'Not Found', 'gray'],
                ] as $code)
                <div class="bg-gray-50 rounded-lg p-3 text-center">
                    <span class="text-lg font-bold text-gray-900">{{ $code[0] }}</span>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $code[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Sidebar Nav + API Endpoints --}}
    <div class="flex gap-6">
        
        {{-- Sticky Nav --}}
        <div class="hidden lg:block w-48 flex-shrink-0">
            <div class="sticky top-6 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Endpoints</p>
                <nav class="space-y-1">
                    <a href="#cek-saldo" class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg text-gray-700 hover:bg-brand/10 hover:text-brand transition-all">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        cek-saldo
                    </a>
                    <a href="#price-list" class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg text-gray-700 hover:bg-brand/10 hover:text-brand transition-all">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        price-list
                    </a>
                    <a href="#transaction" class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg text-gray-700 hover:bg-brand/10 hover:text-brand transition-all">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        transaction
                    </a>
                    <a href="#transaction-status" class="flex items-center gap-2 px-3 py-2 text-sm rounded-lg text-gray-700 hover:bg-brand/10 hover:text-brand transition-all">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        trx-status
                    </a>
                </nav>
            </div>
        </div>

        {{-- Endpoints --}}
        <div class="flex-1 space-y-6 w-full max-w-full overflow-hidden">

          {{-- 1. CEK SALDO --}}
          <div id="cek-saldo" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-6">
              {{-- Header --}}
              <div class="p-4 md:p-6 border-b border-gray-200">
                  <div class="flex flex-wrap items-center gap-3">
                      <span class="px-3 py-1 text-xs font-bold bg-emerald-100 text-emerald-700 rounded-lg">POST</span>
                      <code class="text-sm font-mono font-semibold text-gray-900 break-all">/api/v1/cek-saldo</code>
                      <span class="ml-auto text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full ring-1 ring-emerald-600/20">
                          Cek Saldo
                      </span>
                  </div>
                  <p class="text-sm text-gray-600 mt-3">Mengecek saldo balance yang tersedia pada akun Anda.</p>
              </div>
      
              <div class="p-4 md:p-6 space-y-5">
                  {{-- Request Body --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Request Body</h4>
                      <div class="overflow-x-auto rounded-lg border border-gray-200">
                          <table class="w-full min-w-[500px] divide-y divide-gray-200 text-sm">
                              <thead class="bg-gray-50">
                                  <tr>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Parameter</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Type</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Required</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Description</th>
                                  </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">api_id</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">string</td>
                                      <td class="px-4 py-3"><span class="text-xs font-medium text-red-600">Required</span></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs italic md:not-italic">API ID dari halaman API Settings</td>
                                  </tr>
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">sign</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">string</td>
                                      <td class="px-4 py-3"><span class="text-xs font-medium text-red-600">Required</span></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs italic md:not-italic">MD5(api_id + api_key)</td>
                                  </tr>
                              </tbody>
                          </table>
                      </div>
                  </div>
      
                  {{-- Code Example --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Code Example</h4>
                      <div class="rounded-lg overflow-hidden border border-gray-200">
                          <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                              <span class="text-xs font-semibold text-gray-700">PHP / Laravel</span>
                              <button onclick="copyCode('code-cek-saldo')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                          </div>
                          <div class="bg-gray-900 p-4 overflow-x-auto">
                              <pre id="code-cek-saldo" class="text-sm font-mono whitespace-pre-wrap break-all text-gray-100"><span class="text-blue-400">$apiId</span>  = <span class="text-orange-300">'your_api_id'</span>;
<span class="text-blue-400">$apiKey</span> = <span class="text-orange-300">'your_api_key'</span>;
<span class="text-blue-400">$sign</span>   = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$apiId</span> . <span class="text-blue-400">$apiKey</span>);
      
<span class="text-blue-400">$response</span> = Http::<span class="text-yellow-400">post</span>(<span class="text-orange-300">'{{ url('api/v1/cek-saldo') }}'</span>, [
    <span class="text-orange-300">'api_id'</span> => <span class="text-blue-400">$apiId</span>,
    <span class="text-orange-300">'sign'</span>   => <span class="text-blue-400">$sign</span>,
]);</pre>
                          </div>
                      </div>
                  </div>
      
                  {{-- Responses --}}
                  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                      {{-- Success Response --}}
                      <div class="space-y-2">
                          <div class="flex items-center gap-2">
                              <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase">Response Success (200)</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-emerald-200">
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre class="text-sm font-mono text-gray-100 whitespace-pre-wrap">{<span class="text-blue-400">"data"</span> : { <span class="text-blue-400">"balance"</span> :  <span class="text-orange-300">150000</span> }}</pre>
                              </div>
                          </div>
                      </div>
                      {{-- Error Response --}}
                      <div class="space-y-2">
                          <div class="flex items-center gap-2">
                              <span class="w-2 h-2 rounded-full bg-red-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase">Response Error</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-red-200">
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre id="resp-pricelist-err" class="text-sm font-mono text-gray-100 whitespace-pre-wrap">{<span class="text-red-300">"error"</span>: <span class="text-orange-300">"Signature tidak valid"</span>}</pre>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          {{-- 2. PRICE LIST --}}
          <div id="price-list" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-6">
              <div class="p-4 md:p-6 border-b border-gray-200">
                  <div class="flex flex-wrap items-center gap-3">
                      <span class="px-3 py-1 text-xs font-bold bg-blue-100 text-blue-700 rounded-lg">POST</span>
                      <code class="text-sm font-mono font-semibold text-gray-900 break-all">/api/v1/price-list</code>
                      <span class="ml-auto text-xs font-medium text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full ring-1 ring-blue-600/20">
                          Price List
                      </span>
                  </div>
                  <p class="text-sm text-gray-600 mt-3">Mengambil daftar produk yang tersedia beserta harga dan statusnya.</p>
              </div>
          
              <div class="p-4 md:p-6 space-y-5">
                  {{-- Request Body --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Request Body</h4>
                      <div class="overflow-x-auto rounded-lg border border-gray-200">
                          {{-- Tambahkan min-w agar tabel tidak gepeng di mobile --}}
                          <table class="w-full min-w-[500px] divide-y divide-gray-200 text-sm">
                              <thead class="bg-gray-50">
                                  <tr>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Parameter</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Type</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Required</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Description</th>
                                  </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">api_id</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">string</td>
                                      <td class="px-4 py-3"><span class="text-xs font-medium text-red-600">Required</span></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">API ID dari halaman API Settings</td>
                                  </tr>
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">sign</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">string</td>
                                      <td class="px-4 py-3"><span class="text-xs font-medium text-red-600">Required</span></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">MD5(api_id + api_key)</td>
                                  </tr>
                              </tbody>
                          </table>
                      </div>
                  </div>
          
                  {{-- Code Example --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Code Example</h4>
                      <div class="rounded-lg overflow-hidden border border-gray-200">
                          <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                              <span class="text-xs font-semibold text-gray-700">PHP / Laravel</span>
                              <button onclick="copyCode('code-price-list')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                          </div>
                          <div class="bg-gray-900 p-4 overflow-x-auto">
                              {{-- Tambahkan whitespace-pre-wrap dan break-all --}}
                              <pre id="code-price-list" class="text-sm font-mono text-gray-100 whitespace-pre-wrap break-all"><span class="text-blue-400">$apiId</span>  = <span class="text-orange-300">'your_api_id'</span>;
<span class="text-blue-400">$apiKey</span> = <span class="text-orange-300">'your_api_key'</span>;
<span class="text-blue-400">$sign</span>   = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$apiId</span> . <span class="text-blue-400">$apiKey</span>);
          
<span class="text-blue-400">$response</span> = Http::<span class="text-yellow-400">post</span>(<span class="text-orange-300">'{{ url('api/v1/price-list') }}'</span>, [
    <span class="text-orange-300">'api_id'</span> => <span class="text-blue-400">$apiId</span>,
    <span class="text-orange-300">'sign'</span>   => <span class="text-blue-400">$sign</span>,
  ]);</pre>
                          </div>
                      </div>
                  </div>
          
                  {{-- Responses --}}
                  {{-- Ubah md:grid-cols-2 menjadi lg:grid-cols-2 agar lebih lega di tablet --}}
                  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                      <div>
                          <div class="flex items-center gap-2 mb-2">
                              <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">Response Success (200)</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-emerald-200">
                              <div class="bg-emerald-50 px-4 py-2.5 border-b border-emerald-200 flex items-center justify-between">
                                  <span class="text-xs font-semibold text-emerald-700">200 OK</span>
                                  <button onclick="copyCode('resp-pricelist-ok')" class="text-xs text-emerald-600 hover:text-emerald-700 transition-colors">Copy</button>
                              </div>
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  {{-- Tambahkan whitespace-pre-wrap --}}
                                  <pre id="resp-pricelist-ok" class="text-sm font-mono text-gray-100 whitespace-pre-wrap">{
  <span class="text-blue-300">"data"</span>: 
  [{
    <span class="text-blue-300">"product_name"</span>: <span class="text-orange-300">"Pulsa 10.000"</span>,
    <span class="text-blue-300">"code"</span>: <span class="text-orange-300">"TSEL10"</span>,
    <span class="text-blue-300">"price"</span>: <span class="text-green-400">11500</span>,
    <span class="text-blue-300">"status"</span>: <span class="text-orange-300">"active"</span>
  }]
}</pre>
                              </div>
                          </div>
                      </div>
          
                      <div>
                          <div class="flex items-center gap-2 mb-2">
                              <span class="w-2 h-2 rounded-full bg-red-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">Response Error</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-red-200">
                              <div class="bg-red-50 px-4 py-2.5 border-b border-red-200 flex items-center justify-between">
                                  <span class="text-xs font-semibold text-red-700">401 Unauthorized</span>
                                  <button onclick="copyCode('resp-pricelist-err')" class="text-xs text-red-600 hover:text-red-700 transition-colors">Copy</button>
                              </div>
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre id="resp-pricelist-err" class="text-sm font-mono text-gray-100 whitespace-pre-wrap">{
  <span class="text-red-300">"error"</span>: <span class="text-orange-300">"Signature tidak valid"</span>
}</pre>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>


          {{-- 3. TRANSACTION --}}
          <div id="transaction" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-6">
              <div class="p-4 md:p-6 border-b border-gray-200">
                  <div class="flex flex-wrap items-center gap-3">
                      <span class="px-3 py-1 text-xs font-bold bg-purple-100 text-purple-700 rounded-lg">POST</span>
                      <code class="text-sm font-mono font-semibold text-gray-900 break-all">/api/v1/transaction</code>
                      <span class="ml-auto text-xs font-medium text-purple-700 bg-purple-50 px-2.5 py-1 rounded-full ring-1 ring-purple-600/20">
                          Transaction
                      </span>
                  </div>
                  <p class="text-sm text-gray-600 mt-3">Membuat transaksi pembelian produk. Pastikan saldo mencukupi sebelum melakukan transaksi.</p>
              </div>
          
              <div class="p-4 md:p-6 space-y-5">
                  {{-- Request Body --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Request Body</h4>
                      <div class="overflow-x-auto rounded-lg border border-gray-200">
                          {{-- min-w-[600px] karena kolomnya lebih banyak --}}
                          <table class="w-full min-w-[600px] divide-y divide-gray-200 text-sm">
                              <thead class="bg-gray-50">
                                  <tr>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Parameter</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Type</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Required</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Description</th>
                                  </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                  @foreach([
                                      ['api_id', 'string', true, 'API ID dari halaman API Settings'],
                                      ['sign', 'string', true, 'MD5(api_id + api_key + ref_id)'],
                                      ['ref_id', 'string', true, 'ID unik transaksi dari sistem Anda'],
                                      ['code', 'string', true, 'Kode produk dari price-list'],
                                      ['target', 'string', true, 'Nomor tujuan (nomor HP, ID game, dll)'],
                                  ] as $param)
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $param[0] }}</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">{{ $param[1] }}</td>
                                      <td class="px-4 py-3">
                                          <span class="text-xs font-medium {{ $param[2] ? 'text-red-600' : 'text-gray-400' }}">
                                              {{ $param[2] ? 'Required' : 'Optional' }}
                                          </span>
                                      </td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">{{ $param[3] }}</td>
                                  </tr>
                                  @endforeach
                              </tbody>
                          </table>
                      </div>
                  </div>
          
                  {{-- Code Example --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Code Example</h4>
                      <div class="rounded-lg overflow-hidden border border-gray-200">
                          <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                              <span class="text-xs font-semibold text-gray-700">PHP / Laravel</span>
                              <button onclick="copyCode('code-transaction')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                          </div>
                          <div class="bg-gray-900 p-4 overflow-x-auto">
                              {{-- whitespace-pre-wrap agar variabel panjang tidak memotong layar --}}
                              <pre id="code-transaction" class="text-sm font-mono text-gray-100 whitespace-pre-wrap break-all"><span class="text-blue-400">$apiId</span>  = <span class="text-orange-300">'your_api_id'</span>;
<span class="text-blue-400">$apiKey</span> = <span class="text-orange-300">'your_api_key'</span>;
<span class="text-blue-400">$refId</span>  = <span class="text-orange-300">'TRX-'</span> . <span class="text-yellow-400">time</span>();
<span class="text-blue-400">$sign</span>   = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$apiId</span> . <span class="text-blue-400">$apiKey</span> . <span class="text-blue-400">$refId</span>);
          
<span class="text-blue-400">$response</span> = Http::<span class="text-yellow-400">post</span>(<span class="text-orange-300">'{{ url('api/v1/transaction') }}'</span>, 
    [
      <span class="text-orange-300">'api_id'</span> => <span class="text-blue-400">$apiId</span>,
      <span class="text-orange-300">'sign'</span>   => <span class="text-blue-400">$sign</span>,
      <span class="text-orange-300">'ref_id'</span> => <span class="text-blue-400">$refId</span>,
      <span class="text-orange-300">'code'</span>   => <span class="text-orange-300">'TSEL10'</span>,
      <span class="text-orange-300">'target'</span> => <span class="text-orange-300">'08123456789'</span>,
    ]);</pre>
                          </div>
                      </div>
                  </div>
          
                  {{-- Responses --}}
                  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                      <div>
                          <div class="flex items-center gap-2 mb-2">
                              <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">Response Success (200)</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-emerald-200">
                              <div class="bg-emerald-50 px-4 py-2.5 border-b border-emerald-200 flex items-center justify-between">
                                  <span class="text-xs font-semibold text-emerald-700">200 OK</span>
                                  <button onclick="copyCode('resp-trx-ok')" class="text-xs text-emerald-600 hover:text-emerald-700 transition-colors">Copy</button>
                              </div>
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre id="resp-trx-ok" class="text-sm font-mono text-gray-100 whitespace-pre-wrap">{
  <span class="text-blue-300">"success"</span>: <span class="text-green-400">true</span>,
  <span class="text-blue-300">"trx_id"</span>: <span class="text-orange-300">"TRX-20240101-ABC"</span>,
  <span class="text-blue-300">"status"</span>: <span class="text-orange-300">"Sukses"</span>,
  <span class="text-blue-300">"sn"</span>: <span class="text-orange-300">"1234567890"</span>
}</pre>
                              </div>
                          </div>
                      </div>
                      <div>
                          <div class="flex items-center gap-2 mb-2">
                              <span class="w-2 h-2 rounded-full bg-red-500"></span>
                              <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider">Response Error</h4>
                          </div>
                          <div class="rounded-lg overflow-hidden border border-red-200">
                              <div class="bg-red-50 px-4 py-2.5 border-b border-red-200 flex items-center justify-between">
                                  <span class="text-xs font-semibold text-red-700">4xx Error</span>
                                  <button onclick="copyCode('resp-trx-err')" class="text-xs text-red-600 hover:text-red-700 transition-colors">Copy</button>
                              </div>
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre id="resp-trx-err" class="text-sm font-mono text-gray-100 whitespace-pre-wrap"><span class="text-gray-500">// 402 — Saldo kurang</span>
{
  <span class="text-red-300">"success"</span>: <span class="text-red-400">false</span>,
  <span class="text-red-300">"message"</span>: <span class="text-orange-300">"Saldo tidak mencukupi"</span>
}</pre>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          {{-- 4. TRANSACTION STATUS --}}
          <div id="transaction-status" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden scroll-mt-6">
              <div class="p-4 md:p-6 border-b border-gray-200">
                  <div class="flex flex-wrap items-center gap-3">
                      <span class="px-3 py-1 text-xs font-bold bg-amber-100 text-amber-700 rounded-lg">POST</span>
                      <code class="text-sm font-mono font-semibold text-gray-900 break-all">/api/v1/transaction</code>
                      <span class="ml-auto text-xs font-medium text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full ring-1 ring-amber-600/20">
                          Cek Status
                      </span>
                  </div>
                  <p class="text-sm text-gray-600 mt-3">
                      Cek status transaksi dengan mengirim ulang request menggunakan <code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs font-mono">ref_id</code> yang sama.
                  </p>
              </div>
          
              <div class="p-4 md:p-6 space-y-5">
                  {{-- Info Banner - Dibuat flex-col di mobile agar icon tidak terhimpit --}}
                  <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 flex flex-col sm:flex-row items-start gap-3">
                      <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                      </svg>
                      <div>
                          <p class="text-sm font-semibold text-amber-900">Cara Kerja Cek Status</p>
                          <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                              Gunakan endpoint yang sama dengan <strong>ref_id identik</strong>. Sistem akan mengembalikan status terkini tanpa membuat transaksi baru.
                          </p>
                      </div>
                  </div>
          
                  {{-- Request Body --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Request Body</h4>
                      <div class="overflow-x-auto rounded-lg border border-gray-200">
                          <table class="w-full min-w-[600px] divide-y divide-gray-200 text-sm">
                              <thead class="bg-gray-50">
                                  <tr>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Parameter</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Type</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Required</th>
                                      <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600">Description</th>
                                  </tr>
                              </thead>
                              <tbody class="bg-white divide-y divide-gray-200">
                                  @foreach([
                                      ['api_id', 'string', true, 'API ID dari halaman API Settings'],
                                      ['sign', 'string', true, 'MD5(api_id + api_key + ref_id)'],
                                      ['ref_id', 'string', true, 'ref_id dari transaksi yang ingin dicek'],
                                      ['code', 'string', true, 'Kode produk (sama seperti transaksi awal)'],
                                      ['target', 'string', true, 'Target (sama seperti transaksi awal)'],
                                  ] as $param)
                                  <tr>
                                      <td class="px-4 py-3"><code class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $param[0] }}</code></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs">{{ $param[1] }}</td>
                                      <td class="px-4 py-3"><span class="text-xs font-medium text-red-600">Required</span></td>
                                      <td class="px-4 py-3 text-gray-600 text-xs italic md:not-italic">{{ $param[3] }}</td>
                                  </tr>
                                  @endforeach
                              </tbody>
                          </table>
                      </div>
                  </div>
          
                  {{-- Code Example --}}
                  <div>
                      <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-3">Code Example</h4>
                      <div class="rounded-lg overflow-hidden border border-gray-200">
                          <div class="bg-gray-50 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                              <span class="text-xs font-semibold text-gray-700">PHP / Laravel</span>
                              <button onclick="copyCode('code-trx-status')" class="text-xs text-gray-400 hover:text-brand transition-colors">Copy</button>
                          </div>
                          <div class="bg-gray-900 p-4 overflow-x-auto">
                              <pre id="code-trx-status" class="text-sm font-mono text-gray-100 whitespace-pre-wrap break-all"><span class="text-blue-400">$refId</span>  = <span class="text-orange-300">'TRX-EXISTING-ID'</span>;
<span class="text-blue-400">$sign</span>   = <span class="text-yellow-400">md5</span>(<span class="text-blue-400">$apiId</span> . <span class="text-blue-400">$apiKey</span> . <span class="text-blue-400">$refId</span>);</pre>
                          </div>
                      </div>
                  </div>
          
                  {{-- Responses & Status Values - Menggunakan lg: untuk grid --}}
                  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                      <div>
                          <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Response Success</h4>
                          <div class="rounded-lg overflow-hidden border border-emerald-200">
                              <div class="bg-gray-900 p-4 overflow-x-auto">
                                  <pre id="resp-status-ok" class="text-sm font-mono text-gray-100 whitespace-pre-wrap">
{
  <span class="text-blue-300">"status"</span>: <span class="text-orange-300">"Sukses"</span>
}</pre>
                              </div>
                          </div>
                      </div>
                      
                      <div>
                          <h4 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Status Values</h4>
                          <div class="rounded-lg overflow-hidden border border-gray-200 divide-y divide-gray-100">
                              @foreach([
                                  ['Sukses', 'emerald', 'Berhasil'],
                                  ['Pending', 'yellow', 'Proses'],
                                  ['Gagal', 'red', 'Gagal'],
                              ] as $status)
                              <div class="flex items-center justify-between px-4 py-3 bg-white">
                                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase 
                                      bg-{{ $status[1] }}-50 text-{{ $status[1] }}-700 ring-1 ring-{{ $status[1] }}-600/20">
                                      {{ $status[0] }}
                                  </span>
                                  <span class="text-xs text-gray-500">{{ $status[2] }}</span>
                              </div>
                              @endforeach
                          </div>
                      </div>
                  </div>
              </div>
          </div>


        </div>
    </div>

</div>

<script>
// Copy text to clipboard
function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Copied to clipboard!');
    });
}

// Copy code block by element ID
function copyCode(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    navigator.clipboard.writeText(el.innerText).then(() => {
        showToast('Code copied!');
    });
}

// Toast notification
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-6 right-6 z-50 inline-flex items-center gap-2 bg-gray-900 text-white text-sm font-medium px-4 py-3 rounded-xl shadow-lg transition-all duration-300';
    toast.innerHTML = `
        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
        </svg>
        ${message}
    `;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; }, 2000);
    setTimeout(() => { toast.remove(); }, 2500);
}
</script>
@endsection
