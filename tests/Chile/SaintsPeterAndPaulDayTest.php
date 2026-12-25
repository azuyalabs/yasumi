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
 * Class for testing Saints Peter and Paul Day in Chile.
 */
class SaintsPeterAndPaulDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'saintsPeterAndPaulDay';

    /** @throws \Exception */
    #[TestWith([2018, '2018-07-02'])]
    #[TestWith([2020, '2020-06-29'])]
    #[TestWith([2021, '2021-06-28'])]
    #[TestWith([2022, '2022-06-27'])]
    #[TestWith([2023, '2023-06-26'])]
    #[TestWith([2024, '2024-06-29'])]
    #[TestWith([2025, '2025-06-29'])]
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
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(1800, Chile::ESTABLISHMENT_YEAR - 1));
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::ESTABLISHMENT_YEAR - 1);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'San Pedro y San Pablo', 'en' => 'Saints Peter and Paul Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
