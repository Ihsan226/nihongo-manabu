<?php

use App\Models\JlptModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class JlptModelTest extends CIUnitTestCase
{
    public function testLegacyN2SectionStatsNormalizeToThreeScaledComponents(): void
    {
        $model = (new ReflectionClass(JlptModel::class))->newInstanceWithoutConstructor();

        $scores = $model->getDisplayScoreComponents([
            'level' => 'N2',
            'section_scores' => [
                'moji_goi' => ['correct' => 20, 'total' => 20],
                'bunpou' => ['correct' => 14, 'total' => 14],
                'dokkai' => ['correct' => 5, 'total' => 5],
                'choukai' => ['correct' => 10, 'total' => 10],
            ],
        ]);

        $this->assertSame([
            'gengo_chishiki' => 60,
            'dokkai' => 60,
            'choukai' => 60,
        ], $scores);
    }

    public function testNumericN1ComponentsAreAcceptedAsScaledScores(): void
    {
        $model = (new ReflectionClass(JlptModel::class))->newInstanceWithoutConstructor();

        $scores = $model->getDisplayScoreComponents([
            'level' => 'N1',
            'section_scores' => [
                'gengo_chishiki' => 45,
                'dokkai' => 39,
                'choukai' => 48,
            ],
        ]);

        $this->assertSame([
            'gengo_chishiki' => 45,
            'dokkai' => 39,
            'choukai' => 48,
        ], $scores);
    }
}
