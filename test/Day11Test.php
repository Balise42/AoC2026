<?php

use AoC2026\Day11;
use PHPUnit\Framework\TestCase;

class Day11Test extends TestCase {
	public function testPart1() {
		$d = new Day11( __DIR__ . '/data/day11-test.txt' );
		self::assertEquals( 3545, $d->part1() );
	}

	public function testPart2() {
		$d = new Day11( __DIR__ . '/data/day11-test.txt' );
		self::assertEquals( 40, $d->part2() );
	}
}
