<?php

use AoC2026\Day07;
use AoC2026\Day07b;
use PHPUnit\Framework\TestCase;

class Day07Test extends TestCase {

	public function testPart1() {
		$d = new Day07( __DIR__ . '/data/day07-test.txt' );
		self::assertEquals( '10185,13797', $d->part1() );
	}
}
