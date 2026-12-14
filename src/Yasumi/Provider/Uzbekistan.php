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

namespace Yasumi\Provider;

use Yasumi\Exception\UnknownLocaleException;
use Yasumi\Holiday;
use Yasumi\SubstituteHoliday;

/**
 * Provider for all holidays in Uzbekistan.
 *
 * The non-working holidays of Uzbekistan are listed in Article 208 of the Labour Code of 28 October 2022, in force
 * since 30 April 2023. Before that date they were listed in Article 131 of the Labour Code of 21 December 1995, and
 * before that by Law No. 669-XII of 3 July 1992 on holidays. This provider covers holidays from 1992 onwards.
 *
 * Since 30 April 2023 (Article 208, part 2), when a day off coincides with a non-working holiday, the day off is moved
 * to the working day after the holiday. This provider follows the five-day working week, where Saturday and Sunday are
 * days off, so a holiday on a Saturday or a Sunday gives a substitute day off on the next working day. On the six-day
 * working week only Sunday is a day off, so a holiday on a Saturday is not substituted there. The Labour Code of 1995
 * had no such rule, so no holiday is substituted before 30 April 2023.
 *
 * Note: The first days of the Islamic holidays Roʻza hayit (Eid al-Fitr) and Qurbon hayit (Eid al-Adha) are
 * non-working holidays, but are not part of this provider yet. The President sets the date of each of them every year
 * by resolution, only a few days in advance, and the set date has differed from calculated calendars. Islamic holidays
 * are quite complex and at first, an Islamic calendar provider needs to be in place. As a result, the substitute days
 * off that involve an Eid are not calculated either: e.g. in 2032 Nowruz falls on a Sunday and Eid al-Adha is expected
 * on Monday 22 March, so the substitute day off would be Tuesday 23 March, whereas this provider gives Monday 22 March.
 *
 * Note: Additional days off, and days off moved by a decree of the President (Article 208, part 3), are announced each
 * year and are not part of this provider.
 *
 * @see https://lex.uz/docs/6257288
 * @see https://lex.uz/docs/-142859
 * @see https://lex.uz/docs/102240
 */
class Uzbekistan extends AbstractProvider
{
    use CommonHolidays;

    /**
     * Code to identify this Holiday Provider. Typically, this is the ISO3166
     * code corresponding to the respective country or sub-region.
     */
    public const ID = 'UZ';

    /**
     * Year of Law No. 669-XII of 3 July 1992, which set the list of holidays of independent Uzbekistan. This
     * provider covers holidays from this year onwards.
     */
    public const ESTABLISHMENT_YEAR = 1992;

    /**
     * Date on which the Labour Code of 28 October 2022 took effect, and with it the rule that moves a day off
     * that coincides with a non-working holiday.
     */
    public const SUBSTITUTE_HOLIDAY_START_DATE = '2023-04-30';

