<?php

namespace App\Controllers;

use App\Libraries\JapanJobFetcher;
use App\Models\SavedJobModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class LokerController extends BaseController
{
    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $fetcher = new JapanJobFetcher();
        $profile = $fetcher->computeUserProfile($userId);

        $forceRefresh = $this->request->getGet('refresh') === '1';
        $allJobs = $fetcher->matchJobs($fetcher->getJobs($forceRefresh), $profile);

        $savedModel = new SavedJobModel();
        $savedKeys = $savedModel->getSavedKeys($userId);

        $pathway = (string) ($this->request->getGet('jalur') ?? 'all');
        $jlptFilter = strtoupper(trim((string) ($this->request->getGet('jlpt') ?? 'all')));
        $region = (string) ($this->request->getGet('wilayah') ?? 'all');
        $keyword = mb_strtolower(trim((string) ($this->request->getGet('q') ?? '')), 'UTF-8');
        $onlySaved = $this->request->getGet('tersimpan') === '1';

        $filtered = array_values(array_filter($allJobs, static function (array $job) use ($pathway, $jlptFilter, $region, $keyword, $onlySaved, $savedKeys): bool {
            if ($onlySaved && !in_array($job['job_key'], $savedKeys, true)) {
                return false;
            }
            if ($pathway === 'best' && ($job['match_score'] ?? 0) < 60) {
                return false;
            }
            if ($pathway === 'ssw' && ($job['pathway'] ?? '') !== 'ssw') {
                return false;
            }
            if ($pathway === 'engineer' && ($job['pathway'] ?? '') !== 'engineer') {
                return false;
            }
            if ($jlptFilter !== 'ALL' && in_array($jlptFilter, ['N5', 'N4', 'N3', 'N2', 'N1'], true)) {
                if (strtoupper((string) ($job['jlpt_required'] ?? '')) !== $jlptFilter) {
                    return false;
                }
            }
            if ($region !== 'all' && ($job['region'] ?? '') !== $region) {
                return false;
            }
            if ($keyword !== '') {
                $hay = mb_strtolower(
                    ($job['title'] ?? '') . ' ' . ($job['company'] ?? '') . ' ' . ($job['location'] ?? '') . ' ' . ($job['visa_type'] ?? ''),
                    'UTF-8'
                );
                if (!str_contains($hay, $keyword)) {
                    return false;
                }
            }
            return true;
        }));

        return view('loker/index', [
            'profile'    => $profile,
            'jobs'       => $filtered,
            'totalAll'   => count($allJobs),
            'savedKeys'  => $savedKeys,
            'savedCount' => count($savedKeys),
            'filters'    => [
                'jalur'     => $pathway,
                'jlpt'      => $jlptFilter,
                'wilayah'   => $region,
                'q'         => (string) ($this->request->getGet('q') ?? ''),
                'tersimpan' => $onlySaved,
            ],
        ]);
    }

    public function toggleSave(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => 'Silakan masuk akun untuk menyimpan peluang kerja.',
            ]);
        }

        $payload = $this->request->getJSON(true);
        $jobKey = trim((string) ($payload['job_key'] ?? $this->request->getPost('job_key') ?? ''));
        $jobData = is_array($payload['job'] ?? null) ? $payload['job'] : ['job_key' => $jobKey];

        if ($jobKey === '') {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Key lowongan tidak valid.']);
        }

        $model = new SavedJobModel();
        $saved = $model->toggle($userId, $jobKey, $jobData);

        return $this->response->setJSON([
            'ok'         => true,
            'saved'      => $saved,
            'savedCount' => count($model->getSavedKeys($userId)),
        ]);
    }

    public function refresh(): RedirectResponse
    {
        return redirect()->to(site_url('loker?refresh=1'))->with('success', 'Data peluang kerja berhasil diperbarui.');
    }
}
