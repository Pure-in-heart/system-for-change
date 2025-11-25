<?php
$page_title = "Generate Reports";
require_once '../config.php';  
require_admin();

// Generate report
if (isset($_POST['generate_report'])) {
    $report_type = sanitize_input($_POST['report_type']);
    $start_date = sanitize_input($_POST['start_date']);
    $end_date = sanitize_input($_POST['end_date']);
    
    $reports = [
        'users' => [
            'title' => 'User Registration Report',
            'query' => "SELECT role, COUNT(*) as count, DATE(created_at) as date FROM users WHERE created_at BETWEEN ? AND ? GROUP BY role, DATE(created_at) ORDER BY date",
            'data' => []
        ],
        'jobs' => [
            'title' => 'Job Postings Report', 
            'query' => "SELECT status, COUNT(*) as count, DATE(created_at) as date FROM jobs WHERE created_at BETWEEN ? AND ? GROUP BY status, DATE(created_at) ORDER BY date",
            'data' => []
        ],
        'applications' => [
            'title' => 'Job Applications Report',
            'query' => "SELECT status, COUNT(*) as count, DATE(applied_at) as date FROM job_applications WHERE applied_at BETWEEN ? AND ? GROUP BY status, DATE(applied_at) ORDER BY date",
            'data' => []
        ]
    ];
    
    if (isset($reports[$report_type])) {
        $stmt = $conn->prepare($reports[$report_type]['query']);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $reports[$report_type]['data'][] = $row;
        }
        
        $report_data = $reports[$report_type];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
</head>
<body class="admin-dashboard">
    <header>
        <div class="top-bar">
            <div class="container">
                <div class="logo">Community<span>Connect</span> Admin</div>
                <div class="user-info">
                    <i class="fas fa-user-shield"></i>
                    <span>Welcome, <?php echo $_SESSION['user_name'] ?? 'Administrator'; ?></span>
                </div>
            </div>
        </div>
        
        <nav>
            <div class="container nav-container">
                <ul class="nav-links">
                    <li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="admin_users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="admin_jobs.php"><i class="fas fa-briefcase"></i> Jobs</a></li>
                    <li><a href="admin_news.php"><i class="fas fa-newspaper"></i> News</a></li>
                    <li><a href="admin_contacts.php"><i class="fas fa-envelope"></i> Contacts</a></li>
                </ul>
                
                <ul class="nav-links">
                    <li><a href="admin_content.php"><i class="fas fa-cog"></i> Content</a></li>
                    <li><a href="admin_reports.php" class="active"><i class="fas fa-chart-bar"></i> Reports</a></li>
                    <li><a href="../index.php"><i class="fas fa-home"></i> Site</a></li>
                    <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="container">
        <div class="dashboard-header">
            <h1>Generate Reports</h1>
            <p>Create system reports and analytics</p>
        </div>

        <div class="report-generator">
            <div class="dashboard-section">
                <h3>Generate New Report</h3>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Report Type</label>
                            <select name="report_type" class="form-control" required>
                                <option value="">Select Report Type</option>
                                <option value="users">User Registrations</option>
                                <option value="jobs">Job Postings</option>
                                <option value="applications">Job Applications</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" name="generate_report" class="btn primary">Generate Report</button>
                </form>
            </div>

            <?php if (isset($report_data)): ?>
            <div class="dashboard-section">
                <h3><?= $report_data['title'] ?> (<?= $start_date ?> to <?= $end_date ?>)</h3>
                
                <?php if (!empty($report_data['data'])): ?>
                <div class="report-table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($report_data['data'] as $row): ?>
                            <tr>
                                <td><?= $row['date'] ?></td>
                                <td><?= ucfirst($row['role'] ?? $row['status']) ?></td>
                                <td><?= $row['count'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="data-actions">
                    <button onclick="window.print()" class="btn secondary">Print Report</button>
                    <button onclick="exportToCSV()" class="btn success">Export to CSV</button>
                </div>
                <?php else: ?>
                <p>No data found for the selected period.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function exportToCSV() {
        const table = document.querySelector('.data-table');
        let csv = [];
        
        // Headers
        const headers = [];
        for (let th of table.querySelectorAll('thead th')) {
            headers.push(th.textContent);
        }
        csv.push(headers.join(','));
        
        // Data
        for (let tr of table.querySelectorAll('tbody tr')) {
            const row = [];
            for (let td of tr.querySelectorAll('td')) {
                row.push(td.textContent);
            }
            csv.push(row.join(','));
        }
        
        // Download
        const csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "report_<?= date('Y-m-d') ?>.csv");
        document.body.appendChild(link);
        link.click();
    }
    </script>

    <style>
    .report-generator {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Community Connect</h3>
                    <p>Platform administration and management system.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Admin Links</h3>
                    <ul class="footer-links">
                        <li><a href="admin_users.php">User Management</a></li>
                        <li><a href="admin_jobs.php">Job Moderation</a></li>
                        <li><a href="admin_content.php">Content Management</a></li>
                        <li><a href="admin_reports.php">Reports</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul class="footer-links">
                        <li><a href="../index.php?page=contact">Contact Support</a></li>
                        <li><a href="../index.php">Back to Site</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2023 Community Connect Admin System. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>