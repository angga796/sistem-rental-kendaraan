<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Laju Rental</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-body">
@include('partials.icons')
<div class="masuk-v2">
    <section class="masuk-visual" aria-label="Ringkasan Laju Rental">
        <div class="masuk-gelap">
            <div class="merk masuk-merk">
                <div class="merk-tanda">LR</div>
                <div><b>Laju Rental</b><small>Sistem rental kendaraan</small></div>
            </div>

            <ul class="masuk-poin">
                <li><x-icon name="check"/> <span>Status kendaraan selalu diperbarui otomatis</span></li>
                <li><x-icon name="check"/> <span>Struk sewa siap cetak</span></li>
                <li><x-icon name="check"/> <span>Laporan berdasarkan rentang tanggal</span></li>
            </ul>
        </div>

        <div class="masuk-oranye" aria-hidden="true">
            <svg class="doodle-kiri" viewBox="0 0 260 720" preserveAspectRatio="xMidYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Garis gelombang tipis -->
                <path d="M-20 82 C 55 128, 120 36, 185 88 S 250 140, 290 95" stroke="#d87a10" stroke-width="2" stroke-linecap="round" opacity=".55"/>
                <path d="M-20 435 C 45 480, 125 405, 195 450 S 255 490, 290 445" stroke="#d87a10" stroke-width="1.8" stroke-linecap="round" opacity=".4"/>

                <!-- Setir mobil -->
                <g transform="translate(88, 62)" stroke="#d87a10" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".7">
                    <circle cx="38" cy="38" r="32"/>
                    <circle cx="38" cy="38" r="9"/>
                    <path d="M7 35 H29 M47 35 H69 M38 47 V70"/>
                </g>

                <!-- Helm -->
                <g transform="translate(106, 250)" stroke="#d87a10" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".68">
                    <path d="M12 42 C10 20, 26 8, 48 10 C68 12, 78 26, 76 44 C75 56, 65 62, 50 62 L24 62 C15 62, 12 53, 12 42 Z"/>
                    <path d="M40 28 H75 L73 44 H42 C36 44, 34 38, 36 33 C37 29.5, 38.5 28, 40 28 Z"/>
                    <path d="M22 54 H58"/>
                </g>

                <!-- Kunci kendaraan -->
                <g transform="translate(110, 444)" stroke="#d87a10" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".7">
                    <circle cx="18" cy="20" r="14"/>
                    <circle cx="18" cy="20" r="4"/>
                    <path d="M32 20 H80 V30 M68 20 V29 M58 20 V26"/>
                </g>

                <!-- Mobil samping -->
                <g transform="translate(36, 560)" stroke="#d87a10" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".65">
                    <path d="M12 52 H6 C3 52 2 50 2 47 V34 C2 29 6 26 12 25 L26 23 L42 6 C46 2 51 1 57 1 H102 C109 1 114 3 118 8 L131 24 L148 27 C154 28 158 32 158 38 V47 C158 50 156 52 153 52 H144"/>
                    <path d="M48 52 H112"/>
                    <circle cx="30" cy="52" r="14"/>
                    <circle cx="128" cy="52" r="14"/>
                    <path d="M38 24 H116 M76 4 V24"/>
                </g>
            </svg>
        </div>

        <!-- Tiga foto lingkaran bertumpuk -->
        <div class="masuk-kolase">
            <figure class="foto-bulat foto-mobil">
                <img src="{{ asset('img/login-mobil.jpg') }}" alt="Mobil keluarga yang tersedia untuk disewa" loading="eager">
            </figure>
            <figure class="foto-bulat foto-motor">
                <img src="{{ asset('img/login-motor.jpg') }}" alt="Sepeda motor matic yang tersedia untuk disewa" loading="eager">
            </figure>
            <figure class="foto-bulat foto-detail">
                <img src="{{ asset('img/login-detail.jpg') }}" alt="Detail interior dan kunci armada Laju Rental" loading="eager">
            </figure>
        </div>
    </section>

    <section class="masuk-kanan-v2">
        <!-- Kurva oranye kanan atas + doodle motor -->
        <svg class="dekor-kanan-atas" viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M0 0 H600 V290 C 460 250, 290 190, 150 105 C 80 62, 30 25, 0 0 Z" fill="#f79e33"/>
            <g transform="translate(335, 36) scale(1.05)" stroke="#d87a10" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" opacity=".68">
                <circle cx="28" cy="78" r="22"/>
                <circle cx="136" cy="78" r="22"/>
                <path d="M28 78 L58 46 H98 L120 78"/>
                <path d="M58 46 L48 26 H34"/>
                <path d="M98 46 L114 20 L132 16"/>
                <path d="M114 20 L136 78"/>
                <path d="M70 46 H102"/>
                <path d="M128 32 H142"/>
            </g>
        </svg>

        <!-- Aksen petir & zigzag tipis -->
        <svg class="dekor-aksen aksen-1" viewBox="0 0 28 36" fill="none" aria-hidden="true">
            <path d="M16 2 L4 20 H14 L11 34 L24 15 H14 L16 2 Z" stroke="#1f2933" stroke-width="2.2" stroke-linejoin="round"/>
        </svg>
        <svg class="dekor-aksen aksen-2" viewBox="0 0 28 36" fill="none" aria-hidden="true">
            <path d="M16 2 L4 20 H14 L11 34 L24 15 H14 L16 2 Z" stroke="#1f2933" stroke-width="2.2" stroke-linejoin="round"/>
        </svg>
        <svg class="dekor-aksen aksen-3" viewBox="0 0 28 36" fill="none" aria-hidden="true">
            <path d="M16 2 L4 20 H14 L11 34 L24 15 H14 L16 2 Z" stroke="#1f2933" stroke-width="2.2" stroke-linejoin="round"/>
        </svg>
        <svg class="dekor-aksen aksen-4" viewBox="0 0 36 24" fill="none" aria-hidden="true">
            <path d="M3 19 L12 8 L20 16 L32 4" stroke="#1f2933" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <svg class="dekor-aksen aksen-5" viewBox="0 0 36 24" fill="none" aria-hidden="true">
            <path d="M3 19 L12 8 L20 16 L32 4" stroke="#f2ba66" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>

        <!-- Siluet mobil kanan bawah -->
        <svg class="dekor-kanan-bawah" viewBox="0 0 280 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M18 118 V86 C18 76 25 69 36 67 L62 63 L86 24 C92 15 101 11 113 11 H208 C221 11 232 16 239 26 L262 63 L278 68" stroke="#d9d2c4" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M76 62 H246 M148 11 V62" stroke="#d9d2c4" stroke-width="2.5" stroke-linecap="round"/>
        </svg>

        <div class="masuk-brand-mobile">
            <div class="merk-tanda">LR</div>
            <div><b>Laju Rental</b><small>Sistem rental kendaraan</small></div>
        </div>

        <form class="masuk-form-v2" method="POST" action="{{ route('login.proses') }}">
            @csrf
            <h2>Masuk ke sistem</h2>
            <p class="sub">Gunakan akun admin atau petugas Anda.</p>

            @if (session('sukses'))
                <div class="notif notif-sukses">{{ session('sukses') }}</div>
            @endif

            <div class="grup {{ $errors->has('username') ? 'ada-galat' : '' }}">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" autofocus>
                @error('username') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="grup {{ $errors->has('password') ? 'ada-galat' : '' }}">
                <label for="password">Password</label>
                <div class="input-sandi">
                    <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password">
                    <button type="button" class="toggle-sandi" id="toggle-sandi" aria-label="Tampilkan password" aria-pressed="false">
                        <svg class="ic ic-lihat" aria-hidden="true"><use href="#i-eye"></use></svg>
                        <svg class="ic ic-sembunyi" style="display:none" aria-hidden="true"><use href="#i-eye-off"></use></svg>
                    </button>
                </div>
                @error('password') <div class="galat">{{ $message }}</div> @enderror
            </div>

            <div class="grup">
                <label class="ceklis ceklis-v2"><input type="checkbox" name="ingat" value="1"> <span>Ingat saya di perangkat ini</span></label>
            </div>

            <button type="submit" class="btn-masuk-v2">Masuk</button>
        </form>
    </section>
</div>
<script>
(function () {
    var btn = document.getElementById('toggle-sandi');
    var input = document.getElementById('password');
    if (!btn || !input) return;
    var icLihat = btn.querySelector('.ic-lihat');
    var icSembunyi = btn.querySelector('.ic-sembunyi');
    btn.addEventListener('click', function () {
        var tampil = input.type === 'text';
        input.type = tampil ? 'password' : 'text';
        btn.setAttribute('aria-pressed', String(!tampil));
        btn.setAttribute('aria-label', tampil ? 'Tampilkan password' : 'Sembunyikan password');
        if (icLihat) icLihat.style.display = tampil ? '' : 'none';
        if (icSembunyi) icSembunyi.style.display = tampil ? 'none' : '';
    });
})();
</script>
</body>
</html>
