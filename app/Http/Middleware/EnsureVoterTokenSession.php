<?php

namespace App\Http\Middleware;

use App\Models\Election;
use App\Models\VoterToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureVoterTokenSession
{
    public function handle(Request $request, Closure $next): Response
    {
        // Panitia atau Super Admin yang login email/password bisa langsung masuk
        if (Auth::check() && Auth::user()->canViewLiveResults()) {
            return $next($request);
        }

        // Akses via Token Panitia (berkali-kali pakai)
        if ($request->session()->get('voting_role') === 'panitia_token') {
            $electionId = $request->session()->get('election_id');
            if ($electionId && Election::where('id', $electionId)->where('is_active', true)->exists()) {
                return $next($request);
            }
        }

        // Akses via Token Peserta (1x pakai)
        if ($request->session()->get('voting_role') === 'voter') {
            $tokenId = $request->session()->get('voter_token_id');
            $voterToken = $tokenId ? VoterToken::find($tokenId) : null;

            if ($voterToken && !$voterToken->is_used) {
                return $next($request);
            }

            // Token sudah dipakai -> bersihkan sesi
            $request->session()->forget([
                'voting_role',
                'voter_token_id',
                'election_id',
                'active_token_code',
                'voter_name',
                'voter_kelas',
            ]);

            return redirect()->route('voter.gate')
                ->with('error', 'Token peserta tersebut sudah digunakan untuk memilih (1x pakai).');
        }

        return redirect()->route('voter.gate')
            ->with('info', 'Silakan masukkan kode token dari panitia terlebih dahulu untuk mengakses ruang pemilihan.');
    }
}
