<div id="view-modal-{{ $transaction->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-100 bg-gray-50/50">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 text-left">
                        Detail Transaksi
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5 font-mono">{{ $transaction->trx_id }}</p>
                </div>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors" data-modal-hide="view-modal-{{ $transaction->id }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <div class="p-6">
                {{-- Status Badge --}}
                <div class="mb-6 flex justify-between items-center p-3 rounded-xl {{ $transaction->trx_status == 'Sukses' ? 'bg-emerald-50 border border-emerald-100' : ($transaction->trx_status == 'Pending' ? 'bg-amber-50 border border-amber-100' : 'bg-red-50 border border-red-100') }}">
                    <span class="text-xs font-bold uppercase tracking-wider {{ $transaction->trx_status == 'Sukses' ? 'text-emerald-700' : ($transaction->trx_status == 'Pending' ? 'text-amber-700' : 'text-red-700') }}">
                        Status Transaksi
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $transaction->trx_status == 'Sukses' ? 'bg-emerald-500 text-white' : ($transaction->trx_status == 'Pending' ? 'bg-amber-500 text-white' : 'bg-red-500 text-white') }}">
                        {{ $transaction->trx_status }}
                    </span>
                </div>

                {{-- Information Grid --}}
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Referensi ID</p>
                            <p class="text-sm font-medium text-gray-900 mt-1 font-mono">{{ $transaction->ref_id ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Target / No. HP</p>
                            <p class="text-sm font-bold text-gray-900 mt-1">{{ $transaction->target_id }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Pembeli</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">{{ $transaction->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Kode Produk</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">{{ $transaction->code_product }}</p>
                        </div>
                    </div>

                    {{-- Pricing Details Card --}}
                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Harga Modal</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($transaction->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Profit</span>
                            <span class="font-medium text-emerald-600">+ Rp {{ number_format($transaction->profit, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200">
                            <span class="font-bold text-gray-900">Total Harga</span>
                            <span class="font-bold text-brand">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Server Message --}}
                    @if($transaction->message)
                    <div class="mt-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1.5">Pesan Sistem</p>
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 text-xs text-gray-600 leading-relaxed italic">
                            "{{ $transaction->message }}"
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-100 bg-gray-50/50 gap-3">
                <button data-modal-hide="view-modal-{{ $transaction->id }}" type="button" 
                        class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
                    Tutup
                </button>
                @admin
                <a href="{{ route('admin.transactions.edit', $transaction) }}" 
                   class="px-5 py-2 text-sm font-bold text-white bg-brand rounded-lg hover:bg-brand-dark transition-all shadow-sm shadow-brand/20">
                    Edit Status
                </a>
                @endadmin
            </div>
        </div>
    </div>
</div>
