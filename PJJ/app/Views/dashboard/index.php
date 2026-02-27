<?php include '../app/Views/layouts/header.php'; ?>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Dashboard</h3>
            <p class="text-muted mb-0 d-none d-sm-block" style="font-size:0.85rem;"><?= date('l, F j, Y') ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addExpenseModal" class="btn btn-primary rounded-pill px-3 py-2 text-center shadow-sm" style="background-color: #5542f6; border: none; font-size:0.85rem;">
                <span class="fw-bold me-1">+</span> <span class="d-none d-md-inline">Add Expense</span><span class="d-md-none">Expense</span>
            </a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#addBookingModal" class="btn btn-success rounded-pill px-3 py-2 text-center shadow-sm" style="background-color: #1bb55c; border: none; font-size:0.85rem;">
                <span class="fw-bold me-1">+</span> <span class="d-none d-md-inline">Add Revenue</span><span class="d-md-none">Revenue</span>
            </a>
        </div>
    </div>

    <!-- Net Profit Hero -->
    <div class="card border border-success border-opacity-25 rounded-4 shadow-sm mb-4" style="background-color: #f6fdf9;">
        <div class="card-body p-4 px-md-5">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h6 class="text-muted text-uppercase fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">This Month's Net Profit</h6>
                    <h2 class="fw-bold text-success mb-0" style="color: #0b9e43 !important;">₱<?= number_format($netProfit, 2) ?></h2>
                </div>
                <div class="col-md-6 d-flex justify-content-start justify-content-md-end mt-4 mt-md-0">
                    <div class="me-4 pe-4 border-end" style="border-color: #e5e7eb;">
                        <span class="text-muted d-block small mb-1" style="font-size: 0.8rem;">Revenue</span>
                        <strong class="text-success fs-6">₱<?= number_format($monthlyRevenue, 2) ?></strong>
                    </div>
                    <div>
                        <span class="text-muted d-block small mb-1" style="font-size: 0.8rem;">Expenses</span>
                        <strong class="text-danger fs-6" style="color: #ef4444 !important;">₱<?= number_format($monthlyExpenses, 2) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <!-- Monthly Revenue -->
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-3 p-md-4 position-relative">
                    <div class="position-absolute top-0 end-0 mt-3 me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                    </div>
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">Monthly Revenue</h6>
                    <h4 class="fw-bold mb-1 text-dark">₱<?= number_format($monthlyRevenue, 2) ?></h4>
                    <p class="text-muted small mb-0" style="font-size:0.8rem;"><?= $monthlyRevenueCount ?> booking<?= $monthlyRevenueCount != 1 ? 's' : '' ?></p>
                </div>
            </div>
        </div>

        <!-- Monthly Expenses -->
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-3 p-md-4 position-relative">
                    <div class="position-absolute top-0 end-0 mt-3 me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                    </div>
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">Monthly Expenses</h6>
                    <h4 class="fw-bold mb-1 text-dark">₱<?= number_format($monthlyExpenses, 2) ?></h4>
                    <p class="text-muted small mb-0" style="font-size:0.8rem;"><?= $monthlyExpensesCount ?> transaction<?= $monthlyExpensesCount != 1 ? 's' : '' ?></p>
                </div>
            </div>
        </div>

        <!-- Today's Expenses -->
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-3 p-md-4 position-relative">
                    <div class="position-absolute top-0 end-0 mt-3 me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">Today's Expenses</h6>
                    <h4 class="fw-bold mb-1 text-dark">₱<?= number_format($todaysExpenses, 2) ?></h4>
                    <p class="text-muted small mb-0" style="font-size:0.8rem;"><?= $todaysExpensesCount ?> transaction<?= $todaysExpensesCount != 1 ? 's' : '' ?></p>
                </div>
            </div>
        </div>

        <!-- Net Profit -->
        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <div class="card h-100 rounded-4 border border-light shadow-sm">
                <div class="card-body p-3 p-md-4 position-relative">
                    <div class="position-absolute top-0 end-0 mt-3 me-3 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    </div>
                    <h6 class="text-muted text-uppercase fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.5px;">Net Profit</h6>
                    <h4 class="fw-bold mb-1 text-dark">₱<?= number_format($netProfit, 2) ?></h4>
                    <?php if($isProfitable): ?>
                        <p class="text-success small mb-0 d-flex align-items-center fw-medium" style="font-size:0.8rem;">
                            <span class="bg-success text-white rounded-1 me-1 d-flex align-items-center justify-content-center" style="width:14px;height:14px;"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M5 12l5 5L20 7"/></svg></span>
                            Profitable
                        </p>
                    <?php else: ?>
                        <p class="text-danger small mb-0 d-flex align-items-center fw-medium" style="font-size:0.8rem;">
                            <span class="bg-danger text-white rounded-1 me-1 d-flex align-items-center justify-content-center" style="width:14px;height:14px;"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M6 18L18 6M6 6l12 12"/></svg></span>
                            Loss
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <div class="col-md-7 mb-4 mb-md-0">
            <div class="card rounded-4 border border-light shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="text-secondary mb-4" style="font-size: 0.95rem;">Monthly Expenses &ndash; Last 6 Months</h6>
                    <canvas id="dashboardLineChart" width="400" height="200" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card rounded-4 border border-light shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="text-secondary mb-4" style="font-size: 0.95rem;">Expenses by Category (This Month)</h6>
                    <div class="d-flex align-items-center h-100 pb-3">
                        <div style="width: 140px; height: 140px; flex-shrink:0;">
                            <canvas id="dashboardPieChart"></canvas>
                        </div>
                        <div id="categoryLegendDashboard" class="ms-4 flex-grow-1"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="card rounded-4 border border-light shadow-sm">
        <div class="card-body p-4 pb-0 border-bottom">
            <h6 class="text-secondary mb-3" style="font-size: 0.95rem;">Recent Expenses</h6>
        </div>
        <div class="list-group list-group-flush rounded-bottom-4">
            <?php foreach ($recentExpenses as $index => $expense): ?>
            <div class="list-group-item border-0 px-4 py-3 <?= $index < count($recentExpenses)-1 ? 'border-bottom' : '' ?>">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background-color: #f8f9fa;">
                            <?php 
                                $cat = strtolower($expense['category']);
                                $icon = '📄'; // default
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
                            <h6 class="mb-1 text-dark fw-bold" style="font-size:0.9rem;"><?= htmlspecialchars($expense['title']) ?></h6>
                            <p class="text-muted mb-0" style="font-size:0.8rem;"><?= htmlspecialchars($expense['category']) ?> <?= $expense['payment_method'] ? ' - ' . htmlspecialchars($expense['payment_method']) : '' ?></p>
                        </div>
                    </div>
                    <div class="text-end">
                        <strong class="text-danger d-block mb-1" style="font-size:0.9rem;">-₱<?= number_format($expense['amount'], 2) ?></strong>
                        <small class="text-muted" style="font-size:0.75rem;"><?= date('M j', strtotime($expense['date'])) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($recentExpenses)): ?>
            <div class="p-4 text-center text-muted">No recent expenses found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Styling constants
    const primaryColor = '#5542f6';
    const primaryBg = 'rgba(85, 66, 246, 0.1)';
    
    // Monthly Expenses Line Chart (Last 6 Months matching screenshot aesthetic)
    const lineCtx = document.getElementById('dashboardLineChart').getContext('2d');
    const lineDataRaw = <?php echo json_encode($monthlyTrend ?? []); ?>;
    
    // Generate a continuous 6-month timeline array
    let lineLabels = [];
    let lineValues = [];
    
    const expenseDataMap = {};
    if (lineDataRaw && lineDataRaw.length > 0) {
        lineDataRaw.forEach(item => {
            expenseDataMap[item.month_str] = parseFloat(item.total);
        });
    }

    const today = new Date();
    for (let i = 5; i >= 0; i--) {
        const d = new Date(today.getFullYear(), today.getMonth() - i, 1);
        const monthStr = d.toLocaleDateString('en-US', { month: 'short', year: 'numeric' }); // Matches "Sep 2025" style
        lineLabels.push(monthStr);
        lineValues.push(expenseDataMap[monthStr] || 0);
    }

    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: lineLabels,
            datasets: [{
                label: 'Expenses',
                data: lineValues,
                borderColor: primaryColor,
                backgroundColor: primaryBg,
                fill: true,
                borderWidth: 3,         // Thicker line
                tension: 0.4,           // Smooth curve
                pointRadius: 5,         // Visible circular points
                pointBackgroundColor: '#ffffff', // Hollow inner white circle
                pointBorderColor: primaryColor, // Outer rim color match
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.y.toLocaleString(undefined, {minimumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { 
                        display: true, 
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 11, family: "'Inter', sans-serif" },
                        color: '#6b7280'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { 
                        display: true, 
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 11, family: "'Inter', sans-serif" },
                        color: '#6b7280',
                        maxTicksLimit: 5,
                        callback: function(value) {
                            // If numbers are too large this safely abbreviates or formats
                            if(value >= 1000) return '₱' + (value/1000).toFixed(1) + 'k';
                            return value;
                        }
                    }
                }
            }
        }
    });

    // Expenses by Category Doughnut Chart
    const pieCtx = document.getElementById('dashboardPieChart').getContext('2d');
    const pieDataRaw = <?php echo json_encode($expensesByCategory); ?>;
    
    let pieLabels = [];
    let pieValues = [];
    
    if (pieDataRaw && pieDataRaw.length > 0) {
        pieLabels = pieDataRaw.map(item => item.category);
        pieValues = pieDataRaw.map(item => parseFloat(item.total));
    } else {
        // Fallback layout when no data is available
        pieLabels = ['No Data'];
        pieValues = [1];
    }

    const pieColors = ['#5542f6', '#3b82f6', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6', '#e5e7eb'];
    // Calculate total for percentages
    const totalPie = pieValues.reduce((acc, val) => acc + val, 0);

    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieValues,
                backgroundColor: pieLabels[0] === 'No Data' ? ['#e5e7eb'] : pieColors.slice(0, pieLabels.length),
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: pieLabels[0] !== 'No Data',
                    callbacks: {
                        label: function(context) {
                            return '₱' + context.parsed.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Custom Legend for Category Chart
    const legendContainer = document.getElementById('categoryLegendDashboard');
    if (pieLabels[0] !== 'No Data') {
        pieLabels.forEach((label, index) => {
            if (index >= 3) return; // limit to top 3 for space as per design
            
            const value = pieValues[index];
            const percent = totalPie > 0 ? Math.round((value / totalPie) * 100) : 0;
            
            // Generate icon
            const cat = label.toLowerCase();
            let icon = '📄';
            if (cat.includes('transport')) icon = '🚗';
            else if (cat.includes('food')) icon = '🍔';
            else if (cat.includes('util')) icon = '💡';
            else if (cat.includes('room')) icon = '🛏️';
            else if (cat.includes('clean')) icon = '🧹';

            const legendItem = document.createElement('div');
            legendItem.className = 'd-flex align-items-center mb-2 justify-content-between w-100';
            legendItem.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="rounded-circle me-2" style="width: 10px; height: 10px; background-color: ${pieColors[index]};"></div>
                    <span class="me-2" style="font-size: 0.85rem;">${icon}</span>
                    <span class="text-muted small" style="font-size: 0.8rem;">${label}</span>
                </div>
                <div class="d-flex ms-3 text-end" style="min-width:70px; justify-content: flex-end;">
                    <strong class="text-dark small me-3" style="font-size: 0.8rem;">₱${value.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong>
                    <span class="text-muted small" style="font-size: 0.75rem;">${percent}%</span>
                </div>
            `;
            legendContainer.appendChild(legendItem);
        });
    } else {
        const nullState = document.createElement('div');
        nullState.className = 'text-muted small';
        nullState.textContent = 'No data to show.';
        legendContainer.appendChild(nullState);
    }
</script>

<?php include '../app/Views/layouts/footer.php'; ?>