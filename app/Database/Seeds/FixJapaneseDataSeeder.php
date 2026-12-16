<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FixJapaneseDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        foreach (['kanji', 'kosakata', 'partikel'] as $table) {
            $this->db->query("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }

        // Di utf8mb4_unicode_ci, dakuten (が vs か) dianggap sama; gunakan utf8mb4_bin untuk kolom unik partikel
        $this->db->query("ALTER TABLE `partikel` MODIFY `partikel` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL");

        // Perbaiki kanji 上 ("atas") yang tersimpan sebagai '?'
        $this->db->table('kanji')
            ->where('arti', 'atas')
            ->update([
                'karakter'    => '上',
                'contoh_kata' => '上手',
                'strokes'     => 3,
                'category'    => 'Tempat & Arah',
            ]);

        // Perbaiki partikel か ("ka") yang tersimpan sebagai '?'
        $this->db->table('partikel')
            ->where('romaji', 'ka')
            ->update([
                'partikel'       => 'か',
                'contoh_kalimat' => 'これは何ですか。',
                'pattern'        => '[Kalimat] か',
            ]);

        // Perbaiki seluruh kosakata yang tersimpan sebagai '?' berdasarkan romaji
        $kosakataFixes = [
            'oyasumi'    => ['kata' => 'おやすみ', 'contoh_kalimat' => 'おやすみなさい。'],
            'hai'        => ['kata' => 'はい',     'contoh_kalimat' => 'はい、分かります。'],
            'iie'        => ['kata' => 'いいえ',   'contoh_kalimat' => 'いいえ、違います。'],
            'ichi'       => ['kata' => '一',       'contoh_kalimat' => '一人です。'],
            'ni'         => ['kata' => '二',       'contoh_kalimat' => '二時です。'],
            'san'        => ['kata' => '三',       'contoh_kalimat' => '三日です。'],
            'nichiyoubi' => ['kata' => '日曜日',   'contoh_kalimat' => '日曜日休みます。'],
            'ima'        => ['kata' => '今',       'contoh_kalimat' => '今行きます。'],
            'haha'       => ['kata' => '母',       'contoh_kalimat' => '母は先生です。'],
            'chichi'     => ['kata' => '父',       'contoh_kalimat' => '父は会社員です。'],
            'ani'        => ['kata' => '兄',       'contoh_kalimat' => '兄がいます。'],
            'ane'        => ['kata' => '姉',       'contoh_kalimat' => '姉と行きます。'],
            'tomodachi'  => ['kata' => '友達',     'contoh_kalimat' => '友達です。'],
            'pan'        => ['kata' => 'パン',     'contoh_kalimat' => 'パンを食べます。'],
            'ocha'       => ['kata' => 'お茶',     'contoh_kalimat' => 'お茶を飲みます。'],
            'mizu'       => ['kata' => '水',       'contoh_kalimat' => '水を飲みます。'],
            'niku'       => ['kata' => '肉',       'contoh_kalimat' => '肉を買います。'],
            'sakana'     => ['kata' => '魚',       'contoh_kalimat' => '魚が好きです。'],
            'migi'       => ['kata' => '右',       'contoh_kalimat' => '右へ行きます。'],
            'hidari'     => ['kata' => '左',       'contoh_kalimat' => '左です。'],
            'mae'        => ['kata' => '前',       'contoh_kalimat' => '駅の前です。'],
            'ushiro'     => ['kata' => '後ろ',     'contoh_kalimat' => '後ろにいます。'],
            'kau'        => ['kata' => '買う',     'contoh_kalimat' => '店で買います。'],
            'miseru'     => ['kata' => '見せる',   'contoh_kalimat' => '本を見せます。'],
            'miru'       => ['kata' => '見る',     'contoh_kalimat' => 'テレビを見ます。'],
            'hataraku'   => ['kata' => '働く',     'contoh_kalimat' => '工場で働きます。'],
        ];

        foreach ($kosakataFixes as $romaji => $data) {
            $this->db->table('kosakata')
                ->where('romaji', $romaji)
                ->update($data);
        }
    }
}
