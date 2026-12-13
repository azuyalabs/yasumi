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
 * Class for testing Independence Day in Uzbekistan.
 *
 * Fixed date: 1 September.
 */
class IndependenceDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'independenceDay';

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-09-01", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Independence Day is not a holiday before 1992.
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
     * Tests the substitute holiday when Independence Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2024 Independence Day falls on a Sunday, so Monday 2 September is a day off (Decree PF-213).
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2024,
            new \DateTime('2024-09-02', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2029 Independence Day falls on a Saturday, so Monday 3 September is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2029,
            new \DateTime('2029-09-03', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2019 Independence Day falls on a Sunday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2019);

        // In 2025 Independence Day falls on a Monday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2025);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Mustaqillik kuni', 'en' => 'Independence Day']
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
