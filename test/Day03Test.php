<?php

use AoC2026\Day03;
use PHPUnit\Framework\TestCase;

class Day03Test extends TestCase {
	public function testPart1() {
		$this->assertEquals( 2, new Day03( __DIR__ . '/data/day03-test-01.txt' )->part1() );
		$this->assertEquals( 5, new Day03( __DIR__ . '/data/day03-test-02.txt' )->part1() );
		$this->assertEquals( 30, new Day03( __DIR__ . '/data/day03-test-03.txt' )->part1() );
	}

	public function testPart2() {
		$this->assertEquals( 6, new Day03( __DIR__ . '/data/day03-test-04.txt' )->part2() );
		$this->assertEquals( 5, new Day03( __DIR__ . '/data/day03-test-05.txt' )->part2() );
		$this->assertEquals( 196, new Day03( __DIR__ . '/data/day03-test-06.txt' )->part2() );
	}
}
