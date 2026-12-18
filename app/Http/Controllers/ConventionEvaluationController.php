<?php

namespace App\Http\Controllers;

use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Models\Member;
use App\Services\ActivityLogService;
use App\Services\ConventionCertificate;
use App\Services\ConventionEvaluationResponses;
use App\Support\PsaId;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use RuntimeException;

class ConventionEvaluationController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    public function show(): Response
    {
        return $this->showFor('convention', 'convention.evaluation', 'convention.evaluation.check', 'convention.evaluation.certificate', 'convention.show');
    }

    public function showMidyear(): Response
    {
        return $this->showFor('midyear', 'midyear.evaluation', 'midyear.evaluation.check', 'midyear.evaluation.certificate', 'conventions.year');
    }

    public function check(Request $request, ConventionEvaluationResponses $responses): Response
    {
        return $this->checkFor($request, $responses, 'convention', 'convention.evaluation', 'convention.evaluation.check', 'convention.evaluation.certificate', 'convention.show');
    }

    public function checkMidyear(Request $request, ConventionEvaluationResponses $responses): Response
    {
        return $this->checkFor($request, $responses, 'midyear', 'midyear.evaluation', 'midyear.evaluation.check', 'midyear.evaluation.certificate', 'conventions.year');
    }

    public function certificate(Request $request, ConventionEvaluationResponses $responses, ConventionCertificate $certificate): Response
    {
        return $this->certificateFor($request, $responses, $certificate, 'convention');
    }

    public function certificateMidyear(Request $request, ConventionEvaluationResponses $responses, ConventionCertificate $certificate): Response
    {
        return $this->certificateFor($request, $responses, $certificate, 'midyear');
    }

    private function showFor(string $configKey, string $evaluationRoute, string $checkRoute, string $certificateRoute, string $portalRoute): Response
    {
        return response()->view('pages.convention-evaluation', [
            'convention' => config($configKey),
            'checkRoute' => $checkRoute,
            'certificateRoute' => $certificateRoute,
            'evaluationRoute' => $evaluationRoute,
            'portalRoute' => $portalRoute,
            'portalUrl' => $configKey === 'midyear'
                ? route('conventions.year', ['year' => config('midyear.year')])
                : route('convention.show'),
        ])->header('Cache-Control', 'private, no-store');
    }

    private function checkFor(Request $request, ConventionEvaluationResponses $responses, string $configKey, string $evaluationRoute, string $checkRoute, string $certificateRoute, string $portalRoute): Response
    {
        $data = $request->validate(['psa_id' => ['required', 'string', 'max:100']]);
        $psaId = PsaId::normalize($data['psa_id']);
        $attendee = $this->attendee($configKey, $psaId);
        $status = 'not-registered';
        $convention = config($configKey);

        if ($attendee) {
            if (blank($attendee->first_name) || blank($attendee->last_name)) {
                $status = 'incomplete';
            } elseif (! $convention['evaluation_form_url'] || ! $convention['evaluation_responses_csv_url']) {
                $status = 'not-configured';
            } else {
                try {
                    $status = $responses->hasResponse($psaId, $configKey) ? 'completed' : 'eligible';
                } catch (ConnectionException|RuntimeException) {
                    $status = 'unavailable';
                }
            }
        }

        return response()->view('pages.convention-evaluation', [
            'convention' => $convention,
            'status' => $status,
            'psaId' => $psaId,
            'attendee' => $attendee,
            'checkRoute' => $checkRoute,
            'certificateRoute' => $certificateRoute,
            'evaluationRoute' => $evaluationRoute,
            'portalRoute' => $portalRoute,
            'portalUrl' => $configKey === 'midyear'
                ? route('conventions.year', ['year' => config('midyear.year')])
                : route('convention.show'),
        ])->header('Cache-Control', 'private, no-store');
    }

    private function certificateFor(Request $request, ConventionEvaluationResponses $responses, ConventionCertificate $certificate, string $configKey): Response
    {
        $data = $request->validate(['psa_id' => ['required', 'string', 'max:100'], 'preview' => ['nullable', 'boolean']]);
        $attendee = $this->attendee($configKey, PsaId::normalize($data['psa_id']));
        abort_if(! $attendee, 404);
        abort_if(blank($attendee->first_name) || blank($attendee->last_name), 403, 'The attendee name must be completed before issuing a certificate.');

        try {
            $completed = $responses->hasResponse($attendee->psa_id, $configKey);
        } catch (ConnectionException|RuntimeException) {
            abort(503, 'Evaluation verification is unavailable. Please try again later.');
        }
        abort_unless($completed, 403, 'Complete the evaluation before accessing the certificate.');

        $preview = (bool) ($data['preview'] ?? false);
        $response = $certificate->create($attendee, $preview, $configKey);
        if (! $preview) {
            ConventionCertificateDownload::create(['convention_attendee_id' => $attendee->id, 'download_source' => 'attendee', 'created_at' => now()]);
            $memberUser = auth()->user();
            if ($memberUser?->member_id) {
                $member = Member::query()->where('member_id_no', $attendee->psa_id)->first();
                $this->activityLogs->record($memberUser, 'certificate.downloaded', 'Convention certificate downloaded.', $attendee, $member);
            }
        }

        return $response;
    }

    private function attendee(string $configKey, string $psaId): ?ConventionAttendee
    {
        return ConventionAttendee::query()
            ->where('convention_key', config($configKey.'.key'))
            ->where('psa_id', $psaId)
            ->first();
    }
}
