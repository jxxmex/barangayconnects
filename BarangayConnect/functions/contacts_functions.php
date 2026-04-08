<?php
function get_all_messages($pdo, $search = '') {
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM contacts WHERE name LIKE ? OR email LIKE ? OR message LIKE ? ORDER BY created_at DESC");
        $stmt->execute(["%$search%", "%$search%", "%$search%"]);
        return $stmt->fetchAll();
    }
    return $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
}

function delete_message($pdo, $id) {
    $sql = "DELETE FROM contacts WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

function get_message_count($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
}

function render_contacts_page($pdo) {
    $message = '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_message'])) {
        $id = $_POST['message_id'];
        if (delete_message($pdo, $id)) {
            $message = '<div class="alert alert-success">✓ Message deleted successfully!</div>';
        }
    }
    
    $messages = get_all_messages($pdo, $search);
    $totalMessages = get_message_count($pdo);
    ?>
    
    <?php echo $message; ?>
    
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div class="stat-card" style="padding: 12px 20px; display: inline-flex; align-items: center; gap: 10px;">
            <span style="font-size: 1.5rem;">📬</span>
            <div>
                <strong style="font-size: 1.2rem;"><?php echo $totalMessages; ?></strong>
                <p style="margin: 0; font-size: 0.75rem;">Total Messages</p>
            </div>
        </div>
        
        <!-- EXPORT BUTTONS - DITO NAKALAGAY ANG SERVER-SIDE EXPORT -->
        <div class="export-buttons">
            <a href="export_messages.php?format=excel&search=<?php echo urlencode($search); ?>" class="btn-export excel" style="text-decoration: none; display: inline-block;">📊 Export to Excel</a>
            <a href="export_messages.php?format=pdf&search=<?php echo urlencode($search); ?>" class="btn-export pdf" style="text-decoration: none; display: inline-block;" target="_blank">📄 Export to PDF</a>
        </div>
    </div>
    
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="🔍 Search by name, email, or message..." value="<?php echo htmlspecialchars($search); ?>">
        <button onclick="searchMessages()">Search</button>
        <?php if($search): ?>
            <button onclick="clearSearch()" style="background: #64748b;">Clear</button>
        <?php endif; ?>
    </div>
    
    <div class="table-container">
        <?php if(count($messages) > 0): ?>
            <table class="data-table" id="messagesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th style="width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $msg): ?>
                    <tr>
                        <td><?php echo $msg['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($msg['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td style="max-width: 300px;"><?php echo htmlspecialchars(substr($msg['message'], 0, 80)) . (strlen($msg['message']) > 80 ? '...' : ''); ?></td>
                        <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?><br><small><?php echo date('h:i A', strtotime($msg['created_at'])); ?></small></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                <button type="submit" name="delete_message" class="btn-danger" style="padding: 6px 12px; font-size: 0.7rem; border-radius: 8px;" onclick="return confirm('Delete this message?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; background: #f8fafc; border-radius: 16px;">
                <div style="font-size: 3rem; margin-bottom: 16px;">📭</div>
                <p style="color: #64748b;">No messages found.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    function searchMessages() {
        const search = document.getElementById('searchInput').value;
        window.location.href = '?page=contacts&search=' + encodeURIComponent(search);
    }
    
    function clearSearch() {
        window.location.href = '?page=contacts';
    }
    </script>
    
    <?php
}
?>