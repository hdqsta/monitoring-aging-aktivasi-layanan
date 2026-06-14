<section class="space-y-6">
    <div class="p-4 bg-red-50 border border-red-100 rounded-2xl">
        <p class="text-xs text-red-800 font-semibold leading-relaxed">
            {{ __('Peringatan: Menghapus akun Anda akan menghapus semua data terkait secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.') }}
        </p>
    </div>

    <div>
        <button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center px-5 py-2.5 bg-red-600 border border-transparent rounded-xl text-sm font-bold text-white hover:bg-red-700 shadow-sm shadow-red-200 hover:shadow-red-300 transition-all duration-200"
        >
            {{ __('Hapus Akun Saya') }}
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900 mb-2">
                {{ __('Apakah Anda yakin ingin menghapus akun?') }}
            </h2>

            <p class="text-xs text-slate-500 font-medium leading-relaxed mb-6">
                {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Masukkan kata sandi Anda untuk mengonfirmasi tindakan ini.') }}
            </p>

            <div>
                <x-input-label for="password" value="{{ __('Kata Sandi Anda') }}" class="sr-only" />

                <div x-data="{ show: false }" class="relative mt-1 w-full sm:w-3/4">
                    <input :type="show ? 'text' : 'password'" 
                           id="password" 
                           name="password" 
                           class="block w-full rounded-xl border border-slate-200 pl-4 pr-10 py-2.5 text-sm text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm" 
                           placeholder="{{ __('Masukkan Kata Sandi Anda') }}" />
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        {{-- Eye Toggle --}}
                        <button type="button" @click="show = !show" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.025 10.025 0 014.132-5.4M9.62 9.62a3 3 0 004.14 4.14M15 12a3 3 0 11-6 0 3 3 0 016 0zM21.543 12c-1.274 4.057-5.064 7-9.542 7-1.12 0-2.183-.182-3.175-.515M12 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.4M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition"
                >
                    {{ __('Batal') }}
                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm shadow-red-200 transition"
                >
                    {{ __('Hapus Akun Secara Permanen') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
