<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public const LEVELS = [
        'beginner'     => 'مبتدئ',
        'intermediate' => 'متوسط',
        'advanced'     => 'متقدم',
    ];

    public const DAYS = [
        'saturday'  => 'السبت',
        'sunday'    => 'الأحد',
        'monday'    => 'الاثنين',
        'tuesday'   => 'الثلاثاء',
        'wednesday' => 'الأربعاء',
        'thursday'  => 'الخميس',
        'friday'    => 'الجمعة',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $plans = WorkoutPlan::query()
            ->with('trainer')
            ->withCount('exercises')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('goal', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('workout_plans.index', [
            'plans'  => $plans,
            'search' => $search,
            'levels' => self::LEVELS,
        ]);
    }

    public function create()
    {
        return view('workout_plans.form', [
            'plan'      => new WorkoutPlan(['is_active' => true, 'level' => 'beginner']),
            'trainers'  => Trainer::where('is_active', true)->orderBy('name')->get(),
            'levels'    => self::LEVELS,
            'days'      => self::DAYS,
            'exercises' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        [$planData, $exercises] = $this->validated($request);

        $plan = WorkoutPlan::create($planData);
        $plan->exercises()->createMany($exercises);

        return redirect()->route('gym.workouts')->with('success', 'تمت إضافة الخطة بنجاح');
    }

    public function edit(WorkoutPlan $plan)
    {
        return view('workout_plans.form', [
            'plan'      => $plan,
            'trainers'  => Trainer::orderBy('name')->get(),
            'levels'    => self::LEVELS,
            'days'      => self::DAYS,
            'exercises' => $plan->exercises()->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, WorkoutPlan $plan)
    {
        [$planData, $exercises] = $this->validated($request);

        $plan->update($planData);
        $plan->exercises()->delete();
        $plan->exercises()->createMany($exercises);

        return redirect()->route('gym.workouts')->with('success', 'تم تحديث الخطة');
    }

    public function destroy(WorkoutPlan $plan)
    {
        $plan->delete();

        return redirect()->route('gym.workouts')->with('success', 'تم حذف الخطة');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'trainer_id'  => ['nullable', 'exists:trainers,id'],
            'description' => ['nullable', 'string'],
            'level'       => ['required', 'in:' . implode(',', array_keys(self::LEVELS))],
            'goal'        => ['nullable', 'string', 'max:255'],
            'is_active'   => ['required', 'in:0,1'],

            'exercises'               => ['nullable', 'array'],
            'exercises.*.name'        => ['nullable', 'string', 'max:255'],
            'exercises.*.day'         => ['nullable', 'in:' . implode(',', array_keys(self::DAYS))],
            'exercises.*.sets'        => ['nullable', 'integer', 'min:1', 'max:100'],
            'exercises.*.reps'        => ['nullable', 'integer', 'min:1', 'max:1000'],
            'exercises.*.notes'       => ['nullable', 'string'],
        ]);

        $exercises = collect($data['exercises'] ?? [])
            ->filter(fn ($row) => filled($row['name'] ?? null))
            ->map(fn ($row) => [
                'name'  => $row['name'],
                'day'   => $row['day'] ?? null,
                'sets'  => $row['sets'] ?? 3,
                'reps'  => $row['reps'] ?? 10,
                'notes' => $row['notes'] ?? null,
            ])
            ->values()
            ->all();

        unset($data['exercises']);
        $data['is_active'] = (bool) $data['is_active'];

        return [$data, $exercises];
    }
}