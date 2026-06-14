<x-guest-layout>
  <div class="card-header">
    <h1 class="card-title">Verifikasi Email</h1>
    <p class="card-sub">Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke email Anda.</p>
  </div>

  @if (session('status') == 'verification-link-sent')
    <div class="session-status" style="margin-bottom: 20px;">
      Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat pendaftaran.
    </div>
  @endif

  <div style="display: flex; flex-direction: column; gap: 16px; width: 100%;">
    <form method="POST" action="{{ route('verification.send') }}" style="width: 100%;">
      @csrf
      <button type="submit" class="btn-signin">Kirim Ulang Email Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" style="width: 100%; text-align: center;">
      @csrf
      <button type="submit" class="forgot-link" style="background: none; border: none; cursor: pointer;">
        Log Out
      </button>
    </form>
  </div>
</x-guest-layout>
