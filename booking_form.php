<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/court.php';

use CourtBook\Booking\Court;

$courts = require __DIR__ . '/data/courts.php';

$fee = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = $_POST['court_id'] ?? '';
    $date = $_POST['booking_date'] ?? '';
    $hours = (int) ($_POST['hours'] ?? 0);
    $rateType = $_POST['rate_type'] ?? 'normal';

    if (!isset($courts[$courtId]) || $date === '' ||
        $hours < 1 || $hours > 4 ||
        !in_array($rateType, ['normal', 'peak'], true)) {

        $error = 'Please complete all booking details.';

    } else {

        $court = $courts[$courtId];
        $isPeak = ($rateType === 'peak');

        $fee = Court::calculateFee($court, $hours, $isPeak);

        if (isset($_POST['add_to_cart'])) {

            $_SESSION['cart'][] = [
                'court_name' => $court['name'],
                'date' => $date,
                'start_time' => '-',
                'hours' => $hours,
                'fee' => $fee
            ];

            session_write_close();

            header('Location: cart.php');
            exit;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h2>Court Booking Form</h2>

    <div class="card p-3">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="booking_form.php">

            <div class="mb-3">
                <label class="form-label">Select Court</label>

                <select name="court_id" class="form-select" required>
                    <?php foreach ($courts as $id => $court): ?>
                        <option value="<?= htmlspecialchars($id) ?>"
                            <?= ($_POST['court_id'] ?? '') === $id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($court['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Booking Date</label>

                <input type="date"
                       name="booking_date"
                       class="form-control"
                       value="<?= htmlspecialchars($_POST['booking_date'] ?? '') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Duration (Hours)</label>

                <input type="number"
                       name="hours"
                       class="form-control"
                       min="1"
                       max="4"
                       value="<?= (int) ($_POST['hours'] ?? 2) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Rate Type</label>

                <select name="rate_type" class="form-select" required>
                    <option value="normal"
                        <?= ($_POST['rate_type'] ?? '') === 'normal' ? 'selected' : '' ?>>
                        Normal
                    </option>

                    <option value="peak"
                        <?= ($_POST['rate_type'] ?? '') === 'peak' ? 'selected' : '' ?>>
                        Peak
                    </option>
                </select>
            </div>

            <button type="submit"
                    name="calculate"
                    class="btn btn-primary">
                Calculate Fee
            </button>

            <button type="submit"
                    name="add_to_cart"
                    class="btn btn-success">
                Add to Cart
            </button>

        </form>

        <?php if ($fee !== null): ?>
            <div class="alert alert-success mt-3">
                Total Fee: <strong>RM<?= number_format($fee, 2) ?></strong>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>