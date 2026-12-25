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

use Yasumi\Holiday;
use Yasumi\Provider\Chile;
use Yasumi\tests\HolidayTestCase;

/**
 * Class for testing the day of Our Lady of Mount Carmel in Chile.
 */
class OurLadyOfMountCarmelDayTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'ourLadyOfMountCarmelDay';

    /** @throws \Exception */
    public function testHoliday(): void
    {
        $year = static::generateRandomYear(Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-07-16", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /** @throws \Exception */
    public function testHolidayBeforeEstablishment(): void
    {
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(1800, Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR - 1));
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR - 1);
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR),
            [self::LOCALE => 'Día de la Virgen del Carmen', 'en' => 'Our Lady of Mount Carmel']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
