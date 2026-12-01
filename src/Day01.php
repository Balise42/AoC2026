<?php

namespace AoC2026;

require_once __DIR__ . '/../vendor/autoload.php';

class Day01 extends Puzzle {
	private array $frequency = [];

	public function __construct( string $filename ) {
		parent::__construct( $filename );
		foreach ( $this->inputAsInts() as $v ) {
			if ( !array_key_exists( $v, $this->frequency ) ) {
				$this->frequency[$v] = 0;
			}
			$this->frequency[$v] += 1;
		}
	}

	public function part1(): int {
		return $this->processParts( 'arsort' );
	}

	public function part2(): int {
		return $this->processParts( 'asort' );
	}

	private function processParts( callable $sort ): int {
		$sort( $this->frequency );
		$keys = array_keys( $this->frequency );
		return $keys[0] * $keys[1] * $keys[2];
	}
}

$d = new Day01( __DIR__ . '/../data/day01.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2();

