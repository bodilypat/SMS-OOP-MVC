<?php

/**
 * Transaction helper functions.
 */

/**
 * Safely execute a database transaction.
 *
 * The transaction is committed only when the callback succeeds. If the callback
 * throws, the transaction is rolled back and the original exception is rethrown.
 *
 * @param PDO      $pdo      PDO database connection
 * @param callable $callback Callback that receives the PDO connection
 * @return mixed   The callback result
 * @throws Throwable Any exception or error thrown by the callback
 */
function executeTransaction(PDO $pdo, callable $callback)
{
    $startedTransaction = !$pdo->inTransaction();

    if ($startedTransaction) {
        $pdo->beginTransaction();
    }

    try {
        $result = $callback($pdo);

        if ($startedTransaction) {
            $pdo->commit();
        }

        return $result;
    } catch (Throwable $exception) {
        if ($startedTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

