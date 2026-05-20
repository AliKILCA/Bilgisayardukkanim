<section class="space-y-6">
    <header class="flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 text-red-400">
            <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
        </svg>
        <div>
            <h2 class="text-lg font-semibold text-white">
                {{ __('Delete Account') }}
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
            </p>
        </div>
    </header>

    <button type="button" class="rounded-full border border-red-500/20 bg-slate-900/50 px-6 py-2 text-sm font-semibold text-red-400 transition hover:bg-red-500/10 hover:border-red-500/50" @click="confirmingUserDeletion = true">
        {{ __('Delete Account') }}
    </button>

    <div x-show="confirmingUserDeletion" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
        <div class="mx-4 w-full max-w-md rounded-2xl border border-white/10 bg-slate-950/90 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <h2 class="text-lg font-semibold text-white">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>
            <p class="mt-1 text-sm text-slate-400">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" class="mt-1 block w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400" placeholder="{{ __('Password') }}" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-4">
                <button type="button" class="rounded-full border border-white/20 bg-slate-900/50 px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-slate-900/70" @click="confirmingUserDeletion = false">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="rounded-full bg-red-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-red-400" @click="confirmingUserDeletion = false; $el.closest('form').submit()">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('profile.destroy') }}" x-show="confirmingUserDeletion" style="display: none;">
        @csrf
        @method('delete')
        <input type="hidden" name="password" x-model="password" />
    </form>
</section>
