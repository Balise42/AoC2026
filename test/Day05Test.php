<?php

use AoC2026\Day05;
use PHPUnit\Framework\TestCase;

class Day05Test extends TestCase {

	public function testPress() {
		$d = new Day05( __DIR__ . '/data/day05-test.txt' );
		self::assertEquals( 3, $d->press(0, '3' ) );
		self::assertEquals( 33, $d->press(3, '3' ) );
		self::assertEquals( 0, $d->press(0, '*11' ) );
		self::assertEquals( 1353, $d->press(123, '*11' ) );
		self::assertEquals( 16, $d->press(118, '/7' ) );
		self::assertEquals( 2, $d->press(16, '/7' ) );
		self::assertEquals( 808, $d->press(101, '1->8' ) );
		self::assertEquals( 8, $d->press(8, '0->8' ) );
		self::assertEquals( 173, $d->press(123, 'oct' ) );
		self::assertEquals( 255, $d->press(173, 'oct' ) );
		self::assertEquals( 2, $d->press(26, 'bksp' ) );
		self::assertEquals( 0, $d->press(2, 'bksp' ) );
	}

	public function testPart1() {
		$d = new Day05( __DIR__ . '/data/day05-test.txt' );
		self::assertEquals( 4268, $d->part1() );
	}

	public function testPart2() {
		$d = new Day05( __DIR__ . '/data/day05-test.txt' );
		self::assertEquals( 35332647, $d->part2() );
	}
}
