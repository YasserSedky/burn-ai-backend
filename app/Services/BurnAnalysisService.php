<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BurnAnalysisService
{
    /**
     * Forward the raw image to the configured external AI model if available,
     * otherwise store metadata cleanly without any local image processing.
     *
     * @return array<string, mixed>
     */
    public function analyze(?UploadedFile $uploadedImage, string $burnCause, string $bodyLocation, User $user): array
    {
        $endpoint = config('services.ai_model.endpoint');

        if (is_string($endpoint) && trim($endpoint) !== '') {
            $aiResult = $this->callExternalAiModel($endpoint, $uploadedImage, $burnCause, $bodyLocation);
            if ($aiResult !== null) {
                return $aiResult;
            }
        }

        // No local image processing: return an awaiting-AI-model record.
        $caseTitle = sprintf('حرق %s (%s)', $bodyLocation, $burnCause);

        return [
            'case_title' => $caseTitle,
            'burn_cause' => $burnCause,
            'body_location' => $bodyLocation,
            'burn_degree' => 'pending_ai',
            'burn_degree_label' => 'بانتظار تحليل مودل الذكاء الاصطناعي',
            'estimated_depth' => 'قيد الانتظار',
            'tbsa_percentage' => 0.0,
            'scarring_risk' => 'يُحدد بعد تحليل المودل',
            'confidence_score' => 0,
            'healing_progress' => 0,
            'infection_signs' => false,
            'is_critical' => str_contains($bodyLocation, 'الوجه') || str_contains($burnCause, 'كهرباء'),
            'status' => 'under_observation',
            'ai_summary' => 'تم التقاط الصورة وحفظها بحالتها الأصلية دون أي معالجة محلية، وهي جاهزة الآن للتحليل عبر مودل الذكاء الاصطناعي أو مراجعة الطبيب الاستشاري.',
            'reassurance_note' => 'يمكنك استشارة الطبيب مباشرة من الأسفل أو انتظار نتيجة مودل الذكاء الاصطناعي فور تفعيله.',
            'first_aid_steps' => [
                ['step' => 1, 'title' => 'إرشاد عام:', 'desc' => 'حافظ على نظافة المنطقة وتجنب وضع أي مواد منزلية غير طبية حتى تقييم الحالة.'],
                ['step' => 2, 'title' => 'مراجعة الطبيب:', 'desc' => 'إذا كان الألم شديداً أو مساحة الحرق كبيرة، تواصل فوراً مع 123 أو مستشفى أهل مصر 16863.'],
            ],
            'warnings' => [
                ['title' => 'معجون الأسنان', 'subtitle' => 'يحبس الحرارة', 'icon' => 'block'],
                ['title' => 'الثلج المباشر', 'subtitle' => 'يميت الخلايا', 'icon' => 'ac_unit'],
                ['title' => 'البن أو الدقيق', 'subtitle' => 'يسبب تلوثاً حاداً', 'icon' => 'grain'],
            ],
        ];
    }

    /**
     * Send the untouched image directly to the external AI model API.
     *
     * @return array<string, mixed>|null
     */
    private function callExternalAiModel(string $endpoint, ?UploadedFile $uploadedImage, string $burnCause, string $bodyLocation): ?array
    {
        try {
            $request = Http::timeout((int) config('services.ai_model.timeout', 30))
                ->acceptJson();

            $apiKey = config('services.ai_model.api_key');
            if (is_string($apiKey) && trim($apiKey) !== '') {
                $request = $request->withToken($apiKey);
            }

            if ($uploadedImage !== null) {
                $request = $request->attach(
                    'image',
                    file_get_contents($uploadedImage->getRealPath()),
                    $uploadedImage->getClientOriginalName()
                );
            }

            $response = $request->post($endpoint, [
                'burn_cause' => $burnCause,
                'body_location' => $bodyLocation,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data)) {
                return null;
            }

            $degree = (string) ($data['burn_degree'] ?? 'second_superficial');
            $isCritical = (bool) ($data['is_critical'] ?? ($degree === 'third'));

            return [
                'case_title' => (string) ($data['case_title'] ?? sprintf('حرق %s (%s)', $bodyLocation, $burnCause)),
                'burn_cause' => $burnCause,
                'body_location' => $bodyLocation,
                'burn_degree' => $degree,
                'burn_degree_label' => (string) ($data['burn_degree_label'] ?? $degree),
                'estimated_depth' => (string) ($data['estimated_depth'] ?? 'يحدد سريرياً'),
                'tbsa_percentage' => (float) ($data['tbsa_percentage'] ?? 0.0),
                'scarring_risk' => (string) ($data['scarring_risk'] ?? 'متوسط'),
                'confidence_score' => (int) ($data['confidence_score'] ?? 90),
                'healing_progress' => (int) ($data['healing_progress'] ?? 20),
                'infection_signs' => (bool) ($data['infection_signs'] ?? false),
                'is_critical' => $isCritical,
                'status' => (string) ($data['status'] ?? ($isCritical ? 'critical' : 'under_observation')),
                'ai_summary' => (string) ($data['ai_summary'] ?? 'تم التحليل عبر مودل الذكاء الاصطناعي.'),
                'reassurance_note' => (string) ($data['reassurance_note'] ?? 'يرجى متابعة التوصيات الطبية.'),
                'first_aid_steps' => is_array($data['first_aid_steps'] ?? null) ? $data['first_aid_steps'] : [],
                'warnings' => is_array($data['warnings'] ?? null) ? $data['warnings'] : [],
            ];
        } catch (\Throwable $e) {
            Log::warning('External AI model call failed: '.$e->getMessage());

            return null;
        }
    }
}
