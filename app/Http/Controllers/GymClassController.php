<?php

namespace App\Http\Controllers;

use App\Models\GymClass;
use App\Models\Trainer;
use Illuminate\Http\Request;


class GymClassController extends Controller
{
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
        $search = trim((string) $request->query('q', ''));

        $classes = GymClass::query()
            ->with('trainer')
            ->withCount('members')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderByRaw("
                CASE day_of_week
                    WHEN 'saturday' THEN 1
                    WHEN 'sunday' THEN 2
                    WHEN 'monday' THEN 3
                    WHEN 'tuesday' THEN 4
                    WHEN 'wednesday' THEN 5
                    WHEN 'thursday' THEN 6
                    WHEN 'friday' THEN 7
                    ELSE 8
                END
            ")
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('gym_classes.index', [
            'classes' => $classes,
            'search'  => $search,
            'days'    => self::DAYS,
        ]);
    }

    public function create()
    {
        return view('gym_classes.form', [
            'class' => new GymClass([
                'is_active' => true,
                'capacity' => 20,
            ]),
            'trainers' => Trainer::where('is_active', true)
                ->orderBy('name')
                ->get(),
            'days' => self::DAYS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        GymClass::create($data);

        return redirect()
            ->route('gym.classes')
            ->with('success', 'تمت إضافة الحصة بنجاح');
    }

    public function edit(GymClass $class)
    {
        return view('gym_classes.form', [
            'class' => $class,
            'trainers' => Trainer::orderBy('name')->get(),
            'days' => self::DAYS,
        ]);
    }

    public function update(Request $request, GymClass $class)
    {
        $data = $this->validated($request);

        $class->update($data);

        return redirect()
            ->route('gym.classes')
            ->with('success', 'تم تحديث الحصة بنجاح');
    }

    public function destroy(GymClass $class)
    {
        $class->members()->detach();

        $class->delete();

        return redirect()
            ->route('gym.classes')
            ->with('success', 'تم حذف الحصة بنجاح');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'trainer_id' => [
                'nullable',
                'exists:trainers,id',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],

            'day_of_week' => [
                'required',
                'in:' . implode(',', array_keys(self::DAYS)),
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'is_active' => [
                'required',
                'in:0,1',
            ],
        ]);

        $data['is_active'] = (bool) $data['is_active'];

        return $data;
    }
}
