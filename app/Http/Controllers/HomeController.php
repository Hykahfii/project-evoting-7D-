<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->orderBy('price')->get();
        $activeElection = Election::with('package')
            ->withCount(['candidates', 'voterTokens', 'votes'])
            ->where('is_active', true)
            ->latest('id')
            ->first();

        $userElection = Auth::check() ? Auth::user()->activeElection() : null;

        return view('landing.home', compact('packages', 'activeElection', 'userElection'));
    }
}
