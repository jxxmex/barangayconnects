<?php
// Announcements Functions - Dito lang lahat ng code para sa announcements

function get_all_announcements($pdo) {
    return $pdo->query("SELECT * FROM announcements ORDER BY date_posted DESC")->fetchAll();
}

function add_announcement($pdo, $title, $content, $date) {
    $sql = "INSERT INTO announcements (title, content, date_posted) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$title, $content, $date]);
}

function delete_announcement($pdo, $id) {
    $sql = "DELETE FROM announcements WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

function render_announcements_page($pdo) {
    $message = '';
    
    // Handle Add Announcement
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['add_announcement'])) {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $date = $_POST['date'];
            
            if (add_announcement($pdo, $title, $content, $date)) {
                $message = '<div class="alert alert-success">✅ Announcement added successfully!</div>';
            }
        }
        
        if (isset($_POST['delete_announcement'])) {
            $id = $_POST['announcement_id'];
            if (delete_announcement($pdo, $id)) {
                $message = '<div class="alert alert-success">🗑️ Announcement deleted successfully!</div>';
            }
        }
    }
    
    $announcements = get_all_announcements($pdo);
    ?>
    
    <?php echo $message; ?>
    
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
                            <div class="announcement-date">
                                📅 <?php echo $announce['date_posted']; ?>
                                <form method="POST" style="display: inline; float: right;">
                                    <input type="hidden" name="announcement_id" value="<?php echo $announce['id']; ?>">
                                    <button type="submit" name="delete_announcement" class="btn-danger" style="padding: 5px 10px; font-size: 0.8rem;" onclick="return confirm('Delete this announcement?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No announcements yet. Create your first announcement.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php
}
?>