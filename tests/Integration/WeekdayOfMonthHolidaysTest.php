<?php

declare(strict_types=1);

/**
 * Copyright Andreas Heigl <andreas@heigl.org>
 *
 * Licenses under the MIT-license. For details see the included file LICENSE.md
 */

namespace Org_Heigl\HolidaycheckerTest\Integration;

use DateTimeImmutable;
use DateTimeZone;
use Org_Heigl\Holidaychecker\Holidaychecker;
use Org_Heigl\Holidaychecker\HolidayIteratorFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * "first monday" counts from the day after the referenced day, so it skips the 1st when that is a monday
 * already. "first monday of this month" does not. Most of the dates here are from years where that matters.
 */
class WeekdayOfMonthHolidaysTest extends TestCase
{
	/** @dataProvider holidayProvider */
	#[DataProvider('holidayProvider')]
	public function testHolidayIsOnTheRightWeekdayOfTheMonth(
		string $isoCode,
		string $day,
		string $name,
		?string $noHoliday
	): void {
		$factory = new HolidayIteratorFactory();
		$checker = new Holidaychecker($factory->createIteratorFromIso3166($isoCode));

		$holiday = $checker->check(new DateTimeImmutable($day . ' 12:00:00', new DateTimeZone('UTC')));

		self::assertTrue($holiday->isHoliday());
		self::assertSame($name, $holiday->getName());

		if ($noHoliday !== null) {
			self::assertFalse(
				$checker->check(new DateTimeImmutable($noHoliday . ' 12:00:00', new DateTimeZone('UTC')))->isHoliday()
			);
		}
	}

	/**
	 * @return array<string, array{string, string, string, string|null}>
	 */
	public static function holidayProvider(): array
	{
		return [
			'Ireland: May' => ['en_IE', '2023-05-01', 'May Day', '2023-05-08'],
			'Ireland: June' => ['en_IE', '2026-06-01', 'June Holiday', '2026-06-08'],
			'Ireland: August' => ['en_IE', '2022-08-01', 'August Holiday', '2022-08-08'],
			'Ireland: October' => ['en_IE', '2026-10-26', 'October Holiday', '2026-07-27'],
			'Ireland (irish): May' => ['ga_IE', '2023-05-01', 'Lá Bealtaine', '2023-05-08'],
			'Ireland (irish): June' => ['ga_IE', '2026-06-01', 'Lá Saoire i mí an Mheithimh', '2026-06-08'],
			'Ireland (irish): August' => ['ga_IE', '2022-08-01', 'Lá Saoire i mí Lúnasa', '2022-08-08'],
			'Ireland (irish): October' => ['ga_IE', '2026-10-26', 'Lá Saoire i mí Dheireadh Fómhair', '2026-07-27'],
			'ACT: Canberra Day' => ['AU-ACT', '2027-03-08', 'Canberry Day', '2027-03-15'],
			'ACT: King\'s Birthday' => ['AU-ACT', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'ACT: Labour Day' => ['AU-ACT', '2018-10-01', 'Labour Day', '2018-10-08'],
			'New South Wales: King\'s Birthday' => ['AU-NSW', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'New South Wales: Labour Day' => ['AU-NSW', '2018-10-01', 'Labour Day', '2018-10-08'],
			'Northern Territory: May Day' => ['AU-NT', '2023-05-01', 'May Day', '2023-05-08'],
			'Northern Territory: King\'s Birthday' => ['AU-NT', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'Northern Territory: Picnic Day' => ['AU-NT', '2022-08-01', 'Picnic Day', '2022-08-08'],
			'Queensland: King\'s Birthday' => ['AU-QLD', '2018-10-01', 'King\'s Birthday', '2018-10-08'],
			'South Australia: March' => ['AU-SA', '2027-03-08', 'March Public Holiday', '2027-03-15'],
			'South Australia: King\'s Birthday' => ['AU-SA', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'South Australia: Labour Day' => ['AU-SA', '2018-10-01', 'Labour Day', '2018-10-08'],
			'Tasmania: Eight Hours Day' => ['AU-TAS', '2027-03-08', 'Eight Hours Day', '2027-03-15'],
			'Tasmania: King\'s Birthday' => ['AU-TAS', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'Victoria: Labour Day' => ['AU-VIC', '2027-03-08', 'Labour Day', '2027-03-15'],
			'Victoria: King\'s Birthday' => ['AU-VIC', '2026-06-08', 'Kings Birthday', '2026-06-15'],
			'Victoria: Melbourne Cup' => ['AU-VIC', '2022-11-01', 'Melbourne Cup', '2022-10-04'],
			'Western Australia: Labour Day' => ['AU-WA', '2027-03-01', 'Labour Day', '2027-03-08'],
			'Western Australia: WA Day' => ['AU-WA', '2026-06-01', 'Western Australia Day', '2026-06-08'],
			'Christmas Island: Labour Day' => ['CX', '2027-03-22', 'Labour Day', '2027-03-29'],
			'Norfolk Island: King\'s Birthday, 8 June is a Saturday' => ['NF', '2024-06-17', 'King\'s Birthday', null],
			'Norfolk Island: King\'s Birthday, 8 June is a Sunday' => ['NF', '2025-06-16', 'King\'s Birthday', null],
			'Norfolk Island: Agricultural Show' => ['NF', '2018-10-08', 'Norfolk Island Agricultural Show', '2018-10-15'],
			'Norfolk Island: Thanksgiving, last Wednesday is the fifth' => ['NF', '2022-11-30', 'Thanksgiving Day', '2022-11-23'],
			'Norfolk Island: Thanksgiving, 1 November is a Wednesday' => ['NF', '2023-11-29', 'Thanksgiving Day', null],
		];
	}
}
