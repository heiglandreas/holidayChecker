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
 * Store bededag is the fourth Friday after Easter. It is no holiday any more since 2024.
 * Easter 2023 is on April 9th, Easter 2024 is on March 31st.
 */
class DenmarkTest extends TestCase
{
	/** @dataProvider storeBededagProvider */
	#[DataProvider('storeBededagProvider')]
	public function testStoreBededag(string $day, bool $isHoliday): void
	{
		$factory = new HolidayIteratorFactory();
		$checker = new Holidaychecker($factory->createIteratorFromIso3166('DK'));

		self::assertSame(
			$isHoliday,
			$checker->check(new DateTimeImmutable($day . ' 12:00:00', new DateTimeZone('UTC')))->isHoliday()
		);
	}

	/**
	 * @return array<string, array{string, bool}>
	 */
	public static function storeBededagProvider(): array
	{
		return [
			'2023: fourth Friday after Easter' => ['2023-05-05', true],
			'2023: Thursday before' => ['2023-05-04', false],
			'2024: fourth Friday after Easter' => ['2024-04-26', false],
			'2024: Thursday before' => ['2024-04-25', false],
		];
	}
}
