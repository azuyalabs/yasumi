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

use PHPUnit\Framework\Attributes\TestWith;
use Yasumi\Holiday;
use Yasumi\Provider\Chile;
use Yasumi\tests\HolidayTestCase;

/**
 * Class for testing Reformation Day in Chile.
 */
class ReformationDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'reformationDay';

    /** @throws \Exception */
    #[TestWith([2008, '2008-10-31'])]
    #[TestWith([2017, '2017-10-27'])]
    #[TestWith([2018, '2018-11-02'])]
    #[TestWith([2019, '2019-10-31'])]
    #[TestWith([2020, '2020-10-31'])]
    #[TestWith([2021, '2021-10-31'])]
    #[TestWith([2022, '2022-10-31'])]
    #[TestWith([2023, '2023-10-27'])]
    #[TestWith([2025, '2025-10-31'])]
    #[TestWith([2029, '2029-11-02'])]
    public function testHoliday(int $year, string $expected): void
    {
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime($expected, new \DateTimeZone(self::TIMEZONE))
        );
    }

    /** @throws \Exception */
    public function testHolidayBeforeEstablishment(): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(1800, Chile::REFORMATION_DAY_YEAR - 1));
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::REFORMATION_DAY_YEAR - 1);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::REFORMATION_DAY_YEAR),
            [self::LOCALE => 'Día Nacional de las Iglesias Evangélicas y Protestantes', 'en' => 'Reformation Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::REFORMATION_DAY_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
