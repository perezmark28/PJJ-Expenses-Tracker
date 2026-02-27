<?php
$currentUrl = isset($_GET['url']) ? $_GET['url'] : 'dashboard';
$activePage = explode('/', $currentUrl)[0];

function navLink($url, $label, $iconSvg, $isActive) {
    // Dynamic styling to exactly match user screenshot reference map
    $activeClass = $isActive ? 'bg-active text-active fw-semibold' : 'text-muted-nav fw-medium';
    return "
        <a href='?url={$url}' class='nav-link d-flex align-items-center rounded-4 px-3 py-2 mb-2 {$activeClass}' style='font-size: 0.95rem; letter-spacing: 0.2px; transition: all 0.2s;'>
            <div class='me-3 d-flex align-items-center justify-content-center' style='width: 20px;'>
                {$iconSvg}
            </div>
            {$label}
        </a>
    ";
}

// Crisp Lucide/Feather equivalent precise SVGs mirroring screenshot
$dashIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>';
$expIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><path d="M9 10.5C9 9.67157 9.67157 9 10.5 9H13.5C14.3284 9 15 9.67157 15 10.5C15 11.3284 14.3284 12 13.5 12H10.5C9.67157 12 9 12.6715 9 13.5C9 14.3284 9.67157 15 10.5 15H13.5C14.3284 15 15 14.3284 15 13.5"></path></svg>';
$revIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>';
$repIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>';
$logIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" class="nav-icon" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>';
?>

<style>
    .bg-active { background-color: #f1f2fa; }
    .text-active { color: #3b28d6 !important; }
    .text-active .nav-icon { stroke: #3b28d6; }
    .text-muted-nav { color: #5f7082 !important; }
    .text-muted-nav .nav-icon { stroke: #8b9eb3; }
    .text-muted-nav:hover { background-color: #f8f9fa; color: #3b28d6 !important; }
    .text-muted-nav:hover .nav-icon { stroke: #3b28d6; }
</style>

<!-- Mobile Nav Header (Visible only on small screens) -->
<div class="d-flex d-lg-none align-items-center p-3 bg-white border-bottom shadow-sm">
    <button class="btn btn-link text-dark p-0 me-3 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-expanded="false" aria-controls="sidebarMenu">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>
    <a href="?url=dashboard" class="text-decoration-none d-flex align-items-center">
        <div class="rounded-2 d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; background-color: #5542f6; color: white;">
           <span class="fw-bold" style="font-size: 0.75rem;">P</span>
        </div>
        <span class="fw-bold text-dark" style="font-size: 0.95rem;">PJJ Expenses Tracker</span>
    </a>
</div>

<!-- Sidebar Menu Content (Collapses on Mobile) -->
<div class="collapse d-lg-flex flex-column h-lg-100 py-lg-4 px-3 pb-4" id="sidebarMenu">
    <!-- Brand Hero Header (Desktop Only) -->
    <a href="?url=dashboard" class="d-none d-lg-flex text-decoration-none align-items-center mb-4 px-2 mt-2">
        <div class="rounded-3 shadow-sm d-flex align-items-center justify-content-center me-3" style="min-width: 40px; height: 40px; background-color: #5542f6; color: white;">
           <span class="fw-bold" style="font-size: 1.15rem; letter-spacing: -1px; margin-top:2px;">₱</span>
        </div>
        <div class="lh-sm">
            <span class="d-block fw-bold text-dark" style="font-size: 0.95rem;">PJJ Expenses</span>
            <span class="d-block fw-bold text-dark" style="font-size: 0.95rem;">Tracker</span>
        </div>
    </a>

    <!-- User Profile Badge -->
    <div class="d-flex align-items-center rounded-4 p-2 mb-4 border shadow-sm mx-1" style="border-color: #f3f4f6 !important; background-color: #ffffff;">
        <div class="d-flex align-items-center justify-content-center rounded-3 me-3" style="width: 38px; height: 38px; background-color: #f1f2fa; color: #5542f6;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div class="lh-sm">
            <span class="d-block fw-bold text-dark" style="font-size: 0.95rem; margin-bottom: 2px;">pjj</span>
            <span class="d-block fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; color: #5542f6;">ADMIN</span>
        </div>
    </div>

    <!-- Top Links Navigation -->
    <div class="nav flex-column mt-2">
        <?= navLink('dashboard', 'Dashboard', $dashIcon, $activePage === 'dashboard') ?>
        <?= navLink('expenses', 'Expenses', $expIcon, $activePage === 'expenses') ?>
        <?= navLink('revenue', 'Revenue', $revIcon, $activePage === 'revenue') ?>
        <?= navLink('reports', 'Reports', $repIcon, $activePage === 'reports') ?>

        <div class="mt-4 mb-2 border-top" style="border-color: #e5e7eb !important;"></div>
        <?= navLink('logout', 'Logout', $logIcon, false) ?>
    </div>
</div>