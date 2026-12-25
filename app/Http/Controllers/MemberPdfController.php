<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class MemberPdfController extends Controller
{
    public function __invoke(Request $request, Member $member)
    {
        $member->load('subscriptions.membershipPlan');

        $pdf = new Mpdf([
            'tempDir'          => storage_path('app/mpdf'),
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ]);
        $pdf->SetDirectionality(app()->getLocale() === 'ar' ? 'rtl' : 'ltr');
        $pdf->WriteHTML(view('members.pdf', compact('member'))->render());

        $name = "member-{$member->id}.pdf";
        $type = $request->boolean('download') ? 'attachment' : 'inline';

        return response($pdf->Output($name, Destination::STRING_RETURN), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "{$type}; filename=\"{$name}\"",
        ]);
    }
}
