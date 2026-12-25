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

/**
 * Provider for all holidays in Chile.
 *
 * This provider covers holidays from 2000 onwards, the year in which Ley 19.668 started to move some of them to a
 * Monday.
 *
 * Note: Election days and census days are also holidays, but they are not part of this provider as their dates do not
 * follow a yearly rule. The holidays of a single region or commune (e.g. 7 June in Arica y Parinacota) are not
 * included either.
 *
 * @see https://en.wikipedia.org/wiki/Public_holidays_in_Chile
 * @see https://www.bcn.cl/leychile/navegar?idLey=2977
 */
class Chile extends AbstractProvider
{
    use CommonHolidays;
    use ChristianHolidays;

    /**
     * Code to identify this Holiday Provider. Typically, this is the ISO3166
     * code corresponding to the respective country or sub-region.
     */
    public const ID = 'CL';

    /** First year covered by this provider: the year of Ley 19.668. */
    public const ESTABLISHMENT_YEAR = 2000;

    /** Year of Ley 20.148, which replaced Corpus Christi with the day of Our Lady of Mount Carmel. */
    public const OUR_LADY_OF_MOUNT_CARMEL_YEAR = 2007;

    /** Year of Ley 20.299, which established the day of the Evangelical and Protestant Churches. */
    public const REFORMATION_DAY_YEAR = 2008;

    /** Year of Ley 21.357, which established the National Indigenous Peoples Day. */
    public const INDIGENOUS_PEOPLES_DAY_YEAR = 2021;

    /** Last year for which the day of the winter solstice is calculated. */
    public const INDIGENOUS_PEOPLES_DAY_LAST_YEAR = 2099;

    /** The yearly shift of the solstice, in days, compared to a calendar year of 365 days. */
    private const SOLSTICE_GRADIENT = 0.242194;

    /**
     * The initial parameter of the approximate expression to calculate the day of the June solstice in Chile (UTC-4)
     * from 2022 to 2099.
     */
    private const SOLSTICE_PARAM_2099 = 21.02;

