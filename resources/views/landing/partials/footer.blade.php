<!-- Footer eVoting7D -->
<footer class="evoting-footer">
    <div class="container">
        <div class="evoting-footer__grid">
            <div class="evoting-footer__brand">
                <a href="{{ route('Home') }}" class="evoting-footer__logo">
                    <img src="{{ asset('landing/img/logo/logo.png') }}"
                         alt="E-Voting OSIS">
                </a>

                <p>
                    Platform E-Voting sekolah dan organisasi berbasis paket langganan
                    (E-Wallet &amp; Transfer Bank) dengan token peserta 1x pakai &mdash; aman, rahasia, dan transparan.
                </p>
            </div>

            <nav aria-label="Navigasi footer">
                <h2 class="evoting-footer__heading">Jelajahi</h2>
                <ul class="evoting-footer__links">
                    <li><a href="{{ route('Home') }}#tata-cara">Tata Cara Voting</a></li>
                    <li><a href="{{ route('Home') }}#paket-langganan">Paket Langganan</a></li>
                    <li><a href="{{ route('voter.gate') }}">Masuk Token Peserta</a></li>
                    @auth
                        <li><a href="{{ route('panitia.paslon.index') }}">Kelola Paslon &amp; Token</a></li>
                        <li><a href="{{ route('panitia.jadwal.index') }}">Atur Judul &amp; Jadwal</a></li>
                    @else
                        <li><a href="{{ route('panitia.login') }}">Login Panitia</a></li>
                    @endauth
                    <li><a href="{{ route('hasil') }}">Hasil Pemilihan</a></li>
                </ul>
            </nav>

            <div class="evoting-footer__schedule">
                @php
                    $footerElection = Auth::check() ? Auth::user()->activeElection() : null;
                @endphp
                <h2 class="evoting-footer__heading">
                    {{ $footerElection ? 'Jadwal Voting Anda' : 'Siap Memilih?' }}
                </h2>
                <p class="evoting-footer__date">
                    @if ($footerElection && $footerElection->start_time && $footerElection->end_time)
                        {{ $footerElection->start_time->translatedFormat('d M Y') }} &ndash; {{ $footerElection->end_time->translatedFormat('d M Y') }}
                    @else
                        Fleksibel sesuai jadwal panitia
                    @endif
                </p>
                <a class="evoting-footer__action"
                   href="{{ route('voter.gate') }}">
                    Masuk Ruang Pemilihan <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="evoting-footer__bottom">
            <p>&copy; {{ date('Y') }} Platform E-Voting OSIS</p>
            <a href="{{ route('Home') }}#parallax">
                Kembali ke atas <span aria-hidden="true">&uarr;</span>
            </a>
        </div>
    </div>
</footer>
