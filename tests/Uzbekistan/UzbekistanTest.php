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

namespace Yasumi\tests\Uzbekistan;

use Yasumi\Holiday;
use Yasumi\Provider\Uzbekistan;
use Yasumi\tests\ProviderTestCase;
use Yasumi\Yasumi;

/**
 * Class for testing holidays in Uzbekistan.
 */
class UzbekistanTest extends UzbekistanBaseTestCase implements ProviderTestCase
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
        $this->year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR);
    }

    /**
     * Tests if all official holidays in Uzbekistan are defined by the provider class.
     */
    public function testOfficialHolidays(): void
    {
        $holidays = [
            'newYearsDay',
            'internationalWomensDay',
            'nowruz',
            'independenceDay',
        ];

        $holidays[] = $this->year <= 1998 ? 'victoryDay' : 'dayOfRemembranceAndHonour';

        if ($this->year >= 1993) {
            $holidays[] = 'constitutionDay';
        }

        if ($this->year >= 1997) {
            $holidays[] = 'teachersDay';
        }

        $this->assertDefinedHolidays($holidays, self::REGION, $this->year, Holiday::TYPE_OFFICIAL);
    }

    /**
     * Tests if all observed holidays in Uzbekistan are defined by the provider class.
     */
    public function testObservedHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_OBSERVANCE);
    }

    /**
     * Tests if all seasonal holidays in Uzbekistan are defined by the provider class.
     */
    public function testSeasonalHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_SEASON);
    }

    /**
     * Tests if all bank holidays in Uzbekistan are defined by the provider class.
     */
    public function testBankHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_BANK);
    }

    /**
     * Tests if all other holidays in Uzbekistan are defined by the provider class.
     */
    public function testOtherHolidays(): void
    {
        $this->assertDefinedHolidays([], self::REGION, $this->year, Holiday::TYPE_OTHER);
    }

    /**
     * Tests the complete list of holidays in 2026, including the days off moved by Decree PF-257
     * (Eid al-Fitr and Eid al-Adha are not part of this provider).
     *
     * @throws \Exception
     */
    public function testHolidaysIn2026(): void
    {
        $dates = [];
        foreach (Yasumi::create(self::REGION, 2026) as $holiday) {
            $dates[] = $holiday->format('Y-m-d');
        }

        self::assertSame([
            '2026-01-01',
            '2026-03-08',
            '2026-03-09',
            '2026-03-21',
            '2026-03-23',
            '2026-05-09',
            '2026-05-11',
            '2026-09-01',
            '2026-10-01',
            '2026-12-08',
        ], $dates);
    }

    /**
     * Tests that no holidays are defined before 1992.
     *
     * @throws \Exception
     */
    public function testNoHolidaysBeforeEstablishment(): void
    {
        $holidays = Yasumi::create(self::REGION, static::generateRandomYear(1000, Uzbekistan::ESTABLISHMENT_YEAR - 1));

        self::assertCount(0, $holidays);
    }

    /** @throws \Exception */
    public function testSources(): void
    {
        $this->assertSources(self::REGION, 4);
    }
}
