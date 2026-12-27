<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';

use Ds\PriorityQueue;
use Exception;

class Day10 extends Puzzle  {
	private array $grid;
	private array $robots;
    private array $distances;
    private array $allDistances;

	function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->grid = $this->inputAsGrid();
		foreach ( $this->grid as $i => $line ) {
			foreach( $line as $j => $col ) {
				if ( $col === '@' ) {
					$this->robots[] = [ $i, $j ];
				}
			}
		}
	}

	public function part1() {
		$times = [];
		// simplifying hypotheses here:
		// - every robot is in its own isolated area
		// - robots of the same area have the same starting line (and vice versa)
		foreach ( $this->robots as $robot ) {
            $end = $this->findShelter( $robot[0], $robot[1] );
			$steps = $this->astar( $robot, $end );
            foreach ( $this->distances as $key => $dist ) {
                $this->allDistances[$key] = $steps - $dist;
            }
            $this->distances = [];
			$times[ $robot[0] ] = ( $times[ $robot[0] ] ?? 0 ) + $steps;
		}
		return array_reduce( $times, function ( $carry, $new ) { return $carry * $new; }, 1 );
	}

	public function part2() {
		$groups = [];
		foreach ( $this->robots as $robot ) {
			$groups[ $robot[ 0 ] ][] = $robot;
		}
		$res = 1;
		foreach ( $groups as $group ) {
            $ends = [];
            foreach ( $group as [$line, $col] ) {
                $ends[] = $this->findShelter( $line, $col );
            }
			$time = $this->groupastar( $group, $ends );
			echo $time . PHP_EOL;
			$res *= $time;
		}
		return $res;
	}

    private function h( int $line, int $col, array $end ) {
        return abs($end[0] - $line) + abs($end[1] - $col);
    }

    private function findShelter( int $line, int $col ) {
        while( $line && count( $this->grid[$line] ?? []) !== 0) {
            $line++;
        }
        $line -= 2;
        $col = strpos( implode( '', $this->grid[$line] ), 'S', $col );
        return [ $line, $col ];
    }
	private function astar( array $robot, array $end ) {
		$line = $robot[ 0 ];
		$col = $robot[ 1 ];
        $queue = new PriorityQueue();

		$key = "$line#$col";
        $gscore = [];
        $gscore[$key] = 0;
        $fscore = [];
        $fscore[$key] = $this->h($line, $col, $end );
        $queue->push( [ $line, $col ], -$fscore[$key] );
        $origs = [];
		while ( !empty( $queue ) ) {
			$popped = $queue->pop();
			$line = $popped[ 0 ];
			$col = $popped[ 1 ];
            $key = "$line#$col";
            if ( $this->grid[ $line][ $col ] === 'S' ) {
                $time = 0;
                $orig = $origs[$key] ?? null;
                while ( $orig ) {
                    $time++;
                    $orig = $origs[$orig] ?? null;
                }
                return $time;
            }

			foreach ( [ 'U' => [ $line-1, $col ], 'D' => [ $line+1, $col ], 'L' => [$line, $col - 1], 'R' => [ $line, $col + 1] ] as $dir => [ $y, $x ] ) {
                if( ( $this->grid[$y][$x] ?? '#' ) === '#' ) {
                    continue;
                }
				$tentative = $gscore[$key] + 1;
                if ( $tentative < ( $gscore["$y#$x"] ?? PHP_INT_MAX ) ) {
                    $origs["$y#$x"] = $key;
                    $gscore["$y#$x"] = $tentative;
                    $fscore["$y#$x"] = $tentative + $this->h( $y, $x, $end );
                    $queue->push( [$y, $x], -$fscore["$y#$x"]);
                    $this->distances["$y#$x"] = $gscore["$y#$x"];
                }
			}
		}
		throw new Exception ( "couldn't find path" );
	}

	private function groupastar( array $group, array $ends ) {
        $queue = new PriorityQueue();
        $key = $this->getKey( $group );
        $gscore = [];
        $gscore[$key] = 0;
        $fscore = [];
        $fscore[$key] = $this->hgroup( $group, $ends );
        $queue->push( $group, -$fscore[$key] );
        $origs = [];
        while ( !$queue->isEmpty() ) {
            $popped = $queue->pop();
            $key = $this->getKey( $popped );
            if ( $this->hasArrived( $popped ) ) {
                $time = 0;
                $orig = $origs[$key] ?? null;
                while ( $orig ) {
                    $time++;
                    $orig = $origs[$orig] ?? null;
                }

                return $time;
            }

            foreach ( [ 'U' => [ -1, 0 ], 'D' => [ 1, 0 ], 'L' => [ 0, -1 ], 'R' => [ 0, 1 ] ] as $dir => [ $y, $x ] ) {
                $tentative = $gscore[$key] + 1;
                $newGroup = $this->makeStep( $popped, $y, $x );
                if ( $newGroup === null ) {
                    continue;
                }
                $newKey = $this->getKey( $newGroup );
                if ( $tentative < ( $gscore[$newKey] ?? PHP_INT_MAX ) ) {
                    $origs[$newKey] = $key;
                    $gscore[$newKey] = $tentative;
                    $fscore[$newKey] = $tentative + $this->hgroup( $newGroup, $ends );
                    $queue->push( $newGroup, -$fscore[$newKey]);
                }
            }
        }
        throw new Exception( "couln't find path" );
	}

    private function hasArrived( array $group ) {
        foreach ( $group as [$y, $x] ) {
            if ( $this->grid[$y][$x] !== 'S' ) {
                return false;
            }
        }
        return true;
    }

    private function hGroup( array $group, array $ends ) {
        $score = 0;
        for ( $i = 0; $i < count($group); $i++ ) {
            $score = max( $score, $this->allDistances[$group[$i][0] . '#' . $group[$i][1] ] ?? $this->h( $group[$i][0], $group[$i][1], $ends[$i] ) );
        }
        return $score;
    }

    private function makeStep( array $group, int $offsetY, int $offsetX ): ?array {
        $newgrp = [];
        foreach ( $group as [ $line, $col ] ) {
            if ( ( $this->grid[$line + $offsetY][$col + $offsetX] ?? '#' ) !== '#' ) {
                $newgrp[] = [$line+$offsetY, $col + $offsetX];
            } else {
                $newgrp[] = [ $line, $col ];
            }
        }
        if ( $newgrp === $group ) {
            return null;
        }
        return $newgrp;
    }
	private function getKey( array $group ): string {
		return implode( '%', array_map( function ( $robot ) { return implode( '#', $robot ); }, $group ) );
	}
}

$d = new Day10( __DIR__ . '/../data/day10.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;