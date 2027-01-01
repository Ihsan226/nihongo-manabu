<?php

namespace App\Controllers;

use App\Libraries\AiEndpointGuard;
use App\Libraries\AiTutorService;
use CodeIgniter\HTTP\ResponseInterface;

class CurriculumController extends BaseController
{
    /**
     * @return array<string, array<string, mixed>>
     */
    private function getBookCatalog(): array
    {
        return [
            'shokyu_1' => [
                'key'           => 'shokyu_1',
                'title_romaji'  => 'Minna no Nihongo Shokyū I',
                'title_jp'      => 'みんなの日本語 初級I',
                'level'         => 'JLPT N5',
                'chapter_start' => 1,
                'chapter_end'   => 25,
                'chapter_label' => 'Bab 1–25 (25 Bab)',
                'summary'       => 'Membangun fondasi tata bahasa dasar (pola desu/masu, partikel inti, kata sifat, bentuk -te, -nai, dan bentuk kamus) serta percakapan sehari-hari tingkat pemula.',
                'audience'      => 'Pemula mutlak setelah menguasai Hiragana & Katakana, maupun peserta persiapan JLPT N5 / JFT-Basic.',
                'official_url'  => 'https://www.3anet.co.jp/',
            ],
            'shokyu_2' => [
                'key'           => 'shokyu_2',
                'title_romaji'  => 'Minna no Nihongo Shokyū II',
                'title_jp'      => 'みんなの日本語 初級II',
                'level'         => 'JLPT N4',
                'chapter_start' => 26,
                'chapter_end'   => 50,
                'chapter_label' => 'Bab 26–50 (25 Bab)',
                'summary'       => 'Melanjutkan tata bahasa dasar lanjutan seperti bentuk potensial, pasif, kausatif, pengandaian (~tara/~ba), memberi-menerima, hingga pengenalan Keigo dasar.',
                'audience'      => 'Pelajar yang telah menamatkan Shokyū I atau setara N5 dan menargetkan JLPT N4 / wawancara kerja SSW.',
                'official_url'  => 'https://www.3anet.co.jp/',
            ],
            'chukyu_1' => [
                'key'           => 'chukyu_1',
                'title_romaji'  => 'Minna no Nihongo Chūkyū I',
                'title_jp'      => 'みんなの日本語 中級I',
                'level'         => 'JLPT N3',
                'chapter_start' => 1,
                'chapter_end'   => 12,
                'chapter_label' => 'Bab 1–12 (12 Bab)',
                'summary'       => 'Transisi ke level menengah: mengasah kemampuan membaca teks panjang, ekspresi opini, penyampaian informasi, dan percakapan situasional yang lebih kompleks.',
                'audience'      => 'Lulusan N4 / Shokyū II yang ingin meningkatkan kelancaran berbicara dan pemahaman bacaan menuju JLPT N3.',
                'official_url'  => 'https://www.3anet.co.jp/',
            ],
            'chukyu_2' => [
                'key'           => 'chukyu_2',
                'title_romaji'  => 'Minna no Nihongo Chūkyū II',
                'title_jp'      => 'みんなの日本語 中級II',
                'level'         => 'JLPT N3–N2',
                'chapter_start' => 13,
                'chapter_end'   => 24,
                'chapter_label' => 'Bab 13–24 (12 Bab)',
                'summary'       => 'Penguasaan struktur kalimat menengah-lanjut, nuansa formal/tulisan, diskusi topik sosial & kerja, serta persiapan menghadapi bacaan dan soal JLPT N3 menuju N2.',
                'audience'      => 'Pelajar menengah yang menargetkan kelulusan JLPT N3 dengan skor tinggi atau bersiap masuk materi N2 & dunia kerja profesional.',
                'official_url'  => 'https://www.3anet.co.jp/',
            ],
        ];
    }

    public function books(): string
    {
        return view('curriculum/books', [
            'books' => array_values($this->getBookCatalog()),
        ]);
    }

    public function practice(): string
    {
        $catalog = $this->getBookCatalog();
        $bookKey = (string) ($this->request->getGet('buku') ?? 'shokyu_1');
        if (!isset($catalog[$bookKey])) {
            $bookKey = 'shokyu_1';
        }
        $book = $catalog[$bookKey];
        $chapter = (int) ($this->request->getGet('bab') ?? $book['chapter_start']);
        $chapter = max((int) $book['chapter_start'], min((int) $book['chapter_end'], $chapter));

        return view('curriculum/practice', [
            'userId'         => (int) (session()->get('user_id') ?? 0),
            'books'          => $catalog,
            'selectedBook'   => $bookKey,
            'selectedChapter'=> $chapter,
        ]);
    }

    public function generate(): ResponseInterface
    {
        $blocked = AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $catalog = $this->getBookCatalog();
        $bookKey = (string) ($payload['book'] ?? 'shokyu_1');
        if (!isset($catalog[$bookKey])) {
            $bookKey = 'shokyu_1';
        }
        $book = $catalog[$bookKey];
        $chapter = max((int) $book['chapter_start'], min((int) $book['chapter_end'], (int) ($payload['chapter'] ?? $book['chapter_start'])));

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $result = (new AiTutorService())->generateCurriculumExercises($book['title_romaji'], $book['level'], $chapter);

        return $this->response->setJSON([
            'ok'            => true,
            'book_title'    => $book['title_romaji'],
            'chapter'       => $chapter,
            'chapter_focus' => $result['chapter_focus'],
            'exercises'     => $result['exercises'],
            'source'        => $result['source'],
            'csrfToken'     => csrf_token(),
            'csrfHash'      => csrf_hash(),
        ]);
    }

    public function check(): ResponseInterface
    {
        $blocked = AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $userAnswer = strip_tags(trim((string) ($payload['answer'] ?? '')));
        if ($userAnswer === '' || mb_strlen($userAnswer, 'UTF-8') > 800) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'message'   => 'Tuliskan kalimat atau jawaban latihan (1–800 karakter).',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $catalog = $this->getBookCatalog();
        $bookKey = (string) ($payload['book'] ?? 'shokyu_1');
        if (!isset($catalog[$bookKey])) {
            $bookKey = 'shokyu_1';
        }
        $book = $catalog[$bookKey];
        $chapter = max((int) $book['chapter_start'], min((int) $book['chapter_end'], (int) ($payload['chapter'] ?? $book['chapter_start'])));

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $result = (new AiTutorService())->checkCurriculumAnswer($book['title_romaji'], $book['level'], $chapter, $userAnswer);

        return $this->response->setJSON([
            'ok'        => true,
            'result'    => $result,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }
}
