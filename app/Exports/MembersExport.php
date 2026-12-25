<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class MembersExport extends StringValueBinder implements FromQuery, WithHeadings, WithMapping, WithCustomValueBinder, ShouldAutoSize
{
    public function __construct(private string $search = '')
    {
    }

    public function query()
    {
        $search = $this->search;

        return Member::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    public function headings(): array
    {
        return ['first_name', 'last_name', 'phone', 'email', 'gender', 'birth_date', 'status'];
    }

    public function map($member): array
    {
        return [
            $member->first_name,
            $member->last_name,
            $member->phone,
            $member->email,
            $member->gender,
            $member->birth_date?->format('Y-m-d'),
            $member->status,
        ];
    }
}
