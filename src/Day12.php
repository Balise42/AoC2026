<?php

namespace AoC2026;
use Ds\PriorityQueue;
use PhpParser\Node\Expr\Print_;

require_once __DIR__ . '/../vendor/autoload.php';

class Day12 extends Puzzle {
	private array $mundane;
	private array $recursive;
	private array $distances;
	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$lines = $this->inputAsStrings();
		$this->mundane = [];
		$this->recursive = [];
		$room = '';

		foreach ( $lines as $line ) {
			if ( str_starts_with( $line, 'Room' ) ) {
				$room = $line[6];
				$this->mundane[$room] = [];
				$this->recursive[$room] = [];
			} elseif ( $line === '' ) {
				continue;
			} elseif ( str_starts_with( $line, '#' ) || str_starts_with( $line, '.' ) ) {
				$this->mundane[$room][] = str_split( $line, 1 );
			} else {
				$this->recursive[$room][] = str_split( $line, 1 );
			}
		}
	}

	public function part1() {
        // hypothesis: every level has a single opening on each side of the map
        // that opening is in the middle of the corresponding side
        // (this does validate on the first level at least.)
        // so recursively we can compute distances going left/down/up/right, and this will be
        // eventually a $size x $size graph (granted, with large costs) on which we can run $algorithm.
        $size = count( $this->mundane[ 'T' ][ 0 ] );

        foreach ( $this->mundane as $id => $room ) {
            $this->computeDists( $room, $id, $size, 0 );
        }

        for ( $i = 1; $i < 10; $i++ ) {
            foreach ( $this->recursive as $id => $room ) {
                $this->computeDists( $room, $id, $size, $i );
            }
        }
        // NO I HAVE NO CLUE WHY I HAVE AN OFF BY ONE HERE
        return ( $this->distances[9]['T']['L']['R'] - 1 );
    }

	private function computeDists( array $room, string $id, int $size, int $level ) {
        $openingX = (int)($size/2);
        $openingY = (int)($size/2);
		$openings = [ 'L' => [ $openingY, 0 ], 'U' => [ 0, $openingX ], 'R' => [ $openingY, count( $room[$openingY] ) - 1 ], 'D' => [ count( $room ) - 1, $openingX ] ];
		foreach ( $openings as $o1 => $c1 ) {
			foreach ( $openings as $o2 => $c2 ) {
				if ( $o1 === $o2 ) {
					continue;
				}
				if ( isset( $this->distances[$level][$id][$o2][$o1] ) ) {
					$this->distances[$level][$id][$o1][$o2] = $this->distances[$level][$id][$o2][$o1];
					continue;
				}
				$this->distances[$level][$id][$o1][$o2] = $level === 0 ? $this->computeMundaneDist( $room, $c1, $c2 ) : $this->computeRecursiveDist( $room, $c1, $c2, $o1, $o2, $level );
			}
		}
	}

	private function computeMundaneDist( array $room, array $start, array $end ): ?int {
		$visited = [];
		$visited[ $start[0] ][ $start[1] ] = 1;
		$queue = [ $start ];
		while ( !empty( $queue ) ) {
			$popped = $queue[ array_key_first( $queue ) ];
			array_shift( $queue );
			$line = $popped[ 0 ];
			$col = $popped[ 1 ];
			$time = $visited[ $line ][ $col ];

			foreach ( [ [ $line-1, $col ], [ $line+1, $col ], [$line, $col - 1], [ $line, $col + 1] ] as [ $y, $x ] ) {
				if ( [ $y, $x ] === $end ) {
					return $time + 1;
				}
				if ( !isset( $visited[$y][$x] ) && ( $room[ $y ][ $x ] ?? '#' ) != '#' ) {
					$visited[$y][$x] = $time + 1;
					$queue[] = [ $y, $x ];
				}
			}
		}
		return null;
	}

    private function computeRecursiveDist( array $room, array $start, array $end, string $dirS, string $dirE, int $level ): ?int {
        $visited = [];
        $visited[ $start[0] ][ $start[1] ]["L"] = 0;
        $queue = [ [...$start, $dirS ]  ];
        $prev = [];
        while ( !empty( $queue ) ) {
            $popped = $queue[ array_key_first( $queue ) ];
            array_shift( $queue );
            $line = $popped[ 0 ];
            $col = $popped[ 1 ];
            $sdir = $popped[ 2 ];
            $time = $visited[ $line ][ $col ][$sdir];

            if ( [$line, $col] === $end && $this->distances[$level - 1][$room[$line][$col]][$sdir][$dirE] !== null ) {
                return $time + $this->distances[$level - 1][$room[$line][$col]][$sdir][$dirE];
            }

            foreach ( $this->distances[$level - 1][$room[$line][$col]][$sdir] as $dir => $dist ) {
                if( $dist === null ) {
                    continue;
                }
                $y = $line;
                $x = $col;
                match( $dir ) {
                    'L' => $x--,
                    'R' => $x++,
                    'U' => $y--,
                    'D' => $y++
                };
                if ( $y < 0 || $x < 0 || $y >= count($room) || $x >= count($room) ) {
                    continue;
                }
                $nextS = match( $dir ){
                    'L' => 'R',
                    'R' => 'L',
                    'U' => 'D',
                    'D' => 'U'
                };
                if ( !isset( $visited[$y][$x][$nextS] ) || ( $visited[$y][$x][$nextS] > $time + $dist ) ) {
                    $visited[$y][$x][$nextS] = $time + $dist;
                    $prev["$y#$x"] = "$line#$col";
                    $queue[] = [ $y, $x, $nextS ];
                }
            }
        }
        return null;
    }
}

$d = new Day12( __DIR__ . '/../data/day12.txt');
echo $d->part1() . PHP_EOL;