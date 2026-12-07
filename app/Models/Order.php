<?php

declare(strict_types=1);

namespace App\Models;

use RuntimeException;

class Order extends BaseModel
{
    protected string $table = 'orders';

    public function createWithItems(array $orderData, array $cartItems): array
    {
        $this->db->beginTransaction();
        try {
            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($cartItems as $item) {
                $stmt = $this->db->prepare('SELECT id, name, price, stock, is_active FROM products WHERE id = :id LIMIT 1');
                $stmt->execute(['id' => (int) $item['id']]);
                $product = $stmt->fetch();

                if (!$product || !(int) $product['is_active']) {
                    throw new RuntimeException(__('ord_unavail', ['name' => $item['name']]));
                }
                $qty = (int) $item['quantity'];
                if ($qty < 1 || (int) $product['stock'] < $qty) {
                    throw new RuntimeException(__('ord_no_stock', ['name' => $product['name'], 'stock' => $product['stock']]));
                }

                $unitPrice = (float) $product['price'];
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'unit_price'   => $unitPrice,
                    'quantity'     => $qty,
                    'line_total'   => $lineTotal,
                ];

                $upd = $this->db->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty_check');
                $upd->execute([
                    'qty'       => $qty,
                    'qty_check' => $qty,
                    'id'        => (int) $product['id'],
                ]);
                if ($upd->rowCount() === 0) {
                    throw new RuntimeException(__('ord_reserve_fail', ['name' => $product['name']]));
                }
            }

            $discount = 0.0;
            $total = max(0.0, $subtotal - $discount);
            $orderNumber = 'WM-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $stmtOrder = $this->db->prepare(
                'INSERT INTO orders
                 (order_number, user_id, customer_name, customer_email, customer_phone,
                  shipping_city, shipping_address, payment_method, subtotal, discount, total, status, notes)
                 VALUES
                 (:order_number, :user_id, :customer_name, :customer_email, :customer_phone,
                  :shipping_city, :shipping_address, :payment_method, :subtotal, :discount, :total, :status, :notes)'
            );
            $stmtOrder->execute([
                'order_number'     => $orderNumber,
                'user_id'          => $orderData['user_id'] ?? null,
                'customer_name'    => $orderData['customer_name'],
                'customer_email'   => $orderData['customer_email'],
                'customer_phone'   => $orderData['customer_phone'],
                'shipping_city'    => $orderData['shipping_city'],
                'shipping_address' => $orderData['shipping_address'],
                'payment_method'   => $orderData['payment_method'],
                'subtotal'         => $subtotal,
                'discount'         => $discount,
                'total'            => $total,
                'status'           => 'pending',
                'notes'            => $orderData['notes'] ?? null,
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $stmtItem = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                 VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total)'
            );
            foreach ($preparedItems as $pItem) {
                $stmtItem->execute([
                    'order_id'     => $orderId,
                    'product_id'   => $pItem['product_id'],
                    'product_name' => $pItem['product_name'],
                    'unit_price'   => $pItem['unit_price'],
                    'quantity'     => $pItem['quantity'],
                    'line_total'   => $pItem['line_total'],
                ]);
            }

            $this->db->commit();
            return ['id' => $orderId, 'order_number' => $orderNumber, 'total' => $total];
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
             FROM orders o
             WHERE o.user_id = :uid
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function findByNumber(string $orderNumber): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE order_number = :num LIMIT 1');
        $stmt->execute(['num' => $orderNumber]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }
        $order['items'] = $this->items((int) $order['id']);
        return $order;
    }

    public function findWithItems(int $id): ?array
    {
        $order = $this->find($id);
        if (!$order) {
            return null;
        }
        $order['items'] = $this->items($id);
        return $order;
    }

    public function items(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT oi.*, p.image_path, p.slug
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :oid'
        );
        $stmt->execute(['oid' => $orderId]);
        return $stmt->fetchAll();
    }

    public function allForAdmin(?string $status = null): array
    {
        $sql = 'SELECT o.*, (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
                FROM orders o';
        $params = [];
        if ($status !== null && $status !== '') {
            $sql .= ' WHERE o.status = :status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY o.created_at DESC, o.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $orderId, string $newStatus): bool
    {
        $allowed = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($newStatus, $allowed, true)) {
            return false;
        }
        $current = $this->findWithItems($orderId);
        if (!$current) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            // Restore stock if cancelling a non-cancelled order
            if ($newStatus === 'cancelled' && $current['status'] !== 'cancelled') {
                $restore = $this->db->prepare('UPDATE products SET stock = stock + :qty WHERE id = :pid');
                foreach ($current['items'] as $item) {
                    if ($item['product_id']) {
                        $restore->execute(['qty' => (int) $item['quantity'], 'pid' => (int) $item['product_id']]);
                    }
                }
            }
            // Deduct stock if un-cancelling
            if ($current['status'] === 'cancelled' && $newStatus !== 'cancelled') {
                $deduct = $this->db->prepare('UPDATE products SET stock = stock - :qty WHERE id = :pid AND stock >= :qty_c');
                foreach ($current['items'] as $item) {
                    if ($item['product_id']) {
                        $deduct->execute([
                            'qty'   => (int) $item['quantity'],
                            'qty_c' => (int) $item['quantity'],
                            'pid'   => (int) $item['product_id'],
                        ]);
                    }
                }
            }

            $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
            $stmt->execute(['status' => $newStatus, 'id' => $orderId]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function dashboardStats(): array
    {
        $totalOrders = (int) $this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $pendingOrders = (int) $this->db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
        $revenue = (float) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn();
        $recent = $this->db->query('SELECT * FROM orders ORDER BY id DESC LIMIT 5')->fetchAll();

        $byBrand = $this->db->query(
            "SELECT b.name AS name, b.name_ar AS name_ar, COALESCE(SUM(oi.line_total), 0) AS revenue, COUNT(DISTINCT p.id) AS phones
             FROM brands b
             LEFT JOIN products p ON p.brand_id = b.id
             LEFT JOIN order_items oi ON oi.product_id = p.id
             GROUP BY b.id
             ORDER BY revenue DESC, phones DESC"
        )->fetchAll();

        return [
            'total_orders'   => $totalOrders,
            'pending_orders' => $pendingOrders,
            'revenue'        => $revenue,
            'recent_orders'  => $recent,
            'by_brand'       => $byBrand,
        ];
    }
}
