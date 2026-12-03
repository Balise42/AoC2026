<?php

use AoC2026\Puzzle;
use PHPUnit\Framework\TestCase;

class PuzzleTest extends TestCase {
	public function testInputAsSparseBooleanMatrix() {
		$puzzle = new Puzzle( __DIR__ . '/data/sparseMatrix.txt' );
		$data = $puzzle->inputAsSparseBooleanMatrix();
		$this->assertArraysAreEqual(
			[ [ 0, 2 ] , [ 1 ], [ 0, 2 ], [0, 1, 2] ],
			$data
		);
	}
}