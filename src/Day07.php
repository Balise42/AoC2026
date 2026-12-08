<?php

namespace AoC2026;
require_once __DIR__ . '/../vendor/autoload.php';

class Day07 extends Puzzle {
    private array $constraints;
    private array $graph;

    public function __construct( string $filename ) {
        parent::__construct( $filename );
        $strings = $this->inputAsStrings();
        foreach ( $strings as $str ) {
            [ $a, $b ] = explode( ' is ', $str );
            if ( !isset( $this->constraints[ $a ] ) ) {
                $this->constraints[ $a ] = [];
            }
            if ( str_starts_with( $b, 'at ' ) ) {
                array_unshift( $this->constraints[ $a ], [ 'pos', array_map( 'intval', explode( ',', substr( $b, 3 ) ) ) ] );
            } elseif ( str_starts_with( $b, 'between ' ) ) {
                $val = explode( ' and ', substr( $b, 8 ) );
                $this->constraints[ $a ][] = [ 'bet', ...$val ];
                $this->constraints[ $val[ 0 ] ][] = [ 'dbl', $a, $val[ 1 ] ];
                $this->constraints[ $val[ 1 ] ][] = [ 'dbl', $a, $val[ 0 ] ];
                $this->graph[ $a ][] = $val[ 0 ];
                $this->graph[ $a ][] = $val[ 1 ];
                $this->graph[ $val[ 0 ] ][] = $a;
                $this->graph[ $val[ 1 ] ][] = $a;
            } else {
                [ $distance, $point ] = explode( ' from ', $b );
                $vector = array_map( 'intval', explode( ',', $distance ) );
                $this->constraints[ $a ][] = [ 'rel', $vector, $point ];
                $this->constraints[ $point ][] = [ 'reli', [-$vector[0], -$vector[1]], $a ];
                $this->graph[ $a ][] = $point;
                $this->graph[ $point ][] = $a;
            }
        }
    }

    public function part1() {
        [ $matrix, $x, $y, $indices ] = $this->buildMatrix( 'SHOVEL' );
        return $this->solve( $matrix, $x, $y, $indices, 'SHOVEL' );
    }

    public function part2() {
        [ $matrix, $x, $y, $indices ] = $this->buildMatrix( 'X' );
        return $this->solve( $matrix, $x, $y, $indices, 'X' );
    }

    private function buildMatrix( string $start ) {
        $matrix = [];
        $x = [];
        $y = [];
        $indices = [];

        $queue = [ $start ];
        $visited = [];
        $components = [];
        while ( !empty( $queue ) ) {
            $node = $queue[ 0 ];
            array_shift( $queue );
            if ( isset( $visited[ $node ] ) ) {
                continue;
            }
            $components[] = $node;
            foreach ( $this->constraints[ $node ] ?? [] as $constraint ) {
                if ( $constraint[ 0 ] === 'bet' || $constraint[ 0 ] === 'dbl' ) {
                    $queue[] = $constraint[ 1 ];
                    $queue[] = $constraint[ 2 ];
                } elseif ( $constraint[ 0 ] === 'rel' || $constraint[ 0 ] === 'reli' ) {
                    $queue[] = $constraint[ 2 ];
                }
            }
            $visited[ $node ] = true;
        }

        $indices = array_flip( $components );
        foreach ( $components as $component ) {
            $this->fillMatrix( $component, $matrix, $x, $y, $indices );
        }
        return [ $matrix, $x, $y, $indices ];
    }

    private function fillMatrix( $node, &$matrix, &$x, &$y, $indices ) {
        $width = count( $indices );
        foreach ( $this->constraints[ $node ] as $constraint ) {
            if ( $constraint[ 0 ] === 'pos' ) {
                $matrix[] = array_fill( 0, $width, 0 );
                $matrix[ count( $matrix ) - 1 ][ $indices[ $node ] ] = 1;
                $x[] = $constraint[ 1 ][0];
                $y[] = $constraint[ 1 ][1];
            } elseif ( $constraint[ 0 ] === 'rel' ) {
                $matrix[] = array_fill( 0, $width, 0 );
                $matrix[ count( $matrix ) - 1 ][ $indices[ $constraint[ 2 ] ] ] = -1;
                $matrix[ count( $matrix ) - 1 ][ $indices[ $node ] ] = 1;
                $x[] = $constraint[ 1 ][0];
                $y[] = $constraint[ 1 ][1];
            } elseif ( $constraint[ 0 ] === 'bet' ) {
                $matrix[] = array_fill( 0, $width, 0 );
                $matrix[ count( $matrix ) - 1 ][ $indices[ $node ] ] = -2;
                $matrix[ count( $matrix ) - 1 ][ $indices[ $constraint[ 1 ] ] ] = 1;
                $matrix[ count( $matrix ) - 1 ][ $indices[ $constraint[ 2 ] ] ] = 1;
                $x[] = 0;
                $y[] = 0;
            }
        }
    }

    private function solve( array $matrix, array $x, array $y, array $indices, string $string ) {
        for ( $i = 0; $i < count( $matrix ); $i++ ) {
            $matrix[ $i ][] = $x[ $i ];
            $matrix[ $i ][] = $y[ $i ];
        }


        $m = count( $matrix);
        $n = count( $matrix[0] );
        $h = 0;
        $k = 0;
        while( $h < $m && $k < $n ) {
            $pivot = 0;
            $i_max = 0;
            for ( $i = $h; $i < $m; $i++ ) {
                if ( abs( $matrix[ $i ][ $k ] ) > $pivot ) {
                    $pivot = abs( $matrix[ $i ][ $k ] );
                    $i_max = $i;
                }
            }
            if ( $pivot === 0 ) {
                $k++;
            } else {
                [ $matrix[ $h ], $matrix[ $i_max ] ] = [ $matrix[ $i_max ], $matrix[ $h ] ];
                for ( $i = 0; $i < $n; $i++ ) {
                    $matrix[$h][$i] /= $pivot;
                }
                for ( $i = 0; $i < $m; $i++) {
                    if ( $i === $h ) {
                        continue;
                    }
                    $f = $matrix[$i][$k] / $matrix[$h][$k];
                    for ( $j = 0; $j < $n; $j++ ) {
                        $matrix[$i][$j] = $matrix[$i][$j] - $matrix[$h][$j] * $f;
                    }
                }
                $h++;
                $k++;
            }
        }
        for( $i = 0; $i < count( $matrix ); $i++ ) {
            if ( $matrix[$i][$indices[$string]] !== 0 ) {
                $col = count($matrix[$i]);
                $x = (int)($matrix[$i][$col-2] / $matrix[$i][$indices[$string]]);
                $y = (int)($matrix[$i][$col-1] / $matrix[$i][$indices[$string]]);
                return ( "$x,$y" );
            }
        }
    }
}

$d = new Day07( __DIR__ . '/../data/day07.txt' ) ;
echo $d->part1() . PHP_EOL;
echo $d->part2() . PHP_EOL;