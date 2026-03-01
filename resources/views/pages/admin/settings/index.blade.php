@extends('layouts.app')

@section('title', 'Website Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
   
   {{-- Header Section --}}
   <div class="flex items-center justify-between">
      <div>
         <h1 class="text-2xl font-bold text-gray-900">Website Settings</h1>
         <p class="text-sm text-gray-500 mt-1">Configure your website identity, branding, and contact info</p>
      </div>
   </div>

   @if(session('success'))
      <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl">
         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
         </svg>
         <span class="text-sm font-medium">{{ session('success') }}</span>
      </div>
   @endif

   {{-- Form Section --}}
   <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
         class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      @csrf

      <div class="p-6 space-y-8">
         
         {{-- General Information --}}
         <section class="space-y-4">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
               <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
               General Information
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               <div class="sm:col-span-1">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Site Title</label>
                  <input type="text" name="site_title" value="{{ old('site_title', $setting->site_title ?? '') }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors"
                         placeholder="e.g., My Store">
               </div>
               <div class="sm:col-span-1">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Keywords (SEO)</label>
                  <input type="text" name="site_keywords" value="{{ old('site_keywords', $setting->site_keywords ?? '') }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors"
                         placeholder="e.g., pulsa, murah, game">
               </div>
               <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Description</label>
                  <textarea name="site_description" rows="3"
                            class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors resize-none"
                            placeholder="Describe your website...">{{ old('site_description', $setting->site_description ?? '') }}</textarea>
               </div>
            </div>
         </section>

         <div class="border-t border-gray-100"></div>

         {{-- Branding & Assets --}}
         <section class="space-y-4">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
               <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
               Branding
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
               <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl">
                  <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Site Logo</label>
                  @if($setting?->site_logo)
                     <div class="mb-4 p-2 bg-white rounded-lg border border-gray-200 inline-block">
                        <img src="{{ asset('storage/'.$setting->site_logo) }}" class="h-10 object-contain">
                     </div>
                  @endif
                  <input type="file" name="site_logo" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-dark cursor-pointer">
               </div>

               <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl">
                  <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Favicon</label>
                  @if($setting?->site_favicon)
                     <div class="mb-4 p-2 bg-white rounded-lg border border-gray-200 inline-block">
                        <img src="{{ asset('storage/'.$setting->site_favicon) }}" class="h-8 w-8 object-contain">
                     </div>
                  @endif
                  <input type="file" name="site_favicon" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-dark cursor-pointer">
               </div>
            </div>
         </section>

         <div class="border-t border-gray-100"></div>

         {{-- Contact & Socials --}}
         <section class="space-y-4">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
               <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
               Contact & Social Media
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               <div>
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Support Email</label>
                  <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email ?? '') }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors" placeholder="support@domain.com">
               </div>
               <div>
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Support Phone</label>
                  <input type="text" name="contact_phone" value="{{ old('contact_phone', $setting->contact_phone ?? '') }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors" placeholder="0812...">
               </div>
               <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Instagram URL</label>
                  <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm italic">instagram.com/</span>
                     <input type="text" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url ?? '') }}"
                            class="w-full pl-32 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors">
                  </div>
               </div>
               <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Tiktok URL</label>
                  <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm italic">tiktok.com/</span>
                     <input type="text" name="tiktok_url" value="{{ old('tiktok_url', $setting->tiktok_url ?? '') }}"
                            class="w-full pl-32 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors">
                  </div>
               </div>
               <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1.5">Facebook URL</label>
                  <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm italic">facebook.com/</span>
                     <input type="text" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url ?? '') }}"
                            class="w-full pl-32 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors">
                  </div>
               </div>
            </div>
         </section>

         <div class="border-t border-gray-100"></div>

        {{-- Profit / Margin --}}
        <section class="space-y-4">
            <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Profit / Margin
            </h3>
        
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Profit Type --}}
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Profit Type</label>
                    <select name="profit_type"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors bg-white">
                        <option value="">-- Select Type --</option>
                        <option value="fixed"   @selected(old('profit_type', $setting->profit_type ?? '')=='fixed')>Fixed (Rp)</option>
                        <option value="percent" @selected(old('profit_type', $setting->profit_type ?? '')=='percent')>Percent (%)</option>
                    </select>
                </div>
        
                {{-- Profit Value --}}
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Profit Value</label>
                    <input type="number" step="0.01" name="profit_value"
                           value="{{ old('profit_value', $setting->profit_value ?? '') }}"
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 outline-none transition-colors"
                           placeholder="Contoh: 2000 atau 5 (%)">
                </div>
            </div>
        
            <p class="text-xs text-gray-500">
                Jika <b>Fixed</b> → harga ditambah Rp X.  
                Jika <b>Percent</b> → harga ditambah X%.
            </p>
        </section>

         <div class="border-t border-gray-100"></div>

         {{-- Maintenance Mode --}}
         <section class="p-4 bg-amber-50 border border-amber-100 rounded-xl">
            <div class="flex items-start gap-3">
               <div class="pt-1">
                  <input type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1"
                         {{ old('maintenance_mode', $setting->maintenance_mode ?? false) ? 'checked' : '' }}
                         class="w-5 h-5 text-amber-600 border-amber-300 rounded focus:ring-amber-500 transition-all cursor-pointer">
               </div>
               <label for="maintenance_mode" class="cursor-pointer">
                  <span class="block text-sm font-bold text-amber-900">Enable Maintenance Mode</span>
                  <span class="block text-xs text-amber-700 mt-1">When active, visitors will see a maintenance page. Only admins can access the dashboard.</span>
               </label>
            </div>
         </section>

      </div>

      {{-- Footer Actions --}}
      <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
         <p class="text-xs text-gray-500 italic">Last updated: {{ $setting?->updated_at?->format('d M Y, H:i') ?? '-' }}</p>
         <button type="submit"
                 class="px-4 py-2.5 text-sm font-semibold text-white bg-brand rounded-lg hover:bg-brand-dark focus:ring-4 focus:ring-brand/20 transition-all shadow-sm">
            Save All Settings
         </button>
      </div>

   </form>
</div>
@endsection
