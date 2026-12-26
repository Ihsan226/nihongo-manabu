<?php

use App\Libraries\AiTutorService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SakubunServiceTest extends CIUnitTestCase
{
    public function testEvaluateSakubunLocalFixesCommonParticleAndConjugationErrors(): void
    {
        $service = new AiTutorService();

        $res = $service->evaluateSakubunLocal(
            'Aktivitas Hari Ini',
            'Ceritakan aktivitasmu hari ini.',
            '私わ昨日学校を行きます'
        );

        $this->assertSame('local', $res['source']);
        $this->assertSame('私は昨日学校へ行きました。', $res['corrected_text']);
        $this->assertStringContainsString('Partikel Topik', $res['explanation_md']);
        $this->assertStringContainsString('Partikel Arah/Tujuan', $res['explanation_md']);
        $this->assertStringContainsString('Konjugasi Kala Lampau', $res['explanation_md']);
        $this->assertStringContainsString('Tanda Baca Jepang', $res['explanation_md']);
    }

    public function testEvaluateSakubunLocalFixesLocationAndSukiParticles(): void
    {
        $service = new AiTutorService();

        $res = $service->evaluateSakubunLocal(
            'Perkenalan Diri',
            'Perkenalkan diri dalam 2-3 kalimat.',
            '図書館に勉強します。日本語を好きです。'
        );

        $this->assertSame('図書館で勉強します。日本語が好きです。', $res['corrected_text']);
        $this->assertStringContainsString('Partikel Tempat Aktivitas', $res['explanation_md']);
        $this->assertStringContainsString('Partikel Objek Perasaan', $res['explanation_md']);
    }

    public function testEvaluateSakubunLocalHandlesNonJapaneseInputGracefully(): void
    {
        $service = new AiTutorService();

        $res = $service->evaluateSakubunLocal(
            'Perkenalan Diri (自己紹介)',
            'Perkenalkan diri dalam 2-3 kalimat.',
            'Watashi wa Adi desu.'
        );

        $this->assertSame('local', $res['source']);
        $this->assertNotEmpty($res['corrected_text']);
        $this->assertStringContainsString('Aksara Jepang Belum Terdeteksi', $res['explanation_md']);
    }
}
