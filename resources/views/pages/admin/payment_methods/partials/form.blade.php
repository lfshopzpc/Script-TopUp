<div class="space-y-6">

   {{-- Basic Information --}}
   <div>
      <h3 class="text-base font-semibold text-gray-900 mb-4">Basic Information</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

         {{-- Name --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">
               Method Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $paymentMethod->name ?? '') }}"
               class="w-full px-4 py-2.5 text-sm border rounded-lg
               @error('name') border-red-300 focus:border-red-500 focus:ring-red-200
               @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror
               focus:ring-2 focus:outline-none"
               placeholder="e.g. BCA Virtual Account">
            @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
         </div>

         {{-- Code --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">
               Code <span class="text-red-500">*</span>
            </label>
            <input type="text" name="code" value="{{ old('code', $paymentMethod->code ?? '') }}"
               class="w-full px-4 py-2.5 text-sm border rounded-lg
               @error('code') border-red-300 focus:border-red-500 focus:ring-red-200
               @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror
               focus:ring-2 focus:outline-none"
               placeholder="e.g. bca_va">
            @error('code') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
         </div>

         {{-- Group --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Group</label>
            <select name="group" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
               <option value="bank" @selected(old('group', $paymentMethod->group ?? '')=='bank')>Bank</option>
               <option value="ewallet" @selected(old('group', $paymentMethod->group ?? '')=='ewallet')>E-Wallet</option>
               <option value="qris" @selected(old('group', $paymentMethod->group ?? '')=='qris')>QRIS</option>
            </select>
         </div>

         {{-- Type --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Type</label>
            <select name="type" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
               <option value="automatic" @selected(old('type', $paymentMethod->type ?? '')=='automatic')>Automatic</option>
               <option value="manual" @selected(old('type', $paymentMethod->type ?? '')=='manual')>Manual</option>
            </select>
         </div>

      </div>
   </div>

   <div class="border-t border-gray-200"></div>

   {{-- Manual Transaction --}}
   <div>
      <h3 class="text-base font-semibold text-gray-900 mb-4">For Manual Transaction</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

         {{-- Account Number --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">
               Account Number
            </label>
            <input type="number" name="account_number" value="{{ old('name', $paymentMethod->account_number ?? '') }}"
               class="w-full px-4 py-2.5 text-sm border rounded-lg
               @error('account_number') border-red-300 focus:border-red-500 focus:ring-red-200
               @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror
               focus:ring-2 focus:outline-none"
               placeholder="e.g. 497*****">
            @error('account_number') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
         </div>

         {{-- Account Name --}}
         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">
               Account Name
            </label>
            <input type="text" name="account_name" value="{{ old('account_name', $paymentMethod->account_name ?? '') }}"
               class="w-full px-4 py-2.5 text-sm border rounded-lg
               @error('account_name') border-red-300 focus:border-red-500 focus:ring-red-200
               @else border-gray-200 focus:border-brand focus:ring-brand/20 @enderror
               focus:ring-2 focus:outline-none"
               placeholder="e.g. your name">
            @error('account_name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
         </div>
      </div>
   </div>

   <div class="border-t border-gray-200"></div>

   {{-- Provider --}}
   <div>
      <h3 class="text-base font-semibold text-gray-900 mb-4">Provider</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Provider</label>
            <select name="provider" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
               <option value="tripay" @selected(old('provider', $paymentMethod->provider ?? '')=='tripay')>Tripay</option>
               <option value="duitku" @selected(old('provider', $paymentMethod->provider ?? '')=='duitku')>Duitku</option>
               <option value="internal" @selected(old('provider', $paymentMethod->provider ?? '')=='internal')>Internal</option>
            </select>
         </div>

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Logo</label>
            <input type="file" name="logo" class="w-full text-sm">
         </div>

      </div>
   </div>

   <div class="border-t border-gray-200"></div>

   {{-- Fee & Limits --}}
   <div>
      <h3 class="text-base font-semibold text-gray-900 mb-4">Fee & Limits</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Fee Flat</label>
            <input type="number" name="fee_flat" value="{{ old('fee_flat', $paymentMethod->fee_flat ?? 0) }}"
               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg">
         </div>

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Fee Percent</label>
            <input type="number" step="0.01" name="fee_percent" value="{{ old('fee_percent', $paymentMethod->fee_percent ?? 0) }}"
               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg">
         </div>

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Minimum Amount</label>
            <input type="number" name="minimum_amount" value="{{ old('minimum_amount', $paymentMethod->minimum_amount ?? 0) }}"
               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg">
         </div>

         <div>
            <label class="block text-xs font-medium text-gray-700 mb-1.5">Maximum Amount</label>
            <input type="number" name="maximum_amount" value="{{ old('maximum_amount', $paymentMethod->maximum_amount ?? 0) }}"
               class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg">
         </div>

      </div>
   </div>

   <div class="border-t border-gray-200"></div>

   {{-- Status --}}
   <div>
      <h3 class="text-base font-semibold text-gray-900 mb-4">Status</h3>
      <select name="is_active"
         class="w-full sm:max-w-xs px-4 py-2.5 text-sm border border-gray-200 rounded-lg bg-white">
         <option value="1" @selected(old('is_active', $paymentMethod->is_active ?? 1)==1)>Active</option>
         <option value="0" @selected(old('is_active', $paymentMethod->is_active ?? '')==0)>Inactive</option>
      </select>
   </div>

</div>