<!-- Controller for handling stock movements (stock-in, stock-out, adjustments).
     File: Backend/controllers/StockMovementController.php
 -->
     
<?php
declare(strict_types=1);

/** Controller for recording stock receipts, issues, and adjustments. */
class StockMovementController
{
    public function __construct(private PDO $db)
    {
    }

    public function stockIn(): void
    {
        $this->record('stock_in');
    }

    public function stockOut(): void
    {
        $this->record('stock_out');
    }

    public function adjustment(): void
    {
        $this->record('adjustment');
    }

    private function record(string $type): void
    {
        try {
            $input = $this->getInput();
            $productId = filter_var($input['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT);

            if ($productId === false || $productId === null || $productId < 1
                || $quantity === false || $quantity === null || $quantity === 0
                || ($type !== 'adjustment' && $quantity < 0)) {
                $this->json(422, ['error' => 'Provide a valid product_id and non-zero quantity.']);
                return;
            }

            // Adjustments accept signed quantities; stock-out always subtracts.
            $delta = $type === 'stock_out' ? -abs($quantity) : $quantity;
            $this->db->beginTransaction();

            $query = $this->db->prepare(
                'SELECT stock_quantity FROM products WHERE id = :id FOR UPDATE'
            );
            $query->execute(['id' => $productId]);
            $product = $query->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                $this->db->rollBack();
                $this->json(404, ['error' => 'Product not found.']);
                return;
            }

            $stock = (int) $product['stock_quantity'] + $delta;
            if ($stock < 0) {
                $this->db->rollBack();
                $this->json(422, ['error' => 'Insufficient stock.']);
                return;
            }

            $update = $this->db->prepare(
                'UPDATE products SET stock_quantity = :stock WHERE id = :id'
            );
            $update->execute(['stock' => $stock, 'id' => $productId]);

            $insert = $this->db->prepare(
                'INSERT INTO stock_movements (product_id, user_id, type, quantity, reason, created_at)
                 VALUES (:product_id, :user_id, :type, :quantity, :reason, CURRENT_TIMESTAMP)'
            );
            $insert->execute([
                'product_id' => $productId,
                'user_id' => $_SESSION['user_id'] ?? null,
                'type' => $type,
                'quantity' => $delta,
                'reason' => trim((string) ($input['reason'] ?? '')) ?: null,
            ]);

            $this->db->commit();
            $this->json(200, [
                'message' => 'Stock movement recorded.',
                'product_id' => $productId,
                'type' => $type,
                'quantity' => $delta,
                'stock_quantity' => $stock,
            ]);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->json(500, ['error' => 'Unable to record stock movement.']);
        }
    }

    private function getInput(): array
    {
        if ($_POST !== []) {
            return $_POST;
        }

        $data = json_decode((string) file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }

    private function json(int $status, array $data): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_SLASHES);
    }
}
