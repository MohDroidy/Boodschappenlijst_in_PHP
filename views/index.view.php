<?php require 'partials/header.php'; ?>
<?php require 'partials/nav.php'; ?>

    <h1>Boodschappenlijst</h1>
    <table>
        <tr>
            <th>Product</th>
            <th>Prijs</th>
            <th>Hoeveelheid</th>
            <th>Subtotaal</th>
        </tr>
        <?php for ($i = 0; $i < count($products); $i++): ?>
            <?php $subtotal = $products[$i]['stukprijs'] * $products[$i]['aantal']; ?>
            <tr>
                <td><?= htmlspecialchars($products[$i]['naam']) ?></td>
                <td class="price"><?= number_format($products[$i]['stukprijs'], 2) ?></td>
                <td><?= $products[$i]['aantal'] ?></td>
                <td class="price"><?= number_format($subtotal, 2) ?></td>
            </tr>
        <?php endfor; ?>
        <tr>
            <th colspan="3">Totaal</th>
            <td class="price"><?= number_format($totalPrice, 2) ?></td>
        </tr>
    </table>

<?php require 'partials/footer.php'; ?>
