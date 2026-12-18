<?php

use App\Libraries\DailyPracticeService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class DailyPracticeServiceTest extends CIUnitTestCase
{
    public function testDailySetIsRepeatableAndChangesOnAdjacentDays(): void
    {
        $service = (new ReflectionClass(DailyPracticeService::class))->newInstanceWithoutConstructor();
        $pool = [];
        for ($i = 1; $i <= 12; $i++) {
            $pool[] = [
                'question_key' => 'q' . $i,
                'question' => 'Question ' . $i,
                'options' => ['A' . $i, 'B' . $i, 'C' . $i, 'D' . $i],
                'correct_answer' => 'A' . $i,
            ];
        }

        $today = $service->buildDailySet($pool, '2026-12-18', 7, 'jlpt_N5');
        $repeat = $service->buildDailySet($pool, '2026-12-18', 7, 'jlpt_N5');
        $yesterday = $service->buildDailySet($pool, '2026-12-17', 7, 'jlpt_N5');

        $this->assertSame($today, $repeat);
        $this->assertNotSame(
            array_column($yesterday, 'question_key'),
            array_column($today, 'question_key')
        );
        $yesterdayByKey = [];
        foreach ($yesterday as $question) {
            $yesterdayByKey[$question['question_key']] = $question['options'];
        }
        foreach ($today as $question) {
            if (isset($yesterdayByKey[$question['question_key']])) {
                $this->assertNotSame($yesterdayByKey[$question['question_key']], $question['options']);
            }
        }
    }

    public function testDailySetVariesForDifferentUsers(): void
    {
        $service = (new ReflectionClass(DailyPracticeService::class))->newInstanceWithoutConstructor();
        $pool = [];
        for ($i = 1; $i <= 12; $i++) {
            $pool[] = [
                'question_key' => 'q' . $i,
                'question' => 'Question ' . $i,
                'options' => ['A' . $i, 'B' . $i, 'C' . $i, 'D' . $i],
                'correct_answer' => 'A' . $i,
            ];
        }

        $firstUser = $service->buildDailySet($pool, '2026-12-18', 7, 'ssw_jft_basic');
        $secondUser = $service->buildDailySet($pool, '2026-12-18', 8, 'ssw_jft_basic');

        $this->assertNotSame(
            array_column($firstUser, 'question_key'),
            array_column($secondUser, 'question_key')
        );
    }
}
