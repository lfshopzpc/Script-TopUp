@extends('layouts.app')

@section('title', 'Mutasi Saldo')

@section('content')
<div class="space-y-6">

    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mutasi Saldo</h1>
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
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Type</label>
                <select name="type" 
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand/20 focus:border-brand transition-colors bg-white">
                    <option value="">All Type</option>
                    <option value="credit" @selected(request('type')=='credit')>Credit</option>
                    <option value="debit" @selected(request('type')=='debit')>Debit</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium bg-brand text-white rounded-lg hover:bg-brand/90 focus:ring-4 focus:ring-brand/20 transition-all">
                    Apply Filters
                </button>

                @if(request()->hasAny(['search', 'status', 'sort']))
                    <a href="{{ route('user.balance-log.index') }}"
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
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Ref ID</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Type</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Source</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Before</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">After</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Description</th>
                      <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-600 uppercase">Time</th>
                  </tr>
              </thead>
          
              <tbody class="bg-white divide-y divide-gray-200">
                  @forelse($balanceLogs as $index => $log)
                      <tr class="hover:bg-gray-50 transition-colors">
                          <td class="px-4 py-4 text-sm text-gray-500">
                              {{ $balanceLogs->firstItem() + $index }}
                          </td>
                          <td class="px-4 py-4 text-sm font-medium text-gray-900">
                              {{ $log->ref_id }}
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-900 uppercase">
                            <span class="px-2 py-1 rounded text-xs
                                {{ $log->type === 'credit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $log->type }}
                            </span>
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-700">
                              {{ $log->source }}
                          </td>
                          <td class="px-4 py-4 text-sm font-semibold text-gray-900">
                              Rp {{ number_format($log->amount, 0, ',', '.') }}
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-700">
                              Rp {{ number_format($log->balance_before, 0, ',', '.') }}
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-700">
                              Rp {{ number_format($log->balance_after, 0, ',', '.') }}
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-700">
                              {{ $log->description }}
                          </td>
                          <td class="px-4 py-4 text-sm text-gray-500">
                              {{ $log->created_at->format('d-m-Y H:i') }}
                          </td>
                      </tr>
                  @empty
                      <tr>
                          <td colspan="8" class="px-4 py-12 text-center">
                              <div class="flex flex-col items-center justify-center">
                                  <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                  </svg>
                                  <p class="text-gray-500 text-sm font-medium">No balance log found</p>
                                  <p class="text-gray-400 text-xs mt-1">Try adjusting your search or filters</p>
                              </div>
                          </td>
                      </tr>
                  @endforelse
              </tbody>
          </table>
        </div>

        {{-- Pagination --}}
        @if($balanceLogs->hasPages())
            <div class="border-t border-gray-200 bg-gray-50 px-4 py-3">
                {{ $balanceLogs->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</div>
@endsection
