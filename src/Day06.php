<?php

namespace AoC2026;
use function PHPUnit\Framework\assertFalse;
use function PHPUnit\Framework\assertTrue;

require_once __DIR__ . '/../vendor/autoload.php';

class Day06 extends Puzzle {
	private array $graph;

	public function __construct( string $filename ) {
		parent::__construct( $filename );
		$this->constructGraph();
	}

	private function constructGraph() {
		$lines = $this->inputAsStrings();
		$this->graph = [];
		foreach ( $lines as $line ) {
			[ $source, $sinkString ] = explode( "-", $line );
			$sinks = explode( ",", $sinkString );
			if ( !isset ( $this->graph[ intval($source) ] ) ) {
				$this->graph[ intval($source) ] = [];
			}
			foreach ( $sinks as $sink ) {
				if ( !isset( $this->graph[ intval($sink) ] ) ) {
					$this->graph[ intval($sink) ] = [];
				}
				$this->graph[intval($source)][] = intval($sink);
				$this->graph[intval($sink)][] = intval($source);
			}
		}
	}

	public function part1(): int {
		while ( count( $this->graph ) > 1 ) {
			foreach ( $this->graph as $node => $neigh ) {
				if ( count( $neigh ) < 4 ) {
					$this->removeNode( $node );
				}
			}
		}
		return array_key_first( $this->graph );
	}

	private function removeNode( int $delete ): void {
		foreach ( $this->graph[$delete] as &$neigh ) {
			$this->graph[ $neigh ] = array_filter( $this->graph[$neigh], function( $n ) use ( $delete ) {
				return $n !== $delete;
			} );
		}
		unset( $this->graph[ $delete ] );
	}

	public function part2( int $find, int $center, int $x1, int $y1, int $x2, int $y2, int $x3, int $y3 ): string {
		$this->constructGraph();
		$embed = $this->embedGraph( $center );
		if ( $this->isAligned( $embed, $x1, $y1, $x2, $y2, $x3, $y3 ) ) {
			return ( $embed[$find][0] +  $x1 - $embed[1][0] ) . ',' . ( $embed[$find][1] + $y1 - $embed[1][1] );
		}
		for ( $i = 0; $i < 4; $i++ ) {
			$this->rotate( $embed );
			if ( $this->isAligned( $embed, $x1, $y1, $x2, $y2, $x3, $y3 ) ) {
				return ( $embed[$find][0] +  $x1 - $embed[1][0] ) . ',' . ( $embed[$find][1] + $y1 - $embed[1][1] );
			}
		}
		$this->flip( $embed );
		if ( $this->isAligned( $embed, $x1, $y1, $x2, $y2, $x3, $y3 ) ) {
			return ( $embed[$find][0] +  $x1 - $embed[1][0] ) . ',' . ( $embed[$find][1] + $y1 - $embed[1][1] );
		}
		for ( $i = 0; $i < 4; $i++ ) {
			$this->rotate( $embed );
			if ( $this->isAligned( $embed, $x1, $y1, $x2, $y2, $x3, $y3 ) ) {
				return ( $embed[$find][0] +  $x1 - $embed[1][0] ) . ',' . ( $embed[$find][1] + $y1 - $embed[1][1] );
			}
		}
		return 'not found';
	}

	private function rotate( array &$embed ) {
		$n = (int)( sqrt( count( $embed ) ) );
		foreach ( $embed as $k => $v ) {
			$i = $v[0];
			$j = $v[1];
			$embed[$k] = [ $n - $j - 1 , $i];
		}
	}

	private function flip ( array &$embed ) {
		$n = (int)( sqrt( count( $embed ) ) );
		foreach ( $embed as $k => $v ) {
			$embed[$k] = [ $v[0], $n - 1 - $v[1] ];
		}
	}

	private function isAligned( array $embed, int $x1, int $y1, int $x2, int $y2, int $x3, int $y3 ): bool {
		$x1offset = $x1 - $embed[1][0];
		$y1offset = $y1 - $embed[1][1];
		$x2offset = $x2 - $embed[2][0];
		$y2offset = $y2 - $embed[2][1];
		$x3offset = $x3 - $embed[3][0];
		$y3offset = $y3 - $embed[3][1];
		return $x1offset === $x2offset && $x1offset === $x3offset && $y1offset === $y2offset && $y1offset === $y3offset;
	}

