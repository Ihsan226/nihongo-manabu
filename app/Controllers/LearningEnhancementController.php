<?php

namespace App\Controllers;

use App\Libraries\VideoLearningFetcher;
use CodeIgniter\HTTP\RedirectResponse;

class LearningEnhancementController extends BaseController
{
    public function markVideoWatched(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $videoId = trim((string) $this->request->getPost('video_id'));
        $context = trim((string) $this->request->getPost('context'));
        $returnTo = trim((string) $this->request->getPost('return_to'));
        if (!in_array($context, ['partikel', 'kaiwa', 'jlpt', 'ssw'], true) || !preg_match('/^[A-Za-z0-9_-]{6,20}$/', $videoId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fetcher = new VideoLearningFetcher();
        if (!$fetcher->isKnownVideo($context, $videoId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fetcher->markWatched($userId, $videoId, $context);
        $safeReturnTo = preg_match('#^(partikel|kaiwa|jlpt|ssw)(/|\\?|$)#', $returnTo) ? $returnTo : $context;

        return redirect()->to(site_url($safeReturnTo));
    }
}
