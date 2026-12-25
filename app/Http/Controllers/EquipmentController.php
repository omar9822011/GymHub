<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public const STATUSES = [
        'working'        => 'شغّال',
        'maintenance'    => 'تحت الصيانة',
        'out_of_service' => 'خارج الخدمة',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status');

        $items = Equipment::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists($status, self::STATUSES), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('equipment.index', [
            'items'    => $items,
            'search'   => $search,
            'status'   => $status,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create()
    {
        return view('equipment.form', [
            'item'     => new Equipment(['status' => 'working']),
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        Equipment::create($this->validated($request));

        return redirect()->route('gym.equipment')->with('success', 'تمت إضافة الجهاز بنجاح');
    }

    public function edit(Equipment $item)
    {
        return view('equipment.form', [
            'item'     => $item,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Equipment $item)
    {
        $item->update($this->validated($request));

        return redirect()->route('gym.equipment')->with('success', 'تم تحديث بيانات الجهاز');
    }

    public function destroy(Equipment $item)
    {
        $item->delete();

        return redirect()->route('gym.equipment')->with('success', 'تم حذف الجهاز');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'type'                  => ['nullable', 'string', 'max:255'],
            'serial_number'         => ['nullable', 'string', 'max:255'],
            'purchase_date'         => ['nullable', 'date'],
            'status'                => ['required', 'in:' . implode(',', array_keys(self::STATUSES))],
            'last_maintenance_date' => ['nullable', 'date'],
            'next_maintenance_date' => ['nullable', 'date', 'after_or_equal:last_maintenance_date'],
            'notes'                 => ['nullable', 'string'],
        ]);
    }
}