    /**
     * Initialize holidays for Uzbekistan.
     *
     * @throws \InvalidArgumentException
     * @throws UnknownLocaleException
     * @throws \Exception
     */
    public function initialize(): void
    {
        $this->timezone = 'Asia/Tashkent';

        if ($this->year < self::ESTABLISHMENT_YEAR) {
            return;
        }

        // Add common holidays
        $this->addHoliday($this->newYearsDay($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->internationalWomensDay($this->year, $this->timezone, $this->locale));

        // Calculate other holidays
        $this->calculateNowruz();
        $this->calculateVictoryDay();
        $this->calculateDayOfRemembranceAndHonour();
        $this->calculateIndependenceDay();
        $this->calculateTeachersDay();
        $this->calculateConstitutionDay();

        // Determine whether any of the holidays is substituted on another day
        $this->calculateSubstituteHolidays();
    }

    /**
     * The source of the holidays.
     *
     * @return string[] The source URLs
     */
    public function getSources(): array
    {
        return [
            'https://en.wikipedia.org/wiki/Public_holidays_in_Uzbekistan',
            'https://lex.uz/docs/6257288',
            'https://lex.uz/docs/-142859',
            'https://lex.uz/docs/102240',
        ];
    }

    /**
     * Nowruz.
     *
     * "Navroʻz bayrami". The Persian New Year, celebrated on 21 March. It was declared a day off in 1991 by Decree
     * UP-143 of 12 February 1991 and is listed as a non-working holiday by Law No. 669-XII of 1992.
     *
     * @see https://en.wikipedia.org/wiki/Nowruz
     * @see https://lex.uz/docs/225316
     *
     * @throws \Exception
     */
    protected function calculateNowruz(): void
    {
        $this->addHoliday(new Holiday(
            'nowruz',
            ['en' => 'Nowruz', 'uz_Latn' => 'Navroʻz bayrami'],
            new \DateTime("{$this->year}-03-21", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
            $this->locale
        ));
    }

    /**
     * Victory Day.
     *
     * "Gʻalaba kuni". Commemorated the end of the Second World War in Europe on 9 May. Listed as a non-working holiday
     * by Law No. 669-XII of 1992 until Law No. 772-I of 15 April 1999 renamed the day the Day of Remembrance and
     * Honour.
     *
     * @see https://lex.uz/docs/102240
     *
     * @throws \Exception
     */
    protected function calculateVictoryDay(): void
    {
        if ($this->year <= 1998) {
            $this->addHoliday(new Holiday(
                'victoryDay',
                ['en' => 'Victory Day', 'uz_Latn' => 'Gʻalaba kuni'],
                new \DateTime("{$this->year}-05-09", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
                $this->locale
            ));
        }
    }

    /**
     * Day of Remembrance and Honour.
     *
     * "Xotira va qadrlash kuni". Honours the memory of those who died in the Second World War and the veterans, on
     * 9 May. Victory Day was renamed the Day of Remembrance and Honour by Law No. 772-I of 15 April 1999.
     *
     * @see https://lex.uz/docs/-142859
     *
     * @throws \Exception
     */
    protected function calculateDayOfRemembranceAndHonour(): void
    {
        if ($this->year >= 1999) {
            $this->addHoliday(new Holiday(
                'dayOfRemembranceAndHonour',
                ['en' => 'Day of Remembrance and Honour', 'uz_Latn' => 'Xotira va qadrlash kuni'],
                new \DateTime("{$this->year}-05-09", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
                $this->locale
            ));
        }
    }

    /**
     * Independence Day.
     *
     * "Mustaqillik kuni". Uzbekistan declared its independence on 31 August 1991. 1 September is listed as a
     * non-working holiday by Law No. 669-XII of 3 July 1992.
     *
     * @see https://en.wikipedia.org/wiki/Independence_Day_(Uzbekistan)
     * @see https://lex.uz/docs/102240
     *
     * @throws \Exception
     */
    protected function calculateIndependenceDay(): void
    {
        if ($this->year >= 1991) {
            $this->addHoliday(new Holiday(
                'independenceDay',
                ['uz_Latn' => 'Mustaqillik kuni'],
                new \DateTime("{$this->year}-09-01", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
                $this->locale
            ));
        }
    }

    /**
     * Teachers’ and Mentors’ Day.
     *
     * "Oʻqituvchi va murabbiylar kuni". Added to the non-working holidays of Article 131 of the Labour Code by
     * Law No. 367-I of 27 December 1996, and therefore first observed as a day off in 1997.
     *
     * @see https://lex.uz/docs/-142859
     *
     * @throws \Exception
     */
    protected function calculateTeachersDay(): void
    {
        if ($this->year >= 1997) {
            $this->addHoliday(new Holiday(
                'teachersDay',
                ['en' => 'Teachers’ and Mentors’ Day', 'uz_Latn' => 'Oʻqituvchi va murabbiylar kuni'],
                new \DateTime("{$this->year}-10-01", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
                $this->locale
            ));
        }
    }

    /**
     * Constitution Day.
     *
     * "Oʻzbekiston Respublikasi Konstitutsiyasi kuni". The Constitution of Uzbekistan was adopted on
     * 8 December 1992. The law of the same day, No. 724-XII, declared 8 December a day off, therefore it is
     * first observed as a day off in 1993.
     *
     * @see https://en.wikipedia.org/wiki/Constitution_of_Uzbekistan
     * @see https://lex.uz/docs/20740
     *
     * @throws \Exception
     */
    protected function calculateConstitutionDay(): void
    {
        if ($this->year >= 1993) {
            $this->addHoliday(new Holiday(
                'constitutionDay',
                ['en' => 'Constitution Day', 'uz_Latn' => 'Oʻzbekiston Respublikasi Konstitutsiyasi kuni'],
                new \DateTime("{$this->year}-12-08", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
                $this->locale
            ));
        }
    }

    /**
     * Calculate substitute holidays.
     *
     * Article 208 of the Labour Code of 2022, in force since 30 April 2023, determines that when a day off coincides
     * with a non-working holiday, the day off is moved to the working day following the holiday. On the five-day
     * working week, a holiday on a Saturday or a Sunday is therefore substituted on the next day that is neither a
     * weekend day, a holiday, nor another substitute day. For example, Women’s Day fell on a Sunday in 2026 and was
     * substituted on Monday 9 March, and Nowruz fell on a Saturday in 2026 and was substituted on Monday 23 March.
     *
     * @throws \InvalidArgumentException
     * @throws UnknownLocaleException
     * @throws \Exception
     */
    protected function calculateSubstituteHolidays(): void
    {
        $startDate = new \DateTime(
            self::SUBSTITUTE_HOLIDAY_START_DATE,
            DateTimeZoneFactory::getDateTimeZone($this->timezone)
        );

        $holidayDates = [];
        foreach ($this->getHolidays() as $holiday) {
            $holidayDates[$holiday->format('Y-m-d')] = true;
        }

        // Loop through all defined holidays
        foreach ($this->getHolidays() as $holiday) {
            if (! $holiday instanceof Holiday) {
                continue;
            }

            // The rule applies from the day the Labour Code of 2022 took effect
            if ($holiday < $startDate) {
                continue;
            }

            // Substitute holiday is only given when the holiday falls on a weekend day
            if (! $this->isWeekendDay($holiday)) {
                continue;
            }

            $date = clone $holiday;
            do {
                $date->add(new \DateInterval('P1D'));
            } while ($this->isWeekendDay($date) || isset($holidayDates[$date->format('Y-m-d')]));

            $holidayDates[$date->format('Y-m-d')] = true;

            $this->addHoliday(new SubstituteHoliday(
                $holiday,
                [],
                $date,
                $this->locale
            ));
        }
    }
}
