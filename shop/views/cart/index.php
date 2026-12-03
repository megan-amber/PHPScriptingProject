<h2>Shopping Cart</h2>
<?php if (count($items) === 0): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Cost (each)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['productID']) ?></td>
                    <td><?= htmlspecialchars($item['productName']) ?></td>
                    <td><?= htmlspecialchars($item['quantity']) ?></td>
                    <td>$<?= number_format($item['unitPrice'], 2) ?></td>
                    <td>$<?= number_format($item['lineTotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <tabel class="totals">
        <tr>
            <td>Subtotal:</td>
            <td>$<?= number_format($totals['subtotal'], 2) ?></td>
        </tr>
        <tr>
            <td>Tax (<?= TAX_RATE * 100 ?>%):</td>
            <td>$<?= number_format($totals['taxCost'], 2) ?></td>
        </tr>
        <tr>
            <td>Shipping (<?= SHIPPING_RATE * 100 ?>%):</td>
            <td>$<?= number_format($totals['shippingCost'], 2) ?></td>
        </tr>
        <tr class="total">
            <td><strong>Order Total:</strong></td>
            <td><strong>$<?= number_format($totals['orderTotal'], 2) ?></strong></td>
        </tr>
    </tabel>
<?php endif; ?>

<p><a href="index.php?page=products">Continue Shopping</a></p>

<?php if (count($items) > 0): ?>
    <form method="POST" action="index.php?page=cart&amp;action=checkout">
        <button type="submit">Checkout</button>
    </form>
<?php endif; ?>
