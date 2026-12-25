<?php

namespace App\Http\Controllers;

use App\Exports\MembersExport;
use App\Imports\MembersImport;
use App\Notifications\MembersImported;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class MemberExcelController extends Controller
{
    public function export(Request $request)
    {
        $search = trim((string) $request->query('q'));

        return Excel::download(new MembersExport($search), 'members.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120']]);

        $import = new MembersImport;

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            Log::error('Member import failed: ' . $e->getMessage());

            return back()->with('error', 'تعذّر استيراد الملف');
        }

        $request->user()->notify(new MembersImported($import->imported, $import->failed));

        return back()->with('success', __('تم استيراد :count سجل، ورُفض :failed', [
            'count'  => $import->imported,
            'failed' => $import->failed,
        ]));
    }
}
