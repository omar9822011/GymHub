<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\GymClass;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\Trainer;
use Illuminate\Database\Seeder;

class GymSeeder extends Seeder
{
    public function run(): void
    {
        $monthly = MembershipPlan::create([
            'name' => 'اشتراك شهري',
            'duration_in_days' => 30,
            'price' => 100,
        ]);
        $quarterly = MembershipPlan::create([
            'name' => 'اشتراك 3 أشهر',
            'duration_in_days' => 90,
            'price' => 270,
        ]);
        $yearly = MembershipPlan::create([
            'name' => 'اشتراك سنوي',
            'duration_in_days' => 365,
            'price' => 900,
        ]);

        $trainer1 = Trainer::create([
            'name' => 'خالد حسن',
            'phone' => '0599111111',
            'specialty' => 'كمال أجسام',
            'hire_date' => now()->subYear(),
            'salary' => 1500,
        ]);
        $trainer2 = Trainer::create([
            'name' => 'سارة محمود',
            'phone' => '0599222222',
            'specialty' => 'زومبا ويوغا',
            'hire_date' => now()->subMonths(6),
            'salary' => 1400,
        ]);

        $ahmad = Member::create([
            'first_name' => 'أحمد', 'last_name' => 'علي',
            'phone' => '0599000001', 'gender' => 'male',
        ]);
        $lina = Member::create([
            'first_name' => 'لينا', 'last_name' => 'يوسف',
            'phone' => '0599000002', 'gender' => 'female',
        ]);
        $omar = Member::create([
            'first_name' => 'عمر', 'last_name' => 'سعيد',
            'phone' => '0599000003', 'gender' => 'male',
        ]);

        $subscribe = function (Member $member, MembershipPlan $plan) {
            $subscription = Subscription::create([
                'member_id' => $member->id,
                'membership_plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays($plan->duration_in_days),
                'price' => $plan->price,
                'status' => 'active',
            ]);

            Payment::create([
                'subscription_id' => $subscription->id,
                'amount' => $plan->price,
                'method' => 'cash',
            ]);
        };

        $subscribe($ahmad, $monthly);
        $subscribe($lina, $quarterly);
        $subscribe($omar, $yearly);

        Attendance::create(['member_id' => $ahmad->id, 'check_in_at' => now()->subHours(3), 'check_out_at' => now()->subHour()]);
        Attendance::create(['member_id' => $lina->id, 'check_in_at' => now()->subHour()]);

        $zumba = GymClass::create([
            'trainer_id' => $trainer2->id,
            'name' => 'زومبا',
            'capacity' => 15,
            'day_of_week' => 'sunday',
            'start_time' => '18:00',
            'end_time' => '19:00',
        ]);
        $yoga = GymClass::create([
            'trainer_id' => $trainer2->id,
            'name' => 'يوغا',
            'capacity' => 10,
            'day_of_week' => 'tuesday',
            'start_time' => '17:00',
            'end_time' => '18:00',
        ]);

        $zumba->members()->attach([$lina->id, $ahmad->id]);
        $yoga->members()->attach($lina->id);
    }
}
