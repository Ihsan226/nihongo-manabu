<?php

namespace App\Libraries;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AiEndpointGuard
{
    public const RATE_LIMIT_CAPACITY = 12;
    public const RATE_LIMIT_SECONDS = 60;

    /**
     * Memastikan pengguna sudah login dan tidak melewati batas 12 permintaan/menit.
     * Mengembalikan ResponseInterface (401/429) jika ditolak, atau null jika diizinkan.
     */
    public static function enforce(RequestInterface $request, ResponseInterface $response): ?ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $response->setStatusCode(401)->setJSON([
                'status'    => 'error',
                'message'   => 'Silakan masuk ke akun terlebih dahulu untuk menggunakan fitur Sensei AI.',
                'error'     => 'Silakan masuk ke akun terlebih dahulu untuk menggunakan fitur Sensei AI.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $throttler = Services::throttler();
        $ip = preg_replace('/[^a-zA-Z0-9_.-]/', '_', (string) $request->getIPAddress()) ?: 'unknown';
        $bucketKey = 'sensei_ai_u' . $userId . '_' . $ip;

        try {
            $allowed = $throttler->check($bucketKey, self::RATE_LIMIT_CAPACITY, self::RATE_LIMIT_SECONDS);
        } catch (\Throwable $e) {
            log_message('error', 'Throttler check failed: {type}', ['type' => get_class($e)]);
            $allowed = true;
        }

        if ($allowed === false) {
            return $response->setStatusCode(429)->setJSON([
                'status'    => 'error',
                'message'   => 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.',
                'error'     => 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        return null;
    }
}
