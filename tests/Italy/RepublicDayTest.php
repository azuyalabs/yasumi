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

namespace Yasumi\tests\Italy;

use PHPUnit\Framework\Attributes\TestWith;
use Yasumi\Holiday;
use Yasumi\tests\HolidayTestCase;

/**
 * Class containing tests for Republic Day in Italy.
 *
 * Festa della Repubblica (in English, Republic Day) is the Italian National Day and Republic Day, which is celebrated
 * on 2 June each year. The day commemorates the institutional referendum held by universal suffrage in 1946, in which
 * the Italian people were called to the polls to decide on the form of government, following the Second World War and
 * the fall of Fascism.
 *
 * @see https://en.wikipedia.org/wiki/Festa_della_Repubblica
 */
class RepublicDayTest extends ItalyBaseTestCase implements HolidayTestCase
{
    /**
     * The name of the holiday.
     */
    public const HOLIDAY = 'republicDay';

    /**
     * The year in which the holiday was first established.
     */
    public const ESTABLISHMENT_YEAR = 1946;

    /**
     * Tests Republic Day from 1946 to 1976, and on or after 2001 (2 June).
     *
     * @throws \Exception
     */
    public function testRepublicDayOnAfter1946(): void
    {
        $year = static::generateRandomYear(self::ESTABLISHMENT_YEAR, 1976);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-6-2", new \DateTimeZone(self::TIMEZONE))
        );

        $year = static::generateRandomYear(2001);
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime("{$year}-6-2", new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests Republic Day from 1977 to 2000. In these years it was held on the first Sunday of June.
     *
     * @param int    $year     the year for which the holiday defined in this test needs to be tested
     * @param string $expected the expected date
     *
     * @throws \Exception
     */
    #[TestWith([1977, '1977-06-05'])]
    #[TestWith([1990, '1990-06-03'])]
    #[TestWith([2000, '2000-06-04'])]
    public function testRepublicDayFrom1977To2000(int $year, string $expected): void
    {
        $this->assertHoliday(
            self::REGION,
            self::HOLIDAY,
            $year,
            new \DateTime($expected, new \DateTimeZone(self::TIMEZONE))
        );
    }

    /**
     * Tests Republic Day before 1946.
     *
     * @throws \Exception
     */
    public function testRepublicDayBefore1946(): void
    {
        $this->assertNotHoliday(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(1000, self::ESTABLISHMENT_YEAR - 1)
        );
    }

    /**
     * Tests translated name of Republic Day.
     *
     * @throws \Exception
     */
    public function testTranslation(): void
    {
        $this->assertTranslatedHolidayName(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            [self::LOCALE => 'Festa della Repubblica']
        );
    }

    /**
     * Tests type of the holiday defined in this test.
     *
     * @throws \Exception
     */
    public function testHolidayType(): void
    {
        $this->assertHolidayType(
            self::REGION,
            self::HOLIDAY,
            static::generateRandomYear(self::ESTABLISHMENT_YEAR),
            Holiday::TYPE_OFFICIAL
        );
    }
}
