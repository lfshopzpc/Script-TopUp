@extends('layouts.app')

@section('title', 'History Transaksi')

@section('content')
<div class="space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">History Transaksi</h1>
        </div>
        
    </div>

    {{-- Filters Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Search trx id, target..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors">
                </div>
            </div>

            <div class="w-full sm:w-auto min-w-[140px]">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Status</label>
                <select name="trx_status" 
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors bg-white">
                    <option value="">All Status</option>
                    <option value="Sukses" @selected(request('trx_status')=='Sukses')>Sukses</option>
                    <option value="Pending" @selected(request('trx_status')=='Pending')>Pending</option>
                    <option value="Gagal" @selected(request('trx_status')=='Gagal')>Gagal</option>
                </select>
            </div>

            <div class="w-full sm:w-auto min-w-[160px]">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal</label>
                <input type="date" 
                    name="date" 
                    value="{{ request('date') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand">
            </div>

            <div class="w-full sm:w-auto min-w-[140px]">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Bulan</label>
                <select name="month"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
                    <option value="">Semua</option>
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" @selected(request('month')==$m)>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="w-full sm:w-auto min-w-[120px]">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Tahun</label>
                <select name="year"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
                    <option value="">Semua</option>
                    @for($y = now()->year; $y >= 2022; $y--)
                        <option value="{{ $y }}" @selected(request('year')==$y)>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium bg-brand text-white rounded-lg hover:bg-brand/90 focus:ring-4 focus:ring-brand/20 transition-all">
                    Apply Filters
                </button>

                @if(request()->hasAny(['search', 'status', 'sort']))
                    <a href="{{ route('user.history.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:ring-4 focus:ring-gray-200 transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-nowrap">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            #
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Trx ID
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Kode Produk
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Target
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Harga
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            SN
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Time
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $index => $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $transactions->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $transaction->trx_id }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-gray-900">{{ $transaction->code_product }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-gray-900">{{ $transaction->target_id }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-gray-900">{{ $transaction->sn }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm text-gray-900">{{ $transaction->created_at }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $transaction->trx_status === 'Sukses' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : 
                                       ($transaction->trx_status === 'Pending' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20' : 
                                       'bg-red-50 text-red-700 ring-1 ring-red-600/20') }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                        {{ $transaction->trx_status === 'Sukses' ? 'bg-emerald-500' : 
                                           ($transaction->trx_status === 'Pending' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                                    {{ ucfirst($transaction->trx_status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="text-gray-500 text-sm font-medium">No transactions found</p>
                                    <p class="text-gray-400 text-xs mt-1">Try adjusting your search or filters</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="border-t border-gray-200 bg-gray-50 px-4 py-3">
                {{ $transactions->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</div>
@endsection
