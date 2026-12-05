<x-guest-layout>
  <div class="card-header">
    <h1 class="card-title">Reset Password</h1>
    <p class="card-sub">Masukkan email Anda untuk menerima link reset password</p>
  </div>

  <!-- Session Status -->
  @if (session('status'))
    <div class="session-status">
      <div>{{ session('status') }}</div>
      @if (session('reset_link'))
        <div style="margin-top: 14px; padding-top: 12px; border-top: 1px dashed rgba(26,115,200,0.2); text-align: left;">
          <p style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 6px; font-weight: 600;">Link Reset (Klik untuk Reset):</p>
          <a href="{{ session('reset_link') }}" class="forgot-link" style="word-break: break-all; font-family: monospace; font-size: 12px; background: rgba(26,115,200,0.06); padding: 8px 10px; border-radius: 6px; display: block; text-decoration: none;">
            {{ session('reset_link') }}
          </a>
        </div>
      @endif
    </div>
  @endif

  <form method="POST" action="{{ route('password.email') }}">
    @csrf

    <!-- Email Address -->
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

    <!-- Submit -->
    <button type="submit" class="btn-signin">Kirim Link Reset Password</button>

    <div class="form-options" style="margin-top: 24px; justify-content: center;">
      <a href="{{ route('login') }}" class="forgot-link">Kembali ke Sign In</a>
    </div>
  </form>

  <p class="help-note">
    Hubungi <a href="mailto:it-support@iconplus.co.id">it-support@iconplus.co.id</a> untuk kendala akun
  </p>
</x-guest-layout>
