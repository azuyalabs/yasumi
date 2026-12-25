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
 * Class for testing Corpus Christi in Chile.
 */
class CorpusChristiTest extends ChileBaseTestCase implements HolidayTestCase
{
    /** The name of the holiday. */
    public const HOLIDAY = 'corpusChristi';

    /** @throws \Exception */
    #[TestWith([2000, '2000-06-19'])]
    #[TestWith([2001, '2001-06-11'])]
    #[TestWith([2002, '2002-05-27'])]
    #[TestWith([2003, '2003-06-16'])]
    #[TestWith([2004, '2004-06-07'])]
    #[TestWith([2005, '2005-05-23'])]
    #[TestWith([2006, '2006-06-12'])]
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
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR);
        $this->assertNotHoliday(self::REGION, self::HOLIDAY, static::generateRandomYear(Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR));
    }

    /** @throws \Exception */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR, Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR - 1),
            [self::LOCALE => 'Corpus Christi', 'en' => 'Corpus Christi']
        );
    }

    /** @throws \Exception */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(Chile::ESTABLISHMENT_YEAR, Chile::OUR_LADY_OF_MOUNT_CARMEL_YEAR - 1),
            Holiday::TYPE_OFFICIAL
        );
    }
}
