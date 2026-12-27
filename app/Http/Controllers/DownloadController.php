<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PDF;

class DownloadController extends Controller
{
    public function pdf(Request $request, Certificate $certificate): Response
    {
        $this->authorize('pdf', $certificate);

        $pdf = PDF::loadView('certificates.pdf', [
            'certificate' => $certificate,
        ]);

        return $pdf->download('certificate.file');
    }
}
