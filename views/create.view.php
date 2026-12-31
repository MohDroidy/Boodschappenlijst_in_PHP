
<?php require 'partials/header.php'; ?>
<?php require 'partials/nav.php'; ?>

<h1>Product toevoegen</h1>

<form action="/create" method="POST">

    <div>
        <label for="name">Naam:</label><br>

        <input
            type="text"
            id="name"
            name="name"
            value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <?php if (isset($errors['name'])): ?>
            <p style="color: red;">
                <?= htmlspecialchars($errors['name']) ?>
            </p>
        <?php endif; ?>
    </div>

    <br>

    <div>
        <label for="quantity">Aantal:</label><br>

        <input
            type="number"
            id="quantity"
            name="quantity"
            min="1"
            value="<?= htmlspecialchars((string) $quantity, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <?php if (isset($errors['quantity'])): ?>
            <p style="color: red;">
                <?= htmlspecialchars($errors['quantity']) ?>
            </p>
        <?php endif; ?>
    </div>

    <br>

    <div>
        <label for="unit_price">Stukprijs:</label><br>

        <input
            type="number"
            id="unit_price"
            name="unit_price"
            step="0.01"
            min="0.01"
            value="<?= htmlspecialchars((string) $price, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <?php if (isset($errors['unit_price'])): ?>
            <p style="color: red;">
                <?= htmlspecialchars($errors['unit_price']) ?>
            </p>
        <?php endif; ?>
    </div>

    <br>

    <button type="submit">Toevoegen</button>

</form>

<?php require 'partials/footer.php'; ?>
