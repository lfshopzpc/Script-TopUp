@extends('layouts.app')

@section('title', 'Topup Balance')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header Section --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Topup Balance</h1>
            <p class="text-sm text-gray-500 mt-1">Add funds to your account balance</p>
        </div>
        
        <a href="{{ route('user.topup.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to History
        </a>
    </div>

    {{-- Balance Card --}}
    <div class="bg-gradient-to-br from-brand to-brand/80 rounded-xl shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90 mb-1">Current Balance</p>
                <h2 class="text-3xl font-bold">
                    Rp {{ number_format(auth()->user()->balance ?? 0, 0, ',', '.') }}
                </h2>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-full p-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
        </div>
    </div>

    <form method="POST" class="space-y-6" action="{{ route('user.topup.store') }}" enctype="multipart/form-data" id="topupForm">
        @csrf

        {{-- Topup Type Selection --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-base font-semibold text-gray-900 mb-4">Select Topup Type</h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Auto Topup --}}
                <label class="relative cursor-pointer">
                    <input type="radio" name="topup_type" value="auto" class="peer sr-only" checked>
                    <div class="border-2 border-gray-200 rounded-xl p-5 transition-all peer-checked:border-brand peer-checked:bg-brand/5 peer-checked:shadow-sm hover:border-gray-300">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-brand peer-checked:bg-brand flex items-center justify-center transition-all">
                                    <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <h4 class="font-semibold text-gray-900">Automatic Payment</h4>
                                </div>
                                <p class="text-xs text-gray-500">Instant processing via payment gateway</p>
                            </div>
                        </div>
                    </div>
                </label>

                {{-- Manual Topup --}}
                <label class="relative cursor-pointer">
                    <input type="radio" name="topup_type" value="manual" class="peer sr-only">
                    <div class="border-2 border-gray-200 rounded-xl p-5 transition-all peer-checked:border-brand peer-checked:bg-brand/5 peer-checked:shadow-sm hover:border-gray-300">
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-brand peer-checked:bg-brand flex items-center justify-center transition-all">
                                    <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <h4 class="font-semibold text-gray-900">Manual Transfer</h4>
                                </div>
                                <p class="text-xs text-gray-500">Transfer to our bank account with proof</p>
                            </div>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        {{-- Form Fields --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 space-y-6">
                
                {{-- Payment Method --}}
                <div>
                    <label for="payment_method_id" class="block text-xs font-medium text-gray-700 mb-2">
                        Payment Method <span class="text-red-500">*</span>
                    </label>
                    <select name="payment_method_id" 
                            id="payment_method_id"
                            required
                            class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors bg-white">
                        <option value="">-- Select Payment Method --</option>
                        @foreach($paymentMethods->groupBy('group') as $group => $methods)
                            <optgroup label="{{ ucfirst($group) }}">
                                @foreach($methods as $method)
                                    <option value="{{ $method->id }}" 
                                            data-provider="{{ $method->provider }}"
                                            data-type="{{ $method->type }}"
                                            data-account-number="{{ $method->account_number ?? '' }}"
                                            data-account-name="{{ $method->account_name ?? '' }}"
                                            data-fee-flat="{{ $method->fee_flat ?? 0 }}"
                                            data-fee-percent="{{ $method->fee_percent ?? 0 }}">
                                        {{ $method->name }} - {{ ucfirst($method->type) }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Manual Payment Info (Hidden by default) --}}
                <div id="manualPaymentInfo" class="hidden p-4 bg-blue-50 border border-blue-100 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-blue-900 mb-2">Transfer to Account</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-blue-700">Account Number:</span>
                                    <span class="font-mono font-semibold text-blue-900" id="accountNumber">-</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-blue-700">Account Name:</span>
                                    <span class="font-semibold text-blue-900" id="accountName">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Amount --}}
                <div>
                    <label for="amount" class="block text-xs font-medium text-gray-700 mb-2">
                        Amount <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-sm font-medium">
                            Rp
                        </span>
                        <input type="number" 
                               id="amount"
                               name="amount" 
                               min="10000"
                               step="1000"
                               required
                               class="w-full pl-12 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors"
                               placeholder="10.000">
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500">Minimum topup amount: Rp 10.000</p>
                    @error('amount')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Proof Image (Manual Only) --}}
                <div id="proofImageField" class="hidden">
                    <label for="proof_image" class="block text-xs font-medium text-gray-700 mb-2">
                        Upload Proof of Transfer <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center hover:border-brand transition-colors">
                        <input type="file" 
                               name="proof_image" 
                               id="proof_image"
                               accept="image/*"
                               class="hidden">
                        <label for="proof_image" class="cursor-pointer">
                            <div class="mb-3">
                                <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">
                                Click to upload transfer proof
                            </p>
                            <p class="text-xs text-gray-500">
                                PNG, JPG, JPEG up to 5MB
                            </p>
                        </label>
                        <div id="imagePreview" class="hidden mt-4">
                            <img src="" alt="Preview" class="max-w-xs mx-auto rounded-lg border">
                            <p class="text-sm text-gray-600 mt-2" id="fileName"></p>
                        </div>
                    </div>
                    @error('proof_image')
                        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Payment Summary (Auto) --}}
            <div id="paymentSummary" class="hidden border-t border-gray-200 bg-gray-50 p-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Payment Summary</h4>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Amount</span>
                        <span class="font-medium text-gray-900" id="summaryAmount">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm" id="feeRow" style="display: none;">
                        <span class="text-gray-600">Admin Fee</span>
                        <span class="font-medium text-gray-900" id="summaryFee">Rp 0</span>
                    </div>
                    <div class="border-t border-gray-200 pt-3 flex justify-between">
                        <span class="text-sm font-semibold text-gray-900">Total Payment</span>
                        <span class="text-lg font-bold text-brand" id="summaryTotal">Rp 0</span>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="border-t border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-end gap-3">
                <a href="{{ route('user.topup.index') }}"
                    class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 transition-all">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium bg-brand text-white rounded-lg hover:bg-brand/90 focus:ring-4 focus:ring-brand/20 transition-all shadow-sm hover:shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Submit Topup
                </button>
            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const topupTypeRadios = document.querySelectorAll('input[name="topup_type"]');
    const paymentMethodSelect = document.getElementById('payment_method_id');
    const amountInput = document.getElementById('amount');
    const proofImageField = document.getElementById('proofImageField');
    const proofImageInput = document.getElementById('proof_image');
    const manualPaymentInfo = document.getElementById('manualPaymentInfo');
    const paymentSummary = document.getElementById('paymentSummary');
    const imagePreview = document.getElementById('imagePreview');
    
    // Toggle between auto and manual
    topupTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const isManual = this.value === 'manual';
            
            if (isManual) {
                proofImageField.classList.remove('hidden');
                proofImageInput.required = true;
                paymentSummary.classList.add('hidden');
            } else {
                proofImageField.classList.add('hidden');
                proofImageInput.required = false;
                manualPaymentInfo.classList.add('hidden');
            }
            
            updatePaymentInfo();
        });
    });
    
    // Update payment method info
    paymentMethodSelect.addEventListener('change', updatePaymentInfo);
    amountInput.addEventListener('input', calculateTotal);
    
    function updatePaymentInfo() {
        const selectedOption = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];
        const topupType = document.querySelector('input[name="topup_type"]:checked').value;
        
        if (!selectedOption.value) {
            manualPaymentInfo.classList.add('hidden');
            paymentSummary.classList.add('hidden');
            return;
        }
        
        if (topupType === 'manual') {
            const accountNumber = selectedOption.dataset.accountNumber;
            const accountName = selectedOption.dataset.accountName;
            
            if (accountNumber && accountName) {
                document.getElementById('accountNumber').textContent = accountNumber;
                document.getElementById('accountName').textContent = accountName;
                manualPaymentInfo.classList.remove('hidden');
            } else {
                manualPaymentInfo.classList.add('hidden');
            }
            paymentSummary.classList.add('hidden');
        } else {
            manualPaymentInfo.classList.add('hidden');
            calculateTotal();
        }
    }
    
    function calculateTotal() {
        const selectedOption = paymentMethodSelect.options[paymentMethodSelect.selectedIndex];
        const amount = parseFloat(amountInput.value) || 0;
        const topupType = document.querySelector('input[name="topup_type"]:checked').value;
        
        if (topupType === 'auto' && selectedOption.value && amount > 0) {
            const feeFlat = parseFloat(selectedOption.dataset.feeFlat) || 0;
            const feePercent = parseFloat(selectedOption.dataset.feePercent) || 0;
            
            const feeFromPercent = amount * (feePercent / 100);
            const totalFee = feeFlat + feeFromPercent;
            const total = amount + totalFee;
            
            document.getElementById('summaryAmount').textContent = 'Rp ' + formatNumber(amount);
            document.getElementById('summaryFee').textContent = 'Rp ' + formatNumber(totalFee);
            document.getElementById('summaryTotal').textContent = 'Rp ' + formatNumber(total);
            
            // Show/hide fee row
            if (totalFee > 0) {
                document.getElementById('feeRow').style.display = 'flex';
            } else {
                document.getElementById('feeRow').style.display = 'none';
            }
            
            paymentSummary.classList.remove('hidden');
        } else {
            paymentSummary.classList.add('hidden');
        }
    }
    
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    // Image preview
    proofImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.querySelector('img').src = e.target.result;
                document.getElementById('fileName').textContent = file.name;
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endsection
