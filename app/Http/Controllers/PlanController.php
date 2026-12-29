<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'plans' => ['required', 'array'],
            'plans.*.name' => ['required', 'string', 'max:255'],
            'plans.*.price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'plans.*.duration_in_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'plans.*.is_active' => ['required', 'boolean'],
        ]);

        foreach ($data['plans'] as $id => $values) {
            MembershipPlan::findOrFail($id)->update($values);
        }

        return redirect()->route('gym.settings')->with('success', app()->getLocale() === 'ar' ? 'تم حفظ الباقات' : 'Plans saved');
    }
}
