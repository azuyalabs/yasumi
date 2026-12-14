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
use Yasumi\Yasumi;

/**
 * Class for testing Women’s Day in Uzbekistan.
 *
 * Fixed date: 8 March.
 */
class InternationalWomensDayTest extends UzbekistanBaseTestCase implements HolidayTestCase
{
    public const HOLIDAY = 'internationalWomensDay';

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-03-08", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests that Women’s Day is not a holiday before 1992.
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
     * Tests the substitute holiday when Women’s Day falls on a weekend day.
     *
     * @throws \Exception
     */
    public function testSubstituteHoliday(): void
    {
        // In 2026 Women’s Day falls on a Sunday, so Monday 9 March is a day off (Decree PF-257).
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2026,
            new \DateTime('2026-03-09', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2025 Women’s Day falls on a Saturday, so Monday 10 March is a day off.
        $this->assertSubstituteHoliday(
            self::REGION,
            self::HOLIDAY,
            2025,
            new \DateTime('2025-03-10', new \DateTimeZone(self::TIMEZONE))
        );

        // In 2020 Women’s Day falls on a Sunday, but before the Labour Code of 2022 took effect on 30 April 2023, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2020);

        // In 2024 Women’s Day falls on a Friday, so no substitute holiday is given.
        $this->assertNotSubstituteHoliday(self::REGION, self::HOLIDAY, 2024);
    }

    /**
     * Tests the translated name of the substitute holiday.
     *
     * @throws \Exception
     */
    public function testSubstituteHolidayTranslation(): void
    {
        $holidays = Yasumi::create(self::REGION, 2026, self::LOCALE);
        $substitute = $holidays->getHoliday('substituteHoliday:' . self::HOLIDAY);

        self::assertInstanceOf(Holiday::class, $substitute);
        self::assertSame('Xotin-qizlar kuni (koʻchirilgan dam olish kuni)', $substitute->getName());
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Uzbekistan::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Xotin-qizlar kuni', 'en' => 'International Women’s Day']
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
