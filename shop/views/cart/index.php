<h2>Shopping Cart</h2>
<?php if (count($items) === 0): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
        <table>
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Cost (each)</th>
                <th>Total</th>
                <th>Adjust</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['productID']) ?></td>
                <td><?= htmlspecialchars($item['productName']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>$<?= number_format($item['unitPrice'], 2) ?></td>
                <td>$<?= number_format($item['lineTotal'], 2) ?></td>
                <td>
                    <form method="post" action="index.php?page=cart">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($item['productID']) ?>">
                        <button type="submit" name="action" value="decrease">&minus;</button>
                        <button type="submit" name="action" value="increase">+</button>
                        <button type="submit" name="action" value="remove">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <p>Total of items ordered: $<?= number_format($totals['subtotal'], 2) ?></p>
        <p>Tax (<?= TAX_RATE * 100 ?>%): $<?= number_format($totals['taxCost'], 2) ?></p>
        <p>Shipping &amp; Handling (<?= SHIPPING_RATE * 100 ?>%): $<?= number_format($totals['shippingCost'], 2) ?></p>
        <p class="order-total">Order Total: $<?= number_format($totals['orderTotal'], 2) ?></p>
    </div>
<?php endif; ?>

<p><a href="index.php?page=products">Continue Shopping</a></p>

<?php if (count($items) > 0): ?>
    <form method="POST" action="index.php?page=cart&amp;action=checkout">
        <button type="submit">Checkout</button>
    </form>
<?php endif; ?>
