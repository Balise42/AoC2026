<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';

use Exception;
use PHPUnit\Event\Runtime\PHP;

class Day09 extends Puzzle {
	private array $grid;
	private array $shapes = [ '|', '-', 'F', '7', 'L', 'J' ];

	function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->grid = $this->inputAsGrid();
	}

    public function resolveGrid( $y = null, $x = null): ?array {
        $minLine = $y !== null ? $y - 10 : 0;
        $maxLine = $y !== null ? $y+10 : count( $this->grid );
        $minCol = $x !== null ? $x-10 : 0;
        $maxCol = $x !== null ? $x+10 : count($this->grid[0] ) ;
        $changed = [];
        do {
            $didSomething = false;
            for ( $i = max( $minLine, 0); $i < min($maxLine, count( $this->grid ) ); $i ++ ) {
                for ( $j = max($minCol, 0); $j < min($maxCol, count( $this->grid[ $i ] ) ); $j ++ ) {
                    if ( $this->grid[ $i ][ $j ] !== '.' ) {
                        continue;
                    }

                    $compatible_shapes = $this->getCompatibleShapes( $i, $j, [] );
                    if ( count( $compatible_shapes ) === 0 ) {
                        foreach ( $changed as $c ) {
                            $this->grid[$c[0]][$c[1]] = '.';
                        }
                        return null;
                    } elseif ( count( $compatible_shapes ) === 1 ) {
                        $shape = $compatible_shapes[ 0 ];
                        $this->grid[ $i ][ $j ] = $shape;
                        $changed[] = [ $i, $j ];
                        $didSomething = true;
                    }
                }
            }
        } while ( $didSomething );
        return $changed;
    }

	function part1() {
		$cost = 0;
        $this->resolveGrid();
        $numHash = 0;
		for ( $i = 0; $i < count( $this->grid ); $i++ ) {
			for ( $j = 0; $j< count( $this->grid[0]); $j++ ) {
				if ( $this->grid[$i][$j] !== '.' ) {
					$cost += $this->computeCost( $this->grid[$i][$j], $i, $j );
                    if ( $this->grid[$i][$j] === '#' ) {
                        $numHash++;
                    }
				}
			}
		}
        $path = count( $this->grid ) * count( $this->grid[0] ) - $numHash;
        echo $path . PHP_EOL;
		return $cost;
	}

	public function part2() {
        $found = 0;
        for ( $k = 0; $k<3; $k++ ) {
            for ( $i = 0; $i < count( $this->grid ); $i++ ) {
                for ( $j = 0; $j < count( $this->grid[ 0 ] ); $j++ ) {
                    if ( $this->grid[ $i ][ $j ] === '.' ) {
                        $compatibleShapes = $this->getCompatibleShapes( $i, $j, [] );
                        $mayWork = [];
                        foreach ( $compatibleShapes as $shape ) {
                            if ( $this->mayWork( $i, $j, $shape ) ) {
                                $mayWork[] = $shape;
                            }
                        }
                        if ( count( $mayWork ) === 1 ) {
                            $this->grid[ $i ][ $j ] = $mayWork[0];
                            $this->resolveGrid( $i, $j );
                        }
                    }
                }
            }
        }

        $toFix = [];
        for ( $i = 0; $i < count( $this->grid); $i++ ) {
            for ( $j = 0; $j < count( $this->grid); $j++ ) {
                if ( $this->grid[$i][$j]  === '.' ) {
                    $toFix[] = [$i, $j];
                }
            }
        }

        $this->fixGrid( $toFix );

        $cost = 0;
        for ( $i = 0; $i < count( $this->grid ); $i++ ) {
            for ( $j = 0; $j < count( $this->grid[ 0 ] ); $j++ ) {
                if ( $this->grid[ $i ][ $j ] !== '.' ) {
                    $cost += $this->computeCost( $this->grid[ $i ][ $j ], $i, $j );
                }
            }
        }
        return $cost;
    }

    private function fixGrid( array $toFix ): bool {
        if ( $toFix === [] ) {
            return $this->loops( 0, 0 ) === 19028;
        }
        $first = $toFix[0];
        array_shift( $toFix );
        $shapes = $this->getCompatibleShapes( $first[0], $first[1], [] );
        foreach ( $shapes as $shape ) {
            $this->grid[$first[0]][$first[1]] = $shape;
            if ( $this->fixGrid( $toFix ) && $this->loops( 0, 0 ) === 19028 ) {
                return true;
            }
        }
        $this->grid[$first[0]][$first[1]] = '.';
        return false;
    }

    private function mayWork( $i, $j, string $s ): bool {
        $this->grid[$i][$j] = $s;
        $changed = $this->resolveGrid($i, $j);
        if ( $changed === null ) {
            $this->grid[$i][$j] = '.';
            return false;
        }
        $res = $this->loops( $i, $j );
        foreach ( $changed as $c ) {
            $this->grid[$c[0]][$c[1]] = '.';
        }
        $this->grid[$i][$j] = '.';
        return !$res;
    }

    private function loops( $i, $j ): int {
        $dir = match( $this->grid[$i][$j] ) {
            '|', 'J', 'L' => 'U',
            '-', '7' => 'L',
            'F' => 'R'
        };
        $line = $i;
        $col = $j;
        $steps = 0;
        do {
            $steps++;
            match( $dir ) {
                'D' => $line++,
                'U' => $line--,
                'L' => $col--,
                'R' => $col++,
            };
            if ( $this->grid[$line][$col] === '.' ) {
                return 0;
            }
            $dir = match( $this->grid[$line][$col] ) {
                'L' => $dir === 'D' ? 'R' : 'U',
                'F' => $dir === 'L' ? 'D' : 'R',
                'J' => $dir === 'D' ? 'L' : 'U',
                '7' => $dir === 'R' ? 'D' : 'L',
                '-', '|' => $dir,
                default => throw new Exception( 'stupid state' )
            };
        } while ( $line !== $i || $col !== $j );
        return $steps;
    }

	private function isCompatible( string $shape, string $up, string $left, string $down, string $right ) {
		return ( !$this->hasDown( $shape ) || $this->canUp( $down ) )
			&& ( !$this->hasLeft( $shape ) || $this->canRight( $left ) )
			&& ( !$this->hasUp( $shape ) || $this->canDown( $up ) )
			&& ( !$this->hasRight( $shape ) || $this->canLeft( $right ) )

			&& ( !$this->hasUp( $down ) || $this->hasDown( $shape ) )
			&& ( !$this->hasLeft( $right ) || $this->hasRight( $shape ) )
			&& ( !$this->hasDown( $up ) || $this->hasUp( $shape ) )
			&& ( !$this->hasRight( $left ) || $this->hasLeft( $shape ) );
	}

	private function canDown( string $shape ) {
		return $this->hasDown( $shape ) || $shape === '.';
	}

	private function hasDown( string $shape ): bool {
		return $shape === '|' || $shape === 'F' || $shape === '7';
	}

	private function canUp( string $shape ) {
		return $this->hasUp( $shape ) || $shape === '.';
	}

	private function hasUp( string $shape ): bool {
		return $shape === '|' || $shape === 'L' || $shape === 'J';
	}

	private function canLeft( string $shape ) {
		return $this->hasLeft( $shape ) || $shape === '.';
	}

	private function hasLeft( string $shape ): bool {
		return $shape === '-' || $shape === '7' || $shape === 'J';
	}

	private function canRight( string $shape): bool {
		return $this->hasRight( $shape ) || $shape === '.';
	}

	private function hasRight( string $shape ): bool {
		return $shape === '-' || $shape === 'L' || $shape === 'F';
	}

	public static function computeCost( string $shape, int $line, int $column ) {
		if ( $shape === '.' || $shape === '#' ) {
			return 0;
		}
		$cost = match( $shape ) {
			'|' => 2,
			'-' => 3,
			'F' => 5,
			'7' => 7,
			'L' => 11,
			'J' => 13,
			default => throw new Exception( 'unkonwn shape ' . $shape )
		};
		$cost = $cost * ( 1 + $line + 1000 * $column );
		return $cost;
	}

	/**
	 * @param mixed $line
	 * @param mixed $col
	 * @param $currentChoices
	 *
	 * @return array
	 */
	public function getCompatibleShapes( mixed $line, mixed $col, $currentChoices ): array {
		$up = $this->grid[ $line - 1 ][ $col ] ?? '#';
		$left = $this->grid[ $line ][ $col - 1 ] ?? '#';
		$down = $this->grid[ $line + 1 ][ $col ] ?? '#';
		$right = $this->grid[ $line ][ $col + 1 ] ?? '#';
		$curr = $currentChoices ?? [];
		$compatible_shapes = array_values( array_filter( $this->shapes, function ( $x ) use ( $up, $left, $down, $right, $curr ) {
			return $this->isCompatible( $x, $up, $left, $down, $right ) && ! in_array( $x, $curr );
		} ) );

		return $compatible_shapes;
	}
}

$d = new Day09( __DIR__ . '/../data/day09.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;