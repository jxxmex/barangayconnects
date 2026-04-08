<?php
// Handle add announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $date = $_POST['date'];
    
    $sql = "INSERT INTO announcements (title, content, date_posted) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $content, $date]);
    echo '<div class="alert alert-success">✅ Announcement added successfully!</div>';
}

// Get all announcements
$announcements = $pdo->query("SELECT * FROM announcements ORDER BY date_posted DESC")->fetchAll();
?>

<div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px;">
    <!-- Add Announcement Form -->
    <div class="form-container">
        <h3>📝 Add New Announcement</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Date Posted</label>
                <input type="date" name="date" required>
            </div>
            <button type="submit" name="add_announcement" class="btn btn-primary">Publish Announcement</button>
        </form>
    </div>
    
    <!-- Announcements List -->
    <div>
        <h3>📋 All Announcements</h3>
        <div class="announcements-list" style="max-height: 500px; overflow-y: auto;">
            <?php if(count($announcements) > 0): ?>
                <?php foreach($announcements as $announce): ?>
                    <div class="announcement-item">
                        <h4><?php echo htmlspecialchars($announce['title']); ?></h4>
                        <p><?php echo htmlspecialchars($announce['content']); ?></p>
                        <div class="announcement-date">📅 <?php echo $announce['date_posted']; ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No announcements yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div><?php
// Handle add announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $date = $_POST['date'];
    
    $sql = "INSERT INTO announcements (title, content, date_posted) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $content, $date]);
    echo '<div class="alert alert-success">✅ Announcement added successfully!</div>';
}

// Get all announcements
$announcements = $pdo->query("SELECT * FROM announcements ORDER BY date_posted DESC")->fetchAll();
?>

<div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px;">
    <!-- Add Announcement Form -->
    <div class="form-container">
        <h3>📝 Add New Announcement</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Date Posted</label>
                <input type="date" name="date" required>
            </div>
            <button type="submit" name="add_announcement" class="btn btn-primary">Publish Announcement</button>
        </form>
    </div>
    
    <!-- Announcements List -->
    <div>
        <h3>📋 All Announcements</h3>
        <div class="announcements-list" style="max-height: 500px; overflow-y: auto;">
            <?php if(count($announcements) > 0): ?>
                <?php foreach($announcements as $announce): ?>
                    <div class="announcement-item">
                        <h4><?php echo htmlspecialchars($announce['title']); ?></h4>
                        <p><?php echo htmlspecialchars($announce['content']); ?></p>
                        <div class="announcement-date">📅 <?php echo $announce['date_posted']; ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No announcements yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>