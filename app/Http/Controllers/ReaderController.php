<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function index()
    {
        return view('reader');
    }

    public function pdfRead(Request $request)
    {
        $pdfFile = $request->file('pdf');
        $duty = $request->duty;
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($pdfFile);
        $text = $pdf->getText();
        echo $text;
    }
}
