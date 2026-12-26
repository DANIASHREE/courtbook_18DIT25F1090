<?php
/*
 * Full Name: DANIASHREE A/P GANESAN
 * Student Reg. Number: 18DIT25F1090
 * Class: DIT4E
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle ?? 'CourtBook' ?></title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            CourtBook
        </a>

        <div class="d-flex gap-3 align-items-center">

            <a class="link-light" href="index.php">
                Courts
            </a>

            <a class="link-light" href="booking_form.php">
                Book
            </a>

            <a class="link-light" href="cart.php">
                Cart
            </a>

            <?php if (!empty($_SESSION['user'])): ?>

                <a class="btn btn-danger btn-sm"
                   href="logout.php">
                    Logout
                </a>

            <?php else: ?>

                <a class="btn btn-success btn-sm"
                   href="login.php">
                    Login
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="container py-4">

    <h1 class="h3 mb-3">
        <?= $pageTitle ?? 'CourtBook' ?>
    </h1>