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

use CourtBook\Booking\Court;

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/court.php';

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'Court Booking Form';

$errors = [];
$selectedCourt = $_COOKIE['preferred_court'] ?? 'C01';
$bookingDate = '';
$startTime = '';
$hours = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $selectedCourt = $_POST['court'] ?? '';
    $bookingDate = $_POST['bookingDate'] ?? '';
    $startTime = $_POST['startTime'] ?? '';

    $hours = filter_var(
        $_POST['hours'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate court
    if (!isset($courts[$selectedCourt])) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate booking date
    $dateObject = DateTime::createFromFormat(
        '!Y-m-d',
        $bookingDate
    );

    if (!$dateObject ||
        $dateObject->format('Y-m-d') !== $bookingDate ||
        $bookingDate < date('Y-m-d')) {

        $errors[] = 'Please select a valid booking date.';
    }

    // Validate duration
    if ($hours === false || $hours < 1 || $hours > 4) {
        $errors[] = 'Please select between 1 and 4 hours.';
    }

    // Validate start time
    $validTimes = [];

    for ($i = 8; $i < 22; $i++) {
        $validTimes[] = sprintf('%02d:00', $i);
    }

    if (!in_array($startTime, $validTimes, true)) {
        $errors[] = 'Please select a valid start time.';
    } elseif ($hours !== false && $hours >= 1 && $hours <= 4) {

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            $errors[] = 'Booking must end by 22:00.';
        }
    }

    // Calculate fee and save to cart
    if (empty($errors)) {

        $startHour = (int) substr($startTime, 0, 2);
        $fee = 0;

        for ($i = 0; $i < $hours; $i++) {

            $currentHour = $startHour + $i;

            $isPeak = $currentHour >= 17 &&
                      $currentHour < 22;

            $fee += Court::calculateFee(
                $courts[$selectedCourt],
                1,
                $isPeak
            );
        }

        // Apply 10% discount for 3 or more hours
        if ($hours >= 3) {
            $fee *= 0.90;
        }

        // Add booking to session cart
        $_SESSION['cart'][] = [
            'court_id' => $selectedCourt,
            'court_name' => $courts[$selectedCourt]['name'],
            'date' => $bookingDate,
            'start_time' => $startTime,
            'hours' => $hours,
            'fee' => round($fee, 2)
        ];

        // Remember preferred court for 30 days
        setcookie(
            'preferred_court',
            $selectedCourt,
            [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );

        // Save session before redirecting
        session_write_close();

        header('Location: cart.php');
        exit;
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <ul class="mb-0">

                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>

                </ul>
            </div>

        <?php endif; ?>

        <form method="POST" action="booking_form.php">

            <div class="mb-3">
                <label class="form-label">
                    Select Court
                </label>

                <select name="court"
                        class="form-select"
                        required>

                    <option value="">-- Select Court --</option>

                    <?php foreach ($courts as $court): ?>

                        <option
                            value="<?= htmlspecialchars($court['id']) ?>"
                            <?= $selectedCourt === $court['id']
                                ? 'selected' : '' ?>>

                            <?= htmlspecialchars($court['name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Booking Date
                </label>

                <input type="date"
                       name="bookingDate"
                       class="form-control"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= htmlspecialchars($bookingDate) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Start Time
                </label>

                <select name="startTime"
                        class="form-select"
                        required>

                    <option value="">-- Select Time --</option>

                    <?php for ($i = 8; $i < 22; $i++): ?>

                        <?php $time = sprintf('%02d:00', $i); ?>

                        <option value="<?= $time ?>"
                            <?= $startTime === $time
                                ? 'selected' : '' ?>>

                            <?= $time ?>

                        </option>

                    <?php endfor; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Duration (Hours)
                </label>

                <select name="hours"
                        class="form-select"
                        required>

                    <?php for ($i = 1; $i <= 4; $i++): ?>

                        <option value="<?= $i ?>"
                            <?= (int) $hours === $i
                                ? 'selected' : '' ?>>

                            <?= $i ?> Hour(s)

                        </option>

                    <?php endfor; ?>

                </select>
            </div>

            <button type="submit"
                    class="btn btn-primary">
                Add to Cart
            </button>

            <a href="cart.php"
               class="btn btn-secondary">
                View Cart
            </a>

        </form>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>