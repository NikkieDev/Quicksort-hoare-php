<?php

declare(strict_types=1);

final class Partition
{
	public static function Hoare(array &$arr, int $left, int $right): int
	{
		$pivot = $arr[$left];
		$leftWalker = $left - 1;
		$rightWalker = $right + 1;

		while (true) {
			do { $leftWalker++; } while ($arr[$leftWalker] < $pivot);
			do { $rightWalker--; } while ($arr[$rightWalker] > $pivot);
			if ($leftWalker >= $rightWalker) { return $rightWalker; }
			self::swap($arr, $leftWalker, $rightWalker);
		}
	}

	private static function swap(array &$arr, int $x, int $y)
	{
		$temp = $arr[$x];
		$arr[$x] = $arr[$y];
		$arr[$y] = $temp;
	}
}
