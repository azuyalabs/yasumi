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
 * Class for testing Columbus Day in Chile.
 */
class ColumbusDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'columbusDay';

    /** @throws \Exception */
    #[TestWith([2018, '2018-10-15'])]
    #[TestWith([2020, '2020-10-12'])]
    #[TestWith([2021, '2021-10-11'])]
    #[TestWith([2022, '2022-10-10'])]
    #[TestWith([2023, '2023-10-09'])]
    #[TestWith([2024, '2024-10-12'])]
    #[TestWith([2025, '2025-10-12'])]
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
            [self::LOCALE => 'Encuentro de Dos Mundos', 'en' => 'Columbus Day']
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
