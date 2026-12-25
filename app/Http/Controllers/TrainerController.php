<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $trainers = Trainer::query()
            ->withCount('gymClasses')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainers.index', compact('trainers', 'search'));
    }

    public function create()
    {
        return view('trainers.form', [
            'trainer' => new Trainer(['is_active' => true]),
        ]);
    }

    public function store(Request $request)
    {
        Trainer::create($this->validated($request));

        return redirect()->route('gym.trainers')->with('success', 'تمت إضافة المدرب بنجاح');
    }

    public function edit(Trainer $trainer)
    {
        return view('trainers.form', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $trainer->update($this->validated($request));

        return redirect()->route('gym.trainers')->with('success', 'تم تحديث بيانات المدرب');
    }

    public function destroy(Trainer $trainer)
    {
        try {
            $trainer->delete();
        } catch (QueryException $e) {
            return redirect()->route('gym.trainers')
                ->with('error', 'لا يمكن حذف هذا المدرب لأنه مرتبط بسجلات أخرى');
        }

        return redirect()->route('gym.trainers')->with('success', 'تم حذف المدرب');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'email'     => ['nullable', 'email', 'max:255'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'hire_date' => ['nullable', 'date'],
            'salary'    => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        $data['is_active'] = (bool) $data['is_active'];

        return $data;
    }
}