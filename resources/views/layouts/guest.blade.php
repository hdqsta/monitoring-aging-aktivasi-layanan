<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Login — Sistem Monitoring Proyek Aktivasi</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #0D1B2A;
    --navy-light: #1C3150;
    --accent: #1A73C8;
    --white: #ffffff;
    --text-primary: #0D1B2A;
    --text-muted: #6B7A8F;
    --border: rgba(13,27,42,0.1);
  }

  html, body {
    height: 100%;
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    overflow-x: hidden;
  }

  .bg-image {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    filter: brightness(0.5) saturate(0.8);
  }

  .bg-overlay {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, rgba(13,27,42,0.7) 0%, rgba(13,27,42,0.4) 50%, rgba(13,27,42,0.6) 100%);
    backdrop-filter: blur(1px);
  }

  .container {
    position: relative;
    z-index: 10;
    display: flex;
    align-items: flex-start;
    justify-content: flex-start;
    min-height: 100vh;
    padding: 5vh 10%;
  }

  .card {
    background: var(--white);
    border-radius: 20px;
    box-shadow:
      0 4px 6px rgba(0,0,0,0.05),
      0 10px 40px rgba(0,0,0,0.2),
      0 0 0 1px rgba(255,255,255,0.8) inset;
    width: 100%;
    max-width: 420px;
    padding: 48px 40px;
    animation: cardIn 0.6s cubic-bezier(0.16,1,0.3,1) both;
    overflow-y: auto;
  }

  @keyframes cardIn {
    from { transform: translateY(24px) scale(0.97); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
  }

  .card-header {
    text-align: center;
    margin-bottom: 36px;
  }

  .logo-wrap {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
  }

  .logo-icon {
    width: 40px;
    height: 40px;
  }

  .logo-text strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--navy);
    text-transform: uppercase;
  }

  .logo-text span {
    font-size: 10px;
    letter-spacing: 0.1em;
    color: var(--text-muted);
    text-transform: uppercase;
  }

  .card-title {
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    color: var(--navy);
    margin-bottom: 6px;
  }

  .card-sub {
    font-size: 13px;
    color: var(--text-muted);
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 8px;
  }

  .input-wrap {
    position: relative;
  }

  .input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #9CA3AF;
    pointer-events: none;
    transition: color 0.2s;
  }

  .input-wrap input {
    width: 100%;
    height: 50px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 0 16px 0 44px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: var(--text-primary);
    background: #FAFBFC;
    outline: none;
    transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
  }

  .input-wrap input:focus {
    border-color: var(--accent);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(26,115,200,0.1);
  }

  .input-wrap input:focus ~ .input-icon,
  .input-wrap input:focus + .input-icon {
    color: var(--accent);
  }

  .input-wrap .pw-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #9CA3AF;
    padding: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s;
  }

  .input-wrap .pw-toggle:hover { color: var(--accent); }

  .form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
  }

  .remember-check {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
  }

  .remember-check input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--accent);
    cursor: pointer;
  }

  .remember-check span {
    font-size: 13px;
    color: var(--text-muted);
  }

  .forgot-link {
    font-size: 13px;
    color: var(--accent);
    text-decoration: none;
    font-weight: 500;
  }

  .forgot-link:hover { text-decoration: underline; }

  .btn-signin {
    width: 100%;
    height: 52px;
    background: linear-gradient(135deg, #1A73C8 0%, #0D1B2A 100%);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.04em;
    cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s;
    box-shadow: 0 4px 14px rgba(26,115,200,0.3);
    position: relative;
    overflow: hidden;
  }

  .btn-signin:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(26,115,200,0.4);
  }

  .btn-signin:active { transform: scale(0.99); }

  .btn-signin::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transform: translateX(-100%);
    transition: transform 0.5s;
  }

  .btn-signin:hover::after { transform: translateX(100%); }

  .divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 24px 0;
  }

  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
  }

  .divider span {
    font-size: 11px;
    color: var(--text-muted);
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  .demo-box {
    background: rgba(26,115,200,0.06);
    border: 1px solid rgba(26,115,200,0.15);
    border-radius: 10px;
    padding: 14px 16px;
  }

  .demo-title {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 10px;
  }

  .demo-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-bottom: 8px;
  }

  .demo-item {}
  .demo-role { font-size: 10px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; }
  .demo-email { font-size: 11px; font-family: 'Courier New', monospace; color: var(--navy); font-weight: 500; }

  .demo-pw { font-size: 11px; color: var(--text-muted); }
  .demo-pw code { font-family: 'Courier New', monospace; color: var(--navy); }

  .help-note {
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 20px;
    line-height: 1.5;
  }

  .help-note a { color: var(--accent); text-decoration: none; font-weight: 500; }
  .help-note a:hover { text-decoration: underline; }

  .card-footer {
    text-align: center;
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    margin-top: 24px;
  }

  /* Error states */
  .input-error {
    font-size: 12px;
    color: #DC2626;
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .input-wrap.error input {
    border-color: #DC2626;
    background: #FEF2F2;
  }

  .input-wrap.error input:focus {
    box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
  }

  /* Session status */
  .session-status {
    background: rgba(26,115,200,0.08);
    border: 1px solid rgba(26,115,200,0.2);
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: var(--accent);
    margin-bottom: 20px;
    text-align: center;
  }
</style>
</head>
<body>
<img src="{{ asset('images/login-bg.jpg') }}" alt="Background" class="bg-image" />
<div class="bg-overlay"></div>

<div class="container">
  <div class="card">

    <div class="card-header">
      <div class="logo-wrap">
        <svg class="logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="40" height="40" rx="10" fill="#0D1B2A"/>
          <path d="M8 28V16l7-5 7 5v4l4-2.5V28" stroke="white" stroke-width="1.5" stroke-linejoin="round"/>
          <path d="M15 28v-6h4v6" stroke="white" stroke-width="1.5"/>
          <circle cx="27" cy="14" r="3.5" stroke="#1A73C8" stroke-width="1.5"/>
          <path d="M27 19v3M25 22h4" stroke="#1A73C8" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <div class="logo-text">
          <strong>PLN ICON+</strong>
          <span>SBU Regional Sumbagsel</span>
        </div>
      </div>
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

    <div class="divider"><span>Info Akun</span></div>

    <div class="demo-box">
      <div class="demo-title">Akun Demo</div>
      <div class="demo-grid">
        <div class="demo-item">
          <div class="demo-role">Admin</div>
          <div class="demo-email">admin@pln.co.id</div>
        </div>
        <div class="demo-item">
          <div class="demo-role">Staff</div>
          <div class="demo-email">staff@pln.co.id</div>
        </div>
        <div class="demo-item">
          <div class="demo-role">GM</div>
          <div class="demo-email">gm@pln.co.id</div>
        </div>
      </div>
      <div class="demo-pw">Password: <code>password</code></div>
    </div>

    <p class="help-note">
      Hubungi <a href="mailto:it-support@iconplus.co.id">it-support@iconplus.co.id</a> untuk akun &amp; KPNODE
    </p>

  </div>
</div>

<script>
function togglePassword() {
  const pw = document.getElementById('password');
  const eyeOn = document.getElementById('eye-on');
  const eyeOff = document.getElementById('eye-off');
  if (pw.type === 'password') {
    pw.type = 'text';
    eyeOn.classList.add('hidden');
    eyeOff.classList.remove('hidden');
  } else {
    pw.type = 'password';
    eyeOn.classList.remove('hidden');
    eyeOff.classList.add('hidden');
  }
}
</script>
</body>
</html>