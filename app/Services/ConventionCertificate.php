<?php

namespace App\Services;

use App\Models\ConventionAttendee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class ConventionCertificate
{
    public function create(ConventionAttendee $attendee, bool $preview, string $configKey = 'convention'): Response
    {
        $config = config($configKey);
        $middle = trim((string) $attendee->middle_name);
        $name = implode(' ', array_filter([$attendee->first_name, $middle !== '' ? mb_strtoupper(mb_substr($middle, 0, 1)).'.' : null, $attendee->last_name])).', MD';
        $reference = $attendee->payment_ref_no ?: 'N/A';
        $cache = storage_path('framework/cache');
        File::ensureDirectoryExists($cache);

        if ($configKey === 'midyear') {
            $pdf = Pdf::loadView('pdf.midyear-certificate', [
                'template' => $this->templateData('midyear_certificate_background.jpg', false, false),
                'fontPath' => str_replace('\\', '/', resource_path('fonts/Roboto-Regular.ttf')),
                'psa_id' => $attendee->psa_id,
                'first_name' => mb_strtoupper((string) $attendee->first_name),
                'middle_name' => mb_strtoupper((string) $attendee->middle_name),
                'last_name' => mb_strtoupper((string) $attendee->last_name),
                'ref_no' => $reference,
                'convention' => $config,
            ])->setPaper([0, 0, 618, 799.6]);
        } else {
            $pdf = Pdf::loadView('pdf.annual-certificate', [
                'template' => $this->templateData('annual_cert_blank.png'),
                'fontPath' => str_replace('\\', '/', resource_path('fonts/Roboto-Regular.ttf')),
            ])->setPaper([0, 0, 618, 799.6]);
            $pdf->setOption(['fontDir' => $cache, 'fontCache' => $cache]);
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
        }

        $pdf->setOption(['fontDir' => $cache, 'fontCache' => $cache]);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '-', $attendee->psa_id).'-'.($config['certificate_filename'] ?? 'annual-convention-certificate.pdf');
        $response = $preview ? $pdf->stream($filename) : $pdf->download($filename);

        return $response->header('Cache-Control', 'private, no-store');
    }

    private function templateData(string $filename, bool $public = false, bool $resize = true): string
    {
        $path = $public ? public_path($filename) : resource_path('certificates/'.$filename);

        if (! $resize) {
            return base64_encode(file_get_contents($path));
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            default => false,
        };

        if (! $image) {
            return base64_encode(file_get_contents($path));
        }

        $canvas = imagecreatetruecolor(618, 800);
        if ($extension === 'png') {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        }

        imagecopyresampled($canvas, $image, 0, 0, 0, 0, 618, 800, imagesx($image), imagesy($image));
        ob_start();
        $extension === 'png' ? imagepng($canvas, null, 6) : imagejpeg($canvas, null, 90);
        $data = ob_get_clean();

        return base64_encode($data ?: '');
    }
}
