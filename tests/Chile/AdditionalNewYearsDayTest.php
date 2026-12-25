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
 * Class for testing the additional New Year's Day in Chile.
 */
class AdditionalNewYearsDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'additionalNewYearsDay';

    /** @throws \Exception */
    #[TestWith([2017, '2017-01-02'])]
    #[TestWith([2023, '2023-01-02'])]
    #[TestWith([2034, '2034-01-02'])]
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
    #[TestWith([2006])]
    #[TestWith([2012])]
    #[TestWith([2018])]
    #[TestWith([2024])]
    #[TestWith([2026])]
    public function testNotHoliday(int $year): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, $year);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            2023,
            [self::LOCALE => 'Feriado adicional de Año Nuevo', 'en' => 'Additional New Year’s Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            2023,
            Holiday::TYPE_OFFICIAL
        );
    }
}
