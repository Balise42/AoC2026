<?php

use AoC2026\Day12;
use PHPUnit\Framework\TestCase;

class Day12Test extends TestCase {
	public function testPart1() {
		$d = new Day12( __DIR__ . '/data/day12-test.txt' );
		self::assertEquals( 19472200, $d->part1() );
		echo "done";
	}
}
