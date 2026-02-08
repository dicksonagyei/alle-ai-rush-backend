<?php

namespace Database\Seeders;

use App\Models\Prize;
use App\Models\PrizeInventory;
use Illuminate\Database\Seeder;

class PrizeSeeder extends Seeder
{
    public function run(): void
    {
        $prizes = [
            ['code' => 'AZURE_50', 'name' => '$50 Azure Compute Credits', 'type' => 'credit', 'probability' => 20.0, 'value' => '50'],
            ['code' => 'AZURE_100', 'name' => '$100 Azure Compute Credits', 'type' => 'credit', 'probability' => 15.0, 'value' => '100'],
            ['code' => 'EMAIL_10K_A', 'name' => '10k Email Credits', 'type' => 'credit', 'probability' => 10.0, 'value' => '10000'],
            ['code' => 'EMAIL_10K_B', 'name' => '10k Email Credits', 'type' => 'credit', 'probability' => 10.0, 'value' => '10000'],
            ['code' => 'EMAIL_1M', 'name' => '1M Email Credits', 'type' => 'credit', 'probability' => 1.0, 'value' => '1000000'],
            ['code' => 'PREMIUM_1M', 'name' => '1 Month Alle-AI Premium', 'type' => 'subscription', 'probability' => 15.0, 'value' => '1_month'],
            ['code' => 'PREMIUM_3M', 'name' => '3 Months Alle-AI Premium', 'type' => 'subscription', 'probability' => 7.0, 'value' => '3_months'],
            ['code' => 'API_BONUS', 'name' => 'API / Token Bonus Pack', 'type' => 'credit', 'probability' => 10.0, 'value' => 'api_bonus_pack'],
            ['code' => 'EXTRA_SPIN', 'name' => 'Extra Spin (Referral Unlock Only)', 'type' => 'extra_spin', 'probability' => 10.0, 'value' => '1'],
            ['code' => 'PREMIUM_LIFE', 'name' => 'Lifetime Alle-AI Premium', 'type' => 'subscription', 'probability' => 0.9, 'value' => 'lifetime'],
            ['code' => 'CASH_10', 'name' => '$10 Cash Prize', 'type' => 'cash', 'probability' => 0.1, 'value' => '10'],
            ['code' => 'CASH_100', 'name' => '$100 Cash Prize', 'type' => 'cash', 'probability' => 0.01, 'value' => '100'],
        ];

        foreach ($prizes as $data) {
            $prize = Prize::query()->create($data);

            if ($data['code'] === 'CASH_100') {
                PrizeInventory::query()->create([
                    'prize_id' => $prize->id,
                    'total_cap' => 1,
                    'remaining' => 1,
                ]);
            }

            if ($data['code'] === 'PREMIUM_LIFE') {
                PrizeInventory::query()->create([
                    'prize_id' => $prize->id,
                    'total_cap' => 5,
                    'remaining' => 5,
                ]);
            }
        }
    }
}
