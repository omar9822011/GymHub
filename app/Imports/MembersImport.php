<?php

namespace App\Imports;

use App\Models\Member;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class MembersImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;
    public int $failed = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $data = [];
            foreach (['first_name', 'last_name', 'phone', 'email', 'gender', 'birth_date', 'status'] as $key) {
                $value = trim((string) ($row[$key] ?? ''));
                $data[$key] = $value === '' ? null : $value;
            }

            if (! array_filter($data)) {
                continue;
            }

            if (is_numeric($data['birth_date'])) {
                $data['birth_date'] = Date::excelToDateTimeObject((float) $data['birth_date'])->format('Y-m-d');
            }
            $data['status'] ??= 'active';

            $validator = Validator::make($data, [
                'first_name' => ['required', 'max:100'],
                'last_name'  => ['required', 'max:100'],
                'phone'      => ['required', 'max:20', 'unique:members,phone'],
                'email'      => ['nullable', 'email', 'max:255', 'unique:members,email'],
                'gender'     => ['nullable', 'in:male,female'],
                'birth_date' => ['nullable', 'date', 'before:today'],
                'status'     => ['required', 'in:active,inactive'],
            ]);

            if ($validator->fails()) {
                $this->failed++;
                Log::warning('Member import: row ' . ($index + 2) . ' rejected', [
                    'errors' => $validator->errors()->all(),
                    'row'    => $data,
                ]);
                continue;
            }

            try {
                Member::create(array_filter($data, fn ($value) => $value !== null));
                $this->imported++;
            } catch (\Illuminate\Database\QueryException $e) {
                $this->failed++;
                Log::warning('Member import: row ' . ($index + 2) . ' rejected', ['errors' => [$e->getMessage()]]);
            }
        }
    }
}
