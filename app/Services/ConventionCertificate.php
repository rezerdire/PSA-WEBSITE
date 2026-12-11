<?php

namespace App\Services;

use App\Models\ConventionAttendee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class ConventionCertificate
{
    public function create(ConventionAttendee $attendee, bool $preview): Response
    {
        $middle = trim((string) $attendee->middle_name);
        $name = implode(' ', array_filter([$attendee->first_name, $middle !== '' ? mb_strtoupper(mb_substr($middle, 0, 1)).'.' : null, $attendee->last_name])).', MD';
        $reference = $attendee->payment_ref_no ?: 'N/A';
        $cache = storage_path('framework/cache');
        File::ensureDirectoryExists($cache);
        $pdf = Pdf::loadView('pdf.annual-certificate', [
            'template' => base64_encode(file_get_contents(resource_path('certificates/annual_cert_blank.png'))),
            'fontPath' => str_replace('\\', '/', resource_path('fonts/Roboto-Regular.ttf')),
        ])->setPaper([0, 0, 618, 799.6])->setOption(['fontDir' => $cache, 'fontCache' => $cache]);
        $pdf->render();
        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $metrics = $dompdf->getFontMetrics();
        $font = $metrics->getFont('Roboto', 'normal');
        $size = 27.1;
        $width = $metrics->getTextWidth($name, $font, $size);
        if ($width > 540) {
            $size *= 540 / $width;
        }
        $canvas->text((618 - $metrics->getTextWidth($name, $font, $size)) / 2, 268, $name, $font, $size);
        $font = $metrics->getFont('DejaVu Sans', 'bold');
        $size = 9;
        $width = $metrics->getTextWidth($reference, $font, $size);
        if ($width > 150) {
            $size *= 150 / $width;
        }
        $canvas->text(350, 746, $reference, $font, $size);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '-', $attendee->psa_id).'-annual-convention-certificate.pdf';
        $response = $preview ? $pdf->stream($filename) : $pdf->download($filename);

        return $response->header('Cache-Control', 'private, no-store');
    }
}
