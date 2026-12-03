<h2>Products</h2>
<p><a href="index.php?page=cart">View Cart</a></p>

<div class="product-grid">
<?php foreach ($products as $product): ?>
    <?php
        $id = $product['productID'];
        $qty = isset($cart[$id]) ? $cart[$id] : 0;
    ?>
    <div class="product-card">
        <p class="product-id">Product ID: <?= htmlspecialchars($id) ?></p>
        <h3><?= htmlspecialchars($product['productName']) ?></h3>
        <p><?= htmlspecialchars($product['productDescription']) ?></p>
        <p class="price">$<?= number_format($product['productCost'], 2) ?></p>
        <p>In Cart: <strong><?= $qty ?></strong></p>

        <form method="POST" action="index.php?page=products">
            <input type="hidden" name="product_id" value="<?= htmlspecialchars($id) ?>">
            <?php if ($qty == 0): ?>
                <button type="submit" name="action" value="increase">Add to Cart</button>
            <?php else: ?>
                <button type="submit" name="action" value="decrease">&minus;</button>
                <button type="submit" name="action" value="increase">+</button>
                <button type="submit" name="action" value="remove">Remove</button>
            <?php endif; ?>
        </form>
    </div>
<?php endforeach; ?>
</div>
