<?php

use AoC2026\Day09;
use PHPUnit\Framework\TestCase;

class Day09Test extends TestCase {
	public function testComputeCost() {
		self::assertEquals( 26338, Day09::computeCost( 'J', 25,2 ) );
	}

	public function testPart1() {
		self::assertEquals( 50104, new Day09( __DIR__ . '/data/day09-test-01.txt' )->part1() );
		self::assertEquals( 1853455, new Day09( __DIR__ . '/data/day09-test-02.txt' )->part1() );
	}

	public function testPart2() {
		$d = new Day09( __DIR__ . '/data/day09-test-02.txt' );
		$d->part1();
		self::assertEquals( 2663193, $d->part2() );
	}
}
