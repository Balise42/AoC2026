<?php

namespace AoC2026;

class Puzzle {

	function __construct(
		private string $filename
	) {
	}

	function inputAsInts(): array {
		return array_map( 'intval', file( $this->filename) );
	}

	function inputAsChars(): array {
		return str_split( file( $this->filename )[0], 1 );
	}

	function inputAsSparseBooleanMatrix(): array {
		$lines = file( $this->filename );

		return array_map( function ( string $line ) {
			return array_keys( array_filter( str_split( $line ), function ( $a ) {
				return $a === '#';
			} ) );
		}, $lines );
	}

	function inputAsStrings(): array {
		return array_map( 'trim', file( $this->filename ) );
	}

	function inputAsGrid(): array {
		return array_map( 'str_split', $this->inputAsStrings() );
	}
}