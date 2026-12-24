<?php

namespace AoC2026;
use PHPUnit\Event\Runtime\PHPUnit;

require_once __DIR__ . '/../vendor/autoload.php';

class Day08 extends Puzzle {
	private string $seed;
	private int $start;
	private int $length;
	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$lines = $this->inputAsStrings();
		$this->seed = explode( ': ', $lines[0] )[1];
		$this->start = intval( explode( ': ', $lines[1] )[1] );
		$this->length = intval( explode( ': ', $lines[2] )[1] );
	}

	public function part1(): string {
		$generated = $this->seed;
		$step = 0;
		while( strlen( $generated ) < $this->start + $this->length ) {
			$generated = $generated . strrev( substr( $generated, $step, $step + 1 ) );
			$step++;
		}
		return substr( $generated, $this->start-1, $this->length );
	}

	public function part2(): string {
        $generated = $this->seed;
        $step = 0;
        while ( strlen( $generated ) < $this->start + $this->length ) {
            $generated = $generated . strrev( substr( $generated, $step, $step + 1 ) );
            $step++;
        }

        $password = '';
        for ( $i = 0; $i < $this->length; $i++ ) {
            $pos = $this->start + 100000000000000 + $i - 1;
            while ( $pos > strlen( $generated ) ) {
                $pos = $this->generatingPos( $pos );
            }
            $password .= $generated[$pos];
        }
        return $password;
    }

    public function generatingPos( int $pos ): int {
        $step = (int)(( 1 + sqrt(1 + 8 * ( $pos-strlen($this->seed ) ) ) ) / 2);
        $relPos = (int)($pos - ( strlen($this->seed) + $step*($step-1)/2 ) );
        return 2*($step-1) - $relPos;
    }
}

$d = new Day08( __DIR__ . '/../data/day08.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;