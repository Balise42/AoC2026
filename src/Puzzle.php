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
}