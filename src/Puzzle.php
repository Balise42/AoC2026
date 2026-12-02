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
}