<?php

namespace App\Controllers;

use App\Models\GamificationModel;
use App\Models\SrsProgressModel;
use App\Models\UserStreakModel;
use CodeIgniter\HTTP\ResponseInterface;

class SrsController extends BaseController
{
    public function review(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $itemType = (string) ($payload['item_type'] ?? '');
        $itemId   = trim((string) ($payload['item_id'] ?? ''));
        $label    = trim((string) ($payload['label'] ?? $itemId));
        $ease     = (string) ($payload['ease'] ?? 'good');

        if (!in_array($itemType, ['hiragana', 'katakana', 'kanji', 'kosakata'], true) || $itemId === '') {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Parameter SRS tidak valid.']);
        }

        if (!in_array($ease, ['hard', 'good', 'easy'], true)) {
            $ease = 'good';
        }

        $srsModel = new SrsProgressModel();
        $saved = $srsModel->recordReview($itemType, $itemId, $label, $ease, $userId);
        (new UserStreakModel())->logActivity(0, 1, $userId);
        (new GamificationModel())->awardActivityXp($userId, 'srs');

        return $this->response->setJSON([
            'ok'         => true,
            'item'       => $saved,
            'due_counts' => $srsModel->getDueCountsByType($userId),
            'xp_gained'  => 10,
        ]);
    }

    public function due(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $type = $this->request->getGet('type');
        $srsModel = new SrsProgressModel();

        return $this->response->setJSON([
            'ok'     => true,
            'counts' => $srsModel->getDueCountsByType($userId),
            'items'  => $srsModel->getDueItems($type ? (string) $type : null, $userId),
        ]);
    }

    public function logActivity(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $minutes = max(0, min(60, (int) ($payload['minutes'] ?? 1)));
        $reviews = max(0, (int) ($payload['reviews'] ?? 0));
        $activityType = (string) ($payload['activity_type'] ?? '');

        $streakModel = new UserStreakModel();
        $streakModel->logActivity($minutes, $reviews, $userId);

        $gamification = new GamificationModel();
        if ($minutes > 0) {
            $gamification->incrementQuest($userId, 'study_10', $minutes);
        }
        if (in_array($activityType, ['drill', 'kaiwa', 'jlpt'], true)) {
            $gamification->awardActivityXp($userId, $activityType);
        } else {
            $gamification->checkAndUnlockBadges($userId);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'summary' => $streakModel->getDashboardSummary($userId),
        ]);
    }

    public function claimQuest(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $questId = (int) ($payload['quest_id'] ?? 0);

        $res = (new GamificationModel())->claimQuest($userId, $questId);
        return $this->response->setJSON($res);
    }
}
