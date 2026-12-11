<?php

namespace App\Http\Controllers;

use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Services\ConventionCertificate;
use App\Services\ConventionEvaluationResponses;
use App\Support\PsaId;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use RuntimeException;

class ConventionEvaluationController extends Controller
{
    public function show(): Response
    {
        return response()->view('pages.convention-evaluation', ['convention' => config('convention')])->header('Cache-Control', 'private, no-store');
    }

    public function check(Request $request, ConventionEvaluationResponses $responses): Response
    {
        $data = $request->validate(['psa_id' => ['required', 'string', 'max:100']]);
        $psaId = PsaId::normalize($data['psa_id']);
        $attendee = ConventionAttendee::query()->where('psa_id', $psaId)->first();
        $status = 'not-registered';
        if ($attendee) {
            if (blank($attendee->first_name) || blank($attendee->last_name)) {
                $status = 'incomplete';
            } elseif (! config('convention.evaluation_form_url') || ! config('convention.evaluation_responses_csv_url')) {
                $status = 'not-configured';
            } else {
                try {
                    $status = $responses->hasResponse($psaId) ? 'completed' : 'eligible';
                } catch (ConnectionException|RuntimeException $exception) {
                    $status = 'unavailable';
                }
            }
        }

        return response()->view('pages.convention-evaluation', [
            'convention' => config('convention'),
            'status' => $status,
            'psaId' => $psaId,
            'attendee' => $attendee,
        ])->header('Cache-Control', 'private, no-store');
    }

    public function certificate(Request $request, ConventionEvaluationResponses $responses, ConventionCertificate $certificate): Response
    {
        $data = $request->validate(['psa_id' => ['required', 'string', 'max:100'], 'preview' => ['nullable', 'boolean']]);
        $attendee = ConventionAttendee::query()->where('psa_id', PsaId::normalize($data['psa_id']))->firstOrFail();
        abort_if(blank($attendee->first_name) || blank($attendee->last_name), 403, 'The attendee name must be completed before issuing a certificate.');
        try {
            $completed = $responses->hasResponse($attendee->psa_id);
        } catch (ConnectionException|RuntimeException $exception) {
            abort(503, 'Evaluation verification is unavailable. Please try again later.');
        }
        abort_unless($completed, 403, 'Complete the evaluation before accessing the certificate.');

        $preview = (bool) ($data['preview'] ?? false);
        $response = $certificate->create($attendee, $preview);
        if (! $preview) {
            ConventionCertificateDownload::create(['convention_attendee_id' => $attendee->id, 'download_source' => 'attendee', 'created_at' => now()]);
        }

        return $response;
    }
}
