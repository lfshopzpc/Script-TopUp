@extends('layouts.app')

@section('title', 'Topup Detail')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Topup Detail</h1>
            <p class="text-sm text-gray-500 mt-1">Transaction ID: {{ $topup->topup_id }}</p>
        </div>
        
        <a href="{{ route('user.topup.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to History
        </a>
    </div>

    {{-- Status Banner --}}
    @if($topup->status === 'Pending')
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-1">Payment Pending</h3>
                    <p class="text-sm text-yellow-800">
                        Please complete your payment before 
                        <span class="font-semibold">{{ $topup->expired_at ? $topup->expired_at->format('d M Y, H:i') : '-' }}</span>
                    </p>
                    @if($topup->expired_at)
                        <p class="text-xs text-yellow-700 mt-2">
                            Time remaining: <span id="countdown" class="font-mono font-semibold"></span>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @elseif($topup->status === 'Paid')
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-emerald-900 mb-1">Payment Successful</h3>
                    <p class="text-sm text-emerald-800">
                        Your balance has been topped up successfully
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-red-900 mb-1">Payment Failed</h3>
                    <p class="text-sm text-red-800">
                        This transaction has failed or expired
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Left Column: Payment Details --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- Payment Code Section (For Auto Payment) --}}
            @php
                $paymentCode = $topup->payment_code ?? 
                               $topup->qr_url ?? 
                               $topup->pay_code ?? 
                               $topup->pay_url ?? 
                               $topup->qrcode_url ?? 
                               $topup->virtual_account ?? 
                               $topup->checkout_url ?? 
                               $topup->vaNumber ?? 
                               $topup->qrString ?? 
                               $topup->paymentUrl ?? null;
            @endphp

{{-- ============================================================
     GANTI SELURUH BLOK "Payment Information" DENGAN KODE INI
     Root cause: $topup->group tidak ada — field 'group' ada di
     tabel payment_methods, bukan topups. Harus pakai relasi.
     ============================================================ --}}

@if($paymentCode && $topup->status === 'Pending')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-base font-semibold text-gray-900 mb-4">Payment Information</h3>

        {{-- Ambil group dari relasi paymentMethod, bukan dari topup langsung --}}
        @php
            $pmGroup = strtolower(trim($topup->paymentMethod->group ?? ''));
        @endphp

        {{-- Virtual Account --}}
        @if($pmGroup === 'bank')
            <div class="text-center py-6">
                <p class="text-sm text-gray-600 mb-2">Virtual Account Number</p>
                <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-4 mb-4">
                    <p class="text-2xl font-mono font-bold text-gray-900 tracking-wider">
                        {{ $topup->payment_code }}
                    </p>
                </div>
                <button onclick="copyToClipboard('{{ $topup->payment_code }}')"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-brand bg-brand/10 rounded-lg hover:bg-brand/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Copy Number
                </button>
            </div>
        @endif

        {{-- QR Code --}}
        @if($pmGroup === 'qris')
            <div class="text-center py-6">
                <p class="text-sm text-gray-600 mb-4">Scan QR Code</p>
                <div class="inline-block bg-white p-4 rounded-lg border-2 border-gray-200">
                    @if(filter_var($topup->payment_code ?? '', FILTER_VALIDATE_URL))
                        {{-- payment_code berupa URL gambar --}}
                        <img id="qr-image"
                             src="{{ $topup->payment_code }}"
                             alt="QR Code"
                             class="w-64 h-64 mx-auto">
                    @else
                        {{-- payment_code berupa string, generate QR --}}
                        <div id="qrcode" class="w-64 h-64 mx-auto"></div>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
                        <script>
                            var qr = new QRCode(document.getElementById("qrcode"), {
                                text: "{{ $topup->payment_code }}",
                                width: 256,
                                height: 256,
                                correctLevel: QRCode.CorrectLevel.H
                            });
                        </script>
                    @endif
                </div>
        
                <p class="text-xs text-gray-500 mt-3">Scan QR code dengan aplikasi mobile banking Anda</p>
        
                {{-- Tombol Download --}}
                @if(filter_var($topup->payment_code ?? '', FILTER_VALIDATE_URL))
                    {{-- Download dari URL: fetch dulu lalu download agar tidak buka tab baru --}}
                    <button onclick="downloadQrFromUrl('{{ $topup->payment_code }}', 'qris-{{ $topup->topup_id }}.png')"
                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-emerald-700 bg-emerald-50 rounded-lg hover:bg-emerald-100 ring-1 ring-emerald-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download QR
                    </button>
                @else
                    {{-- Download dari canvas yang digenerate QRCode.js --}}
                    <button onclick="downloadQrFromCanvas('qris-{{ $topup->topup_id }}.png')"
                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-emerald-700 bg-emerald-50 rounded-lg hover:bg-emerald-100 ring-1 ring-emerald-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download QR
                    </button>
                @endif
            </div>
        @endif

        {{-- E-Wallet / Payment URL --}}
        @if($pmGroup === 'ewallet')
            <div class="text-center py-6">
                <p class="text-sm text-gray-600 mb-4">Complete Payment</p>
                <a href="{{ $topup->payment_code }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-6 py-3 text-sm font-medium bg-brand text-white rounded-lg hover:bg-brand/90 focus:ring-4 focus:ring-brand/20 transition-all shadow-sm hover:shadow">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Go to Payment Page
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
                <p class="text-xs text-gray-500 mt-3">You will be redirected to secure payment gateway</p>
            </div>
        @endif

        {{-- Fallback: group tidak dikenali tapi payment_code ada --}}
        @if(!in_array($pmGroup, ['bank', 'qris', 'ewallet']) && $topup->payment_code)
            <div class="text-center py-6">
                <p class="text-sm text-gray-600 mb-2">Payment Code</p>
                <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-4 mb-4">
                    <p class="text-lg font-mono font-bold text-gray-900 tracking-wider break-all">
                        {{ $topup->payment_code }}
                    </p>
                </div>
                <p class="text-xs text-gray-400">
                    Group: <code class="bg-gray-100 px-1 rounded">{{ $topup->paymentMethod->group ?? '-' }}</code>
                </p>
            </div>
        @endif

        {{-- Payment Instructions --}}
        <div class="mt-6 p-4 bg-blue-50 border border-blue-100 rounded-lg">
            <h4 class="text-sm font-semibold text-blue-900 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                Payment Instructions
            </h4>
            <ul class="text-xs text-blue-800 space-y-1 ml-6 list-disc">
                <li>Complete payment before expiration time</li>
                <li>Payment will be processed automatically</li>
                <li>Balance will be added after successful payment</li>
                <li>Contact support if you encounter any issues</li>
            </ul>
        </div>
    </div>
