<!DOCTYPE html>
<html>
<head>
    <title>PJJ Expenses Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfcfd; margin: 0; padding: 0; }
        .app-layout { display: flex; flex-direction: column; min-height: 100vh; }
        .sidebar-container { background-color: #ffffff; border-bottom: 1px solid #f3f4f6; z-index: 1040; }
        .main-content { flex: 1; min-width: 0; background-color: #fcfcfd; width: 100%; overflow-x: hidden; }
        
        @media (min-width: 992px) {
            .app-layout { flex-direction: row; }
            .sidebar-container { flex: 0 0 250px; border-bottom: none; border-right: 1px solid #f3f4f6; position: sticky; top: 0; height: 100vh; overflow-y: auto; }
        }
    </style>
</head>
<body>

<div class="app-layout">
    <div class="sidebar-container">
        <?php include 'sidebar.php'; ?>
    </div>
    
    <div class="main-content">