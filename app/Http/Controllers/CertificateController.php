<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'academy_name' => 'required|string|max:255',
            'certificate_id' => 'required|string|unique:certificates,certificate_id',
            'state' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'plan' => 'nullable|string|max:255',
            'issue_date' => 'required|date',
        ]);


        $certificate = new Certificate();
        $certificate->academy_name = $request->academy_name;
        $certificate->certificate_id = $request->certificate_id;
        $certificate->state = $request->state;
        $certificate->contact_person = $request->contact_person;
        $certificate->plan = $request->plan;
        $certificate->issue_date = $request->issue_date;
        $certificate->save();



        return back()->with('success', 'Certificate stored successfully.');
    }

    public function download($id)
    {
        $certificate = Certificate::findOrFail($id);

        $pdf = Pdf::loadView('pdf.certificate', compact('certificate'));
        return $pdf->download('AfriSportPro-Certificate-'.$certificate->certificate_id.'.pdf');
    }

    public function verify(Request $request)
    {
        $id = $request->query('certificate_id', $request->input('certificate_id'));
        $certificate = Certificate::where('certificate_id', $id)->first();

        if ($certificate) {
            return view('verify', ['result' => $certificate]);
        }

        return view('verify', ['result' => 'not_found']);
    }

    public function showVerificationForm()
    {
        return view('verify');
    }

}
