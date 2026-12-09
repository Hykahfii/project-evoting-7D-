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
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $totalRevenue = Transaction::where('status', 'paid')->sum('amount');
            $pendingTxCount = Transaction::where('status', 'pending')->count();
            $paidTxCount = Transaction::where('status', 'paid')->count();
            $activeElectionsCount = Election::where('is_active', true)->count();
            $totalVotesAll = Vote::count();

            $recentTransactions = Transaction::with(['user', 'package'])
                ->latest('id')
                ->take(8)
                ->get();

            $elections = Election::with(['owner', 'package'])
                ->withCount(['candidates', 'voterTokens', 'votes'])
                ->latest('id')
                ->get();

            $packages = Package::orderBy('price')->get();

            return view('admin.dashboard', compact(
                'isSuperAdmin',
                'totalRevenue',
                'pendingTxCount',
                'paidTxCount',
                'activeElectionsCount',
                'totalVotesAll',
                'recentTransactions',
                'elections',
                'packages'
            ));
        }

        // Panitia Dashboard
        $election = $user->activeElection();
        $packages = Package::where('is_active', true)->orderBy('price')->get();

        $results = collect();
        $totalVotes = 0;
        $totalTokens = 0;
        $usedTokens = 0;
        $candidateCount = 0;
        $participationRate = 0;

        if ($election) {
            $candidates = Candidate::where('election_id', $election->id)
                ->withCount('votes')
                ->orderBy('number')
                ->get();

            $candidateCount = $candidates->count();
            $totalVotes = $candidates->sum('votes_count');
            $totalTokens = VoterToken::where('election_id', $election->id)->count();
            $usedTokens = VoterToken::where('election_id', $election->id)->where('is_used', true)->count();
            $participationRate = $totalTokens > 0 ? round(($usedTokens / $totalTokens) * 100, 1) : 0;

            $results = $candidates->map(function ($c) use ($totalVotes) {
                $c->percentage = $totalVotes > 0 ? round(($c->votes_count / $totalVotes) * 100, 1) : 0;
                return $c;
            })->sortByDesc('votes_count')->values();
        }

        return view('admin.dashboard', compact(
            'isSuperAdmin',
            'election',
            'packages',
            'results',
            'totalVotes',
            'totalTokens',
            'usedTokens',
            'candidateCount',
            'participationRate'
        ));
    }
}
