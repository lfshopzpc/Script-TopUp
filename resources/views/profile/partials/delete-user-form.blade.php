<section class="space-y-4">
    <header>
        <p class="mt-1 text-sm text-gray-600">
            Menghapus akun akan menghilangkan semua data kamu secara permanen.
            Pastikan kamu sudah menyimpan data penting sebelum melanjutkan.
        </p>
    </header>

    <button
        x-data
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center rounded-lg border border-red-500 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition"
    >
        🗑️ Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="POST" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-gray-800">
                Yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                Tindakan ini <strong>tidak bisa dibatalkan</strong>.
                Semua data kamu akan dihapus permanen.
                Masukkan password untuk konfirmasi.
            </p>

            <div class="mt-4">
                <label for="password" class="block text-sm font-medium text-gray-700">
                    Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-1 w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500"
                    placeholder="Masukkan password"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1 text-sm" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                    Batal
                </button>

                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>