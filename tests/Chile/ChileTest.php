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

namespace Yasumi\tests\Chile;

use PHPUnit\Framework\Attributes\DataProvider;
use Yasumi\Filters\OfficialHolidaysFilter;
use Yasumi\Holiday;
use Yasumi\Provider\Chile;
use Yasumi\tests\ProviderTestCase;
use Yasumi\Yasumi;

/**
 * Class for testing holidays in Chile.
 */
class ChileTest extends ChileBaseTestCase implements ProviderTestCase
{
    /** @var int year random year number used for all tests in this Test Case */
    protected int $year;

    /**
     * Initial setup of this Test Case.
     *
     * @throws \Exception
     */
    protected function setUp(): void
    {
        $this->year = static::generateRandomYear(Chile::ESTABLISHMENT_YEAR);
    }

    /**
     * Tests if all official holidays in Chile are defined by the provider class.
     */
    public function testOfficialHolidays(): void
    {
        $holidays = [
            'newYearsDay',
            'goodFriday',
            'easterSaturday',
            'internationalWorkersDay',
            'navyDay',
            'saintsPeterAndPaulDay',
            'assumptionOfMary',
            'independenceDay',
            'armyDay',
            'columbusDay',
            'allSaintsDay',
            'immaculateConception',
            'christmasDay',
        ];

        if ($this->year <= 2001) {
            $holidays[] = 'nationalUnityDay';
        }

        $holidays[] = $this->year < Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR ? 'corpusChristi' : 'ourLadyOfMountCarmelDay';

        if ($this->year >= Chile::REFORMATION_DAY_YEAR) {
            $holidays[] = 'reformationDay';
        }

        if ($this->year >= Chile::INDIGENOUS_PEOPLES_DAY_YEAR && $this->year <= Chile::INDIGENOUS_PEOPLES_DAY_LAST_YEAR) {
            $holidays[] = 'nationalIndigenousPeoplesDay';
        }

        $this->assertDefinedHolidays($holidays, self::REGION, $this->year, Holiday::TYPE_OFFICIAL);
    }

    /**
     * Tests if all observed holidays in Chile are defined by the provider class.
     */
    public function testObservedHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_OBSERVANCE);
    }

    /**
     * Tests if all seasonal holidays in Chile are defined by the provider class.
     */
    public function testSeasonalHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_SEASON);
    }

    /**
     * Tests if all bank holidays in Chile are defined by the provider class.
     */
    public function testBankHolidays(): void
    {
        $this->assertDefinedHolidays(['newYearsEve'], self::REGION, $this->year, Holiday::TYPE_BANK);
    }

    /**
     * Tests if all other holidays in Chile are defined by the provider class.
     */
    public function testOtherHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_OTHER);
    }

    /**
     * Tests the complete list of official holidays of a year.
     *
     * @param list<string> $expected
     *
     * @throws \Exception
     */
    #[DataProvider('officialHolidaysOfYearProvider')]
    public function testOfficialHolidaysOfYear(int $year, array $expected): void
    {
        $dates = [];
        foreach (new OfficialHolidaysFilter(Yasumi::create(self::REGION, $year)->getIterator()) as $holiday) {
            $dates[] = $holiday->format('Y-m-d');
        }

        self::assertSame($expected, $dates);
    }

    /** @return \Generator<string, array{int, list<string>}> */
    public static function officialHolidaysOfYearProvider(): \Generator
    {
        yield '2000' => [2000, [
            '2000-01-01',
            '2000-04-21',
            '2000-04-22',
            '2000-05-01',
            '2000-05-21',
            '2000-06-19',
            '2000-06-26',
            '2000-08-15',
            '2000-09-04',
            '2000-09-18',
            '2000-09-19',
            '2000-10-09',
            '2000-11-01',
            '2000-12-08',
            '2000-12-25',
        ]];
        yield '2004' => [2004, [
            '2004-01-01',
            '2004-04-09',
            '2004-04-10',
            '2004-05-01',
            '2004-05-21',
            '2004-06-07',
            '2004-06-28',
            '2004-08-15',
            '2004-09-17',
            '2004-09-18',
            '2004-09-19',
            '2004-10-11',
            '2004-11-01',
            '2004-12-08',
            '2004-12-25',
        ]];
        yield '2010' => [2010, [
            '2010-01-01',
            '2010-04-02',
            '2010-04-03',
            '2010-05-01',
            '2010-05-21',
            '2010-06-28',
            '2010-07-16',
            '2010-08-15',
            '2010-09-17',
            '2010-09-18',
            '2010-09-19',
            '2010-09-20',
            '2010-10-11',
            '2010-10-31',
            '2010-11-01',
            '2010-12-08',
            '2010-12-25',
        ]];
        yield '2023' => [2023, [
            '2023-01-01',
            '2023-01-02',
            '2023-04-07',
            '2023-04-08',
            '2023-05-01',
            '2023-05-21',
            '2023-06-21',
            '2023-06-26',
            '2023-07-16',
            '2023-08-15',
            '2023-09-18',
            '2023-09-19',
            '2023-10-09',
            '2023-10-27',
            '2023-11-01',
            '2023-12-08',
            '2023-12-25',
        ]];
        yield '2026' => [2026, [
            '2026-01-01',
            '2026-04-03',
            '2026-04-04',
            '2026-05-01',
            '2026-05-21',
            '2026-06-21',
            '2026-06-29',
            '2026-07-16',
            '2026-08-15',
            '2026-09-18',
            '2026-09-19',
            '2026-10-12',
            '2026-10-31',
            '2026-11-01',
            '2026-12-08',
            '2026-12-25',
        ]];
    }

    /**
     * Tests that no holidays are defined before the first year covered by the provider.
     *
     * @throws \Exception
     */
    public function testNoHolidaysBeforeEstablishment(): void
    {
        self::assertCount(0, Yasumi::create(self::REGION, Chile::ESTABLISHMENT_YEAR - 1));
    }

    /** @throws \Exception */
    public function testSources(): void
    {
        $this->assertSources(self::REGION, 12);
    }
}
