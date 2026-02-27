    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="addExpenseModalLabel" style="font-size: 1.1rem; color: #1e293b;">New Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <form method="POST" action="?url=expenses/create">
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">TITLE</label>
                        <input type="text" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="title" placeholder="e.g. Bedsheets, Cleaning supplies" required>
                    </div>
                    
                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">AMOUNT (₱)</label>
                            <input type="number" step="0.01" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="amount" placeholder="0.00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">DATE</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="date" required value="<?= (new DateTime())->format('Y-m-d') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CATEGORY</label>
                        <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="category" required>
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
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="expense_type" required>
                                <option value="" disabled>Select</option>
                                <option value="One-time" selected>One-time</option>
                                <option value="Daily">Daily</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">PAYMENT</label>
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="payment_method" required>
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
                        <textarea class="form-control" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 0.95rem; resize: none;" name="notes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn w-100 fw-bold pb-2 pt-2 text-white" style="border-radius: 0.5rem; background-color: #a78bfa; font-size: 0.95rem;">Add Expense</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Booking Modal -->
<div class="modal fade" id="addBookingModal" tabindex="-1" aria-labelledby="addBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="addBookingModalLabel" style="font-size: 1.1rem; color: #1e293b;">New Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <form method="POST" action="?url=revenue/create">
                    <div class="row gx-3 mb-3">
                        <div class="col-8">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">GUEST NAME</label>
                            <input type="text" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="guest_name" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">AMOUNT (₱)</label>
                            <input type="number" step="0.01" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="amount" placeholder="0.00" required>
                        </div>
                    </div>
                    
                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CHECK-IN</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="check_in" required value="<?= (new DateTime())->format('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CHECK-OUT</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="check_out" required value="<?= (new DateTime('+1 day'))->format('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">NIGHTS</label>
                            <input type="number" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="nights" value="1" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">PLATFORM</label>
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="platform" required>
                                <option value="" selected disabled>Select</option>
                                <option value="Airbnb">Airbnb</option>
                                <option value="Booking.com">Booking.com</option>
                                <option value="Agoda">Agoda</option>
                                <option value="Direct">Direct</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">NOTES</label>
                        <textarea class="form-control" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 0.95rem; resize: none;" name="notes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn w-100 fw-bold pb-2 pt-2 text-white" style="border-radius: 0.5rem; background-color: #34d399; font-size: 0.95rem;">Add Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>