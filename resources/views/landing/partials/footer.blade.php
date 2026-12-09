<!-- Footer eVoting7D -->
<footer class="evoting-footer">
    <div class="container">
        <div class="evoting-footer__grid">
            <div class="evoting-footer__brand">
                <a href="{{ route('Home') }}" class="evoting-footer__logo">
                    <img src="{{ asset('landing/img/footer_logo.png') }}"
                         alt="E-Voting OSIS SMA Nusantara">
                </a>

                <p>
                    Platform E-Voting OSIS berbasis paket langganan QRIS dan token
                    peserta 1x pakai — aman, rahasia, dan transparan.
                </p>
            </div>

            <nav aria-label="Navigasi footer">
                <h2 class="evoting-footer__heading">Jelajahi</h2>
                <ul class="evoting-footer__links">
                    <li><a href="{{ route('Home') }}#tata-cara">Tata Cara Voting</a></li>
                    <li><a href="{{ route('Home') }}#paket-langganan">Paket Langganan</a></li>
                    <li><a href="{{ route('voter.gate') }}">Masuk Token Peserta</a></li>
                    <li><a href="{{ route('panitia.login') }}">Login Panitia</a></li>
                    <li><a href="{{ route('hasil') }}">Hasil Pemilihan</a></li>
                </ul>
            </nav>

            <div class="evoting-footer__schedule">
                <h2 class="evoting-footer__heading">Jadwal Voting</h2>
                <p class="evoting-footer__date">15–18 Desember 2026</p>
                <a class="evoting-footer__action"
                   href="{{ route('voter.gate') }}">
                    Masuk Ruang Pemilihan <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="evoting-footer__bottom">
            <p>&copy; 2026 E-Voting OSIS SMA Nusantara</p>
            <a href="{{ route('Home') }}#home">
                Kembali ke atas <span aria-hidden="true">↑</span>
            </a>
        </div>
    </div>
</footer>
