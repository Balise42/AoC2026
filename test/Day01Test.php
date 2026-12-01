<?php

use AoC2026\Day01;
use PHPUnit\Framework\TestCase;

class Day01Test extends TestCase {
	public function test() {
		$d = new Day01( __DIR__ . '/data/day01-test.txt' );
		self::assertEquals( 186276, $d->part1() );
		self::assertEquals( 193050, $d->part2() );
	}
}
