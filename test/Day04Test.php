<?php

use AoC2026\Day04;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class Day04Test extends TestCase {
	private Day04 $d;

	public function setUp(): void {
		$this->d = new Day04( __DIR__ . '/data/day04-test.txt' );
	}

	#[DataProvider( 'provideBarcode' )]
	public function testProcessBarcode( string $s, int $expected ) {
		$this->assertEquals( $expected, $this->d->processBarcode( $s ) );
	}

	public static function provideBarcode() {
		return [
			[ 'rgbrgbrgbr', 3 ],
			[ '?rv', 2 ],
			[ 'o??v???y', 5 ],
			[ '??bg?v??', 4 ],
			[ '??b?????', 1 ],
			[ '???', 1 ]
		];
	}

	public function testPart1() {
		$this->assertEquals( 16, $this->d->part1() );
	}

	public function testPart2() {
		$this->assertEquals( 16, new Day04( __DIR__ . '/data/day04-test-02.txt' )->part2() );
	}
}
