<?php include '../app/views/layouts/header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4"><?= isset($revenue) ? 'Edit' : 'Add' ?> Booking</h2>

    <form method="POST" class="card p-4 border-0 shadow-sm rounded-4">
        <div class="mb-3">
            <label for="guest_name" class="form-label">Guest Name</label>
            <input class="form-control" id="guest_name" name="guest_name" placeholder="Guest Name"
                value="<?= $revenue['guest_name'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input class="form-control" id="amount" name="amount" type="number" step="0.01"
                placeholder="Amount" value="<?= $revenue['amount'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label for="check_in" class="form-label">Check-in</label>
            <input class="form-control" id="check_in" type="date" name="check_in"
                value="<?= $revenue['check_in'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label for="check_out" class="form-label">Check-out</label>
            <input class="form-control" id="check_out" type="date" name="check_out"
                value="<?= $revenue['check_out'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label for="nights" class="form-label">Number of Nights</label>
            <input class="form-control" id="nights" name="nights" type="number"
                placeholder="Number of Nights" value="<?= $revenue['nights'] ?? '' ?>" required>
        </div>

        <div class="mb-3">
            <label for="platform" class="form-label">Platform</label>
            <select class="form-select" id="platform" name="platform" required>
                <option value="">Select Platform</option>
                <option value="Airbnb" <?= ($revenue['platform']??'')=='Airbnb'?'selected':'' ?>>Airbnb</option>
                <option value="Booking.com" <?= ($revenue['platform']??'')=='Booking.com'?'selected':'' ?>>Booking.com</option>
                <option value="Direct" <?= ($revenue['platform']??'')=='Direct'?'selected':'' ?>>Direct</option>
                <option value="Other" <?= ($revenue['platform']??'')=='Other'?'selected':'' ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3"
                placeholder="Notes"><?= $revenue['notes'] ?? '' ?></textarea>
        </div>

        <div class="mt-4 pt-2 border-top">
            <button class="btn btn-success rounded-pill px-4 me-2" type="submit">Save</button>
            <a href="?url=revenue" class="btn btn-secondary rounded-pill px-4">Cancel</a>
        </div>
    </form>
</div>

<?php include '../app/views/layouts/footer.php'; ?>