<div class="w-full max-w-md">

    {{-- Logo & Header --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-kole-caramel mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18"/>
            </svg>
        </div>
        <h1 class="font-display text-3xl font-bold text-kole-cream">KOLE Coffee</h1>
        <p class="text-kole-cream/60 text-sm mt-1">Admin Panel</p>
    </div>

    {{-- Card Login --}}
    <div class="bg-white rounded-2xl shadow-2xl p-8">

        <h2 class="text-xl font-semibold text-kole-brown mb-6">Masuk ke Dashboard</h2>

        {{-- Alert Error --}}
        @if($errorMessage)
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <p class="text-red-600 text-sm">{{ $errorMessage }}</p>
            </div>
        @endif

        {{-- Alert Success (setelah logout) --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-600 text-sm">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Form --}}
        <div class="space-y-5">

            {{-- Email --}}
            <div>
                <label class="block text-sm font-medium text-kole-dark mb-1.5">Email</label>
                <input
                    wire:model="email"
                    type="email"
                    placeholder="admin@kolecoffee.com"
                    autocomplete="email"
                    class="w-full px-4 py-2.5 rounded-lg text-sm transition
                           focus:outline-none focus:ring-2 focus:ring-kole-caramel
                           {{ $errors->has('email')
                               ? 'border border-red-400 bg-red-50'
                               : 'border border-gray-200' }}"
                />
                @error('email')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-kole-dark mb-1.5">Password</label>
                <input
                    wire:model="password"
                    type="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    class="w-full px-4 py-2.5 rounded-lg text-sm transition
                           focus:outline-none focus:ring-2 focus:ring-kole-caramel
                           {{ $errors->has('password')
                               ? 'border border-red-400 bg-red-50'
                               : 'border border-gray-200' }}"
                />
                @error('password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center gap-2">
                <input
                    wire:model="remember"
                    type="checkbox"
                    id="remember"
                    class="w-4 h-4 rounded border-gray-300 text-kole-caramel
                           focus:ring-kole-caramel cursor-pointer"
                />
                <label for="remember" class="text-sm text-gray-600 cursor-pointer">
                    Ingat saya
                </label>
            </div>

            {{-- Submit Button --}}
            <button
                wire:click="login"
                wire:loading.attr="disabled"
                class="w-full bg-kole-caramel hover:bg-kole-mocha text-white font-medium
                       py-2.5 px-4 rounded-lg transition-colors duration-200
                       focus:outline-none focus:ring-2 focus:ring-kole-caramel focus:ring-offset-2
                       disabled:opacity-60 disabled:cursor-not-allowed"
            >
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                    </svg>
                    Memproses...
                </span>
            </button>

        </div>
    </div>

    {{-- Footer --}}
    <p class="text-center text-kole-cream/40 text-xs mt-6">
        &copy; {{ date('Y') }} KOLE Coffee Roastery
    </p>

</div>