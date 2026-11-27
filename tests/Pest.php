<?php

use GuzzleHttp\Client;

/*
|--------------------------------------------------------------------------
| Base Test Case
|--------------------------------------------------------------------------
*/
uses(Tests\TestCase::class)->in(__DIR__);

/*
|--------------------------------------------------------------------------
| Helper Opsional Penaut ID Qase.io
|--------------------------------------------------------------------------
*/
function qaseId(int $id): void
{
    $GLOBALS['current_qase_id'] = $id;
}

/*
|--------------------------------------------------------------------------
| Peta Otomatis Kode Test Case CSV -> ID Qase.io (WSS-1 s.d. WSS-58)
|--------------------------------------------------------------------------
*/
$qaseCodeMap = [
    'TCU-F-01'     => 1,  'TCU-F-02'     => 2,  'TCU-F-03'     => 3,  'TCU-F-04'     => 4,
    'TCU-F-05'     => 5,  'TCU-F-06'     => 6,  'TCU-F-07'     => 7,  'TCU-F-08'     => 8,
    'TCU-F-09'     => 9,  'TCU-F-10'     => 10, 'TCU-F-11'     => 11, 'TCU-F-12'     => 12,
    'TCU-F-13'     => 13, 'TCU-F-14'     => 14, 'TCU-F-15'     => 15, 'TCU-F-16'     => 16,
    'TCU-F-17'     => 17, 'TCU-F-18'     => 18, 'TCU-F-19'     => 19, 'TCU-F-20'     => 20,
    'TCU-F-21'     => 21, 'TCU-N-01'     => 22, 'TCU-N-02'     => 23, 'TCU-N-03'     => 24,
    'TCU-N-04'     => 25, 'TCU-N-05'     => 26, 'TCU-N-06'     => 27, 'TCU-N-07'     => 28,
    'TCU-N-08'     => 29, 'TCU-N-09'     => 30, 'TCU-N-10'     => 31, 'TCU-N-11'     => 32,
    'TCT-WED-F-01' => 33, 'TCT-WED-F-02' => 34, 'TCT-WED-F-03' => 35, 'TCT-WED-F-04' => 36,
    'TCT-WED-F-05' => 37, 'TCT-WED-F-06' => 38, 'TCT-WED-F-07' => 39, 'TCT-WED-F-08' => 40,
    'TCT-WED-F-09' => 41, 'TCT-WED-F-10' => 42, 'TCT-WED-F-11' => 43, 'TCT-WED-F-12' => 44,
    'TCT-WED-F-13' => 45, 'TCT-WED-F-14' => 46, 'TCT-WED-F-15' => 47, 'TCT-WED-F-16' => 48,
    'TCT-WED-F-17' => 49, 'TCT-WED-F-18' => 50, 'TCT-WED-F-19' => 51, 'TCT-WED-N-01' => 52,
    'TCT-WED-N-02' => 53, 'TCT-WED-N-03' => 54, 'TCT-WED-N-04' => 55, 'TCT-WED-N-05' => 56,
    'TCT-WED-N-06' => 57, 'TCT-WED-N-07' => 58,
];

/*
|--------------------------------------------------------------------------
| Koneksi Otomatis Pest -> Qase.io API
|--------------------------------------------------------------------------
*/
$qaseConfigPath = __DIR__ . '/../qase.config.json';

if (file_exists($qaseConfigPath)) {
    $qaseConfig = json_decode(file_get_contents($qaseConfigPath), true);

    if (!empty($qaseConfig['token']) && !empty($qaseConfig['project'])) {
        $qaseClient = new Client([
            'base_uri' => 'https://api.qase.io/v1/',
            'headers' => [
                'Token'        => $qaseConfig['token'],
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
            'http_errors' => false,
        ]);

        $project = $qaseConfig['project'];

        $res = $qaseClient->post("run/{$project}", [
            'json' => [
                'title' => 'Automated Pest Run - ' . date('Y-m-d H:i:s'),
            ],
        ]);

        $body  = json_decode((string) $res->getBody(), true);
        $runId = $body['result']['id'] ?? null;

        if ($runId) {
            fwrite(STDOUT, "\n[Qase.io] Test Run #{$runId} dibuat pada proyek {$project}.\n");
        }

        uses()->afterEach(function () use ($qaseClient, $project, $runId, $qaseCodeMap) {
            if (!$runId) {
                return;
            }

            // Ambil ID dari qaseId() manual atau deteksi otomatis dari judul tes (mendukung - maupun _)
            $caseId   = $GLOBALS['current_qase_id'] ?? null;
            $testName = method_exists($this, 'name') ? $this->name() : '';

            if (!$caseId && preg_match('/([A-Z]+[-_](?:WED[-_])?[FN][-_]\d+)/i', $testName, $matches)) {
                $normalizedCode = strtoupper(str_replace('_', '-', $matches[1]));
                $caseId         = $qaseCodeMap[$normalizedCode] ?? null;
            }

            if (!$caseId) {
                return;
            }

            $isFailed = false;
            if (method_exists($this, 'status')) {
                $status   = $this->status();
                $isFailed = $status->isFailure() || $status->isError();
            }

            $qaseClient->post("result/{$project}/{$runId}", [
                'json' => [
                    'case_id' => $caseId,
                    'status'  => $isFailed ? 'failed' : 'passed',
                ],
            ]);

            $GLOBALS['current_qase_id'] = null;
        })->in(__DIR__);

        register_shutdown_function(function () use ($qaseClient, $project, $runId) {
            if ($runId) {
                $qaseClient->post("run/{$project}/{$runId}/complete");
                fwrite(STDOUT, "\n[Qase.io] Test Run #{$runId} selesai dan berhasil diunggah!\n");
            }
        });
    }
}