<x-guest-layout>
  <div class="card-header">
    <h1 class="card-title">Konfirmasi Password</h1>
    <p class="card-sub">Ini adalah area aman aplikasi. Silakan konfirmasi password Anda sebelum melanjutkan.</p>
  </div>

  <form method="POST" action="{{ route('password.confirm') }}">
    @csrf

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
      </div>
      @error('password')
        <div class="input-error">
          <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
          {{ $message }}
        </div>
      @enderror
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-signin">Konfirmasi</button>
  </form>
</x-guest-layout>
