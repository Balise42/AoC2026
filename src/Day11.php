<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';


class Day11 extends Puzzle {
	private array $instructions;

	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->instructions = $this->inputAsStrings();
	}

	public function part1() {
		$acc = 2026;
		foreach ( $this->instructions as $instr ) {
			$toks = explode( ' ', $instr );
			if ( count( $toks ) > 5 ) {
				$op = $toks[7];
				$comp = intval( $toks[8] );
				if ( $op === '<' && $acc >= $comp ) {
					continue;
				}
				if ( $op === '>' && $acc <= $comp ) {
					continue;
				}
			}
			$op1 = $toks[ 2 ];
			$op2 = $toks[ 4 ];
			$op = $toks[ 3 ];
			if ( $op === '+' ) {
				$acc = $acc + ( $op1 === 'acc' ? intval($op2) : intval($op1) );
			} else {
				$acc = ( $op1 === 'acc' ? $acc - intval($op2) : intval($op1) - $acc );
			}
		}
		return $acc;
	}

	public function part2() {
		$curr = [ [ 2026, 2026 ] ];
		foreach ( array_reverse( $this->instructions ) as $instr ) {
			$toks = explode( ' ', $instr );
			$op1 = $toks[ 2 ];
			$op2 = $toks[ 4 ];
			$op = $toks[ 3 ];
			$prev = [];
			foreach ( $curr as $c ) {
				if ( $op === '+' ) {
					$b1 = ( $op1 === 'acc' ? $c[0] - intval( $op2 ) : $c[0] - intval( $op1 ) );
                    $b2 = ( $op1 === 'acc' ? $c[1] - intval( $op2 ) : $c[1] - intval( $op1 ) );
				}
				if ( $op === '-' ) {
					$b1 = ( $op1 === 'acc' ? $c[0] + intval( $op2 ) : intval( $op1 ) - $c[0] );
                    $b2 = ( $op1 === 'acc' ? $c[1] + intval( $op2 ) : intval( $op1 ) - $c[1] );
                }
                if ( $b1 <= $b2 ) {
                    $cand = [ $b1, $b2 ];
                } else {
                    $cand = [ $b2, $b1 ];
                }

				if ( count( $toks ) > 5 ) {
                    $sentinel = intval( $toks[8] );
					if ( $toks[ 7 ] === '<' ) {
						if ( $b2 < $sentinel ) {
							$prev[] = $cand;
						} elseif ( $b1 < $sentinel ) {
                            $prev[] = [ $b1, $sentinel ];
                        }
                        if ( $c[0] >= $sentinel ) {
                            $prev[] = $c;
                        } elseif ( $c[1] >= $sentinel ) {
                            $prev[] = [ $sentinel, $c[1] ];
                        }
					} else if ( $toks[ 7 ] === '>' ) {
						if ( $b1 > $sentinel ) {
							$prev[] = $cand;
						} elseif ( $b2 > $sentinel ) {
                            $prev[] = [ $sentinel, $b2 ];
                        }
						if ( $c[1] <= $sentinel ) {
							$prev[] = $c;
						} elseif ( $c[0] <= $sentinel ) {
                            $prev[] = [ $c[0], $sentinel ];
                        }
					}
				} else {
					$prev[] = $cand;
				}
			}
			usort( $prev, function ( $a, $b ) {
                if ( $a === $b ) {
                    return 0;
                }
                if ( $a[0] < $b[0] ) {
                    return -1;
                }
                if ( $a[0] > $b[0] ) {
                    return 1;
                }
                if ( $a[1] < $b[1] ) {
                    return -1;
                }
                return 1;
            } );

            $curr = [];
            $pos = 0;
            while ( $pos <= array_key_last( $prev ) ) {
                if ( !isset( $prev[$pos] ) ) {
                    $pos++;
                    continue;
                }
                $interval = $prev[$pos];
                for ( $i = $pos+1; $i < count($prev); $i++) {
                    if ( $prev[$i] === $prev[$pos] ) {
                        unset( $prev[$i]);
                        continue;
                    }
                    if ( $prev[$i][0] >= $prev[$pos][0] && $prev[$i][0] <= $prev[$pos][1] + 1) {
                        $interval = [ $prev[$pos][0], max($prev[$i][1], $prev[$pos][1] ) ];
                        unset( $prev[$i] );
                    } elseif ( $prev[$i][0] > $interval[1] + 1 ) {
                        break;
                    }
                }
                $pos++;
                $curr[] = $interval;
            }
		}
        $res = 0;
        foreach ( $curr as $c ) {
            $res += ( $c[1] - $c[0] + 1);
        }
        return $res;
	}
}

$d = new Day11( __DIR__ . '/../data/day11.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;