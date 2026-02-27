<?php include '../app/Views/layouts/header.php'; ?>

<style>
    .report-table th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #9ca3af;
        text-transform: uppercase;
        border-bottom: 1px solid #f3f4f6;
        padding-bottom: 12px;
        font-weight: 700;
    }
    .report-table td {
        padding: 18px 0;
        vertical-align: middle;
        border-bottom: 1px solid #f9fafb;
        font-size: 0.85rem;
    }
    .report-table tbody tr:last-child td {
        border-bottom: none;
    }
    .report-table tbody tr:hover td {
        background-color: #fafafa;
    }
    .text-dash { color: #d1d5db; }
    
    .margin-badge {
        background-color: #dcfce7;
        color: #16a34a;
        padding: 4px 8px;
        border-radius: 50rem;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .select-pill {
        border-radius: 50rem;
        border: 1px solid #e5e7eb;
        font-size: 0.85rem;
        color: #374151;
        padding-right: 32px;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    
    .pagination-dots {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .page-dot {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50rem;
        font-size: 0.8rem;
        color: #4b5563;
        text-decoration: none;
        font-weight: 500;
    }
    .page-dot.active {
        background-color: #5542f6;
        color: white;
    }
</style>

<div class="container mt-4 mb-5">
    <!-- Title & Filters -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-2 gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Reports</h2>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Financial summary for your Airbnb business</p>
        </div>
        <div class="w-25 w-md-auto mt-3 mt-md-0">
            <form id="yearFilter" method="GET" action="">
                <input type="hidden" name="url" value="reports">
                <select name="year" class="form-select select-pill px-4 w-100" onchange="document.getElementById('yearFilter').submit();">
                    <?php 
                        $currentY = date('Y');
                        for($y = $currentY - 2; $y <= $currentY + 1; $y++): 
                    ?>
                        <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
                <input type="hidden" name="month" value="<?= $month ?>">
            </form>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="row mb-4">
        <!-- Revenue -->
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card h-100 rounded-4 border-0 shadow-sm" style="background-color: #f0fdf4; border: 1px solid #bbf7d0 !important;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-2 d-flex align-items-center" style="font-size: 0.7rem; color: #16a34a; letter-spacing: 0.5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                        TOTAL REVENUE
                    </h6>
                    <h4 class="fw-bold mb-1" style="color: #15803d !important;">₱<?= number_format($yearlyRevenue, 2) ?></h4>
                    <p class="mb-0" style="font-size:0.8rem; color: #22c55e;"><?= $yearlyRevenueCount ?> booking<?= $yearlyRevenueCount != 1 ? 's' : '' ?></p>
                </div>
            </div>
        </div>

        <!-- Expenses -->
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card h-100 rounded-4 border-0 shadow-sm" style="background-color: #fef2f2; border: 1px solid #fecaca !important;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-2 d-flex align-items-center" style="font-size: 0.7rem; color: #dc2626; letter-spacing: 0.5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                        TOTAL EXPENSES
                    </h6>
                    <h4 class="fw-bold mb-1" style="color: #b91c1c !important;">₱<?= number_format($yearlyExpenses, 2) ?></h4>
                    <p class="mb-0" style="font-size:0.8rem; color: #ef4444;"><?= $yearlyExpenseCount ?> transaction<?= $yearlyExpenseCount != 1 ? 's' : '' ?></p>
                </div>
            </div>
        </div>

        <!-- Net Profit -->
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="card h-100 rounded-4 border-0 shadow-sm" style="background-color: #eef2ff; border: 1px solid #c7d2fe !important;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-2 d-flex align-items-center" style="font-size: 0.7rem; color: #4338ca; letter-spacing: 0.5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                        NET PROFIT
                    </h6>
                    <h4 class="fw-bold mb-1" style="color: #3730a3 !important;">₱<?= number_format($yearlyNet, 2) ?></h4>
                    <?php if($yearlyNet >= 0): ?>
                        <p class="mb-0 d-flex align-items-center" style="font-size:0.8rem; color: #16a34a;">
                            <span class="bg-success text-white rounded-1 me-1 d-flex align-items-center justify-content-center" style="width:14px;height:14px;"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M5 12l5 5L20 7"/></svg></span>
                            Profitable year
                        </p>
                    <?php else: ?>
                        <p class="mb-0 d-flex align-items-center" style="font-size:0.8rem; color: #dc2626;">
                            <span class="bg-danger text-white rounded-1 me-1 d-flex align-items-center justify-content-center" style="width:14px;height:14px;"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M6 18L18 6M6 6l12 12"/></svg></span>
                            Loss year
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Profit Margin -->
        <div class="col-md-3">
            <div class="card h-100 rounded-4 border-0 shadow-sm" style="background-color: #fffbeb; border: 1px solid #fde68a !important;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-2 d-flex align-items-center" style="font-size: 0.7rem; color: #d97706; letter-spacing: 0.5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" class="me-1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"></line><circle cx="6.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle></svg>
                        PROFIT MARGIN
                    </h6>
                    <h4 class="fw-bold mb-1" style="color: #b45309 !important;"><?= number_format($yearlyProfitMargin, 0) ?>%</h4>
                    <p class="mb-0" style="font-size:0.8rem; color: #f59e0b;">Annual margin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Summary Table -->
    <div class="card rounded-4 border-0 shadow-sm mb-4" style="border: 1px solid #f3f4f6 !important;">
        <div class="card-body p-4 pb-0">
            <h6 class="text-secondary fw-bold mb-0 pt-1" style="font-size: 0.95rem;">Monthly Summary &mdash; <?= $year ?></h6>
        </div>
        <div class="card-body p-4 pt-3 overflow-auto">
            <table id="monthlyTable" class="table table-borderless report-table mb-0 w-100" style="min-width: 650px;">
                <thead>
                    <tr>
                        <th style="width: 20%;">MONTH</th>
                        <th class="text-end" style="width: 16%;">REVENUE</th>
                        <th class="text-end" style="width: 16%;">EXPENSES</th>
                        <th class="text-end" style="width: 16%;">NET PROFIT</th>
                        <th class="text-center" style="width: 16%;">MARGIN</th>
                        <th class="text-end" style="width: 16%;">BOOKINGS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                        foreach ($months as $i => $mName): 
                            $mIndex = $i + 1;
                            $mRev = $monthlyData[$mIndex]['revenue'] ?? 0;
                            $mExp = $monthlyData[$mIndex]['expenses'] ?? 0;
                            $mBks = $monthlyData[$mIndex]['bookings'] ?? 0;
                            $mNet = $mRev - $mExp;
                            $mMar = $mRev > 0 ? ($mNet / $mRev) * 100 : 0;
                            $hasData = ($mRev > 0 || $mExp > 0 || $mBks > 0);
                    ?>
                    <tr>
                        <td class="text-muted"><?= $mName ?></td>
                        <td class="text-end fw-semibold">
                            <?php if($mRev > 0): ?>
                                <span style="color: #16a34a;">₱<?= number_format($mRev, 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold">
                            <?php if($mExp > 0): ?>
                                <span style="color: #ef4444;">₱<?= number_format($mExp, 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold">
                            <?php if($mNet != 0): ?>
                                <span style="color: #5542f6;">₱<?= number_format($mNet, 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($mRev > 0): ?>
                                <span class="margin-badge"><?= number_format($mMar, 0) ?>%</span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-muted fw-semibold">
                            <?php if($mBks > 0): ?>
                                <?= $mBks ?>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="border-top: 1px solid #f3f4f6; background-color: #fafafa;">
                        <td class="fw-bold text-dark pt-4 pb-4" style="font-size: 0.8rem;">TOTAL</td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #16a34a; font-size: 0.85rem;">₱<?= number_format($yearlyRevenue, 2) ?></td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #ef4444; font-size: 0.85rem;">₱<?= number_format($yearlyExpenses, 2) ?></td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #5542f6; font-size: 0.85rem;">₱<?= number_format($yearlyNet, 2) ?></td>
                        <td class="text-center pt-4 pb-4">
                            <span class="fw-bold" style="color: #16a34a; font-size: 0.85rem;"><?= number_format($yearlyProfitMargin, 0) ?>%</span>
                        </td>
                        <td class="text-end fw-bold text-dark pt-4 pb-4" style="font-size: 0.85rem;"><?= $yearlyRevenueCount ?></td>
                    </tr>
                </tfoot>
            </table>
            
            <!-- Pagination Footer -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #f3f4f6;">
                <span class="text-muted small" style="font-size: 0.75rem;" id="monthlyPageText">Page 1 of 1</span>
                <div class="pagination-dots" id="monthlyPaginationDots"></div>
            </div>
        </div>
    </div>

    <!-- Daily Report Table -->
    <div class="card rounded-4 border-0 shadow-sm mb-4" style="border: 1px solid #f3f4f6 !important;">
        <div class="card-body p-4 pb-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <h6 class="text-secondary fw-bold mb-0" style="font-size: 0.95rem;">Daily Report</h6>
            <form id="monthFilter" method="GET" action="">
                <input type="hidden" name="url" value="reports">
                <input type="hidden" name="year" value="<?= $year ?>">
                <select name="month" class="form-select select-pill py-1 px-3" style="min-width: 140px;" onchange="document.getElementById('monthFilter').submit();">
                    <?php 
                        foreach ($months as $i => $mName): 
                            $mIndex = $i + 1;
                    ?>
                        <option value="<?= $mIndex ?>" <?= $month == $mIndex ? 'selected' : '' ?>><?= $mName ?> <?= $year ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <div class="card-body p-4 pt-3 overflow-auto">
            <table id="dailyTable" class="table table-borderless report-table mb-0 w-100" style="min-width: 650px;">
                <thead>
                    <tr>
                        <th style="width: 20%;">DATE</th>
                        <th class="text-end" style="width: 16%;">REVENUE</th>
                        <th class="text-end" style="width: 16%;">EXPENSES</th>
                        <th class="text-end" style="width: 16%;">NET</th>
                        <th class="text-center" style="width: 16%;">BOOKINGS</th>
                        <th class="text-end" style="width: 16%;">EXP. COUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $monthTotalRev = 0; $monthTotalExp = 0; $monthTotalNet = 0;
                        foreach ($dailyData as $dateStr => $d): 
                            $dDateObj = strtotime($dateStr);
                            $dRev = $d['revenue'] ?? 0;
                            $dExp = $d['expenses'] ?? 0;
                            $dBks = $d['bookings'] ?? 0;
                            $dExpCount = $d['exp_count'] ?? 0;
                            $dNet = $dRev - $dExp;
                            
                            $monthTotalRev += $dRev;
                            $monthTotalExp += $dExp;
                            $monthTotalNet += $dNet;
                            
                            $hasDataStyle = ($dRev > 0 || $dExp > 0) ? 'fw-bold text-dark' : 'text-muted';
                    ?>
                    <tr>
                        <td class="<?= $hasDataStyle ?>"><?= date('M j, Y', $dDateObj) ?></td>
                        <td class="text-end fw-semibold">
                            <?php if($dRev > 0): ?>
                                <span style="color: #16a34a;">₱<?= number_format($dRev, 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold">
                            <?php if($dExp > 0): ?>
                                <span style="color: #ef4444;">₱<?= number_format($dExp, 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold">
                            <?php if($dNet > 0): ?>
                                <span style="color: #16a34a;">₱<?= number_format($dNet, 2) ?></span>
                            <?php elseif($dNet < 0): ?>
                                <span style="color: #f97316;">-₱<?= number_format(abs($dNet), 2) ?></span>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center text-muted fw-semibold">
                            <?php if($dBks > 0): ?>
                                <?= $dBks ?>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end" style="color: #38bdf8; font-weight: 500;">
                            <?php if($dExpCount > 0): ?>
                                <?= $dExpCount ?>
                            <?php else: ?>
                                <span class="text-dash">&mdash;</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="border-top: 1px solid #f3f4f6; background-color: #fafafa;">
                        <td class="fw-bold text-dark pt-4 pb-4" style="font-size: 0.8rem;">TOTAL</td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #16a34a; font-size: 0.85rem;">₱<?= number_format($monthTotalRev, 2) ?></td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #ef4444; font-size: 0.85rem;">₱<?= number_format($monthTotalExp, 2) ?></td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #5542f6; font-size: 0.85rem;">₱<?= number_format($monthTotalNet, 2) ?></td>
                        <td class="text-center pt-4 pb-4"></td>
                        <td class="text-end pt-4 pb-4"></td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #f3f4f6;">
                <span class="text-muted small" style="font-size: 0.75rem;" id="dailyPageText">Showing <?= count($dailyData) ?> days</span>
                <div class="pagination-dots" id="dailyPaginationDots"></div>
            </div>
        </div>
    </div>

    <!-- Expenses by Category Table -->
    <div class="card rounded-4 border-0 shadow-sm" style="border: 1px solid #f3f4f6 !important;">
        <div class="card-body p-4 pb-0">
            <h6 class="text-secondary fw-bold mb-0 pt-1" style="font-size: 0.95rem;">Expenses by Category &mdash; <?= $year ?></h6>
        </div>
        <div class="card-body p-4 pt-3 overflow-auto">
            <table class="table table-borderless report-table mb-0 w-100" style="min-width: 650px;">
                <thead>
                    <tr>
                        <th style="width: 30%;">CATEGORY</th>
                        <th class="text-end" style="width: 20%;">AMOUNT</th>
                        <th class="text-end" style="width: 20%;">TRANSACTIONS</th>
                        <th style="width: 30%; padding-left: 2rem;">% OF TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $overallCatExp = 0; $overallCatCount = 0;
                        foreach($categoryData as $c) {
                            $overallCatExp += $c['total'];
                            $overallCatCount += $c['count'];
                        }
                        
                        foreach ($categoryData as $cat): 
                            $cAmt = $cat['total'];
                            $cCnt = $cat['count'];
                            $cPercent = $overallCatExp > 0 ? ($cAmt / $overallCatExp) * 100 : 0;
                    ?>
                    <tr>
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($cat['category']) ?></td>
                        <td class="text-end fw-bold text-dark">₱<?= number_format($cAmt, 2) ?></td>
                        <td class="text-end fw-semibold text-muted" style="color: #38bdf8 !important;;"><?= $cCnt ?></td>
                        <td class="d-flex align-items-center" style="padding-left: 2rem;">
                            <span class="text-muted small me-3" style="width: 45px;"><?= number_format($cPercent, 1) ?>%</span>
                            <div class="progress flex-grow-1" style="height: 6px; border-radius: 50rem; background-color: #f3f4f6;">
                                <div class="progress-bar" role="progressbar" style="width: <?= $cPercent ?>%; background-color: #8b5cf6; border-radius: 50rem;"></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if(empty($categoryData)): ?>
                    <tr><td colspan="4" class="text-center text-muted">No expenses recorded for <?= $year ?>.</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr style="border-top: 1px solid #f3f4f6; background-color: #fafafa;">
                        <td class="fw-bold text-dark pt-4 pb-4" style="font-size: 0.8rem;">TOTAL</td>
                        <td class="text-end fw-bold text-dark pt-4 pb-4" style="font-size: 0.85rem;">₱<?= number_format($overallCatExp, 2) ?></td>
                        <td class="text-end fw-bold pt-4 pb-4" style="color: #38bdf8; font-size: 0.85rem;"><?= $overallCatCount ?></td>
                        <td class="fw-bold text-dark pt-4 pb-4" style="padding-left: 2rem; font-size: 0.85rem;">100%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
function paginateTable(tableId, pageTextId, paginationDotsId, rowsPerPage) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    if (rows.length <= rowsPerPage) {
        // If less than rowsPerPage, hide pagination container dots
        const dotsContainer = document.getElementById(paginationDotsId);
        if (dotsContainer) dotsContainer.style.display = 'none';
        const pageText = document.getElementById(pageTextId);
        if (pageText) pageText.textContent = `Page 1 of 1`;
        return;
    }
    
    const pageCount = Math.ceil(rows.length / rowsPerPage);
    let currentPage = 1;
    
    const renderPage = (page) => {
        currentPage = page;
        rows.forEach((row, index) => {
            row.style.display = (index >= (page - 1) * rowsPerPage && index < page * rowsPerPage) ? '' : 'none';
        });
        
        const pageText = document.getElementById(pageTextId);
        if (pageText) pageText.textContent = `Page ${page} of ${pageCount}`;
        
        const dotsContainer = document.getElementById(paginationDotsId);
        if (dotsContainer) {
            let html = `<a href="javascript:void(0)" class="text-dash fs-6 me-2 text-decoration-none" onclick="window.changePage_${tableId}(${page > 1 ? page - 1 : 1})">&lt;</a>`;
            for (let i = 1; i <= pageCount; i++) {
                html += `<a href="javascript:void(0)" class="page-dot ${i === page ? 'active' : ''}" onclick="window.changePage_${tableId}(${i})">${i}</a>`;
            }
            html += `<a href="javascript:void(0)" class="text-dash fs-6 ms-2 text-decoration-none" onclick="window.changePage_${tableId}(${page < pageCount ? page + 1 : pageCount})">&gt;</a>`;
            dotsContainer.innerHTML = html;
        }
    };
    
    window[`changePage_${tableId}`] = renderPage;
    renderPage(1);
}

document.addEventListener('DOMContentLoaded', () => {
    paginateTable('monthlyTable', 'monthlyPageText', 'monthlyPaginationDots', 10);
    paginateTable('dailyTable', 'dailyPageText', 'dailyPaginationDots', 10);
});
</script>

<?php include '../app/Views/layouts/footer.php'; ?>