<?php

declare(strict_types = 1);

/**
 * This file is part of the 'Yasumi' package.
 *
 * The easy PHP Library for calculating holidays.
 *
 * Copyright (c) 2015 - 2026 AzuyaLabs
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @author Sacha Telgenhof <me at sachatelgenhof dot com>
 */

namespace Yasumi\tests\Base;

use PHPUnit\Framework\TestCase;
use Yasumi\Yasumi;

class YasumiWorkdayTest extends TestCase
{
    public const FORMAT_DATE = 'Y-m-d';

    /**
     * Tests that the nextWorkingDay function returns an object that implements the DateTimeInterface (e.g. DateTime).
     *
     * @throws \Exception
     */
    public function testNextWorkingDay(): void
    {
        // Includes a weekend and a holiday
        $provider = 'USA';
        $date = '2016-07-01';
        $timezone = 'America/New_York';
        $expectedDate = '2016-07-05';

        // Assertion using a DateTime instance
        $startDate = new \DateTime($date, new \DateTimeZone($timezone));
        $nextWorkingDay = Yasumi::nextWorkingDay($provider, $startDate);

        self::assertInstanceOf(\DateTimeImmutable::class, $nextWorkingDay, sprintf('No holiday instance for the next working day of `%s`', $date));
        self::assertEquals($expectedDate, $nextWorkingDay->format(self::FORMAT_DATE));

        // Assertion using a DateTimeImmutable instance
        $startDate = new \DateTimeImmutable($date, new \DateTimeZone($timezone));
        $nextWorkingDay = Yasumi::nextWorkingDay($provider, $startDate);

        self::assertInstanceOf(\DateTimeImmutable::class, $nextWorkingDay, sprintf('No holiday instance for the next working day of `%s`', $date));
        self::assertEquals($expectedDate, $nextWorkingDay->format(self::FORMAT_DATE));
    }

    /**
     * Tests that the prevWorkingDay function returns an object that implements the DateTimeInterface (e.g. DateTime).
     *
     * @throws \Exception
     */
    public function testPreviousWorkingDay(): void
    {
        // Includes a weekend and a holiday
        $provider = 'USA';
        $date = '2016-07-05';
        $timezone = 'America/New_York';
        $expectedDate = '2016-07-01';

        // Assertion using a DateTime instance
        $startDate = new \DateTime($date, new \DateTimeZone($timezone));
        $previousWorkingDay = Yasumi::prevWorkingDay($provider, $startDate);

        self::assertInstanceOf(\DateTimeImmutable::class, $previousWorkingDay, sprintf('No holiday instance for the previous working day of `%s`', $date));
        self::assertEquals($expectedDate, $previousWorkingDay->format(self::FORMAT_DATE));

        // Assertion using a DateTimeImmutable instance
        $startDate = new \DateTimeImmutable($date, new \DateTimeZone($timezone));
        $previousWorkingDay = Yasumi::prevWorkingDay($provider, $startDate);

        self::assertInstanceOf(\DateTimeImmutable::class, $previousWorkingDay, sprintf('No holiday instance for the previous working day of `%s`', $date));
        self::assertEquals($expectedDate, $previousWorkingDay->format(self::FORMAT_DATE));
    }

