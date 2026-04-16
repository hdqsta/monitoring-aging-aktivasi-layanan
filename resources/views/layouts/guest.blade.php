<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Monitoring Aging Aktivasi Layanan</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* PLN Official Color Palette */
            :root {
                --pln-yellow: #FFF200;
                --pln-red: #ED1C24;
                --pln-blue: #00AEEF;
                --pln-dark: #231F20;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex">
            <!-- Left Side - Branding (Dark Background) -->
            <div class="hidden lg:flex lg:w-1/2 bg-[#231F20] flex-col justify-center items-center p-12 relative overflow-hidden">
                <!-- PLN Colors Stripes (Horizontal) -->
                <div class="absolute top-0 left-0 w-full h-2 bg-[#FFF200]"></div>
                <div class="absolute top-2 left-0 w-full h-1 bg-[#ED1C24]"></div>

                <!-- Background Pattern - PLN Colors Circles -->
                <div class="absolute inset-0 opacity-15">
                    <div class="absolute top-20 left-20 w-40 h-40 rounded-full bg-[#FFF200]"></div>
                    <div class="absolute bottom-32 right-16 w-56 h-56 rounded-full bg-[#ED1C24]"></div>
                    <div class="absolute top-1/2 left-1/3 w-28 h-28 rounded-full bg-[#00AEEF]"></div>
                    <div class="absolute top-1/4 right-1/4 w-20 h-20 rounded-full bg-[#FFF200]"></div>
                </div>

                <!-- PLN Logo & Branding -->
                <div class="relative z-10 text-center">
                    <!-- PLN Logo Text -->
                    <div class="mb-6">
                        <svg class="h-24 w-auto mx-auto" viewBox="0 0 280 70" fill="none">
                            <text x="140" y="52" font-family="Arial Black, Arial, sans-serif" font-size="52" font-weight="900" text-anchor="middle" fill="white">PLN</text>
                            <path d="M158 8L138 38h12l-4 24 24-30h-16l2-20z" fill="#FFF200"/>
                        </svg>
                    </div>

                    <!-- Yellow Divider -->
                    <div class="w-48 h-1 mx-auto mb-6 rounded-full bg-[#FFF200]"></div>

                    <!-- ICON PLUS (Blue) -->
                    <div class="mb-8">
                        <p class="text-2xl font-bold tracking-widest" style="color: #00AEEF;">ICON PLUS</p>
                        <p class="text-gray-400 text-sm mt-2">SBU Regional Sumbagsel</p>
                    </div>

                    <!-- App Title with Icon (Red) -->
                    <div class="flex items-center justify-center gap-3 mb-8">
                        <svg class="w-8 h-8" style="color: #ED1C24;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <div class="text-left">
                            <p class="text-white text-lg font-semibold">Monitoring & Aging</p>
                            <p class="text-gray-400 text-sm">Proyek Aktivasi Layanan</p>
                        </div>
                    </div>
                </div>

                <!-- Footer Text -->
                <div class="absolute bottom-8 text-center">
                    <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} PT PLN ICON PLUS. All rights reserved.</p>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 bg-gray-50">
                <div class="w-full sm:max-w-md">
                    <!-- Mobile Logo -->
                    <div class="lg:hidden text-center mb-8">
                        <svg class="h-16 w-auto mx-auto mb-3" viewBox="0 0 280 70" fill="none">
                            <text x="140" y="52" font-family="Arial Black, Arial, sans-serif" font-size="52" font-weight="900" text-anchor="middle" fill="#231F20">PLN</text>
                            <path d="M158 8L138 38h12l-4 24 24-30h-16l2-20z" fill="#FFF200"/>
                        </svg>
                        <p class="text-lg font-bold" style="color: #00AEEF;">ICON PLUS</p>
                        <p class="text-sm text-gray-500">Monitoring Aging Aktivasi Layanan</p>
                    </div>

                    <!-- Welcome Text -->
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900">Selamat Datang</h2>
                        <p class="text-gray-600 mt-2">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                            <x-text-input id="email" class="block mt-2 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00AEEF] focus:border-[#00AEEF] transition-colors" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@pln.co.id" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />

                            <div class="relative mt-2">
                                <x-text-input id="password" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00AEEF] focus:border-[#00AEEF] transition-colors pr-12"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password"
                                    placeholder="••••••••" />

                                <!-- Show/Hide Password Toggle -->
                                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#00AEEF] transition-colors">
                                    <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="eye-off-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#00AEEF] shadow-sm focus:ring-[#00AEEF]" name="remember">
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-sm text-[#00AEEF] hover:text-[#ED1C24] font-medium transition-colors" href="{{ route('password.request') }}">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button (Red) -->
                        <x-primary-button class="w-full justify-center py-3 text-lg bg-[#ED1C24] hover:bg-[#c4141a] focus:ring-[#00AEEF] shadow-lg">
                            {{ __('Masuk') }}
                        </x-primary-button>
                    </form>

                    <!-- Demo Credentials Info (Blue + Yellow accent) -->
                    <div class="mt-8 p-4 rounded-lg border" style="background-color: rgba(0, 174, 239, 0.1); border-color: #00AEEF;">
                        <p class="text-sm font-medium mb-2" style="color: #00AEEF;">Akun Demo:</p>
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            <div>
                                <p class="text-gray-500">Admin</p>
                                <p class="font-mono text-gray-800">admin@pln.co.id</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Staff</p>
                                <p class="font-mono text-gray-800">staff@pln.co.id</p>
                            </div>
                            <div>
                                <p class="text-gray-500">GM</p>
                                <p class="font-mono text-gray-800">gm@pln.co.id</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Password: <span class="font-mono text-gray-700">password</span></p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                const eyeIcon = document.getElementById('eye-icon');
                const eyeOffIcon = document.getElementById('eye-off-icon');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    passwordInput.type = 'password';
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            }
        </script>
    </body>
</html>
