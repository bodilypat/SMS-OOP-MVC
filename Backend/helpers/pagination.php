<!-- 
  * Pagination helper functions.
  *
  * Provides utility functions for handling pagination.
  -->

<?php

/**
 * Pagination helper functions for handling pagination logic.
 */

function getPaginationOffset(int $currentPage, int $itemsPerPage): int
{
  $currentPage = max(1, $currentPage);
  $itemsPerPage = getPaginationLimit($itemsPerPage);

  return ($currentPage - 1) * $itemsPerPage;
}

function getPaginationLimit(int $itemsPerPage): int
{
  return max(1, $itemsPerPage);
}

function getTotalPages(int $totalItems, int $itemsPerPage): int
{
  if ($totalItems <= 0) {
    return 0;
  }

  return (int) ceil($totalItems / getPaginationLimit($itemsPerPage));
}

?>
