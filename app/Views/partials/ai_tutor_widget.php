<?php
$active = $active ?? '';
$request = service('request');
$uri = $request->getUri();
$segments = $uri->getSegments();
$contextSegment = (string) ($segments[1] ?? '');
$routeLevel = strtoupper($contextSegment);
$level = strtoupper((string) ($request->getGet('level') ?: (in_array($routeLevel, ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $routeLevel : '')));
$sector = strtolower((string) ($request->getGet('sektor') ?: $contextSegment));
$sectorLabels = [
    'jft_basic' => 'JFT-Basic',
    'food_manufacturing' => 'Food',
    'food' => 'Food',
    'food_service' => 'Gaishoku',
    'gaishoku' => 'Gaishoku',
    'kaigo' => 'Kaigo',
    'manufacturing' => 'Manuf',
    'agriculture' => 'Agri',
    'agri' => 'Agri',
];
$pageContext = match ($active) {
    'partikel' => 'Partikel' . ($contextSegment !== '' ? ' ' . str_replace('-', ' ', $contextSegment) : ''),
    'latihan-menulis' => 'Latihan Menulis & Sakubun',
    'jlpt' => 'JLPT' . ($level !== '' ? ' ' . $level : ''),
    'ssw' => 'SSW' . (isset($sectorLabels[$sector]) ? ' ' . $sectorLabels[$sector] : ''),
    'kaiwa' => 'Kaiwa' . ($contextSegment !== '' ? ' ' . str_replace('-', ' ', $contextSegment) : ''),
    default => 'Belajar bahasa Jepang',
};
$quickPrompts = match ($active) {
    'partikel' => ['Jelaskan perbedaan は dan が', 'Buat contoh kalimat dengan partikel ini', 'Kapan partikel を digunakan?'],
    'latihan-menulis' => ['Kapan pakai は vs が dalam kalimat?', 'Beri contoh kalimat perkenalan diri sopan', 'Bedakan partikel に dan で untuk tempat'],
    'jlpt' => ['Tips lolos soal Dokkai JLPT', 'Jelaskan pola grammar yang sering keluar', 'Buat contoh soal level ' . ($level !== '' ? $level : 'JLPT')],
    'ssw' => ['Jelaskan kosakata penting di sektor ini', 'Buat contoh percakapan kerja yang sopan', 'Apa yang perlu dipelajari untuk ujian ini?'],
    'kaiwa' => ['Buatkan contoh kalimat sopan (Keigo)', 'Apa etika ojigi yang tepat?', 'Latih saya menjawab wawancara kerja'],
    default => ['Jelaskan perbedaan は dan が', 'Buatkan contoh kalimat sopan (Keigo)', 'Tips lolos soal Dokkai JLPT'],
};
?>
<aside class="ai-tutor-widget" data-ai-tutor-widget>
    <section class="ai-tutor-widget-panel" data-ai-widget-panel data-ai-chat-root data-login-url="<?= site_url('login') ?>" hidden aria-label="Chat Sensei AI">
        <header class="ai-tutor-widget-header">
            <div><strong>Sensei AI</strong><small><?= esc($pageContext) ?> · Vision</small></div>
            <button type="button" class="ai-tutor-close" data-ai-close aria-label="Tutup chat">×</button>
        </header>
        <div class="ai-tutor-quick-prompts" data-ai-quick-bar aria-label="Pertanyaan cepat">
            <?php foreach ($quickPrompts as $prompt): ?>
                <button type="button" data-ai-quick-prompt="<?= esc($prompt, 'attr') ?>"><?= esc($prompt) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="ai-chat-messages ai-chat-messages-widget" data-ai-messages aria-live="polite">
            <article class="ai-chat-message assistant">
                <strong>Sensei AI</strong>
                <div class="ai-message-content">Halo! Saya siap membantu belajar bahasa Jepang. Kirim pertanyaan atau foto soal bahasa Jepang ya.</div>
            </article>
        </div>
        <form class="ai-chat-form ai-tutor-widget-form" action="<?= site_url('tutor/chat') ?>" method="post" enctype="multipart/form-data" data-ai-history-url="<?= site_url('tutor/history?limit=8') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="page_context" value="<?= esc($pageContext, 'attr') ?>">
            <div class="ai-image-preview-bar" data-ai-preview hidden>
                <img class="ai-preview-thumb" data-ai-preview-img alt="Pratinjau gambar">
                <div class="ai-preview-meta">
                    <strong data-ai-preview-name>gambar.jpg</strong>
                    <small data-ai-preview-size>Siap dikirim</small>
                </div>
                <button type="button" class="ai-preview-remove" data-ai-preview-clear aria-label="Hapus gambar">×</button>
            </div>
            <label class="sr-only" for="aiTutorWidgetInput">Tulis pertanyaan untuk Sensei AI</label>
            <div class="ai-compose-bar">
                <input type="file" name="image" accept="image/*" class="sr-only" data-ai-file-input aria-label="Lampirkan gambar">
                <button type="button" class="ai-attach-btn" data-ai-attach-btn title="Lampirkan / foto gambar" aria-label="Lampirkan gambar">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </button>
                <textarea id="aiTutorWidgetInput" name="message" rows="1" maxlength="2000" placeholder="Tulis pertanyaan atau tempel gambar..."></textarea>
                <button class="button primary ai-send-btn" type="submit" aria-label="Kirim pertanyaan">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </button>
            </div>
        </form>
        <a class="ai-tutor-full-link" href="<?= site_url('tutor?page_context=' . rawurlencode($pageContext)) ?>">Buka ruang chat penuh</a>
    </section>
    <button type="button" class="ai-tutor-launcher" data-ai-toggle aria-expanded="false" aria-label="Buka Sensei AI">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z"/></svg>
        <span>Sensei AI</span>
    </button>
</aside>
<script src="<?= base_url('assets/js/ai-tutor.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/ai-tutor.js') ?: '20261226' ?>" defer></script>
