<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';


class Day02 extends Puzzle {
	private array $program;
	private array $colors;

	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->program = $this->inputAsChars();
		$this->colors = array_flip( str_split( 'roygbv', 1 ) );
	}

	public function part1(): int {
		$dist = 0;
		$pos = 'r';
		foreach( $this->program as $instruction ) {
			$step = $this->colors[$instruction] - $this->colors[$pos];
			if ( $step <= 0 ) {
				$step += 6;
			}
			$dist += $step;
			$pos = $instruction;
		}
		return $dist;
	}

	public function part2(): int {
		$freqs = array_fill_keys( str_split('rvbgyo'), 0 );
		foreach ( $this->program as $instruction ) {
			$freqs[$instruction] += 1;
		}
		$dist = 0;
		$pos = 'r';
		foreach ( $freqs as $instruction => $freq ) {
			$firstStep = $this->colors[$instruction] - $this->colors[$pos];
			if ( $firstStep <= 0 ) {
				$firstStep += 6;
			}
			if ( $freq > 0 ) {
				$dist += $firstStep + ( $freq - 1 ) * 6;
				$pos = $instruction;
			}
		}
		return $dist;
	}

	public function setProgram( string $s ) {
		$this->program = str_split( $s, 1 );
	}
}

$d = new Day02( __DIR__ . '/../data/day02.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;
