<?php

namespace App\Controllers;

use App\Models\UserNoteModel;
use CodeIgniter\HTTP\ResponseInterface;

class NotesController extends BaseController
{
    public function show(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $type = trim((string) $this->request->getGet('item_type'));
        $id = trim((string) $this->request->getGet('item_id'));

        if ($userId <= 0 || !in_array($type, ['kanji', 'kosakata', 'partikel'], true) || $id === '') {
            return $this->response->setJSON(['ok' => true, 'guest' => $userId <= 0, 'note_text' => '', 'is_bookmarked' => false]);
        }

        $row = (new UserNoteModel())->getNote($userId, $type, $id);
        return $this->response->setJSON([
            'ok'            => true,
            'guest'         => false,
            'note_text'     => (string) ($row['note_text'] ?? ''),
            'is_bookmarked' => !empty($row['is_bookmarked']),
        ]);
    }

    public function save(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? [];
        $type = trim((string) ($payload['item_type'] ?? ''));
        $id = trim((string) ($payload['item_id'] ?? ''));
        $note = trim((string) ($payload['note_text'] ?? ''));
        $bookmarked = !empty($payload['is_bookmarked']);

        if (!in_array($type, ['kanji', 'kosakata', 'partikel'], true) || $id === '') {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false]);
        }

        if ($userId <= 0) {
            return $this->response->setJSON(['ok' => true, 'guest' => true]);
        }

        $ok = (new UserNoteModel())->saveNote($userId, $type, $id, $note, $bookmarked);
        return $this->response->setJSON(['ok' => $ok, 'guest' => false]);
    }
}
