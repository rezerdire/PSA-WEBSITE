<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MembershipFormDownloadController extends Controller
{
    public function __invoke(): BinaryFileResponse
    {
        $path = public_path('Membership Form.pdf');

        abort_unless(is_file($path), 404);

        return response()->download($path, 'PSA Membership Form.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
