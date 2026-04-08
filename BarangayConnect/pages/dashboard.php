<?php
// Get counts for dashboard
$totalMsg = 0;
$totalAnnounce = 0;

if (isset($pdo)) {
    $totalMsg = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $totalAnnounce = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
}

// Get recent announcements
$recentAnnounce = [];
if (isset($pdo)) {
    $recentAnnounce = $pdo->query("SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 5")->fetchAll();
}
?>

<div class="welcome-banner">
    <h2>Welcome to BarangayConnect!</h2>
    <p>Manage your barangay's online presence from this dashboard.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $totalMsg; ?></h3>
            <p>Total Messages</p>
        </div>
        <div class="stat-icon">📧</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo $totalAnnounce; ?></h3>
            <p>Announcements</p>
        </div>
        <div class="stat-icon">📢</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>6</h3>
            <p>Active Services</p>
        </div>
        <div class="stat-icon">🛠️</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>24/7</h3>
            <p>Online Support</p>
        </div>
        <div class="stat-icon">💬</div>
    </div>
</div>

<h3 style="margin-bottom: 15px;">📌 Recent Announcements</h3>
<div class="announcements-list">
    <?php if(count($recentAnnounce) > 0): ?>
        <?php foreach($recentAnnounce as $announce): ?>
            <div class="announcement-item">
                <h4><?php echo htmlspecialchars($announce['title']); ?></h4>
                <p><?php echo htmlspecialchars(substr($announce['content'], 0, 100)) . '...'; ?></p>
                <div class="announcement-date">📅 <?php echo $announce['date_posted']; ?></div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No announcements yet. Add one in the Announcements page.</p>
    <?php endif; ?>
</div>