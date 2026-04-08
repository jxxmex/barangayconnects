<?php
function get_total_messages($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
}

function get_total_announcements($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
}

function get_total_users($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
}

function get_total_files($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM uploaded_files")->fetchColumn();
}

function get_messages_by_month($pdo) {
    return $pdo->query("SELECT DATE_FORMAT(created_at, '%M') as month, COUNT(*) as count FROM contacts GROUP BY MONTH(created_at) LIMIT 6")->fetchAll();
}

function get_recent_announcements($pdo, $limit = 5) {
    return $pdo->query("SELECT * FROM announcements ORDER BY date_posted DESC LIMIT $limit")->fetchAll();
}

function render_dashboard_page($pdo) {
    $totalMessages = get_total_messages($pdo);
    $totalAnnouncements = get_total_announcements($pdo);
    $totalUsers = get_total_users($pdo);
    $totalFiles = get_total_files($pdo);
    $recentAnnouncements = get_recent_announcements($pdo);
    $messagesByMonth = get_messages_by_month($pdo);
    
    $months = [];
    $counts = [];
    foreach ($messagesByMonth as $data) {
        $months[] = $data['month'];
        $counts[] = $data['count'];
    }
    ?>
    
    <div class="welcome-banner">
        <h2>Welcome back, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Here's what's happening with your barangay today.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <h3><?php echo $totalMessages; ?></h3>
                <p>Total Messages</p>
            </div>
            <div class="stat-icon">📧</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h3><?php echo $totalAnnouncements; ?></h3>
                <p>Announcements</p>
            </div>
            <div class="stat-icon">📢</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h3><?php echo $totalUsers; ?></h3>
                <p>Registered Users</p>
            </div>
            <div class="stat-icon">👥</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-info">
                <h3><?php echo $totalFiles; ?></h3>
                <p>Uploaded Files</p>
            </div>
            <div class="stat-icon">📎</div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="charts-container">
        <div class="chart-card">
            <h3>Messages Trend</h3>
            <canvas id="messagesChart" class="chart-canvas"></canvas>
        </div>
        <div class="chart-card">
            <h3>Services Distribution</h3>
            <canvas id="servicesChart" class="chart-canvas"></canvas>
        </div>
    </div>
    
    <h3 style="margin-bottom: 15px;">📌 Recent Announcements</h3>
    <div class="announcements-list">
        <?php if(count($recentAnnouncements) > 0): ?>
            <?php foreach($recentAnnouncements as $announce): ?>
                <div class="announcement-item">
                    <h4><?php echo htmlspecialchars($announce['title']); ?></h4>
                    <p><?php echo htmlspecialchars(substr($announce['content'], 0, 100)) . '...'; ?></p>
                    <div class="announcement-date">📅 <?php echo $announce['date_posted']; ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No announcements yet.</p>
        <?php endif; ?>
    </div>
    
    <script>
    // Messages Chart
    const ctx1 = document.getElementById('messagesChart').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Messages Received',
                data: <?php echo json_encode($counts); ?>,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
    
    // Services Chart
    const ctx2 = document.getElementById('servicesChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Barangay Clearance', 'Certificate', 'Business Permit', 'Health Services', 'Others'],
            datasets: [{
                data: [30, 25, 20, 15, 10],
                backgroundColor: ['#3498db', '#e74c3c', '#f39c12', '#27ae60', '#9b59b6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
    </script>
    
    <?php
}
?>