@endif


            {{-- Manual Transfer Proof --}}
            @if($topup->proof_image)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">Transfer Proof</h3>
                    <div class="border rounded-lg overflow-hidden">
                        <img src="{{ Storage::url($topup->proof_image) }}" 
                             alt="Transfer Proof" 
                             class="w-full h-auto">
                    </div>
                </div>
            @endif

            {{-- Transaction Details --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Transaction Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-sm text-gray-600">Topup ID</span>
                        <span class="text-sm font-medium text-gray-900">{{ $topup->topup_id }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-sm text-gray-600">Payment Method</span>
                        <span class="text-sm font-medium text-gray-900">{{ $topup->paymentMethod->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-sm text-gray-600">Date</span>
                        <span class="text-sm font-medium text-gray-900">{{ $topup->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    @if($topup->expired_at)
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-sm text-gray-600">Expires At</span>
                            <span class="text-sm font-medium text-gray-900">{{ $topup->expired_at->format('d M Y, H:i') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between py-2">
                        <span class="text-sm text-gray-600">Status</span>
                        <span>
                            @if($topup->status === 'Paid')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-emerald-500"></span>
                                    Paid
                                </span>
                            @elseif($topup->status === 'Pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-yellow-500 animate-pulse"></span>
                                    Pending
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 ring-1 ring-red-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-red-500"></span>
                                    Failed
                                </span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column: Payment Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Payment Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Amount</span>
                        <span class="font-medium text-gray-900">Rp {{ number_format($topup->amount, 0, ',', '.') }}</span>
                    </div>
                    
                    @if($topup->fee_flat > 0 || $topup->fee_percent > 0)
                        @php
                            $feeFromPercent = $topup->amount * ($topup->fee_percent / 100);
                            $totalFee = $topup->fee_flat + $feeFromPercent;
                        @endphp
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Admin Fee</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($totalFee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    <div class="border-t border-gray-200 pt-3 flex justify-between">
                        <span class="text-sm font-semibold text-gray-900">Total Payment</span>
                        <span class="text-lg font-bold text-brand">Rp {{ number_format($topup->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($topup->status === 'Pending')
                    <div class="mt-6">
                        <button onclick="window.location.reload()"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-brand bg-brand/10 rounded-lg hover:bg-brand/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Check Payment Status
                        </button>
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>

<script>
function downloadQrFromUrl(url, filename) {
    const btn = event.currentTarget;
    const originalHTML = btn.innerHTML;

    btn.innerHTML = `
        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
        </svg>
        Downloading...
    `;
    btn.disabled = true;

    fetch(url)
        .then(res => res.blob())
        .then(blob => {
            const link    = document.createElement('a');
            link.href     = URL.createObjectURL(blob);
            link.download = filename;
            link.click();
            URL.revokeObjectURL(link.href);

            btn.innerHTML = `
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Downloaded!
            `;
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.disabled  = false;
            }, 2000);
        })
        .catch(() => {
            window.open(url, '_blank');
            btn.innerHTML = originalHTML;
            btn.disabled  = false;
        });
}

function downloadQrFromCanvas(filename) {
    const canvas = document.querySelector('#qrcode canvas');

    if (!canvas) {
        alert('QR Code belum selesai di-generate, coba beberapa saat lagi.');
        return;
    }

    const link    = document.createElement('a');
    link.download = filename;
    link.href     = canvas.toDataURL('image/png');
    link.click();
}
</script>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}

@if($topup->expired_at && $topup->status === 'Pending')
// Countdown timer
const countdownElement = document.getElementById('countdown');
const expiredAt = new Date('{{ $topup->expired_at->toIso8601String() }}').getTime();

function updateCountdown() {
    const now = new Date().getTime();
    const distance = expiredAt - now;

    if (distance < 0) {
        countdownElement.textContent = 'EXPIRED';
        return;
    }

    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdownElement.textContent = `${hours}h ${minutes}m ${seconds}s`;
}

updateCountdown();
setInterval(updateCountdown, 1000);
@endif
</script>
@endsection
