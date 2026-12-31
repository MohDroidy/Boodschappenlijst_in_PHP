
<?php

require_once 'Database.php';

$config = require 'config.php';

$db = new Database($config);

$products = $db->query("
    SELECT
        name AS naam,
        price AS stukprijs,
        quantity AS aantal
    FROM groceries
");

$totalPrice = array_reduce($products, function ($carry, $product) {
    return $carry + ($product['stukprijs'] * $product['aantal']);
}, 0);

require 'views/index.view.php';
