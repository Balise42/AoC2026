<?php

namespace AoC2026;

require_once __DIR__ . '/../vendor/autoload.php';

class Day04 extends Puzzle {
	private array $data;

	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->data = $this->inputAsStrings();
	}

	public function part1(): int {
		$res = 0;
		foreach ( $this->data as $line ) {
			$res += $this->processBarcode( $line );
		}
		return $res;
	}

	public function part2(): int {
		$barcode = implode( '', $this->data );
		return $this->processBarcode( $barcode );
	}

	public function processBarcode( string $line ): int {
		for ( $i = 1; $i < strlen( $line ); $i ++ ) {
			$chunks = str_split( $line, $i );
			if ( $this->compatible( $chunks ) ) {
				return ( $i );
			}
		}
		return strlen( $line );
	}

	public function compatible( array $chunks ): bool {
		for ( $j = 0; $j < strlen( $chunks[0] ); $j++ ) {
			$letter = $chunks[0][$j];
			foreach ( $chunks as $chunk ) {
				if ( $letter === '?' ) {
					$letter = $chunk[$j];
				}
				if ( isset( $chunk[$j] ) && $letter !== '?' && $chunk[$j] !== '?' && $chunk[$j] !== $letter ) {
					return false;
				}
			}
		}
		return true;
	}
}

$d = new Day04( __DIR__ . '/../data/day04.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;