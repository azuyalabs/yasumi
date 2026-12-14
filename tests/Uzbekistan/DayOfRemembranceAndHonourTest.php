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
use Yasumi\tests\HolidayTestCase;

/**
 * Class for testing Day of Remembrance and Honour in Uzbekistan.
 *
 * Fixed date: 9 May. Known as Victory Day until 1998.
 */
class DayOfRemembranceAndHonourTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'dayOfRemembranceAndHonour';

    public const ESTABLISHMENT_YEAR = 1999;

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(self::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-05-09", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Day of Remembrance and Honour is not a holiday before 1999.
     *
     * @throws \Exception
     */
    public function testHolidayBeforeEstablishment(): void
    {
        $this->assertNotHoliday(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(1000, self::ESTABLISHMENT_YEAR - 1)
        );
    }

    /**
     * Tests the substitute holiday when Day of Remembrance and Honour falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2026 Day of Remembrance and Honour falls on a Saturday, so Monday 11 May is a day off (Decree PF-257).
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2026,
            new \DateTime('2026-05-11', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2027 Day of Remembrance and Honour falls on a Sunday, so Monday 10 May is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2027,
            new \DateTime('2027-05-10', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2021 Day of Remembrance and Honour falls on a Sunday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2021);

        // In 2025 Day of Remembrance and Honour falls on a Friday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2025);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Xotira va qadrlash kuni', 'en' => 'Day of Remembrance and Honour']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
