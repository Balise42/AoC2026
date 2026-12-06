<?php

use AoC2026\Day06;
use PHPUnit\Framework\TestCase;

class Day06Test extends TestCase {
	public function testPart1() {
		$d = new Day06( __DIR__ . '/data/day06-test.txt' );
		self::assertEquals( 6, $d->part1() );
	}

	public function testPart2() {
		$d = new Day06( __DIR__ . '/data/day06-test.txt' );
		self::assertEquals( '12,22', $d->part2( 7, 6,11, 20, 10,22, 12,20 ) );
	}
}