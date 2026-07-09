<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SIMONA | Sistem Monitoring dan Aging</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    display: block;
    text-align: center;
    margin-bottom: 24px;
  }

  .logo-wrap img {
    height: 48px;
    width: auto;
    display: inline-block;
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
<img src="{{ asset('images/login-bg.webp') }}" alt="Background" class="bg-image" width="1200" height="791" />
<div class="bg-overlay"></div>

<div class="container">
  <div class="card">
    <div class="logo-wrap">
      <img src="{{ asset('images/logo/logo_full.png') }}" alt="SIMONA — Sistem Monitoring dan Aging" width="175" height="54" />
    </div>

    {{ $slot }}

  </div>
</div>

<script>
function togglePassword(inputId = 'password', eyeOnId = 'eye-on', eyeOffId = 'eye-off') {
  const pw = document.getElementById(inputId);
  const eyeOn = document.getElementById(eyeOnId);
  const eyeOff = document.getElementById(eyeOffId);
  if (pw && eyeOn && eyeOff) {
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
}

document.addEventListener('DOMContentLoaded', function() {
    @if(session('status'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: {!! json_encode(session('status')) !!},
            confirmButtonColor: '#1A73C8'
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: {!! json_encode(session('error')) !!},
            confirmButtonColor: '#DC2626'
        });
    @endif
});
</script>
</body>
</html>