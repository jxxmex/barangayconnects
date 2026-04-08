<?php
session_start();
include 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$format = isset($_GET['format']) ? $_GET['format'] : 'excel';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get messages based on search
if ($search) {
    $stmt = $pdo->prepare("SELECT id, name, email, message, created_at FROM contacts WHERE name LIKE ? OR email LIKE ? OR message LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT id, name, email, message, created_at FROM contacts ORDER BY created_at DESC");
}
$messages = $stmt->fetchAll();

if ($format == 'excel') {
    // Export to Excel (CSV format para sure na gumana)
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="barangay_messages_' . date('Y-m-d') . '.csv"');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add UTF-8 BOM for proper Excel encoding
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add headers
    fputcsv($output, ['ID', 'Name', 'Email', 'Message', 'Date Received']);
    
    // Add data rows
    foreach ($messages as $msg) {
        fputcsv($output, [
            $msg['id'],
            $msg['name'],
            $msg['email'],
            str_replace(["\n", "\r"], ' ', $msg['message']), // Remove line breaks
            date('Y-m-d H:i:s', strtotime($msg['created_at']))
        ]);
    }
    
    fclose($output);
    exit();
    
} elseif ($format == 'pdf') {
    // Export to PDF using HTML/CSS (print-friendly)
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Barangay Messages Report</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Arial, sans-serif;
                margin: 20px;
                background: white;
            }
            .header {
                text-align: center;
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 2px solid #3b82f6;
            }
            .header h1 {
                color: #3b82f6;
                font-size: 24px;
                margin-bottom: 5px;
            }
            .header p {
                color: #666;
                font-size: 12px;
            }
            .info {
                margin-bottom: 20px;
                display: flex;
                justify-content: space-between;
                font-size: 12px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 10px;
                text-align: left;
                vertical-align: top;
            }
            th {
                background: #3b82f6;
                color: white;
                font-weight: 600;
            }
            tr:nth-child(even) {
                background: #f8fafc;
            }
            .footer {
                margin-top: 30px;
                text-align: center;
                font-size: 10px;
                color: #666;
                padding-top: 20px;
                border-top: 1px solid #ddd;
            }
            @media print {
                body {
                    margin: 0;
                    padding: 10px;
                }
                .no-print {
                    display: none;
                }
                th {
                    background: #3b82f6;
                    color: white;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
            .print-btn {
                background: #3b82f6;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 14px;
                margin-bottom: 20px;
            }
            .print-btn:hover {
                background: #2563eb;
            }
        </style>
    </head>
    <body>
        <button class="print-btn no-print" onclick="window.print();">🖨️ Print / Save as PDF</button>
        
        <div class="header">
            <h1>🏘️ BarangayConnect</h1>
            <p>Contact Messages Report</p>
        </div>
        
        <div class="info">
            <span><strong>Generated:</strong> <?php echo date('F d, Y h:i A'); ?></span>
            <span><strong>Total Messages:</strong> <?php echo count($messages); ?></span>
            <?php if($search): ?>
                <span><strong>Search Filter:</strong> "<?php echo htmlspecialchars($search); ?>"</span>
            <?php endif; ?>
        </div>
        
        <?php if(count($messages) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 15%;">Name</th>
                        <th style="width: 20%;">Email</th>
                        <th style="width: 45%;">Message</th>
                        <th style="width: 15%;">Date Received</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($messages as $msg): ?>
                    <tr>
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: #f8fafc; border-radius: 12px;">
                <p>No messages found.</p>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>BarangayConnect - Community Management System</p>
            <p>This is an official report generated from the system.</p>
        </div>
        
        <script>
            // Auto print (optional - para mag-open agad ang print dialog)
            // setTimeout(() => window.print(), 500);
        </script>
    </body>
    </html>
    <?php
    exit();
}
?>