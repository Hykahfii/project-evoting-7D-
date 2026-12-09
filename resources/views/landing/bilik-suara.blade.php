@extends('landing.layouts.app')

@section('title', 'Kamar Suara — ' . ($election->school_name ?? 'E-Voting OSIS'))

@section('content')
    @php
        $judulDetailBersama = [
            'motto' => 'Motto',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'program_kerja' => 'Program Kerja Unggulan',
        ];
    @endphp

    <style>
        .kamar-suara {
            --ks-ink: #142746;
            --ks-muted: #6d7b90;
            --ks-navy: #142f55;
            --ks-blue: #285c8f;
            --ks-gold: #c89d51;
            --ks-line: #e1e8f0;
            --ks-surface: #fff;
            color: var(--ks-ink);
            background: #f4f7fb;
            background-image: radial-gradient(ellipse at 50% 0, rgba(205, 221, 239, .55), transparent 46%);
            min-height: 80vh;
            padding: 54px 0 82px;
        }

        .kamar-suara [hidden] { display: none !important; }
        .kamar-suara .ks-shell { max-width: 1040px; }
        .kamar-suara .ks-topbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 24px; }
        .kamar-suara .ks-back-link { display: inline-flex; align-items: center; gap: 8px; color: var(--ks-navy); font-size: .85rem; font-weight: 700; text-decoration: none; }
        .kamar-suara .ks-hero { text-align: center; margin: 0 auto 32px; }
        .kamar-suara .ks-kicker {
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 13px;
            color: #52708f; font-size: .76rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase;
        }
        .kamar-suara .ks-kicker::before, .kamar-suara .ks-kicker::after {
            content: ''; width: 22px; height: 1px; background: var(--ks-gold);
        }
        .kamar-suara .ks-hero h1 {
            margin: 0; color: var(--ks-navy); font-size: clamp(2rem, 4vw, 3rem); font-weight: 800;
            letter-spacing: -.04em; line-height: 1.12;
        }
        .kamar-suara .ks-hero p { margin: 10px 0 0; color: var(--ks-muted); font-size: .95rem; }
        .kamar-suara .ks-meta { display: flex; justify-content: center; flex-wrap: wrap; gap: 9px; margin-top: 18px; }
        .kamar-suara .ks-meta span {
            display: inline-flex; align-items: center; gap: 7px; padding: 8px 13px; border: 1px solid #dce5ef;
            border-radius: 999px; background: rgba(255,255,255,.75); color: #52677f; font-size: .78rem; font-weight: 650;
        }
        .kamar-suara .ks-meta span::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--ks-gold); }
        .kamar-suara .ks-notice {
            display: flex; align-items: flex-start; gap: 12px; margin: 0 0 28px; padding: 15px 18px;
            border: 1px solid #d7e5ef; border-left: 3px solid var(--ks-blue); border-radius: 10px;
            background: #edf4f9; color: #415c76; font-size: .88rem;
        }
        .kamar-suara .ks-notice--live {
            border-color: #c8e4d4; border-left-color: #198754; background: #eef8f2; color: #245b3d;
        }
        .kamar-suara .ks-notice strong { display: block; margin-bottom: 2px; color: var(--ks-navy); }
        .kamar-suara .ks-notice p { margin: 0; }
        .kamar-suara .ks-notice-mark {
            display: grid; flex: 0 0 25px; width: 25px; height: 25px; place-items: center; border-radius: 50%;
            background: #dceaf4; color: var(--ks-blue); font-size: .8rem; font-weight: 800;
        }
        .kamar-suara fieldset { min-width: 0; margin: 0; padding: 0; border: 0; }
        .kamar-suara .ks-legend { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin: 0 0 17px; }
        .kamar-suara .ks-legend strong { color: var(--ks-navy); font-size: 1.2rem; font-weight: 750; }
        .kamar-suara .ks-legend small { color: var(--ks-muted); font-size: .8rem; }
        .kamar-suara .ks-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 20px 22px; }
        .kamar-suara .ks-option { min-width: 0; }
        .kamar-suara .kartu-paslon {
            position: relative; display: block; min-height: 212px; padding: 21px 22px 18px; overflow: hidden;
            border: 1px solid var(--ks-line); border-radius: 15px; background: var(--ks-surface); cursor: pointer;
            box-shadow: 0 5px 17px rgba(30, 55, 82, .045); transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }
        .kamar-suara .kartu-paslon::before { content: ''; position: absolute; inset: 0 auto 0 0; width: 3px; background: transparent; transition: background .2s ease; }
        .kamar-suara .kartu-paslon:hover { transform: translateY(-2px); border-color: #bdcddd; box-shadow: 0 12px 27px rgba(30, 55, 82, .09); }
        .kamar-suara .kartu-paslon:focus-within, .kamar-suara .kartu-paslon:has(input:checked) {
            border-color: #5078a1; box-shadow: 0 0 0 3px rgba(40, 92, 143, .11), 0 12px 27px rgba(30, 55, 82, .08);
        }
        .kamar-suara .kartu-paslon:has(input:checked)::before { background: var(--ks-gold); }
        .kamar-suara .ks-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 23px; }
        .kamar-suara .ks-number { color: var(--ks-navy); font-size: .74rem; font-weight: 850; letter-spacing: .1em; text-transform: uppercase; }
        .kamar-suara .ks-number em { margin-left: 6px; color: #a0adbb; font-style: normal; font-weight: 600; letter-spacing: .02em; }
        .kamar-suara input[type="radio"] { width: 19px; height: 19px; margin: 0; accent-color: var(--ks-blue); cursor: pointer; }
        .kamar-suara .ks-pair { display: grid; grid-template-columns: 1fr 38px 1fr; align-items: center; text-align: center; }
        .kamar-suara .ks-person { min-width: 0; }
        .kamar-suara .foto-paslon {
            display: block; width: 78px; height: 78px; margin: 0 auto 11px; border: 3px solid #fff; border-radius: 50%;
            object-fit: cover; background: #e8eef4; box-shadow: 0 0 0 1px #dbe4ec, 0 5px 12px rgba(25, 48, 72, .12);
        }
        .kamar-suara .ks-person strong { display: block; overflow: hidden; color: #273d59; font-size: .92rem; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
        .kamar-suara .ks-person small { display: block; margin-top: 4px; color: #8492a3; font-size: .73rem; }
        .kamar-suara .ks-and { color: #aab6c3; font-family: Georgia,serif; font-size: 1.35rem; font-style: italic; }
        .kamar-suara .detail-paslon { margin-top: 9px; overflow: hidden; border: 1px solid var(--ks-line); border-radius: 13px; background: #fff; transition: box-shadow .2s ease, border-color .2s ease; }
        .kamar-suara .detail-paslon[open] { border-color: #cfdae6; box-shadow: 0 12px 28px rgba(30,55,82,.09); }
        .kamar-suara .detail-paslon summary { display: grid; grid-template-columns: 42px minmax(0,1fr) 34px; align-items: center; gap: 13px; min-height: 76px; padding: 13px 17px; color: #425a75; cursor: pointer; list-style: none; transition: background .2s ease, color .2s ease; }
        .kamar-suara .detail-paslon summary::-webkit-details-marker { display: none; }
        .kamar-suara .ks-summary-icon { display: grid; width: 42px; height: 42px; place-items: center; border: 1px solid #e6dfce; border-radius: 12px; background: linear-gradient(145deg,#fffdf8,#f5f0e5); color: #a77d35; }
        .kamar-suara .ks-summary-icon svg { width: 20px; height: 20px; }
        .kamar-suara .ks-summary-copy { min-width: 0; }
        .kamar-suara .ks-summary-copy strong { display: block; color: var(--ks-navy); font-size: .88rem; font-weight: 800; }
        .kamar-suara .ks-summary-copy small { display: block; margin-top: 4px; color: #8794a3; font-size: .72rem; font-weight: 550; }
        .kamar-suara .ks-summary-toggle { display: grid; width: 32px; height: 32px; place-items: center; border: 1px solid #e1e8ef; border-radius: 50%; background: #fff; color: #60758b; transition: transform .22s ease; }
        .kamar-suara .ks-summary-toggle svg { width: 16px; height: 16px; }
        .kamar-suara .detail-paslon[open] summary { border-bottom: 1px solid #e7edf3; background: linear-gradient(105deg,#f8fafc,#fff); color: var(--ks-navy); }
        .kamar-suara .detail-paslon[open] .ks-summary-toggle { transform: rotate(180deg); background: #f2f6fa; color: var(--ks-navy); }
        .kamar-suara .ks-detail-body { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; padding: 17px; background: #fbfcfe; }
        .kamar-suara .ks-detail-item { min-height: 86px; padding: 14px 15px; border: 1px solid #e8edf3; border-radius: 10px; background: linear-gradient(145deg,#fff,#f8fafc); }
        .kamar-suara .ks-detail-label { display: flex; align-items: center; gap: 10px; margin-bottom: 11px; color: #52677f; font-size: .69rem; font-weight: 850; letter-spacing: .085em; text-transform: uppercase; }
        .kamar-suara .ks-detail-value { margin: 0; color: #40546b; font-size: .84rem; line-height: 1.6; overflow-wrap: anywhere; }
        .kamar-suara .ks-detail-value ul { margin: 0; padding-left: 18px; }
        .kamar-suara .ks-unpublished { display: inline-flex; align-items: center; gap: 7px; padding: 6px 10px; border: 1px solid #e5ebf1; border-radius: 8px; background: #f7f9fb; color: #7d8b9a; font-size: .74rem; font-weight: 650; }
        .kamar-suara .ks-experience-section { padding: 17px; border-top: 1px solid #e7edf3; background: #fbfcfe; }
        .kamar-suara .ks-experience-heading { display: flex; align-items: center; gap: 9px; margin-bottom: 13px; color: #52677f; font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
        .kamar-suara .ks-experience-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
        .kamar-suara .ks-experience-card { min-width: 0; padding: 14px 15px; border: 1px solid #e8edf3; border-radius: 10px; background: linear-gradient(145deg,#fff,#f8fafc); }
        .kamar-suara .ks-experience-card h4 { margin: 0 0 8px; color: #273d59; font-size: .82rem; font-weight: 750; }
        .kamar-suara .ks-experience-card h4 small { display: block; margin-top: 2px; color: #8794a3; font-size: .7rem; font-weight: 600; }
        .kamar-suara .ks-experience-card ul { margin: 0; padding-left: 18px; color: #40546b; font-size: .82rem; line-height: 1.6; }
        .kamar-suara .ks-actions { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 27px; }
        .kamar-suara .ks-secure-note { display: flex; align-items: center; gap: 8px; color: #78879a; font-size: .78rem; }
        .kamar-suara .ks-secure-note span { color: var(--ks-blue); font-size: 1rem; }
        .kamar-suara .ks-button {
            display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 24px;
            border: 0; border-radius: 8px; background: var(--ks-navy); color: #fff; cursor: pointer;
            font: inherit; font-size: .88rem; font-weight: 750; letter-spacing: .01em; box-shadow: 0 7px 15px rgba(20,47,85,.17);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }
        .kamar-suara .ks-button:hover:not(:disabled) { transform: translateY(-1px); background: #1c426e; }
        .kamar-suara .ks-button:disabled { background: #aebac7; box-shadow: none; cursor: not-allowed; }
        .kamar-suara .ks-secondary { min-height: 42px; border: 1px solid #cbd7e2; background: #fff; color: var(--ks-navy); box-shadow: none; }
        .kamar-suara .ks-confirm {
            margin-top: 21px; padding: 22px 24px; border: 1px solid #dbe5ed; border-radius: 14px;
            background: #fff; box-shadow: 0 9px 25px rgba(30,55,82,.06);
        }
        .kamar-suara .ks-confirm h2 { margin: 0 0 8px; color: var(--ks-navy); font-size: 1.15rem; font-weight: 800; }
        .kamar-suara .ks-confirm p { margin: 0 0 17px; color: #566b82; }
        .kamar-suara .ks-confirm-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .kamar-suara .ks-success { margin-top: 20px; padding: 15px 18px; border: 1px solid #cde5d9; border-radius: 10px; background: #eff8f3; color: #35684d; }
        @media (max-width: 767.98px) {
            .kamar-suara { padding: 36px 0 56px; }
            .kamar-suara .ks-grid { grid-template-columns: 1fr; gap: 15px; }
            .kamar-suara .ks-detail-body, .kamar-suara .ks-experience-grid { grid-template-columns: 1fr; }
        }
    </style>

    <section class="kamar-suara" aria-labelledby="judul-kamar-suara">
        <div class="container ks-shell">
            <div class="ks-topbar">
                <a href="{{ route('kandidat') }}" class="ks-back-link">&larr; Kembali ke Daftar Paslon</a>
                @if ($activeTokenCode)
                    <span style="font-size:.8rem; color:#52677f; font-weight:700;">
                        Token Aktif: <code>{{ $activeTokenCode }}</code>
                    </span>
                @endif
            </div>

            <header class="ks-hero">
                <div class="ks-kicker">Pemilihan Ketua dan Wakil Ketua OSIS</div>
                <h1 id="judul-kamar-suara">Kamar Suara</h1>
                <p>Suarakan pilihanmu untuk kepemimpinan OSIS yang lebih baik.</p>
                <div class="ks-meta" aria-label="Informasi pemilihan">
                    <span>{{ $election->school_name ?? 'SMA Nusantara' }}</span>
                    <span>Periode {{ $election->period ?? '2026/2027' }}</span>
                    <span>15–18 Desember 2026</span>
                </div>
            </header>

            @if (session('preview_success'))
                <div class="ks-success mb-4" role="status">{{ session('preview_success') }}</div>
            @endif

            @if ($isPreviewMode)
                <div id="info-pratinjau" class="ks-notice" role="status">
                    <span class="ks-notice-mark" aria-hidden="true">i</span>
                    <div>
                        <strong>Mode Pratinjau Panitia</strong>
                        <p>Kamu masuk sebagai Panitia / Token Panitia (berkali-kali pakai). Pilihan di mode ini tidak disimpan ke kotak suara dan tidak mengurangi kuota pemilih.</p>
                    </div>
                </div>
            @else
                <div id="info-pratinjau" class="ks-notice ks-notice--live" role="status">
                    <span class="ks-notice-mark" style="background:#d1e7dd; color:#198754;" aria-hidden="true">✓</span>
                    <div>
                        <strong>Sesi Voting Resmi — {{ $voterName }} ({{ $voterKelas }})</strong>
                        <p>Token <strong>{{ $activeTokenCode }}</strong> hanya berlaku <strong>1x pakai</strong>. Pastikan pilihanmu sudah mantap sebelum klik Kirim Suara Sah.</p>
                    </div>
                </div>
            @endif

            <form id="form-voting" action="{{ route('bilik-suara.vote') }}" method="POST">
                @csrf
                <fieldset id="pilihan-paslon" aria-describedby="info-pratinjau">
                    <legend class="ks-legend"><strong>Pilih pasangan calon</strong><small>Pilih satu paslon untuk melanjutkan</small></legend>
                    <div class="ks-grid">
                        @foreach ($candidates as $pasangan)
                            <div class="ks-option">
                                <label class="kartu-paslon" for="paslon-{{ $pasangan->id }}">
                                    <span class="ks-card-head">
                                        <span class="ks-number">Paslon <em>#{{ $pasangan->number }}</em></span>
                                        <input type="radio"
                                               id="paslon-{{ $pasangan->id }}"
                                               name="candidate_id"
                                               value="{{ $pasangan->id }}"
                                               data-nomor="{{ $pasangan->number }}"
                                               data-ketua="{{ $pasangan->chairman_name }}"
                                               data-wakil="{{ $pasangan->vice_name }}"
                                               aria-label="Pilih Paslon {{ $pasangan->number }}">
                                    </span>
                                    <span class="ks-pair">
                                        <span class="ks-person">
                                            <img class="foto-paslon" src="{{ asset('landing/img/' . $pasangan->chairman_photo) }}" alt="Foto {{ $pasangan->chairman_name }}" loading="lazy">
                                            <strong>{{ $pasangan->chairman_name }}</strong>
                                            <small>Calon Ketua ({{ $pasangan->chairman_class }})</small>
                                        </span>
                                        <span class="ks-and" aria-hidden="true">&amp;</span>
                                        <span class="ks-person">
                                            <img class="foto-paslon" src="{{ asset('landing/img/' . $pasangan->vice_photo) }}" alt="Foto {{ $pasangan->vice_name }}" loading="lazy">
                                            <strong>{{ $pasangan->vice_name }}</strong>
                                            <small>Calon Wakil ({{ $pasangan->vice_class }})</small>
                                        </span>
                                    </span>
                                </label>

                                <details class="detail-paslon">
                                    <summary>
                                        <span class="ks-summary-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4.75A2.75 2.75 0 0 1 7.75 2H20v17H7.75A2.75 2.75 0 0 0 5 21.75z"/><path d="M5 5v16.75M9 7h7M9 11h7"/></svg>
                                        </span>
                                        <span class="ks-summary-copy">
                                            <strong>Profil dan Program Paslon {{ $pasangan->number }}</strong>
                                            <small>Visi, misi, program unggulan, dan pengalaman</small>
                                        </span>
                                        <span class="ks-summary-toggle" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                        </span>
                                    </summary>
                                    <div class="ks-detail-body">
                                        @foreach ($judulDetailBersama as $kolom => $judul)
                                            @php($isi = $pasangan->{$kolom} ?? null)
                                            <div class="ks-detail-item">
                                                <div class="ks-detail-label"><span>{{ $judul }}</span></div>
                                                <div class="ks-detail-value">
                                                    @if (empty($isi))
                                                        <span class="ks-unpublished">Belum dipublikasikan</span>
                                                    @elseif (is_array($isi))
                                                        <ul>@foreach ($isi as $poin)<li>{{ $poin }}</li>@endforeach</ul>
                                                    @else
                                                        {{ $isi }}
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <section class="ks-experience-section" aria-label="Pengalaman organisasi pasangan calon">
                                        <div class="ks-experience-heading">Pengalaman Organisasi Masing-masing</div>
                                        <div class="ks-experience-grid">
                                            @foreach ([
                                                ['nama' => $pasangan->chairman_name, 'jabatan' => 'Calon Ketua', 'isi' => $pasangan->chairman_experience],
                                                ['nama' => $pasangan->vice_name, 'jabatan' => 'Calon Wakil Ketua', 'isi' => $pasangan->vice_experience],
                                            ] as $anggota)
                                                <div class="ks-experience-card">
                                                    <h4>{{ $anggota['nama'] }}<small>{{ $anggota['jabatan'] }}</small></h4>
                                                    @if (empty($anggota['isi']))
                                                        <span class="ks-unpublished">Belum dipublikasikan</span>
                                                    @elseif (is_array($anggota['isi']))
                                                        <ul>@foreach ($anggota['isi'] as $riwayat)<li>{{ $riwayat }}</li>@endforeach</ul>
                                                    @else
                                                        <p>{{ $anggota['isi'] }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </section>
                                </details>
                            </div>
                        @endforeach
                    </div>
                </fieldset>

                <div class="ks-actions" id="aksi-awal">
                    <div class="ks-secure-note"><span aria-hidden="true">◆</span><span>Periksa pilihanmu sebelum konfirmasi final.</span></div>
                    <button type="button" id="tinjau-pilihan" class="ks-button" disabled>Tinjau Pilihan <span aria-hidden="true">&nbsp;→</span></button>
                </div>

                <div id="ringkasan-pilihan" class="ks-confirm" role="region" aria-labelledby="judul-ringkasan" hidden>
                    <h2 id="judul-ringkasan" tabindex="-1">Konfirmasi Pilihan Akhir</h2>
                    <p id="paslon-terpilih"></p>
                    <div class="ks-confirm-actions">
                        <button type="button" id="ubah-pilihan" class="ks-button ks-secondary">Kembali dan Ubah Pilihan</button>
                        <button type="submit" class="ks-button">
                            {{ $isPreviewMode ? 'Konfirmasi Pratinjau' : 'Kirim Suara Sah (Kunci Token)' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        (() => {
            const pilihan = document.getElementById('pilihan-paslon');
            const aksiAwal = document.getElementById('aksi-awal');
            const tinjau = document.getElementById('tinjau-pilihan');
            const ringkasan = document.getElementById('ringkasan-pilihan');
            const cariPaslon = () => pilihan.querySelector('input[name="candidate_id"]:checked');

            pilihan.addEventListener('change', () => {
                tinjau.disabled = !cariPaslon();
            });
            tinjau.disabled = !cariPaslon();

            tinjau.addEventListener('click', () => {
                const paslon = cariPaslon();
                if (!paslon) return;

                document.getElementById('paslon-terpilih').textContent =
                    `Paslon #${paslon.dataset.nomor} — ${paslon.dataset.ketua} & ${paslon.dataset.wakil}`;
                pilihan.hidden = true;
                aksiAwal.hidden = true;
                ringkasan.hidden = false;
                document.getElementById('judul-ringkasan').focus();
            });

            document.getElementById('ubah-pilihan').addEventListener('click', () => {
                ringkasan.hidden = true;
                pilihan.hidden = false;
                aksiAwal.hidden = false;
                cariPaslon()?.focus();
            });
        })();
    </script>
@endsection