	public function embedGraph( int $center ): array {
		$embed = [];
		$grid = [];
		$next = [];
		$this->embedNode( $center, 0, 0, $embed, $grid, $next );

		// embed the four first nodes so that we have a place to start
		$north = $this->graph[ $center ][ 0 ];
		if ( count( $this->commonNeighbors( $north, $this->graph[$center][1] ) ) === 2 ) {
			$east = $this->graph[ $center][ 1 ];
			if ( count ( $this->commonNeighbors( $east, $this->graph[$center][2] ) ) === 2 ) {
				$south = $this->graph[ $center ][ 2 ];
				$west = $this->graph[ $center ][ 3 ];
			} else {
				$south = $this->graph[ $center ][ 3 ];
				$west = $this->graph[ $center ][ 2 ];
			}
		} else {
			$east = $this->graph[ $center ][2];
			if ( count ( $this->commonNeighbors( $east, $this->graph[$center][1] ) ) === 2 ) {
				$south = $this->graph[ $center ][ 1 ];
				$west = $this->graph[ $center ][ 3 ];
			} else {
				$south = $this->graph[ $center ][ 3 ];
				$west = $this->graph[ $center ][ 1 ];
			}
		}

		$this->embedNode( $south, 0, -1, $embed, $grid, $next );
		$this->embedNode( $north, 0, 1, $embed, $grid, $next );
		$this->embedNode( $east, 1, 0, $embed, $grid, $next );
		$this->embedNode( $west, -1, 0, $embed, $grid, $next );

		while ( count ( $next ) > 0 ) {
			$node = array_shift( $next );
			if ( isset( $embed[$node] ) ) {
				continue;
			}
			$embeddedNeigh = $this->embeddedNeighbors( $node, $embed );

			if ( count( $embeddedNeigh ) === 3 ) {
				[ $a, $b, $c ] = array_values( array_map( function ( $k ) use ( $embed ) { return $embed[$k]; } , $embeddedNeigh ) );
				if ( $a[0] === $b[0] ) {
					[ $a, $b ] = [ $a, $c ];
				} elseif ( $b[0] == $c[0] || $a[1] == $c[1] ) {
					[ $a, $b ] = [ $b, $a ];
				} elseif ( $a[1] === $b[1] ) {
					[ $a, $b ] = [ $c, $a ];
				}
				$this->embedNode( $node, $a[0], $b[1], $embed, $grid, $next );
			} elseif ( count ( $embeddedNeigh ) === 2 ) {
				[ $a, $b ] = array_values( array_map( function ( $k ) use ( $embed ) { return $embed[$k]; } , $embeddedNeigh ) );
				if ( isset( $grid[ $a[0] . '#' . $b[1] ] ) ) {
					$this->embedNode( $node, $b[0], $a[1], $embed, $grid, $next );
				} elseif (!isset( $grid[ $b[0] . '#' . $a[1] ] ) ) {
					$next[] = $node;
				} else {
					$this->embedNode( $node, $a[0], $b[1], $embed, $grid, $next );
				}
			} elseif ( count ( $embeddedNeigh ) === 1 ) {
				[ $a ] = array_values( $embeddedNeigh );
				$aNeigh = $this->embeddedNeighbors( $a, $embed );

				if ( count( $aNeigh ) != 3 ) {
					$next[] = $node;
				} else {
					[ $b, $c, $d ] = array_values( array_map( function ( $k ) use ( $embed ) { return $embed[$k]; } , $aNeigh ) );
					if ( $b[0] === $c[0] ) {
						if ( $embed[$a][1] === $d[1] ) {
							$this->embedNode( $node, $b[0] - ( $d[0] - $b[0] ), $d[1], $embed, $grid, $next );
						} else {
							throw new \Exception( "something went wrong with the embedding" );
						}
					} elseif ( $b[0] === $d[0] ) {
						if ( $embed[$a][1] === $c[1] ) {
							$this->embedNode( $node, $b[0] - ( $c[0] - $b[0] ), $c[1], $embed, $grid, $next );
						} else {
							throw new \Exception( "something went wrong with the embedding" );
						}
					} elseif( $c[0] === $d[0] ) {
						if ( $embed[$a][1] === $b[1] ) {
							$this->embedNode( $node, $c[0] - ( $b[0] - $c[0] ), $b[1], $embed, $grid, $next );
						}
					} else if ( $b[1] === $c[1] ) {
						if ( $embed[$a][0] === $d[0] ) {
							$this->embedNode( $node, $d[0], $b[1] - ( $d[1] - $b[1] ), $embed, $grid, $next );
						} else {
							throw new \Exception( "something went wrong with the embedding" );
						}
					} elseif ( $b[1] === $d[1] ) {
						if ( $embed[$a][0] === $c[0] ) {
							$this->embedNode( $node, $c[0], $b[1] - ( $c[1] - $b[1] ), $embed, $grid, $next );
						} else {
							throw new \Exception( "something went wrong with the embedding" );
						}
					} elseif( $c[1] === $d[1] ) {
						if ( $embed[$a][0] === $b[0] ) {
							$this->embedNode( $node, $b[0], $c[1] - ( $b[1] - $c[1] ), $embed, $grid, $next );
						}
					} else {
						throw new \Exception( "something went wrong with the embedding" );
					}
				}
			}
		}
		return $embed;
	}

	private function embedNode( int $i, int $x, int $y, array &$embed, array &$grid, array &$next ) {
		if ( isset( $grid["$x#$y"] ) ) {
			throw new \Exception( "something went wrong with the embedding" );
		}
		$embed[$i] = [$x, $y];
		$grid[ "$x#$y"] = $i;
		$next = array_merge( $next, $this->graph[ $i ] );
	}

	private function commonNeighbors( int $i, int $j ) {
		return array_intersect( $this->graph[$i], $this->graph[$j] );
	}

	private function embeddedNeighbors( int $i, array $embed ): array {
		return array_intersect( $this->graph[$i], array_keys( $embed ) );
	}
}

$d = new Day06( __DIR__ . '/../data/day06.txt' );
echo $d->part1() . PHP_EOL;
echo $d->part2( 2026, 1352, 47, 30, 29, 59, 56, 35 ) . PHP_EOL;
