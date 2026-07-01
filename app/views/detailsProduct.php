<section class="product-detail">

    <div class="product-gallery">

        <img
        src="/uploads/<?= $product['image'] ?>"
        alt="<?= htmlspecialchars($product['name']) ?>"
        >

    </div>

    <div class="product-content">

        <span class="badge">
            <?= htmlspecialchars($product['category_name'] ?? 'Game') ?>
        </span>

        <h1>
            <?= htmlspecialchars($product['name']) ?>
        </h1>

        <p class="price">
            <?= $product['price'] ?> €
        </p>

        <p class="description">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </p>

        <div class="stock">

            <?= $product['stock'] ?> copies available

        </div>

        <button
        class="add-cart-btn"
        data-id="<?= $product['product_id'] ?>"
        >

            Add to Cart

        </button>

    </div>

</section>
