<x-guest-layout>
  <div class="card-header">
    <h1 class="card-title">Register</h1>
    <p class="card-sub">Daftar akun SIMONA baru</p>
  </div>

  <form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="form-group">
      <label for="name" class="form-label">Nama</label>
      <div class="input-wrap">
        <input
          id="name"
          type="text"
          name="name"
          value="{{ old('name') }}"
          required
          autofocus
          autocomplete="name"
          placeholder="Nama Lengkap"
          class="@error('name') error @enderror"
        />
        <span class="input-icon">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
        </span>
      </div>
      @error('name')
        <div class="input-error">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          {{ $message }}
        </div>
      @enderror
    </div>

    <!-- Email -->
    <div class="form-group">
      <label for="email" class="form-label">Email</label>
      <div class="input-wrap">
        <input
          id="email"
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          autocomplete="username"
          placeholder="name@example.com"
          class="@error('email') error @enderror"
        />
        <span class="input-icon">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm-4-2a2 2 0 100 4 2 2 0 000-4z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
          </svg>
        </span>
      </div>
      @error('email')
        <div class="input-error">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          {{ $message }}
        </div>
      @enderror
    </div>

    <!-- Password -->
    <div class="form-group">
      <label for="password" class="form-label">Password</label>
      <div class="input-wrap @error('password') error @enderror">
        <input
          id="password"
          type="password"
          name="password"
          required
          autocomplete="new-password"
          placeholder="••••••••"
        />
        <span class="input-icon">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
        </span>
      </div>
      @error('password')
        <div class="input-error">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          {{ $message }}
        </div>
      @enderror
    </div>

    <!-- Confirm Password -->
    <div class="form-group">
      <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
      <div class="input-wrap">
        <input
          id="password_confirmation"
          type="password"
          name="password_confirmation"
          required
          autocomplete="new-password"
          placeholder="••••••••"
        />
        <span class="input-icon">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
        </span>
      </div>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-signin">Register</button>

    <div class="form-options" style="margin-top: 24px; justify-content: center;">
      <a href="{{ route('login') }}" class="forgot-link">Sudah punya akun? Sign In</a>
    </div>
  </form>
</x-guest-layout>
