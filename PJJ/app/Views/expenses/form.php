<?php include '../app/views/layouts/header.php'; ?>
<div class="container mt-4">
    <h2 class="mb-4"><?= isset($expense)?'Edit':'Add' ?> Expense</h2>

    <form method="POST" class="card p-4 border-0 shadow-sm rounded-4">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input class="form-control" id="title" name="title" placeholder="Title" value="<?= $expense['title']??'' ?>" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input class="form-control" id="amount" name="amount" type="number" step="0.01" placeholder="Amount" value="<?= $expense['amount']??'' ?>" required>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Room Materials" <?= ($expense['category']??'')=='Room Materials'?'selected':'' ?>>Room Materials</option>
                <option value="Cleaning Supplies" <?= ($expense['category']??'')=='Cleaning Supplies'?'selected':'' ?>>Cleaning Supplies</option>
                <option value="Toiletries & Amenities" <?= ($expense['category']??'')=='Toiletries & Amenities'?'selected':'' ?>>Toiletries & Amenities</option>
                <option value="Furniture & Fixtures" <?= ($expense['category']??'')=='Furniture & Fixtures'?'selected':'' ?>>Furniture & Fixtures</option>
                <option value="Appliances & Electronics" <?= ($expense['category']??'')=='Appliances & Electronics'?'selected':'' ?>>Appliances & Electronics</option>
                <option value="Maintenance & Repair" <?= ($expense['category']??'')=='Maintenance & Repair'?'selected':'' ?>>Maintenance & Repair</option>
                <option value="Utilities (Electric/Water/Internet)" <?= ($expense['category']??'')=='Utilities (Electric/Water/Internet)'?'selected':'' ?>>Utilities (Electric/Water/Internet)</option>
                <option value="Laundry" <?= ($expense['category']??'')=='Laundry'?'selected':'' ?>>Laundry</option>
                <option value="Food & Groceries" <?= ($expense['category']??'')=='Food & Groceries'?'selected':'' ?>>Food & Groceries</option>
                <option value="Transportation" <?= ($expense['category']??'')=='Transportation'?'selected':'' ?>>Transportation</option>
                <option value="Marketing & Platform Fees" <?= ($expense['category']??'')=='Marketing & Platform Fees'?'selected':'' ?>>Marketing & Platform Fees</option>
                <option value="Other" <?= ($expense['category']??'')=='Other'?'selected':'' ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="expense_type" class="form-label">Expense Type</label>
            <select class="form-select" id="expense_type" name="expense_type" required>
                <option value="">Select Type</option>
                <option value="Daily" <?= ($expense['expense_type']??'')=='Daily'?'selected':'' ?>>Daily</option>
                <option value="Monthly" <?= ($expense['expense_type']??'')=='Monthly'?'selected':'' ?>>Monthly</option>
                <option value="One-time" <?= ($expense['expense_type']??'')=='One-time'?'selected':'' ?>>One-time</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input class="form-control" id="date" name="date" type="date" value="<?= $expense['date']??'' ?>" required>
        </div>

        <div class="mb-3">
            <label for="payment_method" class="form-label">Payment Method</label>
            <select class="form-select" id="payment_method" name="payment_method" required>
                <option value="">Select Payment Method</option>
                <option value="Cash" <?= ($expense['payment_method']??'')=='Cash'?'selected':'' ?>>Cash</option>
                <option value="GCash" <?= ($expense['payment_method']??'')=='GCash'?'selected':'' ?>>GCash</option>
                <option value="Maya" <?= ($expense['payment_method']??'')=='Maya'?'selected':'' ?>>Maya</option>
                <option value="Credit Card" <?= ($expense['payment_method']??'')=='Credit Card'?'selected':'' ?>>Credit Card</option>
                <option value="Debit Card" <?= ($expense['payment_method']??'')=='Debit Card'?'selected':'' ?>>Debit Card</option>
                <option value="Bank Transfer" <?= ($expense['payment_method']??'')=='Bank Transfer'?'selected':'' ?>>Bank Transfer</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3"><?= $expense['notes']??'' ?></textarea>
        </div>

        <div class="mt-4 pt-2 border-top">
            <button class="btn btn-success rounded-pill px-4 me-2" type="submit">Save</button>
            <a href="?url=expenses" class="btn btn-secondary rounded-pill px-4">Cancel</a>
        </div>
    </form>
</div>

<?php include '../app/views/layouts/footer.php'; ?>