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
 * Class for testing Nowruz in Uzbekistan.
 *
 * Fixed date: 21 March.
 */
class NowruzTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'nowruz';

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-03-21", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Nowruz is not a holiday before 1992.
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
     * Tests the substitute holiday when Nowruz falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2026 Nowruz falls on a Saturday, so Monday 23 March is a day off (Decree PF-257).
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2026,
            new \DateTime('2026-03-23', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2027 Nowruz falls on a Sunday, so Monday 22 March is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2027,
            new \DateTime('2027-03-22', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2020 Nowruz falls on a Saturday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2020);

        // In 2024 Nowruz falls on a Thursday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2024);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Navroʻz bayrami', 'en' => 'Nowruz']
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
