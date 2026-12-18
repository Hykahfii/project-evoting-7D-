<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\Vote;
use App\Models\VoterToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // =====================================
    // DASHBOARD UTAMA
    // =====================================

    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        // =====================================
        // TANGGAL DAN TAHUN BERJALAN
        // =====================================

        $currentYear = now()->year;

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        // =====================================
        // PENJUALAN DINAMIS SEMUA PAKET
        // =====================================

        // Omzet setiap paket bulan ini
        $monthlySalesByPackage = Transaction::where('status', 'paid')
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->selectRaw('package_id, SUM(amount) as total')
            ->groupBy('package_id')
            ->pluck('total', 'package_id');

        // Jumlah transaksi setiap paket bulan ini
        $packageSales = Transaction::where('status', 'paid')
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->selectRaw('package_id, COUNT(*) as total')
            ->groupBy('package_id')
            ->pluck('total', 'package_id');

        // Ambil seluruh paket dari database
        $salesPackages = Package::orderBy('price')
            ->orderBy('id')
            ->get();

        // Siapkan data omzet dan transaksi setiap paket
        $salesPackages->each(function ($package) use (
            $monthlySalesByPackage,
            $packageSales
        ) {
            $package->monthly_revenue = (int) (
                $monthlySalesByPackage[$package->id] ?? 0
            );

            $package->monthly_transactions = (int) (
                $packageSales[$package->id] ?? 0
            );
        });

        // Total omzet seluruh paket bulan ini
        $monthlyTotalRevenue = Transaction::where('status', 'paid')
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->sum('amount');

        // =====================================
        // DATA GRAFIK DONAT PAKET TERLARIS
        // =====================================

        $packageChartLabels = [];
        $packageChartData = [];

        foreach ($salesPackages as $package) {
            $packageChartLabels[] = $package->name;

            $packageChartData[] = (int) (
                $packageSales[$package->id] ?? 0
            );
        }

        // =====================================
        // DATA GRAFIK BATANG TRANSAKSI BULANAN
        // =====================================

        $monthlyChartLabels = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];

        // Ambil transaksi lunas berdasarkan tahun berjalan
        $monthlyPackageTransactions = Transaction::where('status', 'paid')
            ->whereYear('paid_at', $currentYear)
            ->selectRaw('package_id, MONTH(paid_at) as month_number, COUNT(*) as total')
            ->groupBy('package_id', 'month_number')
            ->get();

        // Kelompokkan transaksi berdasarkan package_id
        $transactionsByPackage = $monthlyPackageTransactions
            ->groupBy('package_id');

        // Warna dinamis paket
        $packageColors = [
            '#3B82F6',
            '#20C997',
            '#F59E0B',
            '#EF4444',
            '#8B5CF6',
            '#06B6D4',
            '#EC4899',
            '#64748B',
            '#F97316',
            '#14B8A6',
            '#A855F7',
            '#E11D48',
        ];

        // Dataset otomatis mengikuti seluruh paket database
        $monthlyPackageChartDatasets = [];

        foreach ($salesPackages as $index => $package) {

            // Siapkan 12 bulan dengan nilai awal 0
            $monthlyData = array_fill(0, 12, 0);

            // Ambil transaksi paket yang sedang diproses
            $packageTransactions = $transactionsByPackage->get(
                $package->id,
                collect()
            );

            foreach ($packageTransactions as $transaction) {

                $monthIndex = (int) $transaction->month_number - 1;

                if ($monthIndex >= 0 && $monthIndex < 12) {
                    $monthlyData[$monthIndex] = (int) $transaction->total;
                }
            }

            $color = $packageColors[
                $index % count($packageColors)
            ];

            $monthlyPackageChartDatasets[] = [
                'label' => $package->name,
                'data' => $monthlyData,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'borderWidth' => 1,
            ];
        }

        // =====================================
        // 5 TRANSAKSI PAKET TERBARU
        // =====================================

        $recentTransactions = Transaction::with([
            'user',
            'package'
        ])
            ->latest('id')
            ->take(5)
            ->get();

        // =====================================
        // DASHBOARD SUPER ADMIN
        // =====================================

        if ($isSuperAdmin) {

            $totalRevenue = Transaction::where('status', 'paid')
                ->sum('amount');

            $pendingTxCount = Transaction::where('status', 'pending')
                ->count();

            $paidTxCount = Transaction::where('status', 'paid')
                ->count();

            $activeElectionsCount = Election::where('is_active', true)
                ->count();

            $totalVotesAll = Vote::count();

            $elections = Election::with([
                'owner',
                'package'
            ])
                ->withCount([
                    'candidates',
                    'voterTokens',
                    'votes'
                ])
                ->latest('id')
                ->get();

            $packages = Package::orderBy('price')
                ->orderBy('id')
                ->get();

            return view('admin.dashboard', compact(
                'isSuperAdmin',
                'totalRevenue',
                'pendingTxCount',
                'paidTxCount',
                'activeElectionsCount',
                'totalVotesAll',
                'monthlyTotalRevenue',
                'salesPackages',
                'packageChartLabels',
                'packageChartData',
                'monthlyChartLabels',
                'monthlyPackageChartDatasets',
                'recentTransactions',
                'elections',
                'packages'
            ));
        }

        // =====================================
        // DASHBOARD PANITIA
        // =====================================

        $election = $user->activeElection();

        $packages = Package::where('is_active', true)
            ->orderBy('price')
            ->orderBy('id')
            ->get();

        $results = collect();

        $totalVotes = 0;
        $totalTokens = 0;
        $usedTokens = 0;
        $candidateCount = 0;
        $participationRate = 0;

        // =====================================
        // DATA PEMILIHAN PANITIA
        // =====================================

        if ($election) {

            $candidates = Candidate::where('election_id', $election->id)
                ->withCount('votes')
                ->orderBy('number')
                ->get();

            $candidateCount = $candidates->count();

            $totalVotes = $candidates->sum('votes_count');

            $totalTokens = VoterToken::where(
                'election_id',
                $election->id
            )->count();

            $usedTokens = VoterToken::where(
                'election_id',
                $election->id
            )
                ->where('is_used', true)
                ->count();

            $participationRate = $totalTokens > 0
                ? round(($usedTokens / $totalTokens) * 100, 1)
                : 0;

            $results = $candidates->map(function ($c) use ($totalVotes) {

                $c->percentage = $totalVotes > 0
                    ? round(($c->votes_count / $totalVotes) * 100, 1)
                    : 0;

                return $c;

            })->sortByDesc('votes_count')->values();
        }

        // =====================================
        // KIRIM DATA DASHBOARD PANITIA
        // =====================================

        return view('admin.dashboard', compact(
            'isSuperAdmin',
            'election',
            'packages',
            'results',
            'totalVotes',
            'totalTokens',
            'usedTokens',
            'candidateCount',
            'participationRate',
            'salesPackages',
            'monthlyTotalRevenue',
            'packageChartLabels',
            'packageChartData',
            'monthlyChartLabels',
            'monthlyPackageChartDatasets',
            'recentTransactions'
        ));
    }

    // =====================================
    // RIWAYAT PENJUALAN DINAMIS
    // =====================================

    public function salesHistory(Request $request, $paket)
    {
        if ($paket === 'semua') {

            $packageName = 'Semua Paket';
            $selectedPackage = null;

        } else {

            $selectedPackage = Package::where('slug', $paket)
                ->firstOrFail();

            $packageName = $selectedPackage->name;
        }

        $filters = $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $year = $filters['year'] ?? now()->year;
        $month = $filters['month'] ?? null;

        $query = Transaction::with([
            'user',
            'package'
        ])
            ->where('status', 'paid')
            ->whereYear('paid_at', $year);

        if ($selectedPackage) {
            $query->where('package_id', $selectedPackage->id);
        }

        if ($month !== null) {
            $query->whereMonth('paid_at', $month);
        }

        $totalSales = (clone $query)->sum('amount');

        $totalTransactions = (clone $query)->count();

        $transactions = $query
            ->latest('paid_at')
            ->get();

        return view('admin.penjualan.index', compact(
            'paket',
            'packageName',
            'selectedPackage',
            'year',
            'month',
            'totalSales',
            'totalTransactions',
            'transactions'
        ));
    }
}
