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
 * Easter 2026 is on April 5th, Orthodox Easter 2026 is on April 12th.
 * Easter 2025 and Orthodox Easter 2025 are both on April 20th.
 */
class EasterBasedHolidaysTest extends TestCase
{
	/** @dataProvider holidayProvider */
	#[DataProvider('holidayProvider')]
	public function testEasterBasedHolidayIsOnTheRightDay(string $isoCode, string $day, string $name): void
	{
		$factory = new HolidayIteratorFactory();
		$checker = new Holidaychecker($factory->createIteratorFromIso3166($isoCode));

		$holiday = $checker->check(new DateTimeImmutable($day . ' 12:00:00', new DateTimeZone('UTC')));

		self::assertTrue($holiday->isHoliday());
		self::assertSame($name, $holiday->getName());
	}

	/**
	 * @return array<string, array{string, string, string}>
	 */
	public static function holidayProvider(): array
	{
		return [
			'Canada: Good Friday' => ['en_CA', '2026-04-03', 'Good Friday'],
			'Canada (french): Good Friday' => ['fr_CA', '2026-04-03', 'Vendredi saint'],
			'Ontario: Good Friday' => ['en_CA-ON', '2026-04-03', 'Good Friday'],
			'Paraguay: Maundy Thursday' => ['PY', '2026-04-02', 'Jueves Santo'],
			'Paraguay: Good Friday' => ['PY', '2026-04-03', 'Viernes Santo'],
			'Greece: Easter Monday' => ['GR', '2026-04-13', 'Δευτέρα του Πάσχα'],
			'Romania: Pentecost' => ['RO', '2025-06-08', 'Rusaliile'],
			'Romania: Whit Monday' => ['RO', '2025-06-09', 'Rusaliile'],
			'Netherlands: Ascension Day' => ['NL', '2026-05-14', 'Hemelvaartsdag'],
			'Belgium (dutch): Ascension Day' => ['nl_BE', '2026-05-14', 'Onze Lieve Heer hemelvaart'],
			'Belgium (french): Ascension Day' => ['fr_BE', '2026-05-14', 'Ascension'],
			'Luxembourg (german): Ascension Day' => ['de_LU', '2026-05-14', 'Christi Himmelfahrt'],
			'Luxembourg (french): Ascension Day' => ['fr_LU', '2026-05-14', 'Ascension'],
			'Luxembourg (luxembourgish): Ascension Day' => ['lb_LU', '2026-05-14', 'Christi Himmelfaart'],
			'Benin: Ascension Day' => ['BJ', '2026-05-14', 'Ascension Day'],
			'Botswana: Ascension Day' => ['BW', '2026-05-14', 'Ascension Day'],
			'Burkina Faso: Ascension Day' => ['BF', '2026-05-14', 'Ascension Day'],
			'Burundi: Ascension Day' => ['BI', '2026-05-14', 'Ascension'],
			'Central African Republic: Ascension Day' => ['CF', '2026-05-14', 'Ascension Day'],
			'Ivory Coast: Ascension Day' => ['CI', '2026-05-14', 'Ascension Day'],
			'Republic of the Congo: Ascension Day' => ['CG', '2026-05-14', 'Ascension'],
		];
	}

	/** @dataProvider noHolidayProvider */
	#[DataProvider('noHolidayProvider')]
	public function testDayNextToEasterBasedHolidayIsNoHoliday(string $isoCode, string $day): void
	{
		$factory = new HolidayIteratorFactory();
		$checker = new Holidaychecker($factory->createIteratorFromIso3166($isoCode));

		self::assertFalse($checker->check(new DateTimeImmutable($day . ' 12:00:00', new DateTimeZone('UTC')))->isHoliday());
	}

	/**
	 * @return array<string, array{string, string}>
	 */
	public static function noHolidayProvider(): array
	{
		return [
			'Canada: Thursday before Good Friday' => ['en_CA', '2026-04-02'],
			'Canada (french): Thursday before Good Friday' => ['fr_CA', '2026-04-02'],
			'Paraguay: Wednesday before Maundy Thursday' => ['PY', '2026-04-01'],
			'Romania: Tuesday after Pentecost' => ['RO', '2025-06-10'],
			'Netherlands: Friday after Ascension Day' => ['NL', '2026-05-15'],
			'Belgium (dutch): Friday after Ascension Day' => ['nl_BE', '2026-05-15'],
			'Belgium (french): Friday after Ascension Day' => ['fr_BE', '2026-05-15'],
			'Luxembourg (german): Friday after Ascension Day' => ['de_LU', '2026-05-15'],
			'Luxembourg (french): Friday after Ascension Day' => ['fr_LU', '2026-05-15'],
			'Luxembourg (luxembourgish): Friday after Ascension Day' => ['lb_LU', '2026-05-15'],
			'Benin: Friday after Ascension Day' => ['BJ', '2026-05-15'],
			'Botswana: Friday after Ascension Day' => ['BW', '2026-05-15'],
			'Burkina Faso: Friday after Ascension Day' => ['BF', '2026-05-15'],
			'Burundi: Friday after Ascension Day' => ['BI', '2026-05-15'],
			'Central African Republic: Friday after Ascension Day' => ['CF', '2026-05-15'],
			'Ivory Coast: Friday after Ascension Day' => ['CI', '2026-05-15'],
			'Republic of the Congo: Friday after Ascension Day' => ['CG', '2026-05-15'],
		];
	}
}
