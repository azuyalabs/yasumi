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
 * Class for testing Teachers’ and Mentors’ Day in Uzbekistan.
 *
 * Fixed date: 1 October, since 1997.
 */
class TeachersDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'teachersDay';

    public const ESTABLISHMENT_YEAR = 1997;

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(self::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-10-01", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Teachers’ and Mentors’ Day is not a holiday before 1997.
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
     * Tests the substitute holiday when Teachers’ and Mentors’ Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2023 Teachers’ and Mentors’ Day falls on a Sunday, the first such case after the Labour Code of 2022 took effect, so Monday 2 October is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2023,
            new \DateTime('2023-10-02', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2028 Teachers’ and Mentors’ Day falls on a Sunday, so Monday 2 October is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2028,
            new \DateTime('2028-10-02', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2022 Teachers’ and Mentors’ Day falls on a Saturday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2022);

        // In 2027 Teachers’ and Mentors’ Day falls on a Friday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2027);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Oʻqituvchi va murabbiylar kuni', 'en' => 'Teachers’ and Mentors’ Day']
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
