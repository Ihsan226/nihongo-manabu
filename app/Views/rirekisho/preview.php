<?php
$age = '';
if (!empty($r['tanggal_lahir'])) {
    $dob = new DateTime($r['tanggal_lahir']);
    $age = (string) $dob->diff(new DateTime())->y;
}
$genderJp = ($r['jenis_kelamin'] ?? 'Laki-laki') === 'Perempuan' ? '女' : '男';
?>
<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>履歴書 (Rirekisho JIS) — <?= esc($r['nama_kanji']) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
    <style>
        .jis-toolbar { display:flex; justify-content:space-between; align-items:center; gap:12px; margin:18px auto; width:min(920px, calc(100% - 32px)); }
        .jis-page {
            width:210mm; min-height:285mm; margin:0 auto 24px; padding:14mm 15mm;
            background:#fff; color:#111; border:1px solid #cbd5e1; box-shadow:0 12px 30px rgba(0,0,0,.08);
            font-family:"Hiragino Kaku Gothic ProN","Yu Gothic","Meiryo",sans-serif; font-size:10.5pt;
        }
        .jis-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:6px; }
        .jis-header h1 { margin:0; font-size:20pt; letter-spacing:.35em; font-weight:700; }
        .jis-top-grid { display:grid; grid-template-columns:1fr 34mm; gap:6mm; margin-bottom:6px; }
        .jis-photo-box {
            width:30mm; height:40mm; border:1px solid #222; display:grid; place-items:center;
            text-align:center; font-size:8pt; color:#555; overflow:hidden; margin-left:auto;
        }
        .jis-photo-box img { width:100%; height:100%; object-fit:cover; }
        .jis-table { width:100%; border-collapse:collapse; margin-bottom:10px; table-layout:fixed; }
        .jis-table th, .jis-table td { border:1px solid #222; padding:5px 7px; vertical-align:middle; word-wrap:break-word; }
        .jis-table th { background:#f8fafc; font-weight:600; font-size:8.8pt; text-align:center; }
        .jis-furi { font-size:8pt; color:#333; }
        .jis-name { font-size:15pt; font-weight:700; padding:8px 7px !important; }
        .jis-center { text-align:center; }
        .jis-right { text-align:right; }
        .jis-box-text { height:55mm; vertical-align:top !important; white-space:pre-line; line-height:1.6; }
        @page { size:A4 portrait; margin:10mm; }
        @media print {
            html, body { background:#fff !important; margin:0 !important; padding:0 !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .no-print, .site-header, .mobile-bottom-nav, .mobile-top-status, .bottom-sheet-backdrop { display:none !important; }
            .jis-page {
                display:block !important; visibility:visible !important;
                border:0 !important; box-shadow:none !important; margin:0 auto !important;
                page-break-after:always; break-after:page;
                width:100% !important; max-width:190mm !important; min-height:auto !important; padding:0 !important;
            }
            .jis-page:last-child { page-break-after:auto; break-after:auto; }
            .jis-table th, .jis-table td { border:1px solid #111 !important; }
        }
    </style>
</head>
<body>
<div class="no-print">
    <?= view('partials/navbar', ['active' => 'rirekisho', 'glyph' => '履']) ?>
</div>

<div class="jis-toolbar no-print">
    <a class="back-link" href="<?= site_url('rirekisho?edit=' . ($r['id'] ?? '')) ?>" style="margin:0;">← Kembali ke Editor</a>
    <button type="button" class="button primary" onclick="window.print()">Cetak / Simpan PDF (Standar JIS)</button>
</div>

<!-- HALAMAN 1: BIODATA & GAKUREKI/SHOKUREKI -->
<section class="jis-page">
    <div class="jis-header">
        <h1>履 歴 書</h1>
        <span><?= date('Y') ?>年 <?= date('n') ?>月 <?= date('j') ?>日現在</span>
    </div>

    <div class="jis-top-grid">
        <table class="jis-table" style="margin-bottom:0;">
            <tr>
                <th style="width:22%;">ふりがな</th>
                <td class="jis-furi" colspan="2"><?= esc($r['nama_furigana'] ?: '—') ?></td>
            </tr>
            <tr>
                <th>氏　　名</th>
                <td class="jis-name" colspan="2"><?= esc($r['nama_kanji'] ?: '—') ?></td>
            </tr>
            <tr>
                <th>生年月日</th>
                <td>
                    <?php if (!empty($r['tanggal_lahir'])): ?>
                        <?= date('Y年 n月 j日生', strtotime($r['tanggal_lahir'])) ?> （満 <?= esc($age) ?> 歳）
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
                <td class="jis-center" style="width:18%;">性別：<strong><?= esc($genderJp) ?></strong></td>
            </tr>
        </table>
        <div class="jis-photo-box">
            <?php if (!empty($r['foto_url'])): ?>
                <img src="<?= base_url($r['foto_url']) ?>" alt="Foto 3x4">
            <?php else: ?>
                <span>写真をはる位置<br>(30mm × 40mm)</span>
            <?php endif; ?>
        </div>
    </div>

    <table class="jis-table">
        <tr>
            <th style="width:16%;">ふりがな</th>
            <td class="jis-furi" colspan="3"><?= esc($r['alamat_furigana'] ?: '—') ?></td>
        </tr>
        <tr>
            <th>現 住 所</th>
            <td colspan="2">〒<?= esc($r['kode_pos'] ?: '—') ?><br><?= esc($r['alamat'] ?: '—') ?></td>
            <td style="width:32%;">
                <strong>電話:</strong> <?= esc($r['telepon'] ?: '—') ?><br>
                <strong>Email:</strong> <?= esc($r['email'] ?: '—') ?>
            </td>
        </tr>
        <tr>
            <th>国　　籍</th>
            <td><?= esc($r['kewarganegaraan'] ?: 'Indonesia') ?></td>
            <th>在留資格 / ビザ</th>
            <td><?= esc($r['status_visa'] ?: '—') ?></td>
        </tr>
    </table>

    <table class="jis-table">
        <thead>
            <tr>
                <th style="width:12%;">年</th>
                <th style="width:8%;">月</th>
                <th>学歴・職歴（各別にまとめて書く）</th>
            </tr>
        </thead>
        <tbody>
            <tr><td></td><td></td><td class="jis-center"><strong>学　歴</strong></td></tr>
            <?php foreach (($r['pendidikan_list'] ?? []) as $edu): ?>
                <tr>
                    <td class="jis-center"><?= esc($edu['tahun'] ?? '') ?></td>
                    <td class="jis-center"><?= esc($edu['bulan'] ?? '') ?></td>
                    <td><?= esc($edu['nama'] ?? '') ?> <?= esc($edu['status'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>

            <tr><td></td><td></td><td class="jis-center"><strong>職　歴</strong></td></tr>
            <?php foreach (($r['pekerjaan_list'] ?? []) as $work): ?>
                <tr>
                    <td class="jis-center"><?= esc($work['tahun'] ?? '') ?></td>
                    <td class="jis-center"><?= esc($work['bulan'] ?? '') ?></td>
                    <td><?= esc($work['nama'] ?? '') ?> <?= esc($work['status'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            <tr><td></td><td></td><td class="jis-right">以上</td></tr>
        </tbody>
    </table>
</section>

<!-- HALAMAN 2: LISENSI, MOTIVASI, KEAHLIAN, HARAPAN -->
<section class="jis-page">
    <table class="jis-table">
        <thead>
            <tr>
                <th style="width:12%;">年</th>
                <th style="width:8%;">月</th>
                <th>免　許　・　資　格</th>
            </tr>
        </thead>
        <tbody>
            <?php $lics = $r['lisensi_list'] ?? []; ?>
            <?php if ($lics === []): ?>
                <tr><td class="jis-center">—</td><td class="jis-center">—</td><td><?= esc($r['sertifikat_jlpt'] ?: '特になし') ?></td></tr>
            <?php else: ?>
                <?php foreach ($lics as $lic): ?>
                    <tr>
                        <td class="jis-center"><?= esc($lic['tahun'] ?? '') ?></td>
                        <td class="jis-center"><?= esc($lic['bulan'] ?? '') ?></td>
                        <td><?= esc($lic['nama'] ?? '') ?> <?= esc($lic['status'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <table class="jis-table">
        <tr><th>志望の動機、特技、好きな学科、アピールポイントなど</th></tr>
        <tr>
            <td class="jis-box-text"><strong>【志望動機】</strong>
<?= esc($r['shibou_douki'] ?: '—') ?>

<strong>【特技・自己PR】</strong>
<?= esc($r['tokugi'] ?: '—') ?></td>
        </tr>
    </table>

    <table class="jis-table">
        <tr><th>本人希望記入欄（特に給料・職種・勤務時間・勤務地・その他についての希望などがあれば記入）</th></tr>
        <tr><td class="jis-box-text" style="height:35mm;"><?= esc($r['permintaan_khusus'] ?: '貴社の規定に従います。') ?></td></tr>
    </table>

    <div style="display:flex; justify-content:flex-end; margin-top:16px;">
        <table class="jis-table" style="width:65mm; margin:0;">
            <tr><th style="width:50%;">署名</th><th>印</th></tr>
            <tr><td style="height:18mm;" class="jis-center"><?= esc($r['nama_kanji'] ?: '') ?></td><td class="jis-center">（印）</td></tr>
        </table>
    </div>
</section>
</body>
</html>
