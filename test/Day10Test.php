<?php

use AoC2026\Day10;
use PHPUnit\Framework\TestCase;

class Day10Test extends TestCase {
	public function testPart1(){
		$d = new Day10( __DIR__ . '/data/day10-test.txt' );
		echo $d->part1() . PHP_EOL;
	}

	public function testPart2(){
		$d = new Day10( __DIR__ . '/data/day10-test.txt' );
		echo $d->part2() . PHP_EOL;
	}
}
