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
use Yasumi\tests\HolidayTestCase;

/**
 * Class for testing New Year’s Day in Uzbekistan.
 *
 * Fixed date: 1 January.
 */
class NewYearsDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'newYearsDay';

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-01-01", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that New Year’s Day is not a holiday before 1992.
     *
     * @throws \Exception
     */
    public function testHolidayBeforeEstablishment(): void
    {
        $this->assertNotHoliday(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(1000, Uzbekistan::ESTABLISHMENT_YEAR - 1)
        );
    }

    /**
     * Tests the substitute holiday when New Year’s Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2028 New Year’s Day falls on a Saturday, so Monday 3 January is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2028,
            new \DateTime('2028-01-03', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2034 New Year’s Day falls on a Sunday, so Monday 2 January is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2034,
            new \DateTime('2034-01-02', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2023 New Year’s Day falls on a Sunday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2023);

        // In 2024 New Year’s Day falls on a Monday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2024);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Yangi yil', 'en' => 'New Year’s Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
