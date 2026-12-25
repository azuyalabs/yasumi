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
 * Class for testing National Indigenous Peoples Day in Chile.
 */
class NationalIndigenousPeoplesDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'nationalIndigenousPeoplesDay';

    /** @throws \Exception */
    #[TestWith([2021, '2021-06-21'])]
    #[TestWith([2022, '2022-06-21'])]
    #[TestWith([2023, '2023-06-21'])]
    #[TestWith([2024, '2024-06-20'])]
    #[TestWith([2025, '2025-06-20'])]
    #[TestWith([2026, '2026-06-21'])]
    #[TestWith([2027, '2027-06-21'])]
    #[TestWith([2028, '2028-06-20'])]
    #[TestWith([2046, '2046-06-21'])]
    #[TestWith([2050, '2050-06-20'])]
    #[TestWith([2075, '2075-06-21'])]
    #[TestWith([2079, '2079-06-20'])]
    #[TestWith([2099, '2099-06-20'])]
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
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(1800, Chile::INDIGENOUS_PEOPLES_DAY_YEAR - 1));
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::INDIGENOUS_PEOPLES_DAY_YEAR - 1);
    }

    /** @throws \Exception */
    public function testHolidayAfterLastYear(): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::INDIGENOUS_PEOPLES_DAY_LAST_YEAR + 1);
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(Chile::INDIGENOUS_PEOPLES_DAY_LAST_YEAR + 1));
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::INDIGENOUS_PEOPLES_DAY_YEAR, Chile::INDIGENOUS_PEOPLES_DAY_LAST_YEAR),
            [self::LOCALE => 'Día Nacional de los Pueblos Indígenas', 'en' => 'National Indigenous Peoples Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::INDIGENOUS_PEOPLES_DAY_YEAR, Chile::INDIGENOUS_PEOPLES_DAY_LAST_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
