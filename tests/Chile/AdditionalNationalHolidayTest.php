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
use Yasumi\tests\HolidayTestCase;

/**
 * Class for testing the days added before or after 18 and 19 September in Chile.
 */
class AdditionalNationalHolidayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'additionalNationalHoliday';

    /** The name of the second additional holiday of 2010. */
    public const SECOND_HOLIDAY = 'secondAdditionalNationalHoliday';

    /** @throws \Exception */
    #[TestWith([2004, '2004-09-17'])]
    #[TestWith([2007, '2007-09-17'])]
    #[TestWith([2010, '2010-09-17'])]
    #[TestWith([2012, '2012-09-17'])]
    #[TestWith([2013, '2013-09-20'])]
    #[TestWith([2018, '2018-09-17'])]
    #[TestWith([2019, '2019-09-20'])]
    #[TestWith([2021, '2021-09-17'])]
    #[TestWith([2022, '2022-09-16'])]
    #[TestWith([2024, '2024-09-20'])]
    #[TestWith([2027, '2027-09-17'])]
    #[TestWith([2032, '2032-09-17'])]
    public function testHoliday(int $year, string $expected): void
    {
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime($expected, new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests the years without additional days. In 2001 and 2002, 18 September falls on Tuesday and Wednesday, but the
     * rule only exists since 2007.
     *
     * @throws \Exception
     */
    #[TestWith([1999])]
    #[TestWith([2001])]
    #[TestWith([2002])]
    #[TestWith([2016])]
    #[TestWith([2017])]
    #[TestWith([2020])]
    #[TestWith([2023])]
    #[TestWith([2025])]
    #[TestWith([2026])]
    public function testNotHoliday(int $year): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, $year);
    }

    /**
     * Tests the second additional day, which only existed in 2010.
     *
     * @throws \Exception
     */
    public function testSecondHoliday(): void
    {
        $this->assertHoliday(
            self::REGION,
            self::SECOND_HOLIDAY,
            2010,
            new \DateTime('2010-09-20', new \DateTimeZone(self::TIMEZONE))
        );
        $this->assertNotHoliday(self::REGION, self::SECOND_HOLIDAY, 2009);
        $this->assertNotHoliday(self::REGION, self::SECOND_HOLIDAY, 2011);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        foreach ([self::HOLIDAY, self::SECOND_HOLIDAY] as $holiday) {
            $this->assertTranslatedHolidayName(
                self::REGION,
                $holiday,
                2010,
                [self::LOCALE => 'Feriado adicional de Fiestas Patrias', 'en' => 'Additional National Holiday']
            );
        }
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(self::REGION, self::HOLIDAY, 2010, Holiday::TYPE_OFFICIAL);
        $this->assertHolidayType(self::REGION, self::SECOND_HOLIDAY, 2010, Holiday::TYPE_OFFICIAL);
    }
}
