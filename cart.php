<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['remove'])) {

    $id = (int) $_POST['remove'];

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);

        $_SESSION['cart'] =
            array_values($_SESSION['cart']);
    }

    header('Location: cart.php');
    exit;
}

$pageTitle = 'Booking Cart';
$total = 0;

require __DIR__ . '/includes/header.php';
?>