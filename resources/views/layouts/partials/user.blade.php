<ul class="space-y-1.5 font-medium">
   <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Menu Utama</p>

   {{-- User Dashboard --}}
   <li>
      <a href="{{ route('dashboard') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('dashboard') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
         <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" 
              fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
         </svg>
         <span class="ms-3">Dashboard</span>
      </a>
   </li>

   {{-- Products --}}
   <li>
      <a href="{{ route('product.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->is('produk*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
            <svg class="w-5 h-5 {{ request()->is('produk*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
              <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
            </svg>
         <span class="ms-3">Produk</span>
      </a>
   </li>

   <div class="pt-4 mt-4 border-t border-gray-100">
      <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Riwayat & Saldo</p>

      {{-- Top Up --}}
      <li>
         <a href="{{ route('user.topup.index') }}"
            class="flex items-center px-3 py-2.5 text-sm {{ request()->is('topup*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
            <svg class="w-5 h-5 {{ request()->is('topup*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="ms-3">Isi Saldo (Top Up)</span>
         </a>
      </li>
      {{-- History Transaksi --}}
      <li>
         <a href="{{ route('user.history.index') }}"
            class="flex items-center px-3 py-2.5 text-sm {{ request()->is('history-transaksi') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
            <svg class="w-5 h-5 {{ request()->is('history-transaksi') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span class="ms-3">History Transaksi</span>
         </a>
      </li>

      {{-- History Saldo --}}
      <li>
         <a href="{{ route('user.balance-log.index') }}"
            class="flex items-center px-3 py-2.5 text-sm {{ request()->is('mutasi-saldo') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
              <svg class="w-5 h-5 {{ request()->is('mutasi-saldo') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
              </svg>
            <span class="ms-3">Mutasi Saldo</span>
         </a>
      </li>

   </div>

    <div class="pt-4 mt-4 border-t border-gray-100">
       <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">API</p>
    
       {{-- Dropdown Menu --}}
       <li x-data="{ open: {{ request()->routeIs('user.api-credentials.index', 'user.ip-whitelist.index') ? 'true' : 'false' }} }">
    
          {{-- Dropdown Trigger --}}
          <button @click="open = !open"
                  class="w-full flex items-center justify-between px-3 py-2.5 text-sm 
                  {{ request()->routeIs('user.api-credentials.index', 'user.ip-whitelist.index') 
                     ? 'bg-brand/5 text-brand font-bold' 
                     : 'text-gray-600 hover:bg-gray-50' }} 
                  rounded-xl transition-all group">
    
             <div class="flex items-center">
                <svg class="w-5 h-5 {{ request()->routeIs('user.api-credentials.index', 'user.ip-whitelist') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M12 12c2.28 0 4-1.72 4-4s-1.72-4-4-4-4 1.72-4 4 1.72 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span class="ms-3">API Settings</span>
             </div>
    
             <svg class="w-4 h-4 transition-transform duration-200" 
                  :class="open ? 'rotate-180' : ''" 
                  fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
             </svg>
          </button>
    
          {{-- Dropdown Content --}}
          <ul x-show="open" 
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 -translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0"
              x-transition:leave-end="opacity-0 -translate-y-1"
              class="mt-1.5 ml-3 pl-3 space-y-1 border-l-2 border-gray-200">
    
             {{-- Secret Key --}}
             <li>
                <a href="{{ route('user.api-credentials.index') }}"
                   class="flex items-center px-3 py-2 text-sm 
                   {{ request()->routeIs('user.api-credentials.*') ? 'text-brand font-semibold' : 'text-gray-600 hover:text-brand' }} rounded-lg transition-all">
    
                   <svg class="w-4 h-4 mr-2 {{ request()->routeIs('user.api-credentials.*') ? 'text-brand' : 'text-gray-400' }}" 
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m0 0v2m0-2h2m-2 0h-2m6-8a4 4 0 11-8 0 4 4 0 018 0z"/>
                   </svg>
                   Api Credentials
                </a>
             </li>
    
             {{-- Whitelist IP --}}
             <li>
                <a href="{{ route('user.ip-whitelist.index') }}"
                   class="flex items-center px-3 py-2 text-sm 
                   {{ request()->routeIs('user.ip-whitelist.*') ? 'text-brand font-semibold' : 'text-gray-600 hover:text-brand' }} rounded-lg transition-all">
    
                   <svg class="w-4 h-4 mr-2 {{ request()->routeIs('user.ip-whitelist.*') ? 'text-brand' : 'text-gray-400' }}" 
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7h18M3 12h18M3 17h18"/>
                   </svg>
                   Whitelist IP
                </a>
             </li>
    
          </ul>
       </li>

       {{-- Api Docs --}}
       <li>
          <a href="{{ route('api-docs.index') }}"
             class="flex items-center px-3 py-2.5 text-sm {{ request()->is('api-docs*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
              <svg class="w-5 h-5 {{ request()->is('api-docs*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
              </svg>
             <span class="ms-3">Dokumentasi</span>
          </a>
       </li>
    </div>

   {{-- Contact --}}
   <li>
      <a href="{{ route('contact.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('hubungi-kami') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
          <svg class="w-5 h-5 {{ request()->routeIs('hubungi-kami') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 3.75v4.5m0-4.5h-4.5m4.5 0-6 6m3 12c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 0 1 4.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 0 0-.38 1.21 12.035 12.035 0 0 0 7.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 0 1 1.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 0 1-2.25 2.25h-2.25Z" />
          </svg>
         <span class="ms-3">Hubungi Kami</span>
      </a>
   </li>

</ul>
