<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('images/logo/horizontal.png') }}" alt="SIMONA" class="hidden lg:block h-14 mt-3 w-auto" width="194" height="56" />
                        <img src="{{ asset('images/logo/icon.png') }}" alt="SIMONA" class="block lg:hidden h-9 w-auto" width="30" height="36" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @auth
                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Officer' || Auth::user()->role === 'PTL')
                        <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            {{ __('Proyek') }}
                        </x-nav-link>
                        @endif

                        @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Officer')
                        <x-nav-link :href="route('import.index')" :active="request()->routeIs('import.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            {{ __('Import') }}
                        </x-nav-link>
                        @endif

                        @if(Auth::user()->role === 'Admin')
                        <x-nav-link :href="route('project-cleanup.index')" :active="request()->routeIs('project-cleanup.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            {{ __('Pembersihan Proyek') }}
                        </x-nav-link>
                        <x-nav-link :href="route('region-mappings.index')" :active="request()->routeIs('region-mappings.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            {{ __('Kamus Pemetaan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            {{ __('Pengguna') }}
                        </x-nav-link>
                        @endif

                        @if(Auth::user()->role === 'Manager')
                        <x-nav-link :href="route('executive.projects.index')" :active="request()->routeIs('executive.*')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            {{ __('Proyek') }}
                        </x-nav-link>
                        <x-nav-link :href="route('executive.reports')" :active="request()->routeIs('executive.reports')" class="gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            {{ __('Laporan Manager') }}
                        </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3 sm:ms-6">
                {{-- Notification Bell (PTL only) --}}
                @auth
                    @if(Auth::user()->role === 'PTL')
                    <div x-data="notificationDropdown()" x-init="fetchNotifications()" class="relative" id="notification-bell">
                        {{-- Bell Button --}}
                        <button @click="toggleDropdown()" class="relative p-2 rounded-xl text-slate-500 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition duration-150 ease-in-out">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            {{-- Badge --}}
                            <span x-show="unreadCount > 0"
                                  x-text="unreadCount > 99 ? '99+' : unreadCount"
                                  x-transition
                                  class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full min-w-[18px] shadow-sm">
                            </span>
                        </button>

                        {{-- Dropdown Panel --}}
                        <div x-show="showDropdown"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             @click.outside="showDropdown = false"
                             class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50"
                             style="display: none;">

                            {{-- Header --}}
                            <div class="flex items-center justify-between px-4 py-3 bg-slate-50/80 border-b border-slate-100">
                                <h3 class="text-sm font-semibold text-slate-800">Notifikasi</h3>
                                <div class="flex items-center gap-2">
                                    @if(Auth::user()->role === 'PTL')
                                    <button @click="resetPtlNotifications()"
                                            class="text-xs font-medium text-amber-600 hover:text-amber-700 transition-colors"
                                            title="Reset notifikasi agar bisa tampil lagi">
                                        Reset
                                    </button>
                                    @endif
                                    <button x-show="unreadCount > 0"
                                            @click="markAllAsRead()"
                                            class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">
                                        Tandai semua dibaca
                                    </button>
                                </div>
                            </div>

                            {{-- Tabs --}}
                            <div class="flex border-b border-slate-100 bg-slate-50/50 text-xs font-bold text-slate-500">
                                <button @click="activeTab = 'all'"
                                        :class="activeTab === 'all' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-2 text-center transition-colors">
                                    Semua
                                </button>
                                <button @click="activeTab = 'atasan'"
                                        :class="activeTab === 'atasan' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-2 text-center transition-colors">
                                    Dari Atasan
                                </button>
                                <button @click="activeTab = 'sistem'"
                                        :class="activeTab === 'sistem' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-2 text-center transition-colors">
                                    Otomatis Sistem
                                </button>
                            </div>

                            {{-- Notification List --}}
                            <div class="max-h-80 overflow-y-auto divide-y divide-slate-50">
                                {{-- Loading --}}
                                <div x-show="loading" class="flex items-center justify-center py-8">
                                    <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>

                                {{-- Empty --}}
                                <template x-if="!loading && filteredNotifications.length === 0">
                                    <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                        </svg>
                                        <span class="text-sm">Tidak ada notifikasi</span>
                                    </div>
                                </template>

                                {{-- Items --}}
                                <template x-for="notif in filteredNotifications" :key="notif.id">
                                    <a :href="notif.data.project_id ? '{{ url('/projects') }}/' + notif.data.project_id : '#'"
                                       @click="markAsRead(notif)"
                                       class="block px-4 py-3 hover:bg-slate-50/80 transition-colors cursor-pointer"
                                       :class="{ 'bg-blue-50/40': !notif.read_at }">
                                        <div class="flex items-start gap-3">
                                            {{-- Icon --}}
                                            <div class="shrink-0 mt-0.5">
                                                <template x-if="notif.category === 'Atasan'">
                                                    <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                                                        <svg class="w-4.5 h-4.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Warning'">
                                                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Critical'">
                                                    <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Overdue'">
                                                    <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-rose-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                            </div>

                                            {{-- Content --}}
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 mb-0.5">
                                                    <template x-if="notif.category === 'Atasan'">
                                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded bg-red-600 text-white uppercase tracking-wider">ATASAN</span>
                                                    </template>
                                                    <template x-if="notif.category === 'Sistem'">
                                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded-md"
                                                              :class="{
                                                                  'bg-amber-100 text-amber-700': notif.data.level === 'Warning',
                                                                  'bg-red-100 text-red-700': notif.data.level === 'Critical',
                                                                  'bg-rose-100 text-rose-800': notif.data.level === 'Overdue'
                                                              }"
                                                              x-text="notif.data.level || 'SISTEM'"></span>
                                                    </template>
                                                    <span x-show="!notif.read_at" class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                                </div>
                                                <p class="text-xs text-slate-700 font-medium leading-relaxed" x-text="notif.data.message"></p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-[10px] text-slate-400" x-text="notif.created_at"></span>
                                                    <template x-if="notif.category === 'Sistem' && notif.data.aging_days">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="text-[10px] text-slate-300">•</span>
                                                            <span class="text-[10px] text-slate-400" x-text="notif.data.aging_days + ' hari'"></span>
                                                        </div>
                                                    </template>
                                                    <template x-if="notif.category === 'Atasan' && notif.data.sender_name">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="text-[10px] text-slate-300">•</span>
                                                            <span class="text-[10px] text-slate-500 font-bold" x-text="'Dari: ' + notif.data.sender_name"></span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                    @endif
                @endauth

                {{-- Settings Dropdown --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-slate-100 text-sm leading-4 font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-200 focus:outline-none transition ease-in-out duration-150 shadow-sm hover:shadow-md">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                </div>
                                <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            </div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <div class="border-t border-slate-50 my-1"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="flex items-center gap-2 text-red-600 hover:text-red-700 hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                {{-- Mobile notification bell --}}
                @auth
                    @if(Auth::user()->role === 'PTL')
                    <div x-data="notificationDropdown()" x-init="fetchNotifications()" class="relative mr-1" id="notification-bell-mobile">
                        <button @click="toggleDropdown()" class="relative p-2 rounded-xl text-slate-500 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition duration-150 ease-in-out">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span x-show="unreadCount > 0"
                                  x-text="unreadCount > 99 ? '99+' : unreadCount"
                                  x-transition
                                  class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full min-w-[18px] shadow-sm">
                            </span>
                        </button>

                        {{-- Mobile Dropdown --}}
                        <div x-show="showDropdown"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             @click.outside="showDropdown = false"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50"
                             style="display: none;">
                            <div class="flex items-center justify-between px-4 py-3 bg-slate-50/80 border-b border-slate-100">
                                <h3 class="text-sm font-semibold text-slate-800">Notifikasi</h3>
                                <button x-show="unreadCount > 0"
                                        @click="markAllAsRead()"
                                        class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">
                                    Tandai semua dibaca
                                </button>
                            </div>
                            {{-- Tabs --}}
                            <div class="flex border-b border-slate-100 bg-slate-50/50 text-[10px] font-bold text-slate-500">
                                <button @click="activeTab = 'all'"
                                        :class="activeTab === 'all' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-1.5 text-center transition-colors">
                                    Semua
                                </button>
                                <button @click="activeTab = 'atasan'"
                                        :class="activeTab === 'atasan' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-1.5 text-center transition-colors">
                                    Atasan
                                </button>
                                <button @click="activeTab = 'sistem'"
                                        :class="activeTab === 'sistem' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'hover:bg-slate-100/50'"
                                        class="flex-1 py-1.5 text-center transition-colors">
                                    Sistem
                                </button>
                            </div>

                            <div class="max-h-64 overflow-y-auto divide-y divide-slate-50">
                                <div x-show="loading" class="flex items-center justify-center py-8">
                                    <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <template x-if="!loading && filteredNotifications.length === 0">
                                    <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                        </svg>
                                        <span class="text-sm">Tidak ada notifikasi</span>
                                    </div>
                                </template>
                                <template x-for="notif in filteredNotifications" :key="notif.id">
                                    <a :href="notif.data.project_id ? '{{ url('/projects') }}/' + notif.data.project_id : '#'"
                                       @click="markAsRead(notif)"
                                       class="block px-4 py-3 hover:bg-slate-50/80 transition-colors cursor-pointer"
                                       :class="{ 'bg-blue-50/40': !notif.read_at }">
                                        <div class="flex items-start gap-3">
                                            {{-- Icon --}}
                                            <div class="shrink-0 mt-0.5">
                                                <template x-if="notif.category === 'Atasan'">
                                                    <div class="w-7 h-7 rounded-md bg-red-100 flex items-center justify-center">
                                                        <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Warning'">
                                                    <div class="w-7 h-7 rounded-md bg-amber-100 flex items-center justify-center">
                                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Critical'">
                                                    <div class="w-7 h-7 rounded-md bg-red-100 flex items-center justify-center">
                                                        <svg class="w-3.5 h-3.5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                                <template x-if="notif.category === 'Sistem' && notif.data.level === 'Overdue'">
                                                    <div class="w-7 h-7 rounded-md bg-rose-100 flex items-center justify-center">
                                                        <svg class="w-3.5 h-3.5 text-rose-700" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                                                    </div>
                                                </template>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 mb-0.5">
                                                    <template x-if="notif.category === 'Atasan'">
                                                        <span class="text-[8px] font-black px-1.5 py-0.5 rounded bg-red-600 text-white uppercase tracking-wider">ATASAN</span>
                                                    </template>
                                                    <template x-if="notif.category === 'Sistem'">
                                                        <span class="text-[8px] font-black px-1.5 py-0.5 rounded-md"
                                                              :class="{
                                                                  'bg-amber-100 text-amber-700': notif.data.level === 'Warning',
                                                                  'bg-red-100 text-red-700': notif.data.level === 'Critical',
                                                                  'bg-rose-100 text-rose-800': notif.data.level === 'Overdue'
                                                              }"
                                                              x-text="notif.data.level || 'SISTEM'"></span>
                                                    </template>
                                                    <span x-show="!notif.read_at" class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                                </div>
                                                <p class="text-xs text-slate-700 truncate" x-text="notif.data.message"></p>
                                                <span class="text-[10px] text-slate-400" x-text="notif.created_at"></span>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                    @endif
                @endauth

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2.5 rounded-xl text-slate-500 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @auth
                @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Officer' || Auth::user()->role === 'PTL')
                <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')" class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    {{ __('Proyek') }}
                </x-responsive-nav-link>
                @endif

                @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Officer')
                <x-responsive-nav-link :href="route('import.index')" :active="request()->routeIs('import.*')" class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    {{ __('Import') }}
                </x-responsive-nav-link>
                @endif

                @if(Auth::user()->role === 'Admin')
                <x-nav-link :href="route('project-cleanup.index')" :active="request()->routeIs('project-cleanup.*')" class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    {{ __('Pembersihan Proyek') }}
                    </x-nav-link>
                <x-responsive-nav-link :href="route('region-mappings.index')" :active="request()->routeIs('region-mappings.*')" class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    {{ __('Kamus Pemetaan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    {{ __('Pengguna (Admin)') }}
                </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-100 bg-slate-50">
            <div class="px-4 flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
                <div>
                    <div class="font-bold text-base text-slate-900">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="flex items-center gap-3 text-red-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- Alpine.js Notification Component --}}
@auth
@if(Auth::user()->role === 'PTL')
<script>
function notificationDropdown() {
    return {
        showDropdown: false,
        notifications: [],
        unreadCount: 0,
        loading: false,
        activeTab: 'all',

        toggleDropdown() {
            this.showDropdown = !this.showDropdown;
            if (this.showDropdown) {
                this.fetchNotifications();
            }
        },

        get filteredNotifications() {
            if (this.activeTab === 'atasan') {
                return this.notifications.filter(n => n.category === 'Atasan');
            }
            if (this.activeTab === 'sistem') {
                return this.notifications.filter(n => n.category === 'Sistem');
            }
            return this.notifications;
        },

        async fetchNotifications() {
            this.loading = true;
            try {
                const response = await fetch('{{ route("notifications.index") }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });
                const data = await response.json();
                this.notifications = data.notifications;
                this.unreadCount = data.unread_count;
            } catch (error) {
                console.error('Failed to fetch notifications:', error);
            } finally {
                this.loading = false;
            }
        },

        async markAsRead(notif) {
            if (notif.read_at) return;
            try {
                await fetch(`/notifications/${notif.id}/read`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });
                notif.read_at = new Date().toISOString();
                this.unreadCount = Math.max(0, this.unreadCount - 1);
            } catch (error) {
                console.error('Failed to mark notification as read:', error);
            }
        },

        async markAllAsRead() {
            try {
                await fetch('{{ route("notifications.markAllRead") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });
                this.notifications.forEach(n => n.read_at = new Date().toISOString());
                this.unreadCount = 0;
            } catch (error) {
                console.error('Failed to mark all as read:', error);
            }
        },

        async resetPtlNotifications() {
            Swal.fire({
                title: 'Konfirmasi Reset',
                text: 'Reset notifikasi? Alert untuk level yang sama akan muncul lagi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#D97706',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Reset!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch('{{ route("notifications.reset-ptl") }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.fetchNotifications();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Notifikasi berhasil direset.',
                                confirmButtonColor: '#2563EB'
                            });
                        }
                    } catch (error) {
                        console.error('Failed to reset PTL notifications:', error);
                    }
                }
            });
        }
    };
}
</script>
@endif
@endauth