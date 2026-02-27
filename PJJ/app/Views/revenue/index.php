<?php include '../app/Views/layouts/header.php'; ?>

<style>
    .booking-list-item:hover {
        background-color: #f9fafb;
    }
    .platform-badge {
        font-size: 0.70rem;
        padding: 2px 8px;
        border-radius: 50rem;
        font-weight: 600;
        margin-left: 8px;
        letter-spacing: 0.3px;
    }
    .badge-airbnb { background-color: #ffe4e6; color: #e11d48; }
    .badge-agoda { background-color: #e0e7ff; color: #4338ca; }
    .badge-booking { background-color: #ccfbf1; color: #0f766e; }
    .badge-default { background-color: #f1f5f9; color: #475569; }
</style>

<div class="container mt-4 mb-5">
    <!-- Title & Add Button -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Revenue / Bookings</h2>
            <p class="text-muted mb-0" style="font-size: 0.9rem;"><?= $totalBookings ?> total booking<?= $totalBookings != 1 ? 's' : '' ?></p>
        </div>
        <div>
            <a href="#" data-bs-toggle="modal" data-bs-target="#addBookingModal" class="btn btn-success rounded-pill px-4 py-2 shadow-sm" style="background-color: #1bb55c; border: none; font-size: 0.9rem;">
                <span class="fw-bold me-1">+</span> Add Booking
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <!-- Monthly Revenue -->
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-4 position-relative">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">This Month Revenue</h6>
                    <h4 class="fw-bold mb-0" style="color: #1bb55c !important;">₱<?= number_format($monthlyRevenue, 2) ?></h4>
                </div>
            </div>
        </div>

        <!-- Monthly Bookings -->
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-4 position-relative">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">This Month Bookings</h6>
                    <h4 class="fw-bold mb-0 text-dark"><?= $monthlyBookings ?></h4>
                </div>
            </div>
        </div>

        <!-- Nights Booked -->
        <div class="col-md-4">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-4 position-relative">
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">Nights Booked</h6>
                    <h4 class="fw-bold mb-0 text-dark"><?= $monthlyNights ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List Container -->
    <div class="card border border-light rounded-4 shadow-sm" style="border-color: #f3f4f6 !important;">
        <div class="card-body p-4 pb-0 border-bottom" style="border-color: #f3f4f6 !important;">
            <h6 class="text-secondary mb-3" style="font-size: 0.95rem;">All Bookings</h6>
        </div>
        <div class="list-group list-group-flush rounded-bottom-4">
            <?php foreach ($revenues as $index => $r): ?>
            <div class="list-group-item bg-transparent px-4 py-3 position-relative booking-list-item <?= $index < count($revenues)-1 ? 'border-bottom' : '' ?>" style="border-color: #f3f4f6 !important;">
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center flex-grow-1">
                        <!-- Icon Box -->
                        <div class="rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: #f6fdf9;">
                            <span class="fs-5">🏠</span>
                        </div>
                        
                        <!-- Details -->
                        <div>
                            <div class="d-flex align-items-center mb-1">
                                <h6 class="mb-0 text-dark fw-bold" style="font-size:0.95rem;"><?= htmlspecialchars($r['guest_name']) ?></h6>
                                <?php
                                    $platLower = strtolower($r['platform']);
                                    $badgeClass = 'badge-default';
                                    if (str_contains($platLower, 'airbnb')) $badgeClass = 'badge-airbnb';
                                    elseif (str_contains($platLower, 'agoda')) $badgeClass = 'badge-agoda';
                                    elseif (str_contains($platLower, 'booking')) $badgeClass = 'badge-booking';
                                ?>
                                <span class="platform-badge <?= $badgeClass ?>"><?= htmlspecialchars($r['platform']) ?></span>
                            </div>
                            <p class="mb-0 text-muted" style="font-size:0.8rem;">
                                <?= date('M j', strtotime($r['check_in'])) ?> &ndash; <?= date('M j, Y', strtotime($r['check_out'])) ?> &bull; <?= $r['nights'] ?> night<?= $r['nights'] != 1 ? 's' : '' ?>
                            </p>
                        </div>
                    </div>

                    <!-- Amounts and Actions -->
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <strong class="d-block mb-1" style="font-size:0.95rem; color: #1bb55c !important;">+₱<?= number_format($r['amount'], 2) ?></strong>
                            <small class="text-muted" style="font-size:0.75rem; color: #9ca3af !important;">
                                ₱<?= number_format($r['amount'] / max($r['nights'], 1), 2) ?>/night
                            </small>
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
                                        data-bs-target="#editBookingModal"
                                        data-id="<?= $r['id'] ?>"
                                        data-guest="<?= htmlspecialchars($r['guest_name']) ?>"
                                        data-amount="<?= $r['amount'] ?>"
                                        data-checkin="<?= $r['check_in'] ?>"
                                        data-checkout="<?= $r['check_out'] ?>"
                                        data-nights="<?= $r['nights'] ?>"
                                        data-platform="<?= htmlspecialchars($r['platform']) ?>"
                                        data-notes="<?= htmlspecialchars($r['notes']) ?>">
                                        Edit Booking
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" style="font-size: 0.9rem;" href="?url=revenue/delete/<?= $r['id'] ?>" onclick="return confirm('Delete this booking?');">
                                        Delete Booking
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
            
            <?php if(empty($revenues)): ?>
            <div class="p-5 text-center text-muted">No bookings found yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Booking Modal -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-labelledby="editBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="editBookingModalLabel" style="font-size: 1.1rem; color: #1e293b;">Edit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
            </div>
            <div class="modal-body p-4 pt-3">
                <form method="POST" action="" id="editBookingForm">
                    <div class="row gx-3 mb-3">
                        <div class="col-8">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">GUEST NAME</label>
                            <input type="text" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="guest_name" id="editBookGuest" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">AMOUNT (₱)</label>
                            <input type="number" step="0.01" class="form-control fs-6" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="amount" id="editBookAmount" placeholder="0.00" required>
                        </div>
                    </div>
                    
                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CHECK-IN</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="check_in" id="editBookCheckin" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">CHECK-OUT</label>
                            <input type="date" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="check_out" id="editBookCheckout" required>
                        </div>
                    </div>

                    <div class="row gx-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">NIGHTS</label>
                            <input type="number" class="form-control fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="nights" id="editBookNights" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold mb-1" style="font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;">PLATFORM</label>
                            <select class="form-select fs-6 text-muted" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1;" name="platform" id="editBookPlatform" required>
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
                        <textarea class="form-control" style="border-radius: 0.6rem; padding: 10px 14px; border: 1px solid #cbd5e1; font-size: 0.95rem; resize: none;" name="notes" id="editBookNotes" rows="2" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn w-100 fw-bold pb-2 pt-2 text-white" style="border-radius: 0.5rem; background-color: #5542f6; font-size: 0.95rem;">Update Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editBookingModal = document.getElementById('editBookingModal');
    if (editBookingModal) {
        editBookingModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const guest = button.getAttribute('data-guest');
            const amount = button.getAttribute('data-amount');
            const checkin = button.getAttribute('data-checkin');
            const checkout = button.getAttribute('data-checkout');
            const nights = button.getAttribute('data-nights');
            const platform = button.getAttribute('data-platform');
            const notes = button.getAttribute('data-notes');

            const form = document.getElementById('editBookingForm');
            form.action = `?url=revenue/edit/${id}`;
            
            document.getElementById('editBookGuest').value = guest;
            document.getElementById('editBookAmount').value = amount;
            document.getElementById('editBookCheckin').value = checkin;
            document.getElementById('editBookCheckout').value = checkout;
            document.getElementById('editBookNights').value = nights;
            document.getElementById('editBookPlatform').value = platform;
            document.getElementById('editBookNotes').value = notes;
        });
    }
});
</script>

<?php include '../app/Views/layouts/footer.php'; ?>