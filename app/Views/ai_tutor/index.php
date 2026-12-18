<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sensei AI — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'tutor', 'glyph' => '先']) ?>
<main class="shell module-page ai-tutor-page">
    <section class="page-heading ai-tutor-page-heading">
        <div>
            <p class="eyebrow">Sensei AI · Tutor Bahasa Jepang</p>
            <h1>Tanya apa saja tentang bahasa Jepang</h1>
            <p>Jawaban disesuaikan dengan konteks belajar dan percakapanmu tersimpan pribadi di akun ini.</p>
        </div>
        <form method="post" action="<?= site_url('tutor/history/delete') ?>" onsubmit="return confirm('Hapus seluruh riwayat chat Sensei AI?');">
            <?= csrf_field() ?>
            <button class="button secondary" type="submit">Hapus Riwayat Chat</button>
        </form>
    </section>
    <?php if ($message = session()->getFlashdata('success')): ?><p class="note-box"><?= esc($message) ?></p><?php endif; ?>
    <?php if ($message = session()->getFlashdata('error')): ?><p class="note-box"><?= esc($message) ?></p><?php endif; ?>
    <section class="ai-tutor-full-card">
        <header class="ai-tutor-full-header">
            <div><strong>Sensei AI Nihongo Manabu</strong><small>Konteks aktif: <?= esc($pageContext) ?></small></div>
            <span class="ai-tutor-status">Tutor belajar</span>
        </header>
        <div class="ai-chat-messages ai-chat-messages-full" data-ai-messages aria-live="polite">
            <?php if ($history === []): ?>
                <article class="ai-chat-message assistant">
                    <strong>Sensei AI</strong>
                    <div class="ai-message-content">Halo! Saya Sensei AI. Tanyakan kosakata, tata bahasa, partikel, JLPT, SSW, atau percakapan kerja di Jepang.</div>
                </article>
            <?php else: ?>
                <?php foreach ($history as $entry): ?>
                    <article class="ai-chat-message <?= esc($entry['role'] === 'user' ? 'user' : 'assistant') ?>">
                        <strong><?= $entry['role'] === 'user' ? 'Kamu' : 'Sensei AI' ?></strong>
                        <div class="ai-message-content"><?= esc($entry['message']) ?></div>
                        <small class="ai-chat-context"><?= esc($entry['page_context'] ?? '') ?> · <?= esc($entry['created_at']) ?></small>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <form class="ai-chat-form ai-tutor-full-form" action="<?= site_url('tutor/chat') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="page_context" value="<?= esc($pageContext, 'attr') ?>">
            <label for="aiTutorFullInput">Pertanyaanmu</label>
            <div class="ai-tutor-compose">
                <textarea id="aiTutorFullInput" name="message" rows="3" maxlength="2000" placeholder="Contoh: apa perbedaan は dan が?" required></textarea>
                <button class="button primary" type="submit">Kirim</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
