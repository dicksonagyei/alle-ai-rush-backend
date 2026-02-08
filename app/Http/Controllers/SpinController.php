<?php

namespace App\Http\Controllers;

use App\Models\Spin;
use App\Services\SpinService;
use Illuminate\Http\Request;

class SpinController extends Controller
{
    public function start(Request $request, SpinService $spins)
    {
        $data = $request->validate([
            'use_extra_spin' => 'nullable|boolean',
        ]);

        $spin = $spins->startSpin(
            $request->user(),
            $request->ip(),
            (bool) ($data['use_extra_spin'] ?? false)
        );

        return response()->json(['spin' => $spin]);
    }

    public function claim(Request $request, Spin $spin, SpinService $spins)
    {
        if ($spin->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $claimed = $spins->claimSpin($spin);
        return response()->json(['spin' => $claimed->load('prize')]);
    }

    public function history(Request $request)
    {
        $spins = Spin::query()
            ->where('user_id', $request->user()->id)
            ->with('prize')
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($spins);
    }
}
