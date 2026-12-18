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
    'jlpt' => 'JLPT' . ($level !== '' ? ' ' . $level : ''),
    'ssw' => 'SSW' . (isset($sectorLabels[$sector]) ? ' ' . $sectorLabels[$sector] : ''),
    'kaiwa' => 'Kaiwa' . ($contextSegment !== '' ? ' ' . str_replace('-', ' ', $contextSegment) : ''),
    default => 'Belajar bahasa Jepang',
};
$quickPrompts = match ($active) {
    'partikel' => ['Jelaskan perbedaan は dan が', 'Buat contoh kalimat dengan partikel ini', 'Kapan partikel を digunakan?'],
    'jlpt' => ['Tips lolos soal Dokkai JLPT', 'Jelaskan pola grammar yang sering keluar', 'Buat contoh soal level ' . ($level !== '' ? $level : 'JLPT')],
    'ssw' => ['Jelaskan kosakata penting di sektor ini', 'Buat contoh percakapan kerja yang sopan', 'Apa yang perlu dipelajari untuk ujian ini?'],
    'kaiwa' => ['Buatkan contoh kalimat sopan (Keigo)', 'Apa etika ojigi yang tepat?', 'Latih saya menjawab wawancara kerja'],
    default => ['Jelaskan perbedaan は dan が', 'Buatkan contoh kalimat sopan (Keigo)', 'Tips lolos soal Dokkai JLPT'],
};
?>
<aside class="ai-tutor-widget" data-ai-tutor-widget>
    <section class="ai-tutor-widget-panel" data-ai-widget-panel hidden aria-label="Chat Sensei AI">
        <header class="ai-tutor-widget-header">
            <div><strong>Sensei AI</strong><small><?= esc($pageContext) ?></small></div>
            <button type="button" class="ai-tutor-close" data-ai-close aria-label="Tutup chat">×</button>
        </header>
        <div class="ai-tutor-quick-prompts" aria-label="Pertanyaan cepat">
            <?php foreach ($quickPrompts as $prompt): ?>
                <button type="button" data-ai-quick-prompt="<?= esc($prompt, 'attr') ?>"><?= esc($prompt) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="ai-chat-messages ai-chat-messages-widget" data-ai-messages aria-live="polite">
            <article class="ai-chat-message assistant">
                <strong>Sensei AI</strong>
                <div class="ai-message-content">Halo! Saya siap membantu belajar bahasa Jepang. Apa yang ingin kamu tanyakan?</div>
            </article>
        </div>
        <form class="ai-chat-form ai-tutor-widget-form" action="<?= site_url('tutor/chat') ?>" method="post" data-ai-history-url="<?= site_url('tutor/history?limit=8') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="page_context" value="<?= esc($pageContext, 'attr') ?>">
            <label class="sr-only" for="aiTutorWidgetInput">Tulis pertanyaan untuk Sensei AI</label>
            <textarea id="aiTutorWidgetInput" name="message" rows="2" maxlength="2000" placeholder="Tulis pertanyaan..." required></textarea>
            <button class="button primary" type="submit" aria-label="Kirim pertanyaan">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
            </button>
        </form>
        <a class="ai-tutor-full-link" href="<?= site_url('tutor?page_context=' . rawurlencode($pageContext)) ?>">Buka ruang chat penuh</a>
    </section>
    <button type="button" class="ai-tutor-launcher" data-ai-toggle aria-expanded="false" aria-label="Buka Sensei AI">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z"/></svg>
        <span>Sensei AI</span>
    </button>
</aside>
<script src="<?= base_url('assets/js/ai-tutor.js') ?>" defer></script>
