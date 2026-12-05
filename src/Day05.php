<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';

class Day05 extends Puzzle {

	private $buttons = [];
	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$line = $this->inputAsStrings()[0];
		$matches = [];
		preg_match_all("/\[([^\[]*)]/", $line, $matches );
		$this->buttons = $matches[1];
	}

	public function press( int $val, string $button ): int {
		match( true ) {
			$button === 'bksp' => $val = $val / 10,
			$button === 'oct' => $val = intval( base_convert( "$val", 10, 8 ) ),
			str_starts_with( $button, '*' ) => $val *= intval( substr( $button, 1 ) ),
			str_starts_with( $button, '/' ) => $val /= intval( substr( $button, 1 ) ),
			strlen( $button ) === 1 => $val = $val * 10 + intval( $button ),
			default => $val = intval( str_replace( $button[0], $button[3], "$val" ) )
		};

		return (int)$val;
	}

	public function part1() {
		$values = [ 0 => true ];
		foreach ( $this->buttons as $b1 ) {
			$v1 = $this->press( 0, $b1 );
			$values[ $v1 ] = true;
			foreach ( $this->buttons as $b2 ) {
				$v2 = $this->press( $v1, $b2 );
				$values[ $v2 ] = true;
				foreach( $this->buttons as $b3 ) {
					$v3 = $this->press( $v2, $b3 );
					$values[ $v3 ] = true;
				}
			}
		}
		return array_sum( array_keys( $values ) );
	}

	public function part2() {
		$values = [ 0 => true ];
		$newvals = false;
		do {
			$newvals = false;
			foreach ( array_keys( $values ) as $value ) {
				foreach ( $this->buttons as $button ) {
					$v = $this->press( $value, $button );
					if ( $v > 9999 ) {
						continue;
					}
					if ( !isset( $values[$v] ) ) {
						$values[$v] = true;
						$newvals = true;
					}
				}
			}
		} while ( $newvals );
		return array_sum( array_keys( $values ) );
	}
}

$d = new Day05( __DIR__ . '/../data/day05.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;