<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Storage;

class EducationScreeningController extends Controller
{
    public function index()
    {
        return view('education');
    }

    public function checkQualification(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'tor' => 'required|mimes:pdf|max:5120', // 5MB max
        ]);

        // Store file temporarily
        $file = $request->file('tor');
        $path = $file->store('applicants_tor'); 
        $fullPath = storage_path('app/' . $path);

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($fullPath);
            $text = strtolower($pdf->getText());

            if (strpos($text, 'bachelor') !== false) {
                return back()->with('error', '❌ Applicant not qualified. Bachelor degree detected. Masteral required.');
            } elseif (strpos($text, 'master') !== false) {
                return back()->with('success', '✅ Applicant qualified! Masteral degree detected.');
            } else {
                return back()->with('error', '⚠️ Unable to determine qualification. Please check the TOR content.');
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Error reading PDF: ' . $e->getMessage());
        }
    }
}
