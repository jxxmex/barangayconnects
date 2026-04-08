<?php
// Get all messages
$messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date Received</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($messages) > 0): ?>
                <?php foreach($messages as $msg): ?>
                    <tr>
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td style="max-width: 300px; word-wrap: break-word;"><?php echo htmlspecialchars($msg['message']); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No messages yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>