<?php

declare(strict_types=1);

include_once 'Partition.php';

final class Sort
{
	/*
	 * <Summary>
	 * Sort an array in ascending order by assigning a left 'walker' and a right 'walker' that each take steps towards eachother
	 * based on being lower or higher than the pivot. The pivot is defined by the initial value at index Left
	 * The array is partitioned by swapping the values at left & right 'walker' while they haven't crossed paths.
	 * When the 'walker's cross paths, the right walker's position is returned. This creates 2 subgroups of the same array where the new locations
	 * are respectively used as start and endpoints for the 'left array' and 'right array', where everything in the left array will become smaller than or equal to the pivot
	 * and everything in the right array will become bigger than or equal to the pivot. Leaving us a sorted array
	 * </Summary>
	 *
	 * <Algo> (Pseudocode)
	 *	Void Quicksort(Numbers[], Int Left, Int Right)
	 *		if (Left < Right) then
	 *			(Hoare's partition)
	 *			pivot = Numbers[Left]
	 *			leftWalker = Left - 1
	 *			rightWalker = Right + 1
	 *
	 *			While (true)
	 *				do { leftWalker++ } while (Numbers[leftWalker]  < pivot)
	 *				do { rightWalker--} while (Numbers[rightWalker] > pivot)
	 *				if (leftWalker >= rightWalker) return rightWalker
	 *				swap(Numbers, leftWalker, rightWalker)
	 *			end
	 *
	 * 			Quicksort(Numbers, Left, rightWalker)
	 * 			QuickSort(Numbers, rightWalker+1, Right)
	 *		end
	 *	</Algo>
	 */
	public static function Quicksort(array &$nums, int $left, int $right): void
	{
		if ($left < $right) {
			$rightWalkerLocation = Partition::Hoare($nums, $left, $right);

			self::Quicksort($nums, $left, $rightWalkerLocation);
			self::Quicksort($nums, $rightWalkerLocation + 1, $right);
		}
	}
}
