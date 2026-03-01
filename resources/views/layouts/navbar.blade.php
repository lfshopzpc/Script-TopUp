<nav class="fixed top-0 z-50 w-full max-w-[1440px] bg-white border-b border-gray-100 shadow-sm">
  <div class="px-3 py-3 lg:px-5">
    <div class="flex items-center justify-between">
      <div class="flex items-center justify-start">
        {{-- Mobile Menu Button --}}
        <button data-drawer-target="top-bar-sidebar" data-drawer-toggle="top-bar-sidebar" aria-controls="top-bar-sidebar" type="button" 
                class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
            <span class="sr-only">Open sidebar</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/>
            </svg>
         </button>
        
        <a href="{{ !auth()->check() ? route('home') : (auth()->user()->role == 'admin' ? route('admin.dashboard') : route('dashboard'))}}" class="flex ms-2 md:me-24 items-center gap-3">
          <img src="{{ asset('storage/' . setting('site_logo')) }}" class="h-8 w-auto" alt="{{ setting('site_title', 'Store') }}" />
          <span class="self-center text-xl font-bold tracking-tight text-gray-900 hidden sm:block">
            
          </span>
        </a>
      </div>

      <div class="flex items-center gap-4">
        @auth
          <div class="flex items-center ms-3">
            <div>
              <button type="button" class="flex items-center gap-2 text-sm focus:ring-4 focus:ring-gray-100 rounded-lg p-1 transition-all" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                <span class="sr-only">Open user menu</span>
                <div class="text-right hidden sm:block mr-2">
                    <p class="text-xs font-semibold text-gray-900 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-gray-500 mt-1 uppercase">{{ auth()->user()->role }}</p>
                </div>
                <img class="w-9 h-9 rounded-lg object-cover ring-2 ring-gray-50" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" alt="user">
              </button>
            </div>
            
            {{-- Dropdown User --}}
            <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-xl shadow-xl border border-gray-100 w-48" id="dropdown-user">
              <div class="px-4 py-3" role="none">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate mt-0.5">{{ auth()->user()->email }}</p>
              </div>
              <ul class="py-1" role="none">
                <li>
                  <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">Your Profile</a>
                </li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">Logout</button>
                  </form>
                </li>
              </ul>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="bg-brand text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-brand/90 transition-all shadow-sm">Login</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<aside id="top-bar-sidebar" class="fixed top-0 xl:left-[calc((100vw-1280px)/2-80px)] z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white sm:shadow-lg border-r border-gray-100 sm:translate-x-0" aria-label="Sidebar">
   <div class="h-full px-4 py-4 overflow-y-auto bg-white">
      {{-- Role Badge --}}
      @auth
      <div class="mb-6 px-2">
         <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Access Mode</p>
            <p class="text-sm font-bold text-brand mt-0.5">
                @if(auth()->user()->role == 'admin') Administrator @else Member Area @endif
            </p>
         </div>
      </div>
      @endauth

      <nav class="space-y-1">
          @guest @include('layouts.partials.guest') @endguest
          @admin @include('layouts.partials.admin') @endadmin
          @user  @include('layouts.partials.user')  @enduser
      </nav>
   </div>
</aside>
