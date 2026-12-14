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
 * Class for testing Constitution Day in Uzbekistan.
 *
 * Fixed date: 8 December, since 1993.
 */
class ConstitutionDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'constitutionDay';

    public const ESTABLISHMENT_YEAR = 1993;

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(self::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-12-08", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Constitution Day is not a holiday before 1993.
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
     * Tests the substitute holiday when Constitution Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2024 Constitution Day falls on a Sunday, so Monday 9 December is a day off (Decree PF-213).
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2024,
            new \DateTime('2024-12-09', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2029 Constitution Day falls on a Saturday, so Monday 10 December is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2029,
            new \DateTime('2029-12-10', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2019 Constitution Day falls on a Sunday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2019);

        // In 2025 Constitution Day falls on a Monday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2025);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Oʻzbekiston Respublikasi Konstitutsiyasi kuni', 'en' => 'Constitution Day']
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
