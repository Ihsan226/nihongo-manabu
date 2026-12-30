<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sensei AI — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body class="tutor-full-body">
<?= view('partials/navbar', ['active' => 'tutor', 'glyph' => '先']) ?>
<main class="ai-tutor-page">
    <section class="ai-tutor-full-card" data-ai-chat-root data-login-url="<?= site_url('login') ?>">
        <header class="ai-tutor-full-header">
            <div class="ai-tutor-header-title">
                <strong>Sensei AI Nihongo Step</strong>
                <small>Konteks: <?= esc($pageContext) ?> · Unggah foto, paste (Ctrl+V), atau tanya teks</small>
            </div>
            <div class="ai-tutor-header-actions">
                <span class="ai-tutor-status">Vision + Teks</span>
                <form method="post" action="<?= site_url('tutor/history/delete') ?>" onsubmit="return confirm('Hapus seluruh riwayat chat Sensei AI?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <button class="button secondary ai-tutor-clear-btn" type="submit"><?= ui_icon('trash', 15) ?><span>Hapus Riwayat</span></button>
                </form>
            </div>
        </header>

        <?php if ($message = session()->getFlashdata('success')): ?>
            <div class="ai-tutor-flash success"><?= esc($message) ?></div>
        <?php endif; ?>
        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="ai-tutor-flash error"><?= esc($message) ?></div>
        <?php endif; ?>

        <div class="ai-chat-messages ai-chat-messages-full" data-ai-messages aria-live="polite">
            <?php if ($history === []): ?>
                <article class="ai-chat-message assistant">
                    <strong>Sensei AI</strong>
                    <div class="ai-message-content">Halo! Saya Sensei AI. Tanyakan kosakata, tata bahasa, JLPT/SSW, atau lampirkan foto tulisan/soal bahasa Jepang untuk saya bantu jelaskan.</div>
                </article>
            <?php else: ?>
                <?php foreach ($history as $entry): ?>
                    <article class="ai-chat-message <?= esc($entry['role'] === 'user' ? 'user' : 'assistant') ?>">
                        <strong><?= $entry['role'] === 'user' ? 'Kamu' : 'Sensei AI' ?></strong>
                        <?php if (!empty($entry['image_path'])): ?>
                            <img class="ai-chat-image" src="<?= esc(base_url((string) $entry['image_path']), 'attr') ?>" alt="Gambar yang dikirim ke Sensei AI" loading="lazy">
                        <?php endif; ?>
                        <div class="ai-message-content"><?= esc($entry['message']) ?></div>
                        <?php if ($entry['role'] !== 'user'): ?>
                            <div class="ai-msg-actions" data-ai-msg-actions></div>
                        <?php endif; ?>
                        <small class="ai-chat-context"><?= esc($entry['page_context'] ?? '') ?> · <?= esc($entry['created_at']) ?></small>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="ai-tutor-quick-prompts ai-tutor-quick-prompts-full" data-ai-quick-bar aria-label="Pertanyaan cepat">
            <button type="button" data-ai-quick-prompt="Jelaskan perbedaan は dan が dengan contoh kalimat.">Perbedaan は dan が</button>
            <button type="button" data-ai-quick-prompt="Buatkan contoh kalimat perkenalan diri sopan (Keigo).">Contoh Keigo</button>
            <button type="button" data-ai-quick-prompt="Berikan strategi mengerjakan soal Dokkai JLPT.">Strategi Dokkai JLPT</button>
        </div>

        <form class="ai-chat-form ai-tutor-full-form" action="<?= site_url('tutor/chat') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="page_context" value="<?= esc($pageContext, 'attr') ?>">
            <div class="ai-image-preview-bar" data-ai-preview hidden>
                <img class="ai-preview-thumb" data-ai-preview-img alt="Pratinjau gambar">
                <div class="ai-preview-meta">
                    <strong data-ai-preview-name>gambar.jpg</strong>
                    <small data-ai-preview-size>Siap dikirim ke Sensei AI</small>
                </div>
                <button type="button" class="ai-preview-remove" data-ai-preview-clear aria-label="Hapus gambar">×</button>
            </div>
            <label class="sr-only" for="aiTutorFullInput">Pertanyaanmu</label>
            <div class="ai-compose-bar">
                <input type="file" name="image" accept="image/*" class="sr-only" data-ai-file-input aria-label="Lampirkan atau ambil foto gambar">
                <button type="button" class="ai-attach-btn" data-ai-attach-btn title="Lampirkan gambar atau ambil foto (JPG/PNG/WEBP, maks 4MB)" aria-label="Lampirkan gambar">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </button>
                <textarea id="aiTutorFullInput" name="message" rows="1" maxlength="2000" placeholder="Tulis pertanyaan, paste gambar (Ctrl+V), atau seret gambar ke sini..."></textarea>
                <button class="button primary ai-send-btn" type="submit" aria-label="Kirim pertanyaan">Kirim</button>
            </div>
        </form>
    </section>
</main>
<script src="<?= base_url('assets/js/ai-tutor.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/ai-tutor.js') ?: '20261230' ?>" defer></script>
</body>
</html>
