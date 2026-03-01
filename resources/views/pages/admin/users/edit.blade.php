@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
   
   {{-- Header Section --}}
   <div class="flex items-center justify-between">
      <div>
         <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
         <p class="text-sm text-gray-500 mt-1">Update user profile, credentials, and account balance</p>
      </div>
      
      <a href="{{ route('admin.users.index') }}"
         class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 transition-all">
         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
         </svg>
         Back to List
      </a>
   </div>

   {{-- Form Section --}}
   <form method="POST" action="{{ route('admin.users.update', $user) }}" 
         class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
      
      @csrf
      @method('PUT')

      <div class="p-6 space-y-6">
         
         {{-- Basic Account Information --}}
         <div class="space-y-6">
            <h3 class="text-base font-semibold text-gray-900 mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               
               {{-- Name --}}
               <div>
                  <label for="name" class="block text-xs font-medium text-gray-700 mb-1.5">
                     Full Name <span class="text-red-500">*</span>
                  </label>
                  <input type="text" id="name" name="name" 
                         value="{{ old('name', $user->name) }}" required
                         class="w-full px-4 py-2.5 text-sm border rounded-lg transition-colors @error('name') border-red-300 focus:border-red-500 focus:ring-red-200 @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror focus:ring-2 focus:outline-none"
                         placeholder="e.g., John Doe">
                  @error('name')
                     <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                     </p>
                  @enderror
               </div>

               {{-- Email --}}
               <div>
                  <label for="email" class="block text-xs font-medium text-gray-700 mb-1.5">
                     Email Address <span class="text-red-500">*</span>
                  </label>
                  <input type="email" id="email" name="email" 
                         value="{{ old('email', $user->email) }}" required
                         class="w-full px-4 py-2.5 text-sm border rounded-lg transition-colors @error('email') border-red-300 focus:border-red-500 focus:ring-red-200 @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror focus:ring-2 focus:outline-none"
                         placeholder="email@example.com">
                  @error('email')
                     <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                     </p>
                  @enderror
               </div>

               {{-- WhatsApp --}}
               <div>
                  <label for="no_whatsapp" class="block text-xs font-medium text-gray-700 mb-1.5">
                     WhatsApp Number
                  </label>
                  <input type="text" id="no_whatsapp" name="no_whatsapp" 
                         value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors"
                         placeholder="08123456789">
               </div>

               {{-- Password --}}
               <div>
                  <label for="password" class="block text-xs font-medium text-gray-700 mb-1.5">
                     New Password <span class="text-gray-400 font-normal">(Leave blank if no change)</span>
                  </label>
                  <input type="password" id="password" name="password"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors"
                         placeholder="••••••••">
               </div>
            </div>
         </div>

         {{-- Divider --}}
         <div class="border-t border-gray-200"></div>

         {{-- Role & Balance Section --}}
         <div>
            <h3 class="text-base font-semibold text-gray-900 mb-4">Financial & Access</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               
               {{-- Role --}}
               <div>
                  <label for="role" class="block text-xs font-medium text-gray-700 mb-1.5">
                     User Role <span class="text-red-500">*</span>
                  </label>
                  <select id="role" name="role" required
                          class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors bg-white">
                     <option value="user" @selected($user->role === 'user')>User</option>
                     <option value="admin" @selected($user->role === 'admin')>Admin</option>
                  </select>
               </div>

               {{-- Balance --}}
               <div>
                  <label for="balance" class="block text-xs font-medium text-gray-700 mb-1.5">
                     Account Balance
                  </label>
                  <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-500 text-sm">Rp</span>
                     <input type="number" step="0.01" id="balance" name="balance" 
                            value="{{ old('balance', $user->balance) }}"
                            class="w-full pl-12 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors">
                  </div>
               </div>
            </div>
         </div>

         {{-- Divider --}}
         <div class="border-t border-gray-200"></div>

         {{-- API Configuration Section --}}
         <div>
            <h3 class="text-base font-semibold text-gray-900 mb-4">API Configuration</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               
               {{-- API ID --}}
               <div>
                  <label for="api_id" class="block text-xs font-medium text-gray-700 mb-1.5">
                     API ID
                  </label>
                  <input type="text" id="api_id" name="api_id" 
                         value="{{ old('api_id', $user->api_id) }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors"
                         placeholder="Enter API ID">
               </div>

               {{-- API Key --}}
               <div>
                  <label for="api_key" class="block text-xs font-medium text-gray-700 mb-1.5">
                     API Key
                  </label>
                  <input type="text" id="api_key" name="api_key" 
                         value="{{ old('api_key', $user->api_key) }}"
                         class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:border-brand focus:ring-2 focus:ring-brand/20 focus:outline-none transition-colors"
                         placeholder="Enter API Key">
               </div>
            </div>

            {{-- Info Tip --}}
            <div class="mt-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
               <p class="text-xs text-blue-800 flex items-start gap-2">
                  <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                     <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                  </svg>
                  <span>
                     <strong>Note:</strong> API credentials allow this user to access services programmatically. Keep the API Key confidential.
                  </span>
               </p>
            </div>
         </div>
      </div>

      {{-- Form Actions --}}
      <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
         <a href="{{ route('admin.users.index') }}"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 transition-all">
            Cancel
         </a>
         <button type="submit"
                 class="px-6 py-2 text-sm font-semibold text-white bg-brand rounded-lg hover:bg-brand-dark focus:ring-4 focus:ring-brand/20 transition-all">
            Save Changes
         </button>
      </div>

   </form>
</div>
@endsection
