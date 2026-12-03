<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';

class Day03 extends Puzzle {

	private array $treeLines;

	public function __construct( $filename ) {
		parent::__construct( $filename );
		$this->treeLines = $this->inputAsSparseBooleanMatrix();
	}

	public function part1(): int {
		$numSquares = 0;
		foreach ( $this->treeLines as $line => $trees ) {
			foreach ( $trees as $pos => $tree ) {
				for ( $next = $pos + 1; $next < count( $trees ); $next ++ ) {
					$offset = $trees[ $next ] - $tree;
					if ( ! isset( $this->treeLines[ $line + $offset ] ) ) {
						break;
					}
					if (
						in_array( $tree, $this->treeLines[ $line + $offset ] ) &&
						in_array( $tree + $offset, $this->treeLines[ $line + $offset ] )
					) {
						$numSquares ++;
					}
				}
			}
		}

		return $numSquares;
	}

	public function part2(): int {
		$numSquares = 0;
		foreach ( $this->treeLines as $line => $trees ) {
			foreach ( $trees as $tree ) {
				for ( $nextLine = $line + 1; $nextLine < count( $this->treeLines ); $nextLine ++ ) {
					$lineOffset = $nextLine - $line;
					foreach ( $this->treeLines[ $nextLine ] as $nextTree ) {
						$colOffset = $nextTree - $tree;
						if ( $colOffset < 0 ){
							continue;
						}
						if (
							isset( $this->treeLines[ $line + $colOffset ] ) &&
							isset( $this->treeLines[ $nextLine + $colOffset ] ) &&
							in_array( $tree - $lineOffset, $this->treeLines[ $line + $colOffset ] ) &&
							in_array( $nextTree - $lineOffset, $this->treeLines[ $nextLine + $colOffset ] )
						) {
							$numSquares ++;
						}
					}
				}
			}
		}
		return $numSquares;
	}
}


$d = new Day03( __DIR__ . '/../data/day03.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;