<?php

use AoC2026\Day08;
use PHPUnit\Framework\TestCase;

class Day08Test extends TestCase {
	public function testPart1() {
		$d = new Day08( __DIR__ . '/data/day08-test.txt' );
		$this->assertEquals( 'dceacbed', $d->part1() );
        $this->assertEquals( 0, $d->generatingPos(5 ) );
        $this->assertEquals( 'edebcaac', $d->part2() );
	}
}
