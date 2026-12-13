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
 * Class for testing Victory Day in Uzbekistan.
 *
 * Fixed date: 9 May. Renamed the Day of Remembrance and Honour in 1999.
 */
class VictoryDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'victoryDay';

    public const LAST_YEAR = 1998;

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR, self::LAST_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-05-09", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Victory Day is not a holiday before 1992.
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
     * Tests that Victory Day is not a holiday after 1998, when the day was renamed.
     *
     * @throws \Exception
     */
    public function testHolidayAfterRenaming(): void
    {
        $this->assertNotHoliday(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::LAST_YEAR + 1)
        );
    }

    /**
     * Tests the substitute holiday when Victory Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 1998 Victory Day falls on a Saturday, but no holiday was substituted under the Labour Code of 1995, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 1998);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR, self::LAST_YEAR),
            [self::LOCALE => 'Gʻalaba kuni', 'en' => 'Victory Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR, self::LAST_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
