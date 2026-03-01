<section class="space-y-4">
    <header>
        <p class="mt-1 text-sm text-gray-600">
            Gunakan password yang panjang dan unik agar akun tetap aman.
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="current_password" class="block text-sm font-medium text-gray-700">
                Password Saat Ini
            </label>
            <input id="current_password" name="current_password" type="password" required
                class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1 text-sm" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
                Password Baru
            </label>
            <input id="password" name="password" type="password" required
                class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1 text-sm" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                Konfirmasi Password
            </label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1 text-sm" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600"
                >
                    Password berhasil diperbarui ✔
                </p>
            @endif
        </div>
    </form>
</section>