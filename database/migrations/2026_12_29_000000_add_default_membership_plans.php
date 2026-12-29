<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('membership_plans')->exists()) {
            return;
        }

        foreach ([['اشتراك شهري', 30, 100], ['اشتراك 3 أشهر', 90, 270], ['اشتراك سنوي', 365, 900]] as [$name, $days, $price]) {
            DB::table('membership_plans')->insert([
                'name' => $name,
                'duration_in_days' => $days,
                'price' => $price,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
    }
};
