<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'plans' => MembershipPlan::where('is_active', true)->orderBy('price')->get(),
        ]);
    }
}