    /**
     * Tests that the prevWorkingDay and nextWorkingDay functions returns an object that implements the
     * DateTimeInterface (e.g. DateTime) when an interval is chosen that passes the year boundary (i.e. beyond 12/31).
     *
     * @throws \Exception
     */
    public function testYearBoundary(): void
    {
        /**
         * Use Case (USA):.
         *
         * 20 working days between 20th Dec and 20th Jan
         * 2015-12-20 is a Sunday
         * 21st - 24th (4 Workdays)
         * 25th Christmas, 26th-27th Weekend
         * 28th - 31st (4 Workdays)
         * 1st Jan New Years, 2nd-3rd Weekend
         * 4th - 8th (5 Workdays)
         * 9th-10th Weekend
         * 11th-15th (5 Workdays)
         * 16th-17th Weekend, 18th Martin Luther King Day
         * 19th-20th (2 Workdays)
         *
         * @see https://www.timeanddate.com/calendar/?year=2016&country=1
         */
        $provider = 'USA';
        $timezone = 'America/New_York';
        $interval = 20;
        $start = '2015-12-20';
        $expectedNext = '2016-01-20';
        $expectedPrevious = '2015-12-18';

        // Assertion using a DateTime instance
        $startDate = new \DateTime($start, new \DateTimeZone($timezone));
        $nextWorkingDay = Yasumi::nextWorkingDay($provider, $startDate, $interval);

        self::assertEquals($expectedNext, $nextWorkingDay->format(self::FORMAT_DATE));

        $startDate = new \DateTime($expectedNext, new \DateTimeZone($timezone));
        $previousWorkingDay = Yasumi::prevWorkingDay($provider, $startDate, $interval);
        self::assertEquals($expectedPrevious, $previousWorkingDay->format(self::FORMAT_DATE));

        // Assertion using a DateTimeImmutable instance
        $startDate = new \DateTimeImmutable($start, new \DateTimeZone($timezone));
        $nextWorkingDay = Yasumi::nextWorkingDay($provider, $startDate, $interval);

        self::assertEquals($expectedNext, $nextWorkingDay->format(self::FORMAT_DATE));

        $startDate = new \DateTimeImmutable($expectedNext, new \DateTimeZone($timezone));
        $previousWorkingDay = Yasumi::prevWorkingDay($provider, $startDate, $interval);
        self::assertEquals($expectedPrevious, $previousWorkingDay->format(self::FORMAT_DATE));
    }

    /**
     * Tests when the next working day happens to be in the next year.
     *
     * @throws \Exception
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dataProviderWorkDayNextYear')]
    public function testWorkDayIsNextYear(string $start, int $workdays, string $expectedNext): void
    {
        $provider = 'USA';
        $timezone = 'America/New_York';
        $startDate = new \DateTime($start, new \DateTimeZone($timezone));
        $nextWorkingDay = Yasumi::nextWorkingDay($provider, $startDate, $workdays);

        self::assertEquals($expectedNext, $nextWorkingDay->format(self::FORMAT_DATE));
    }

    /**
     * @return array<array> list of test dates that are considered working days the next year
     */
    public static function dataProviderWorkDayNextYear(): array
    {
        return [
            [
                '2019-12-30',
                2,
                '2020-01-02',
            ],
            [
                '2018-12-28',
                2,
                '2019-01-02',
            ],
        ];
    }

    /**
     * Tests when the previous working day happens to be in the previous year.
     *
     * @throws \Exception
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dataProviderWorkDayPreviousYear')]
    public function testWorkDayIsPreviousYear(string $start, int $workdays, string $expectedNext): void
    {
        $provider = 'USA';
        $timezone = 'America/New_York';
        $startDate = new \DateTime($start, new \DateTimeZone($timezone));
        $previousWorkingDay = Yasumi::prevWorkingDay($provider, $startDate, $workdays);

        self::assertEquals($expectedNext, $previousWorkingDay->format(self::FORMAT_DATE));
    }

    /**
     * @return array<array> list of test dates that are considered working days the previous year
     */
    public static function dataProviderWorkDayPreviousYear(): array
    {
        return [
            [
                '2020-01-02',
                2,
                '2019-12-30',
            ],
            [
                '2019-01-02',
                2,
                '2018-12-28',
            ],
        ];
    }

    /**
     * Tests that a holiday observed in the neighbouring year is not counted as a working day.
     *
     * In the USA, New Year's Day 2022 falls on a Saturday and is observed on Friday 2021-12-31.
     *
     * @throws \Exception
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dataProviderObservedHolidayInNeighbouringYear')]
    public function testObservedHolidayInNeighbouringYear(string $start, string $expectedNext, string $expectedPrevious): void
    {
        $provider = 'USA';
        $timezone = 'America/New_York';
        $startDate = new \DateTimeImmutable($start, new \DateTimeZone($timezone));

        self::assertEquals($expectedNext, Yasumi::nextWorkingDay($provider, $startDate)->format(self::FORMAT_DATE));
        self::assertEquals($expectedPrevious, Yasumi::prevWorkingDay($provider, $startDate)->format(self::FORMAT_DATE));
    }

    /**
     * @return array<array> list of start dates with their expected next and previous working days
     */
    public static function dataProviderObservedHolidayInNeighbouringYear(): array
    {
        return [
            ['2021-12-30', '2022-01-03', '2021-12-29'],
            ['2022-01-03', '2022-01-04', '2021-12-30'],
            ['2021-12-31', '2022-01-03', '2021-12-30'],
        ];
    }
}
