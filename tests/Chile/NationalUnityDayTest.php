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
 * Class for testing National Unity Day in Chile.
 */
class NationalUnityDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'nationalUnityDay';

    /** @throws \Exception */
    #[TestWith([2000, '2000-09-04'])]
    #[TestWith([2001, '2001-09-03'])]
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
    public function testHolidayAfterLastYear(): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, 2002);
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(2002));
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR, 2001),
            [self::LOCALE => 'Día de la Unidad Nacional', 'en' => 'National Unity Day']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR, 2001),
            Holiday::TYPE_OFFICIAL
        );
    }
}
