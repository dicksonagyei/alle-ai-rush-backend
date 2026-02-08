<?php

namespace App\Services;

use App\Models\Prize;

class PrizeService
{
    /**
     * @return Prize
     */
    public function pickPrize(): Prize
    {
        $prizes = Prize::query()->orderBy('id')->get();
        $total = $prizes->sum('probability');
        $rand = (mt_rand() / mt_getrandmax()) * $total;

        $cumulative = 0.0;
        foreach ($prizes as $prize) {
            $cumulative += (float) $prize->probability;
            if ($rand <= $cumulative) {
                return $prize;
            }
        }

        return $prizes->last();
    }
}
