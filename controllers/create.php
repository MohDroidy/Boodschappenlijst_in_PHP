
<?php

require_once 'Database.php';
require_once 'Validator.php';

$config = require 'config.php';

$db = new Database($config);
$validator = new Validator();

$errors = [];

$name = '';
$quantity = '';
$price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $price = $_POST['unit_price'] ?? '';

    // Naam valideren
    if (!$validator->string($name, 1, 255)) {
        $errors['name'] = 'De naam moet tussen 1 en 255 tekens bevatten.';
    }

    // Aantal valideren
    if (!$validator->integer($quantity, 1, 100000)) {
        $errors['quantity'] = 'Het aantal moet een geheel getal van minimaal 1 zijn.';
    }

    // Stukprijs valideren
    if (!$validator->decimal($price, 0.01, 99999999.99)) {
        $errors['unit_price'] = 'De stukprijs moet een bedrag groter dan €0,00 zijn.';
    }

    // Alleen opslaan als er geen fouten zijn
    if (empty($errors)) {

        $db->query(
            "INSERT INTO groceries (name, quantity, price)
             VALUES (?, ?, ?)",
            [$name, $quantity, $price]
        );

        header('Location: /');
        exit;
    }
}

require 'views/create.view.php';
