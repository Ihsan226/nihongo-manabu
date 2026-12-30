<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Proxy TTS same-origin: browser HP sering gagal memutar audio langsung
 * dari translate.googleapis.com (autoplay/403), jadi server yang mengambil
 * MP3-nya lalu meneruskannya dari domain sendiri.
 */
class TtsController extends BaseController
{
    public function speak(): ResponseInterface
    {
        $text = trim((string) $this->request->getGet('q'));
        $lang = (string) $this->request->getGet('tl');
        if (! in_array($lang, ['ja', 'id'], true)) {
            $lang = 'ja';
        }
        if ($text === '') {
            return $this->response->setStatusCode(400)->setBody('q kosong');
        }
        $text = mb_substr($text, 0, 200);

        $url = 'https://translate.googleapis.com/translate_tts?ie=UTF-8&tl=' . $lang
            . '&client=tw-ob&q=' . rawurlencode($text);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Linux; Android 13) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Mobile Safari/537.36',
            CURLOPT_HTTPHEADER     => ['Referer: https://translate.google.com/'],
        ]);
        $body   = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $type   = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if ($body === false || $status !== 200 || stripos($type, 'audio') === false) {
            return $this->response->setStatusCode(502)->setBody('TTS upstream gagal');
        }

        return $this->response
            ->setHeader('Content-Type', 'audio/mpeg')
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody($body);
    }
}
