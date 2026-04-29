<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & Frameworks -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- AMCharts 5 -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <script>
        // Server-Side Data Injection
        window.analyticsData = <?= json_encode($monthly) ?>;
        window.deptData = <?= json_encode($departments) ?>;
        window.kpiSummary = <?= json_encode($summary) ?>;
        window.deptTrends = <?= json_encode($deptTrends) ?>;
    </script>
</head>
<body>

    <!-- Modern Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo-icon"></div>
            <span style="font-size: 1.5rem; font-weight: 800; color:var(--text-primary);">HORIZON</span>
        </div>
        
        <ul class="sidebar-nav">
            <li class="nav-item active"><i class="fa-solid fa-house"></i><span>Main Dashboard</span></li>
            <li class="nav-item"><i class="fa-solid fa-graduation-cap"></i><span>Student Analytics</span></li>
            <li class="nav-item"><i class="fa-solid fa-building-columns"></i><span>Departmental View</span></li>
            <li class="nav-item"><i class="fa-solid fa-credit-card"></i><span>Financial Portal</span></li>
            <li class="nav-item"><i class="fa-solid fa-chart-line"></i><span>Growth Metrics</span></li>
            <li class="nav-item" style="margin-top: 100px;"><i class="fa-solid fa-gear"></i><span>Settings</span></li>
        </ul>
    </div>

    <!-- Main Workspace -->
    <div class="main-wrapper">
        <header>
            <div class="header-info">
                <p class="breadcrumb">Overview / Dynamic Filter Engine</p>
                <h1 class="header-title">Academic Intel v5</h1>
            </div>
            
            <div class="top-bar-actions">
                <input type="text" placeholder="Omni-search analytics..." class="search-input">
                <select id="viewFilter" class="btn-filter">
                    <option value="all">Comprehensive View</option>
                    <option value="CSE">CSE Division</option>
                    <option value="ECE">ECE Division</option>
                    <option value="MECH">MECH Division</option>
                    <option value="CIVIL">CIVIL Division</option>
                </select>
                <div class="user-profile" style="display:flex; align-items:center; gap:10px; padding-left:15px; border-left:1px solid #eee;">
                    <span style="font-weight:600; font-size:0.9rem;">Mark Stevens</span>
                    <div style="width:35px; height:35px; background:var(--brand-primary); border-radius:50%;"></div>
                </div>
            </div>
        </header>

        <div class="dashboard-grid">
            
            <!-- KPI Cards -->
            <div class="kpi-card hover-scale"><div class="icon-box brand-gradient"><i class="fa-solid fa-users"></i></div><div class="kpi-info"><h4>Students</h4><p id="totalStudents"><?= $summary['totalStudents'] ?></p></div></div>
            <div class="kpi-card hover-scale"><div class="icon-box" style="background:#e9fbf3; color:#05cd99;"><i class="fa-solid fa-wallet"></i></div><div class="kpi-info"><h4>Fees</h4><p id="totalFees">₹<?= $summary['totalFees'] ?></p></div></div>
            <div class="kpi-card hover-scale"><div class="icon-box" style="background:#fff4e5; color:#ffb547;"><i class="fa-solid fa-clock"></i></div><div class="kpi-info"><h4>Attnd.</h4><p id="avgAttendance"><?= $summary['avgAttendance'] ?></p></div></div>
            <div class="kpi-card hover-scale"><div class="icon-box" style="background:#f0e9ff; color:#985eff;"><i class="fa-solid fa-rocket"></i></div><div class="kpi-info"><h4>Place.</h4><p id="placementRate"><?= $summary['placementRate'] ?></p></div></div>

            <!-- Charts -->
            <div class="main-chart-card"><div class="card-header"><div class="chart-title"><h2>In-take Admissions</h2><p>Real-time monthly flow</p></div></div><div id="admissionChart" class="chart-container"></div></div>
            <div class="main-chart-card" style="grid-column: span 2;"><div class="card-header"><div class="chart-title"><h2>Attendance Heatmap</h2><p>Cross-departmental analysis</p></div></div><div id="attendanceChart" class="chart-container"></div></div>
            <div class="small-card hover-scale"><div class="card-header"><h2>Distribution</h2></div><div id="deptChart" class="chart-container"></div></div>
            <div class="main-chart-card" style="grid-column: span 2;"><div class="card-header"><div class="chart-title"><h2>Budget & Fees</h2><p>Financial collection registry</p></div></div><div id="feeChart" class="chart-container"></div></div>
            <div class="small-card hover-scale"><div class="card-header"><h2>Placement</h2></div><div id="placementChart" class="chart-container"></div></div>

            <!-- Side-by-Side Intelligence Ledgers -->
            <div class="main-chart-card" style="grid-column: span 2;">
                <div class="card-header"><div class="chart-title"><h2>Academic Intelligence Ledgers</h2><p>Full-row sorting & pagination</p></div></div>
                <div class="data-card-body">
                    <table id="performanceGrid" class="display" style="width:100%;">
                        <thead><tr><th>Dept</th><th>Registry</th><th>Attnd.</th><th>Place.</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach($departments as $d): ?>
                                <tr>
                                    <td><?= $d['dept'] ?></td>
                                    <td><?= $d['students'] ?></td>
                                    <td><?= $d['attendance'] ?>%</td>
                                    <td><?= $d['placement'] ?>%</td>
                                    <td>
                                        <?php 
                                            $sClass = 'glow-stable';
                                            if($d['status'] == 'Excellent') $sClass = 'glow-excellent';
                                            if($d['status'] == 'Moderate') $sClass = 'glow-moderate';
                                            if($d['status'] == 'Under Watch') $sClass = 'glow-danger';
                                        ?>
                                        <span class="status-glow <?= $sClass ?>"><?= $d['status'] ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="main-chart-card" style="grid-column: span 2;">
                <div class="card-header"><div class="chart-title"><h2>Projected Yearly Overview</h2><p>Historical trends analysis</p></div></div>
                <div class="data-card-body">
                    <table id="monthlyGrid" class="display" style="width:100%;">
                        <thead><tr><th>Mo.</th><th>Adm.</th><th>Rev.</th><th>State</th><th>Index</th></tr></thead>
                        <tbody>
                            <?php foreach($monthly as $m): ?>
                                <tr><td><?= $m['month'] ?></td><td><?= $m['admissions'] ?></td><td><?= $m['fees'] ?>L</td><td><?= $m['state'] ?></td><td><?= $m['growth'] ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= base_url('script.js') ?>"></script>
</body>
</html>
