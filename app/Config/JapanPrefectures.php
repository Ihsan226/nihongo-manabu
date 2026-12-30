<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Data UMR 47 Prefektur Jepang (Saitei Chingin / Upah Minimum Regional per Jam).
 * Perbarui file ini setiap tahun saat Kementerian Kesehatan, Tenaga Kerja, dan Kesejahteraan Jepang (MHLW)
 * merilis tarif Saitei Chingin terbaru.
 */
class JapanPrefectures extends BaseConfig
{
    public string $effectiveYearLabel = 'Berlaku Okt 2024 – 2025 (MHLW)';

    /**
     * @var array<string, array{name:string, umr:int}>
     */
    public array $prefectures = [
        'tokyo'     => ['name' => 'Tokyo (東京都)',       'umr' => 1163],
        'kanagawa'  => ['name' => 'Kanagawa (神奈川県)',  'umr' => 1162],
        'osaka'     => ['name' => 'Osaka (大阪府)',       'umr' => 1114],
        'saitama'   => ['name' => 'Saitama (埼玉県)',     'umr' => 1078],
        'aichi'     => ['name' => 'Aichi (愛知県)',       'umr' => 1077],
        'chiba'     => ['name' => 'Chiba (千葉県)',       'umr' => 1076],
        'kyoto'     => ['name' => 'Kyoto (京都府)',       'umr' => 1058],
        'hyogo'     => ['name' => 'Hyogo (兵庫県)',       'umr' => 1052],
        'shizuoka'  => ['name' => 'Shizuoka (静岡県)',    'umr' => 1034],
        'mie'       => ['name' => 'Mie (三重県)',         'umr' => 1023],
        'hiroshima' => ['name' => 'Hiroshima (広島県)',   'umr' => 1020],
        'shiga'     => ['name' => 'Shiga (滋賀県)',       'umr' => 1017],
        'hokkaido'  => ['name' => 'Hokkaido (北海道)',    'umr' => 1010],
        'ibaraki'   => ['name' => 'Ibaraki (茨城県)',     'umr' => 1005],
        'tochigi'   => ['name' => 'Tochigi (栃木県)',     'umr' => 1004],
        'gifu'      => ['name' => 'Gifu (岐阜県)',        'umr' => 1001],
        'nagano'    => ['name' => 'Nagano (長野県)',      'umr' => 998],
        'toyama'    => ['name' => 'Toyama (富山県)',      'umr' => 998],
        'fukuoka'   => ['name' => 'Fukuoka (福岡県)',     'umr' => 992],
        'yamanashi' => ['name' => 'Yamanashi (山梨県)',   'umr' => 988],
        'nara'      => ['name' => 'Nara (奈良県)',        'umr' => 986],
        'gunma'     => ['name' => 'Gunma (群馬県)',       'umr' => 985],
        'niigata'   => ['name' => 'Niigata (新潟県)',     'umr' => 985],
        'ishikawa'  => ['name' => 'Ishikawa (石川県)',    'umr' => 984],
        'fukui'     => ['name' => 'Fukui (福井県)',       'umr' => 984],
        'okayama'   => ['name' => 'Okayama (岡山県)',     'umr' => 982],
        'wakayama'  => ['name' => 'Wakayama (和歌山県)',   'umr' => 980],
        'tokushima' => ['name' => 'Tokushima (徳島県)',   'umr' => 980],
        'yamaguchi' => ['name' => 'Yamaguchi (山口県)',   'umr' => 979],
        'miyagi'    => ['name' => 'Miyagi (宮城県)',      'umr' => 973],
        'kagawa'    => ['name' => 'Kagawa (香川県)',      'umr' => 970],
        'tottori'   => ['name' => 'Tottori (鳥取県)',     'umr' => 957],
        'ehime'     => ['name' => 'Ehime (愛媛県)',       'umr' => 956],
        'saga'      => ['name' => 'Saga (佐賀県)',        'umr' => 956],
        'fukushima' => ['name' => 'Fukushima (福島県)',   'umr' => 955],
        'yamagata'  => ['name' => 'Yamagata (山形県)',    'umr' => 955],
        'shimane'   => ['name' => 'Shimane (島根県)',     'umr' => 954],
        'oita'      => ['name' => 'Oita (大分県)',        'umr' => 954],
        'aomori'    => ['name' => 'Aomori (青森県)',      'umr' => 953],
        'nagasaki'  => ['name' => 'Nagasaki (長崎県)',    'umr' => 953],
        'kagoshima' => ['name' => 'Kagoshima (鹿児島県)', 'umr' => 953],
        'iwate'     => ['name' => 'Iwate (岩手県)',       'umr' => 952],
        'kochi'     => ['name' => 'Kochi (高知県)',       'umr' => 952],
        'kumamoto'  => ['name' => 'Kumamoto (熊本県)',    'umr' => 952],
        'miyazaki'  => ['name' => 'Miyazaki (宮崎県)',    'umr' => 952],
        'okinawa'   => ['name' => 'Okinawa (沖縄県)',     'umr' => 952],
        'akita'     => ['name' => 'Akita (秋田県)',       'umr' => 951],
    ];
}
