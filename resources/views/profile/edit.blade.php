@extends('layouts.app')

@section('title', 'Profil Pengguna - SIMONA')

@section('content')
<div class="py-10 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumbs & Header --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="space-y-2">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm font-medium text-slate-500">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-slate-700">Home</a></li>
                        <li>
                            <svg class="h-5 w-5 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </li>
                        <li class="text-slate-900">Profil</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Profil Pengguna</h1>
                <p class="text-sm text-slate-500 font-medium">Kelola informasi akun, perbarui kata sandi, dan atur keamanan Anda</p>
            </div>
        </div>

        {{-- Top Side-by-Side Cards (Profile Info & Update Password) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            {{-- Update Profile Info Card --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-55 pb-4">
                        <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Informasi Profil</h2>
                            <p class="text-xs text-slate-400 font-medium">Perbarui nama dan alamat email akun Anda.</p>
                        </div>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password Card --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-55 pb-4">
                        <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Perbarui Kata Sandi</h2>
                            <p class="text-xs text-slate-400 font-medium">Pastikan kata sandi Anda panjang dan acak agar tetap aman.</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Bottom Full Width Card (Delete Account) --}}
        <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8 hover:shadow-md transition-all duration-300">
            <div class="flex items-center gap-3 mb-6 border-b border-slate-55 pb-4">
                <div class="h-10 w-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Hapus Akun</h2>
                    <p class="text-xs text-slate-400 font-medium">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
                </div>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
