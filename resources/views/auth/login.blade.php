<x-guest-layout>
  <div class="card-header">
    <h1 class="card-title">Sign In</h1>
    <p class="card-sub">Portal Monitoring Aging Aktivasi Layanan</p>
  </div>

  <!-- Session Status -->
  <x-auth-session-status class="session-status" :status="session('status')" />

  <form method="POST" action="{{ route('login') }}">
    @csrf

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
          autofocus
          autocomplete="username"
          placeholder="name@pln.co.id"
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
          autocomplete="current-password"
          placeholder="••••••••"
        />
        <span class="input-icon">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
          </svg>
        </span>
        <button type="button" class="pw-toggle" onclick="togglePassword()">
          <svg id="eye-on" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          <svg id="eye-off" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="hidden">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
          </svg>
        </button>
      </div>
      @error('password')
        <div class="input-error">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          {{ $message }}
        </div>
      @enderror
    </div>

    <!-- Remember & Forgot -->
    <div class="form-options">
      <label class="remember-check">
        <input type="checkbox" name="remember" id="remember_me">
        <span>Ingat saya</span>
      </label>
      @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
      @endif
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-signin">Sign In</button>
  </form>

  <!-- <div class="divider"><span>Info Akun</span></div>

  <div class="demo-box">
    <div class="demo-title">Akun Demo</div>
    <div class="demo-grid">
      <div class="demo-item">
        <div class="demo-role">Admin</div>
        <div class="demo-email">admin@pln.co.id</div>
      </div>
      <div class="demo-item">
        <div class="demo-role">Officer</div>
        <div class="demo-email">officer@pln.co.id</div>
      </div>
    </div>
    <div class="demo-grid">
      <div class="demo-item">
        <div class="demo-role">PTL</div>
        <div class="demo-email">ahmad11@iconpln.co.id</div>
      </div>
      <div class="demo-item">
        <div class="demo-role">Manager</div>
        <div class="demo-email">manager@pln.co.id</div>
      </div>
    </div>
    <div class="demo-pw">Password: <code>password</code>
      <br>
      Password ptl: <code>NAMA MEREKA (CAPSLOCK BERDASARKAN IMPORT EXCEL)</code>
    </div>
  </div> -->

  <p class="help-note">
    Hubungi <a href="mailto:it-support@iconplus.co.id">it-support@iconplus.co.id</a> untuk akun
  </p>
</x-guest-layout>
