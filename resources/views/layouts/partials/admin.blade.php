<ul class="space-y-1.5 font-medium">
   <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Main Menu</p>

   {{-- Admin Dashboard --}}
   <li>
      <a href="{{ route('admin.dashboard') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
         <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
         </svg>
         <span class="ms-3">Dashboard</span>
      </a>
   </li>

   {{-- Analytics Dashboard --}}
   <li>
      <a href="{{ route('admin.analytics') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.analytics') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
        <svg class="w-5 h-5 {{ request()->routeIs('admin.analytics') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }} transition" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
        </svg>
         <span class="ms-3">Analytics</span>
      </a>
   </li>

   {{-- Products --}}
   <li>
      <a href="{{ route('admin.products.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.products.*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
         <svg class="w-5 h-5 {{ request()->routeIs('admin.products.*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
         </svg>
         <span class="ms-3">Kelola Produk</span>
      </a>
   </li>

   {{-- Payment Method --}}
   <li>
      <a href="{{ route('admin.payment-methods.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.payment-methods.*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
        <svg class="w-5 h-5 {{ request()->routeIs('admin.payment-methods.*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
        </svg>
         <span class="ms-3">Kelola Payment</span>
      </a>
   </li>

   {{-- Transactions --}}
   <li>
      <a href="{{ route('admin.transactions.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.transactions.*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
         <svg class="w-5 h-5 {{ request()->routeIs('admin.transactions.*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
         </svg>
         <span class="ms-3">Transaksi</span>
      </a>
   </li>

   {{-- Topups --}}
   <li>
      <a href="{{ route('admin.topups.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.topups.*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
          <svg class="w-5 h-5 {{ request()->routeIs('admin.topups.*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
          </svg>
         <span class="ms-3">Topup User</span>
      </a>
   </li>

   {{-- Users --}}
   <li>
      <a href="{{ route('admin.users.index') }}"
         class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.users.*') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
         <svg class="w-5 h-5 {{ request()->routeIs('admin.users.*') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
         </svg>
         <span class="ms-3">Kelola User</span>
      </a>
   </li>

   <div class="pt-4 mt-4 border-t border-gray-100">
      <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">System</p>
      <li>
         <a href="{{ route('admin.settings') }}"
            class="flex items-center px-3 py-2.5 text-sm {{ request()->routeIs('admin.settings') ? 'bg-brand/5 text-brand font-bold' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl transition-all group">
            <svg class="w-5 h-5 {{ request()->routeIs('admin.settings') ? 'text-brand' : 'text-gray-400 group-hover:text-brand' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="ms-3">Website Settings</span>
         </a>
      </li>
   </div>
</ul>
