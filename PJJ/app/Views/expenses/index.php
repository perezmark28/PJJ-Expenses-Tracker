<?php include '../app/Views/layouts/header.php'; ?>

<style>
    .search-input-pill {
        border-radius: 50rem;
        padding-left: 40px;
        border: 1px solid #e5e7eb;
        background-color: #ffffff;
        font-size: 0.9rem;
    }
    .search-input-pill:focus {
        border-color: #5542f6;
        box-shadow: 0 0 0 0.2rem rgba(85, 66, 246, 0.25);
    }
    .filter-select-pill {
        border-radius: 50rem;
        border: 1px solid #e5e7eb;
        font-size: 0.9rem;
        cursor: pointer;
        padding-left: 35px;
        appearance: none;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%239ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>') no-repeat right 12px center;
        background-color: #ffffff;
    }
    .filter-select-basic {
        border-radius: 50rem;
        border: 1px solid #e5e7eb;
        font-size: 0.9rem;
        cursor: pointer;
        background-color: #ffffff;
    }
    .expense-list-item:hover {
        background-color: #f9fafb;
    }
    .summary-bar {
        background-color: #f1effe;
        color: #5542f6;
    }
</style>

<div class="container mt-4 mb-5">
    <!-- Title & Add Button -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark">All Expenses</h2>
            <p class="text-muted mb-0" style="font-size: 0.9rem;"><?= $totalCount ?> total transactions</p>
        </div>
        <div>
            <a href="#" data-bs-toggle="modal" data-bs-target="#addExpenseModal" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm" style="background-color: #5542f6; border: none; font-size: 0.9rem;">
                <span class="fw-bold me-1">+</span> Add Expense
            </a>
        </div>
    </div>

    <!-- Filters Area -->
    <div class="row gx-2 mb-4">
        <!-- Search Bar -->
        <div class="col-md-7 mb-2 mb-md-0 position-relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="position-absolute top-50 translate-middle-y" style="left: 15px;">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" class="form-control shadow-sm search-input-pill" placeholder="Search expenses...">
        </div>

        <!-- Filter Dropdown 1 -->
        <div class="col-md-3 col-6 position-relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="position-absolute top-50 translate-middle-y" style="left: 15px;">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            <select class="form-select shadow-sm filter-select-pill">
                <option>All</option>
            </select>
        </div>

        <!-- Filter Dropdown 2 -->
        <div class="col-md-2 col-6">
            <select class="form-select shadow-sm filter-select-basic">
                <option>All</option>
            </select>
        </div>
    </div>

    <!-- Summary Bar -->
    <div class="d-flex justify-content-between align-items-center rounded-3 p-3 px-4 mb-4 shadow-sm summary-bar">
        <span class="fw-medium" style="font-size: 0.9rem;"><?= $totalCount ?> expenses</span>
        <span class="fw-bold" style="font-size: 0.9rem;">Total: ₱<?= number_format($totalAmount, 2) ?></span>
    </div>

    <!-- Expense List -->
    <div class="card border border-light rounded-4 shadow-sm" style="border-color: #f3f4f6 !important;">
        <div class="list-group list-group-flush rounded-4">
            <?php foreach ($expenses as $index => $e): ?>
            <div class="list-group-item bg-transparent px-4 py-3 position-relative expense-list-item <?= $index < count($expenses)-1 ? 'border-bottom' : '' ?>" style="border-color: #f3f4f6 !important;">
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center flex-grow-1">
                        <!-- Icon Box -->
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: #f5f6fa;">
                            <?php 
                                $cat = strtolower($e['category']);
                                $icon = '📄';
                                if (str_contains($cat, 'transport')) $icon = '🚗';
                                elseif (str_contains($cat, 'food')) $icon = '🍔';
                                elseif (str_contains($cat, 'util')) $icon = '💡';
                                elseif (str_contains($cat, 'room')) $icon = '🛏️';
                                elseif (str_contains($cat, 'clean')) $icon = '🧹';
                                elseif (str_contains($cat, 'gas')) $icon = '⛽';
                            ?>
                            <span class="fs-5"><?= $icon ?></span>
                        </div>
                        
                        <div>
                            <h6 class="mb-1 text-dark fw-bold" style="font-size:0.95rem;"><?= htmlspecialchars($e['title']) ?></h6>
                            <p class="mb-0 text-muted" style="font-size:0.8rem;">
                                <?= htmlspecialchars($e['category']) ?> 
                                <?= $e['payment_method'] ? ' - ' . htmlspecialchars($e['payment_method']) : '' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Amounts and Actions -->
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <strong class="text-danger d-block mb-1" style="font-size:0.95rem; color: #f43f5e !important;">-₱<?= number_format($e['amount'], 2) ?></strong>
                            <small class="text-muted" style="font-size:0.75rem; color: #9ca3af !important;"><?= date('M j', strtotime($e['date'])) ?></small>
                        </div>

                        <!-- Action Dropdown for Edit/Delete -->
                        <div class="dropdown z-3">
                            <button class="btn btn-sm text-muted px-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: none; background: transparent;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                <li>
                                    <button class="dropdown-item py-2" type="button" style="font-size: 0.9rem;" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editExpenseModal"
                                        data-id="<?= $e['id'] ?>"
                                        data-title="<?= htmlspecialchars($e['title']) ?>"
                                        data-amount="<?= $e['amount'] ?>"
                                        data-date="<?= $e['date'] ?>"
                                        data-category="<?= htmlspecialchars($e['category']) ?>"
                                        data-type="<?= htmlspecialchars($e['expense_type']) ?>"
                                        data-payment="<?= htmlspecialchars($e['payment_method']) ?>"
                                        data-notes="<?= htmlspecialchars($e['notes']) ?>">
                                        Edit Expense
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" style="font-size: 0.9rem;" href="?url=expenses/delete/<?= $e['id'] ?>" onclick="return confirm('Delete this expense?');">
                                        Delete Expense
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
            
            <?php if(empty($expenses)): ?>
            <div class="p-5 text-center text-muted">No expenses found yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Expense Modal -->
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="editExpenseModalLabel" style="font-size: 1.1rem; color: #1e293b;">Edit Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <form method="POST" action="" id="editExpenseForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">TITLE</label>
                        <input type="text" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="title" id="editExpTitle" placeholder="e.g. Bedsheets, Cleaning supplies" required>
                    </div>
                    
                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">AMOUNT (₱)</label>
                            <input type="number" step="0.01" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="amount" id="editExpAmount" placeholder="0.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">DATE</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="date" id="editExpDate" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CATEGORY</label>
                        <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="category" id="editExpCategory" required>
                            <option value="" selected disabled>Select category</option>
                            <option value="Room Materials">Room Materials</option>
                            <option value="Cleaning Supplies">Cleaning Supplies</option>
                            <option value="Toiletries & Amenities">Toiletries & Amenities</option>
                            <option value="Furniture & Fixtures">Furniture & Fixtures</option>
                            <option value="Appliances & Electronics">Appliances & Electronics</option>
                            <option value="Maintenance & Repair">Maintenance & Repair</option>
                            <option value="Utilities">Utilities (Electric/Water/Internet)</option>
                            <option value="Laundry">Laundry</option>
                            <option value="Food & Groceries">Food & Groceries</option>
                            <option value="Transportation">Transportation</option>
                            <option value="Marketing & Platform Fees">Marketing & Platform Fees</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">TYPE</label>
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="expense_type" id="editExpType" required>
                                <option value="" disabled>Select</option>
                                <option value="One-time">One-time</option>
                                <option value="Daily">Daily</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">PAYMENT</label>
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="payment_method" id="editExpPayment" required>
                                <option value="" selected disabled>Select</option>
                                <option value="Cash">Cash</option>
                                <option value="GCash">GCash</option>
                                <option value="Maya">Maya</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">NOTES</label>
                        <textarea class="form-control" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 0.95rem; resize: none;" name="notes" id="editExpNotes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn w-100 fw-bold pb-2 pt-2 text-white" style="border-radius: 0.5rem; background-color: #5542f6; font-size: 0.95rem;">Update Expense</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editExpenseModal = document.getElementById('editExpenseModal');
    if (editExpenseModal) {
        editExpenseModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const title = button.getAttribute('data-title');
            const amount = button.getAttribute('data-amount');
            const date = button.getAttribute('data-date');
            const category = button.getAttribute('data-category');
            const type = button.getAttribute('data-type');
            const payment = button.getAttribute('data-payment');
            const notes = button.getAttribute('data-notes');

            const form = document.getElementById('editExpenseForm');
            form.action = `?url=expenses/edit/${id}`;
            
            document.getElementById('editExpTitle').value = title;
            document.getElementById('editExpAmount').value = amount;
            document.getElementById('editExpDate').value = date;
            document.getElementById('editExpCategory').value = category;
            document.getElementById('editExpType').value = type;
            document.getElementById('editExpPayment').value = payment;
            document.getElementById('editExpNotes').value = notes;
        });
    }
});
</script>

<?php include '../app/Views/layouts/footer.php'; ?>