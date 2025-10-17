<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use thiagoalessio\TesseractOCR\TesseractOCR;

class HiringController extends Controller
{
    public function personalInfo()
    {
        return view('hiring.step1');
    }

    public function storePersonalInfo(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email',
            'contact'  => 'required',
        ]);

        session([
            'applicant_name'    => $request->fullname,
            'applicant_email'   => $request->email,
            'applicant_contact' => $request->contact,
        ]);

        return redirect()->route('step2');
    }

    public function education()
    {
        return view('hiring.step2');
    }

    public function checkEducation(Request $request)
    {
        $request->validate([
            'degree' => 'required|string',
            'tor'    => 'required|mimes:pdf|max:5120',
        ]);

        $file = $request->file('tor');
        $path = $file->getRealPath();

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($path);
            $text = strtolower($pdf->getText());

            // Kung walang text (scanned PDF), gagamit tayo ng OCR
            if (trim($text) === '') {
                $imagePath = storage_path('app/public/temp_tor_page.jpg');

                // Convert first page of PDF to image using Imagick
                $imagick = new \Imagick();
                $imagick->setResolution(300, 300);
                $imagick->readImage($path . '[0]'); // first page lang
                $imagick->setImageFormat('jpg');
                $imagick->writeImage($imagePath);
                $imagick->clear();
                $imagick->destroy();

                // Run OCR
                $ocrText = (new TesseractOCR($imagePath))
                    ->lang('eng')
                    ->run();

                $text = strtolower($ocrText);
            }

            // Debugging: i-check muna output kung kailangan
            // dd($text);

            if (strpos($text, 'master') !== false) {
                return redirect()->route('step3')->with('success', '✅ Qualified! Masteral degree detected. Proceed to next step.');
            } elseif (strpos($text, 'bachelor') !== false) {
                return back()->with('error', '❌ Not qualified. Bachelor degree detected. Masteral required.');
            } else {
                return back()->with('error', '⚠️ Unable to determine qualification. Please ensure your TOR is readable.');
            }

        } catch (\Exception $e) {
            return back()->with('error', '⚠️ Error reading PDF: ' . $e->getMessage());
        }
    }

    public function experience()
    {
        return view('hiring.step3');
    }
}
