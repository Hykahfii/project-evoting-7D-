<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'user_id',
        'package_id',
        'school_name',
        'election_title',
        'amount',
        'payment_method',
        'payment_category',
        'payment_channel',
        'payment_proof',
        'proof_uploaded_at',
        'sender_name',
        'status',
        'paid_at',
        'verified_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'proof_uploaded_at' => 'datetime',
        ];
    }

    /**
     * Daftar metode pembayaran yang tersedia (E-Wallet & Transfer Bank).
     * Ubah nomor tujuan / nomor rekening di sini agar otomatis sinkron ke semua halaman.
     */
    public static function paymentMethods(): array
    {
        return [
            'ewallet' => [
                'label' => 'E-Wallet',
                'subtitle' => 'QRIS, DANA, ShopeePay, GoPay, OVO',
                'channels' => [
                    'qris' => [
                        'name' => 'QRIS',
                        'short' => 'QRIS',
                        'display' => 'E-Wallet (QRIS)',
                        'category' => 'ewallet',
                        'category_label' => 'E-Wallet',
                        'type' => 'qris',
                        'account_number' => null,
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#ff007a',
                        'badge' => 'Semua E-Wallet & M-Banking',
                        'instructions' => [
                            'Buka aplikasi E-Wallet (DANA, ShopeePay, GoPay, OVO) atau Mobile Banking pilihan Anda.',
                            'Pilih menu Scan / Bayar QRIS lalu arahkan kamera ke kode QRIS di halaman ini.',
                            'Pastikan nominal sesuai total tagihan, selesaikan pembayaran, lalu screenshot bukti bayar.',
                            'Upload foto/screenshot bukti pembayaran pada formulir di samping agar Super Admin dapat memverifikasi.',
                        ],
                    ],
                    'dana' => [
                        'name' => 'DANA',
                        'short' => 'DANA',
                        'display' => 'E-Wallet (DANA)',
                        'category' => 'ewallet',
                        'category_label' => 'E-Wallet',
                        'type' => 'ewallet',
                        'account_number' => '0812-3456-7890',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#118eea',
                        'badge' => 'Transfer DANA',
                        'instructions' => [
                            'Buka aplikasi DANA lalu pilih menu Kirim / Send.',
                            'Masukkan nomor DANA tujuan di samping dan pastikan atas nama sesuai.',
                            'Transfer nominal pas sesuai tagihan, lalu simpan screenshot bukti transaksi berhasil.',
                            'Upload bukti pembayaran di halaman ini untuk verifikasi Super Admin.',
                        ],
                    ],
                    'shopeepay' => [
                        'name' => 'ShopeePay',
                        'short' => 'ShopeePay',
                        'display' => 'E-Wallet (ShopeePay)',
                        'category' => 'ewallet',
                        'category_label' => 'E-Wallet',
                        'type' => 'ewallet',
                        'account_number' => '0812-3456-7890',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#ee4d2d',
                        'badge' => 'Transfer ShopeePay',
                        'instructions' => [
                            'Buka aplikasi Shopee lalu masuk ke menu ShopeePay > Transfer.',
                            'Masukkan nomor ShopeePay tujuan di samping dan periksa nama penerima.',
                            'Kirim sesuai total pembayaran lalu screenshot bukti transfer berhasil.',
                            'Upload bukti pembayaran pada formulir di samping untuk verifikasi Super Admin.',
                        ],
                    ],
                    'gopay' => [
                        'name' => 'GoPay',
                        'short' => 'GoPay',
                        'display' => 'E-Wallet (GoPay)',
                        'category' => 'ewallet',
                        'category_label' => 'E-Wallet',
                        'type' => 'ewallet',
                        'account_number' => '0812-3456-7890',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#00aa13',
                        'badge' => 'Transfer GoPay',
                        'instructions' => [
                            'Buka aplikasi GoPay atau Gojek lalu pilih menu Transfer.',
                            'Masukkan nomor GoPay tujuan di samping dan pastikan atas nama sesuai.',
                            'Selesaikan transfer sesuai nominal tagihan lalu screenshot bukti berhasil.',
                            'Upload bukti pembayaran pada formulir di samping untuk verifikasi Super Admin.',
                        ],
                    ],
                    'ovo' => [
                        'name' => 'OVO',
                        'short' => 'OVO',
                        'display' => 'E-Wallet (OVO)',
                        'category' => 'ewallet',
                        'category_label' => 'E-Wallet',
                        'type' => 'ewallet',
                        'account_number' => '0812-3456-7890',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#4c3494',
                        'badge' => 'Transfer OVO',
                        'instructions' => [
                            'Buka aplikasi OVO lalu pilih menu Transfer > Ke Sesama OVO.',
                            'Masukkan nomor OVO tujuan di samping dan periksa nama penerima.',
                            'Transfer sesuai nominal tagihan lalu simpan screenshot bukti transfer.',
                            'Upload bukti pembayaran pada formulir di samping untuk verifikasi Super Admin.',
                        ],
                    ],
                ],
            ],
            'bank_transfer' => [
                'label' => 'Transfer Bank',
                'subtitle' => 'BRI, Mandiri, BNI, BCA',
                'channels' => [
                    'bri' => [
                        'name' => 'Bank BRI',
                        'short' => 'BRI',
                        'display' => 'Transfer Bank (BRI)',
                        'category' => 'bank_transfer',
                        'category_label' => 'Transfer Bank',
                        'type' => 'bank',
                        'account_number' => '0341-01-009876-50-2',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#00529c',
                        'badge' => 'BRImo / ATM BRI',
                        'instructions' => [
                            'Buka BRImo, Internet Banking BRI, atau datang ke ATM BRI terdekat.',
                            'Pilih Transfer ke Rekening BRI lalu masukkan nomor rekening tujuan di samping.',
                            'Transfer nominal pas sesuai tagihan lalu simpan struk / screenshot bukti transfer.',
                            'Upload foto bukti transfer di halaman ini untuk diverifikasi Super Admin.',
                        ],
                    ],
                    'mandiri' => [
                        'name' => 'Bank Mandiri',
                        'short' => 'Mandiri',
                        'display' => 'Transfer Bank (Mandiri)',
                        'category' => 'bank_transfer',
                        'category_label' => 'Transfer Bank',
                        'type' => 'bank',
                        'account_number' => '136-00-1890234-5',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#003d79',
                        'badge' => 'Livin\' by Mandiri / ATM',
                        'instructions' => [
                            'Buka aplikasi Livin\' by Mandiri atau ATM Mandiri.',
                            'Pilih Transfer Rupiah ke nomor rekening Mandiri tujuan di samping.',
                            'Transfer nominal pas sesuai tagihan lalu simpan screenshot resi berhasil.',
                            'Upload foto bukti transfer di halaman ini untuk diverifikasi Super Admin.',
                        ],
                    ],
                    'bni' => [
                        'name' => 'Bank BNI',
                        'short' => 'BNI',
                        'display' => 'Transfer Bank (BNI)',
                        'category' => 'bank_transfer',
                        'category_label' => 'Transfer Bank',
                        'type' => 'bank',
                        'account_number' => '0987-654-321',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#f15a23',
                        'badge' => 'wondr by BNI / ATM',
                        'instructions' => [
                            'Buka aplikasi wondr by BNI / BNI Mobile Banking atau ATM BNI.',
                            'Pilih Transfer ke Rekening BNI lalu masukkan nomor rekening tujuan di samping.',
                            'Transfer nominal pas sesuai tagihan lalu simpan bukti transaksi berhasil.',
                            'Upload foto bukti transfer di halaman ini untuk diverifikasi Super Admin.',
                        ],
                    ],
                    'bca' => [
                        'name' => 'Bank BCA',
                        'short' => 'BCA',
                        'display' => 'Transfer Bank (BCA)',
                        'category' => 'bank_transfer',
                        'category_label' => 'Transfer Bank',
                        'type' => 'bank',
                        'account_number' => '456-089-1234',
                        'account_name' => 'Platform E-Voting OSIS',
                        'accent' => '#0060af',
                        'badge' => 'myBCA / BCA mobile / ATM',
                        'instructions' => [
                            'Buka myBCA, BCA mobile, atau ATM BCA.',
                            'Pilih Transfer ke Rekening BCA lalu masukkan nomor rekening tujuan di samping.',
                            'Transfer nominal pas sesuai tagihan lalu screenshot bukti berhasil.',
                            'Upload foto bukti transfer di halaman ini untuk diverifikasi Super Admin.',
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function flatPaymentChannels(): array
    {
        $flat = [];
        foreach (self::paymentMethods() as $group) {
            foreach ($group['channels'] as $key => $info) {
                $flat[$key] = $info;
            }
        }
        return $flat;
    }

    public static function findChannel(?string $channel): array
    {
        $all = self::flatPaymentChannels();
        $key = strtolower((string) $channel);
        return $all[$key] ?? $all['qris'];
    }

    public function channelInfo(): array
    {
        return self::findChannel($this->payment_channel ?: 'qris');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function hasProof(): bool
    {
        return !empty($this->payment_proof);
    }

    public function proofUrl(): ?string
    {
        if (!$this->payment_proof) {
            return null;
        }
        return asset($this->payment_proof);
    }

    public function formattedAmount(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function election()
    {
        return $this->hasOne(Election::class);
    }
}