    /**
     * Initialize holidays for Chile.
     *
     * @throws \InvalidArgumentException
     * @throws UnknownLocaleException
     * @throws \Exception
     */
    public function initialize(): void
    {
        $this->timezone = 'America/Santiago';

        if ($this->year < self::ESTABLISHMENT_YEAR) {
            return;
        }

        // Add common holidays
        $this->addHoliday($this->newYearsDay($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->internationalWorkersDay($this->year, $this->timezone, $this->locale));

        // Banks are closed on 31 December (Ley General de Bancos, art. 38), but it is not a public holiday
        $this->addHoliday($this->newYearsEve($this->year, $this->timezone, $this->locale, Holiday::TYPE_BANK));

        // Add common Christian holidays
        $this->addHoliday($this->goodFriday($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->assumptionOfMary($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->allSaintsDay($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->immaculateConception($this->year, $this->timezone, $this->locale));
        $this->addHoliday($this->christmasDay($this->year, $this->timezone, $this->locale));

        // Calculate other holidays
        $this->calculateAdditionalNewYearsDay();
        $this->calculateHolySaturday();
        $this->calculateNavyDay();
        $this->calculateCorpusChristi();
        $this->calculateNationalIndigenousPeoplesDay();
        $this->calculateSaintsPeterAndPaulDay();
        $this->calculateOurLadyOfMountCarmelDay();
        $this->calculateNationalUnityDay();
        $this->calculateIndependenceDay();
        $this->calculateArmyDay();
        $this->calculateAdditionalNationalHolidays();
        $this->calculateColumbusDay();
        $this->calculateReformationDay();
    }

    /**
     * The source of the holidays.
     *
     * @return string[] The source URLs
     */
    public function getSources(): array
    {
        return [
            'https://en.wikipedia.org/wiki/Public_holidays_in_Chile',
            'https://www.bcn.cl/leychile/navegar?idLey=2977',
            'https://www.bcn.cl/leychile/navegar?idLey=19668',
            'https://www.bcn.cl/leychile/navegar?idLey=19793',
            'https://www.bcn.cl/leychile/navegar?idLey=19973',
            'https://www.bcn.cl/leychile/navegar?idLey=20148',
            'https://www.bcn.cl/leychile/navegar?idLey=20215',
            'https://www.bcn.cl/leychile/navegar?idLey=20299',
            'https://www.bcn.cl/leychile/navegar?idLey=20450',
            'https://www.bcn.cl/leychile/navegar?idLey=20983',
            'https://www.bcn.cl/leychile/navegar?idLey=21357',
            'https://www.bcn.cl/leychile/navegar?idLey=21482',
        ];
    }

    /**
     * Additional New Year's Day.
     *
     * Since 2017, Monday 2 January is a holiday when 1 January falls on a Sunday (Ley 20.983).
     *
     * @throws \Exception
     */
    protected function calculateAdditionalNewYearsDay(): void
    {
        $date = $this->createDate('01-02');

        if ($this->year < 2017 || '1' !== $date->format('N')) {
            return;
        }

        $this->addHoliday(new Holiday(
            'additionalNewYearsDay',
            ['en' => 'Additional New Year’s Day', 'es' => 'Feriado adicional de Año Nuevo'],
            $date,
            $this->locale
        ));
    }

    /**
     * Holy Saturday.
     *
     * @throws \Exception
     */
    protected function calculateHolySaturday(): void
    {
        $this->addHoliday(new Holiday(
            'easterSaturday',
            ['en' => 'Holy Saturday', 'es' => 'Sábado Santo'],
            \DateTime::createFromInterface($this->calculateEaster($this->year, $this->timezone))->modify('-1 day'),
            $this->locale
        ));
    }

    /**
     * Navy Day.
     *
     * Commemorates the Battle of Iquique of 21 May 1879.
     *
     * @see https://en.wikipedia.org/wiki/Navy_Day_(Chile)
     *
     * @throws \Exception
     */
    protected function calculateNavyDay(): void
    {
        $this->addHoliday(new Holiday(
            'navyDay',
            ['en' => 'Navy Day', 'es' => 'Día de las Glorias Navales'],
            $this->createDate('05-21'),
            $this->locale
        ));
    }

    /**
     * Corpus Christi.
     *
     * Moved from Thursday to the Monday of the same week (Ley 19.668), until Ley 20.148 replaced it with the day of
     * Our Lady of Mount Carmel in 2007.
     *
     * @throws \Exception
     */
    protected function calculateCorpusChristi(): void
    {
        if ($this->year >= self::OUR_LADY_OF_MOUNT_CARMEL_YEAR) {
            return;
        }

        $this->addHoliday(new Holiday(
            'corpusChristi',
            [],
            \DateTime::createFromInterface($this->calculateEaster($this->year, $this->timezone))->modify('+57 days'),
            $this->locale
        ));
    }

    /**
     * National Indigenous Peoples Day.
     *
     * Held on the day of the winter solstice in the southern hemisphere, either 20 or 21 June (Ley 21.357). For its
     * first year, 2021, the law set it on 21 June.
     *
     * The approximation is only valid until 2099, as 2100 is not a leap year.
     *
     * @throws \Exception
     */
    protected function calculateNationalIndigenousPeoplesDay(): void
    {
        if ($this->year < self::INDIGENOUS_PEOPLES_DAY_YEAR || $this->year > self::INDIGENOUS_PEOPLES_DAY_LAST_YEAR) {
            return;
        }

        $day = 21;
        if ($this->year > self::INDIGENOUS_PEOPLES_DAY_YEAR) {
            $years = $this->year - 1980;
            $day = (int) floor(self::SOLSTICE_PARAM_2099 + self::SOLSTICE_GRADIENT * $years - floor($years / 4));
        }

        $this->addHoliday(new Holiday(
            'nationalIndigenousPeoplesDay',
            ['es' => 'Día Nacional de los Pueblos Indígenas'],
            $this->createDate("06-{$day}"),
            $this->locale
        ));
    }

    /**
     * Saints Peter and Paul Day.
     *
     * Held on 29 June or on a Monday close to it (Ley 19.668).
     *
     * @throws \Exception
     */
    protected function calculateSaintsPeterAndPaulDay(): void
    {
        $this->addHoliday(new Holiday(
            'saintsPeterAndPaulDay',
            [],
            $this->moveToMonday($this->createDate('06-29')),
            $this->locale
        ));
    }

    /**
     * Day of Our Lady of Mount Carmel, patron saint of Chile.
     *
     * Established by Ley 20.148 to replace Corpus Christi.
     *
     * @throws \Exception
     */
    protected function calculateOurLadyOfMountCarmelDay(): void
    {
        if ($this->year < self::OUR_LADY_OF_MOUNT_CARMEL_YEAR) {
            return;
        }

        $this->addHoliday(new Holiday(
            'ourLadyOfMountCarmelDay',
            ['en' => 'Our Lady of Mount Carmel', 'es' => 'Día de la Virgen del Carmen'],
            $this->createDate('07-16'),
            $this->locale
        ));
    }

    /**
     * National Unity Day.
     *
     * Held on the first Monday of September, until Ley 19.793 abolished it in March 2002.
     *
     * @throws \Exception
     */
    protected function calculateNationalUnityDay(): void
    {
        if ($this->year > 2001) {
            return;
        }

        $this->addHoliday(new Holiday(
            'nationalUnityDay',
            ['en' => 'National Unity Day', 'es' => 'Día de la Unidad Nacional'],
            new \DateTime("first monday of september {$this->year}", DateTimeZoneFactory::getDateTimeZone($this->timezone)),
            $this->locale
        ));
    }

    /**
     * Independence Day.
     *
     * Commemorates the First Government Junta of 18 September 1810.
     *
     * @see https://en.wikipedia.org/wiki/Fiestas_Patrias_(Chile)
     *
     * @throws \Exception
     */
    protected function calculateIndependenceDay(): void
    {
        $this->addHoliday(new Holiday(
            'independenceDay',
            ['es' => 'Independencia Nacional'],
            $this->createDate('09-18'),
            $this->locale
        ));
    }

    /**
     * Army Day.
     *
     * @throws \Exception
     */
    protected function calculateArmyDay(): void
    {
        $this->addHoliday(new Holiday(
            'armyDay',
            ['en' => 'Army Day', 'es' => 'Día de las Glorias del Ejército'],
            $this->createDate('09-19'),
            $this->locale
        ));
    }

    /**
     * Additional National Holidays.
     *
     * Days added before or after 18 and 19 September:
     *  - since 2007, Monday 17 September when they fall on Tuesday and Wednesday, and Friday 20 September when they
     *    fall on Wednesday and Thursday (Ley 20.215);
     *  - since 2017, Friday 17 September when they fall on Saturday and Sunday (Ley 20.983);
     *  - for one year only, 17 September 2004 (Ley 19.973), 17 and 20 September 2010 (Ley 20.450) and
     *    16 September 2022 (Ley 21.482).
     *
     * @throws \Exception
     */
    protected function calculateAdditionalNationalHolidays(): void
    {
        $weekday = (int) $this->createDate('09-18')->format('N');

        $date = match (true) {
            2004 === $this->year, 2010 === $this->year => '09-17',
            2022 === $this->year => '09-16',
            $this->year >= 2007 && 2 === $weekday => '09-17',
            $this->year >= 2007 && 3 === $weekday => '09-20',
            $this->year >= 2017 && 6 === $weekday => '09-17',
            default => null,
        };

        if (null === $date) {
            return;
        }

        $names = ['en' => 'Additional National Holiday', 'es' => 'Feriado adicional de Fiestas Patrias'];

        $this->addHoliday(new Holiday('additionalNationalHoliday', $names, $this->createDate($date), $this->locale));

        if (2010 === $this->year) {
            $this->addHoliday(new Holiday(
                'secondAdditionalNationalHoliday',
                $names,
                $this->createDate('09-20'),
                $this->locale
            ));
        }
    }

    /**
     * Columbus Day.
     *
     * Known in Chile as 'Encuentro de Dos Mundos'. Held on 12 October or on a Monday close to it (Ley 19.668).
     *
     * @throws \Exception
     */
    protected function calculateColumbusDay(): void
    {
        $this->addHoliday(new Holiday(
            'columbusDay',
            ['en' => 'Columbus Day', 'es' => 'Encuentro de Dos Mundos'],
            $this->moveToMonday($this->createDate('10-12')),
            $this->locale
        ));
    }

    /**
     * Reformation Day.
     *
     * Known in Chile as the national day of the Evangelical and Protestant Churches. Held on 31 October. When that day
     * is a Tuesday it is moved to the Friday before, and when it is a Wednesday to the Friday after (Ley 20.299).
     *
     * @throws \Exception
     */
    protected function calculateReformationDay(): void
    {
        if ($this->year < self::REFORMATION_DAY_YEAR) {
            return;
        }

        $date = $this->createDate('10-31');

        match ((int) $date->format('N')) {
            2 => $date->modify('-4 days'),
            3 => $date->modify('+2 days'),
            default => null,
        };

        $this->addHoliday(new Holiday(
            'reformationDay',
            ['es' => 'Día Nacional de las Iglesias Evangélicas y Protestantes'],
            $date,
            $this->locale
        ));
    }

    /**
     * Moves a Tuesday, Wednesday or Thursday to the Monday before, and a Friday to the Monday after (Ley 19.668).
     */
    private function moveToMonday(\DateTime $date): \DateTime
    {
        $weekday = (int) $date->format('N');

        return match ($weekday) {
            2, 3, 4 => $date->modify(sprintf('-%d days', $weekday - 1)),
            5 => $date->modify('+3 days'),
            default => $date,
        };
    }

    /**
     * Creates a date in the year of this provider.
     *
     * @param string $monthAndDay the month and the day, e.g. 05-21
     *
     * @throws \Exception
     */
    private function createDate(string $monthAndDay): \DateTime
    {
        return new \DateTime("{$this->year}-{$monthAndDay}", DateTimeZoneFactory::getDateTimeZone($this->timezone));
    }
}
