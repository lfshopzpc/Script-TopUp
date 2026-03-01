<div id="view-modal-{{ $topup->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-lg max-h-full">
        <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-100 bg-gray-50/50">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 text-left">
                        Detail Topup
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5 font-mono">{{ $topup->topup_id }}</p>
                </div>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors" data-modal-hide="view-modal-{{ $topup->id }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>

            <div class="p-6">
                {{-- Status Badge --}}
                <div class="mb-6 flex justify-between items-center p-3 rounded-xl {{ $topup->status == 'Paid' ? 'bg-emerald-50 border border-emerald-100' : ($topup->status == 'Pending' ? 'bg-amber-50 border border-amber-100' : 'bg-red-50 border border-red-100') }}">
                    <span class="text-xs font-bold uppercase tracking-wider {{ $topup->status == 'Paid' ? 'text-emerald-700' : ($topup->status == 'Pending' ? 'text-amber-700' : 'text-red-700') }}">
                        Status Topup
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $topup->status == 'Paid' ? 'bg-emerald-500 text-white' : ($topup->status == 'Pending' ? 'bg-amber-500 text-white' : 'bg-red-500 text-white') }}">
                        {{ $topup->status }}
                    </span>
                </div>

                {{-- Information Grid --}}
                <div class="space-y-4 text-center">
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Metode</p>
                            <p class="text-sm font-medium text-gray-900 mt-1 font-mono">{{ $topup->paymentMethod->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Kode Bayar</p>
                            <p class="text-sm font-bold text-gray-900 mt-1">{{ $topup->payment_code }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-50">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">User</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">{{ $topup->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">A/N</p>
                            <p class="text-sm font-medium text-gray-900 mt-1">{{ $topup->account_name }}</p>
                        </div>
                    </div>

                    {{-- Pricing Details Card --}}
                    <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Amount</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($topup->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Fee</span>
                            <span class="font-medium text-emerald-600">Rp {{ number_format($topup->fee_flat) }} + {{ $topup->fee_percent }}%</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200">
                            <span class="font-bold text-gray-900">Total Pembayaran</span>
                            <span class="font-bold text-brand">Rp {{ number_format($topup->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Server Message --}}
                    @if($topup->note)
                    <div class="mt-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1.5">Pesan</p>
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 text-xs text-gray-600 leading-relaxed italic">
                            "{{ $topup->note }}"
                        </div>
                    </div>
                    @endif

                    {{-- Proof Image --}}
                    @if($topup->proof_image)
                    <div class="mt-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1.5">Bukti Transfer</p>
                      <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 leading-relaxed flex justify-center">
                          <img 
                              src="{{ asset('storage/' . $topup->proof_image) }}" 
                              class="max-w-full max-h-64 object-contain rounded-md"
                              alt="Bukti Topup"
                          >
                      </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-100 bg-gray-50/50 gap-3">
                <button data-modal-hide="view-modal-{{ $topup->id }}" type="button" 
                        class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
                    Tutup
                </button>
                @if($topup->status === 'pending')
                <form method="POST" action="{{ route('admin.topups.reject',$topup) }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-all shadow-sm shadow-brand/20">
                        Reject
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.topups.approve',$topup) }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 text-sm bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-all shadow-sm shadow-brand/20">
                        Approve Topup
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
