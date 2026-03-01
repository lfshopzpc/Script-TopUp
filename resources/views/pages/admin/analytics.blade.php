@extends('layouts.app')

@section('title', 'Dashboard Analytics')

@section('content')
<div class="space-y-8">

   {{-- Header --}}
   <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
         <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
            Dashboard Analytics
         </h1>
         <p class="text-sm text-gray-500 mt-1">Laporan mendalam performa finansial dan loyalitas pelanggan.</p>
      </div>
      <div class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-gray-100 shadow-sm">
         <span class="px-4 py-1.5 text-xs font-bold text-brand bg-brand/5 rounded-lg uppercase tracking-wider">Live Report</span>
      </div>
   </div>

   {{-- Financial Summary Grid --}}
   <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @php
         $summaries = [
            ['label' => 'Hari Ini', 'value' => $todayTotal, 'color' => 'blue', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Minggu Ini', 'value' => $weekTotal, 'color' => 'indigo', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['label' => 'Bulan Ini', 'value' => $monthTotal, 'color' => 'emerald', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z'],
            ['label' => 'Tahun Ini', 'value' => $yearTotal, 'color' => 'brand', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
         ];
      @endphp

      @foreach($summaries as $item)
      <div class="p-6 bg-white rounded-2xl border border-gray-100 shadow-sm group hover:border-brand/20 transition-all">
         <div class="flex items-center justify-between mb-4">
            <div class="p-2 bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-600 rounded-lg group-hover:scale-110 transition-transform">
               <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
            </div>
         </div>
         <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $item['label'] }}</p>
         <p class="text-xl font-extrabold text-gray-900 mt-1">Rp{{ number_format($item['value'],0,',','.') }}</p>
      </div>
      @endforeach
   </div>

   {{-- Growth Comparison --}}
   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      {{-- Month Compare --}}
      <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden">
         <div class="absolute top-0 right-0 p-4 opacity-5">
            <svg class="w-20 h-20 text-gray-900" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
         </div>
         <h3 class="text-sm font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
            Bulan Ini vs Bulan Lalu
         </h3>
         <div class="space-y-4">
            <div class="flex justify-between items-end">
               <span class="text-xs text-gray-500 uppercase font-bold">Progress</span>
               <span class="text-xs font-bold {{ $monthTotal >= $lastMonthTotal ? 'text-emerald-600' : 'text-rose-600' }}">
                  {{ $lastMonthTotal > 0 ? number_format(($monthTotal / $lastMonthTotal) * 100 - 100, 1) . '%' : '0%' }}
               </span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                @php $monthProgress = $lastMonthTotal > 0 ? min(($monthTotal / $lastMonthTotal) * 100, 100) : 0; @endphp
               <div class="bg-brand h-2 rounded-full transition-all duration-1000" style="width: {{ $monthProgress }}%"></div>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-2">
               <div>
                  <p class="text-[10px] text-gray-400 uppercase font-bold">Sekarang</p>
                  <p class="text-sm font-extrabold text-gray-900">Rp{{ number_format($monthTotal,0,',','.') }}</p>
               </div>
               <div class="text-right">
                  <p class="text-[10px] text-gray-400 uppercase font-bold">Sebelumnya</p>
                  <p class="text-sm font-bold text-gray-400 italic">Rp{{ number_format($lastMonthTotal,0,',','.') }}</p>
               </div>
            </div>
         </div>
      </div>

      {{-- Year Compare --}}
      <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm relative overflow-hidden">
         <div class="absolute top-0 right-0 p-4 opacity-5">
            <svg class="w-20 h-20 text-gray-900" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
         </div>
         <h3 class="text-sm font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
            Tahun Ini vs Tahun Lalu
         </h3>
         <div class="space-y-4 text-center py-2">
            <div class="flex items-center justify-around">
               <div>
                  <p class="text-[10px] text-gray-400 uppercase font-bold">Total Tahun Ini</p>
                  <p class="text-2xl font-black text-brand">Rp{{ number_format($yearTotal,0,',','.') }}</p>
               </div>
               <div class="h-10 w-[1px] bg-gray-100"></div>
               <div>
                  <p class="text-[10px] text-gray-400 uppercase font-bold text-right">Tahun Lalu</p>
                  <p class="text-lg font-bold text-gray-400 text-right italic">Rp{{ number_format($lastYearTotal,0,',','.') }}</p>
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Top Rankings --}}
   <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      {{-- Top Products --}}
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
         <div class="p-5 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">🔥 Produk Terlaris</h3>
            <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-1 rounded-md font-bold uppercase">Top 5</span>
         </div>
         <div class="p-0">
            <table class="w-full text-left">
               <thead class="bg-gray-50/50">
                  <tr>
                     <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase">Layanan</th>
                     <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase text-right">Trx</th>
                  </tr>
               </thead>
               <tbody class="divide-y divide-gray-50">
                  @foreach($topProducts as $p)
                  <tr class="hover:bg-gray-50/50 transition-colors">
                     <td class="px-5 py-3 text-sm font-semibold text-gray-700">{{ $p->code_product }}</td>
                     <td class="px-5 py-3 text-sm font-black text-brand text-right">{{ number_format($p->total) }}</td>
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>

      {{-- Top Users --}}
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
         <div class="p-5 border-b border-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">👤 User Teraktif</h3>
            <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-1 rounded-md font-bold uppercase">VVIP</span>
         </div>
         <div class="p-0">
            <table class="w-full text-left">
               <thead class="bg-gray-50/50">
                  <tr>
                     <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase">Nama User</th>
                     <th class="px-5 py-3 text-[10px] font-bold text-gray-400 uppercase text-right">Total Belanja</th>
                  </tr>
               </thead>
               <tbody class="divide-y divide-gray-50">
                  @foreach($topUsers as $u)
                  <tr class="hover:bg-gray-50/50 transition-colors">
                     <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                           <div class="w-7 h-7 bg-brand/10 text-brand rounded-lg flex items-center justify-center text-[10px] font-bold uppercase">
                              {{ substr($u->user->name ?? '?', 0, 1) }}
                           </div>
                           <span class="text-sm font-semibold text-gray-700">{{ $u->user->name ?? '-' }}</span>
                        </div>
                     </td>
                     <td class="px-5 py-3 text-sm font-black text-gray-900 text-right">{{ number_format($u->total) }}</td>
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>
   </div>

   {{-- Global Asset --}}
   <div class="bg-gray-900 rounded-[2rem] p-8 text-center relative overflow-hidden shadow-xl">
      <div class="relative z-10">
         <p class="text-gray-400 text-xs font-bold uppercase tracking-[0.2em] mb-2">Total Liability (Semua User)</p>
         <h3 class="text-3xl md:text-5xl font-black text-white">Rp{{ number_format($totalBalance,0,',','.') }}</h3>
         <p class="text-gray-500 text-xs mt-4 italic">Ini adalah jumlah total saldo mengendap yang dimiliki oleh seluruh pengguna saat ini.</p>
      </div>
      {{-- Abstract background --}}
      <div class="absolute -top-10 -right-10 w-40 h-40 bg-brand/20 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-500/10 rounded-full blur-3xl"></div>
   </div>

</div>
@endsection
