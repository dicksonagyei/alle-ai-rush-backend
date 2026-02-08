<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $referrals = Referral::query()
            ->where('referrer_user_id', $request->user()->id)
            ->with('referred:id,email')
            ->orderByDesc('id')
            ->get();

        return response()->json(['referrals' => $referrals]);
    }
}
