<?php

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'Available Courts';

require __DIR__ . '/includes/header.php';

?>

<div class="row g-3">

    <?php foreach ($courts as $court): ?>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">

                    <span class="badge bg-primary mb-2">
                        <?= $court['id'] ?>
                    </span>

                    <h2 class="h5">
                        <?= $court['name'] ?>
                    </h2>

                    <p>
                        Type: <?= $court['type'] ?>
                    </p>

                    <p>
                        Normal Rate:
                        RM<?= number_format(
                            $court['normalRate'], 2
                        ) ?>/hour
                    </p>

                    <p>
                        Peak Rate:
                        RM<?= number_format(
                            $court['peakRate'], 2
                        ) ?>/hour
                    </p>

                    <a class="btn btn-primary"
                       href="booking_form.php">
                        Booking Form
                    </a>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>