<?php

use AoC2026\Day02;
use PHPUnit\Framework\TestCase;

class Day02Test extends TestCase {
	public function testPart1() {
		$d = new Day02( __DIR__ . '/data/day02-test.txt' );
		self::assertEquals( 11, $d->part1() );
		$d->setProgram( 'vbgyor' );
		self::assertEquals( 30, $d->part1() );
		$d->setProgram( 'vvvvvv' );
		self::assertEquals( 35, $d->part1() );
		$d->setProgram( 'obbvb' );
		self::assertEquals( 16, $d->part1() );
	}

	public function testPart2() {
		$d = new Day02( __DIR__ . '/data/day02-test.txt' );
		$d->setProgram( 'rybryb' );
		self::assertEquals( 32, $d->part2() );
		$d->setProgram( 'vrvbvg' );
		self::assertEquals( 33, $d->part2() );
		$d->setProgram( 'groovyyoyo' );
		self::assertEquals( 55, $d->part2() );
		$d->setProgram('roygbvroygbvroygbv' );
		self::assertEquals( 103, $d->part2() );
	}
}