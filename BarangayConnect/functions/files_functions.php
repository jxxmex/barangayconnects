<?php
function upload_file($pdo, $file, $uploaded_by) {
    $target_dir = "uploads/";
    
    // Create uploads directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $original_name = basename($file["name"]);
    $file_extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $filename = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", str_replace(' ', '_', $original_name));
    $target_file = $target_dir . $filename;
    $file_size = $file["size"];
    $file_type = $file["type"];
    
    // Check file size (max 10MB)
    if ($file_size > 10000000) {
        return "File size exceeds 10MB limit.";
    }
    
    // Allow certain file formats
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
    
    if (!in_array(strtolower($file_extension), $allowed_extensions)) {
        return "Only JPG, PNG, GIF, PDF, DOC files are allowed.";
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        $sql = "INSERT INTO uploaded_files (filename, original_name, file_path, file_size, file_type, uploaded_by) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$filename, $original_name, $target_file, $file_size, $file_type, $uploaded_by]);
        return true;
    }
    
    return "Error uploading file. Please check folder permissions.";
}

function get_all_files($pdo) {
    return $pdo->query("SELECT * FROM uploaded_files ORDER BY created_at DESC")->fetchAll();
}

function delete_file($pdo, $id, $file_path) {
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    $sql = "DELETE FROM uploaded_files WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

function get_file_icon($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $icons = [
        'jpg' => '🖼️', 'jpeg' => '🖼️', 'png' => '🖼️', 'gif' => '🖼️',
        'pdf' => '📑', 'doc' => '📝', 'docx' => '📝'
    ];
    return $icons[$ext] ?? '📄';
}

function format_file_size($bytes) {
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return round($bytes / 1024, 2) . ' KB';
    }
    return $bytes . ' B';
}

function render_files_page($pdo) {
    $message = '';
    $error = '';
    
    // Handle file upload from POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file_to_upload'])) {
        $result = upload_file($pdo, $_FILES['file_to_upload'], $_SESSION['username']);
        if ($result === true) {
            $message = '<div class="alert alert-success">✓ File uploaded successfully!</div>';
        } else {
            $error = '<div class="alert alert-error">✗ ' . $result . '</div>';
        }
    }
    
    // Handle file delete
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_file'])) {
        $id = $_POST['file_id'];
        $file_path = $_POST['file_path'];
        if (delete_file($pdo, $id, $file_path)) {
            $message = '<div class="alert alert-success">✓ File deleted successfully!</div>';
        }
    }
    
    $files = get_all_files($pdo);
    ?>
    
    <style>
        .file-upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 50px 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fafc;
            margin-bottom: 20px;
        }
        
        .file-upload-area:hover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
        }
        
        .file-upload-area.dragover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }
        
        .file-list {
            margin-top: 20px;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f8fafc;
            border-radius: 14px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }
        
        .file-item:hover {
            background: #f1f5f9;
            transform: translateX(5px);
        }
        
        .file-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .file-icon {
            font-size: 2rem;
        }
        
        .file-details h4 {
            margin: 0 0 5px 0;
            font-size: 0.95rem;
        }
        
        .file-details p {
            margin: 0;
            font-size: 0.7rem;
            color: #64748b;
        }
        
        .file-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-download {
            padding: 6px 12px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.7rem;
            transition: all 0.3s;
        }
        
        .btn-download:hover {
            background: #2563eb;
        }
        
        .btn-delete {
            padding: 6px 12px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-delete:hover {
            background: #dc2626;
        }
        
        .empty-files {
            text-align: center;
            padding: 60px 20px;
            background: #f8fafc;
            border-radius: 16px;
        }
        
        .empty-files .empty-icon {
            font-size: 4rem;
            margin-bottom: 16px;
        }
        
        .empty-files p {
            color: #64748b;
        }
        
        .progress-bar {
            width: 100%;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 10px;
            display: none;
        }
        
        .progress-fill {
            height: 100%;
            background: #3b82f6;
            border-radius: 2px;
            width: 0%;
            transition: width 0.3s;
        }
    </style>
    
    <?php echo $message; ?>
    <?php echo $error; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px;">
        <!-- Upload Section -->
        <div>
            <h3 style="margin-bottom: 15px;">📎 Upload File</h3>
            
            <form id="uploadForm" method="POST" action="" enctype="multipart/form-data">
                <div class="file-upload-area" id="uploadArea">
                    <div class="upload-icon" style="font-size: 3rem; margin-bottom: 12px;">📁</div>
                    <p style="font-weight: 500; margin-bottom: 8px;">Click or drag file to upload</p>
                    <p style="font-size: 0.75rem; color: #64748b;">Max 10MB (JPG, PNG, PDF, DOC, DOCX)</p>
                    <input type="file" name="file_to_upload" id="fileInput" style="display: none;">
                    <div class="progress-bar" id="progressBar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                </div>
            </form>
            
            <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 14px;">
                <p style="font-size: 0.8rem; color: #64748b;">
                    <strong>📌 Allowed file types:</strong> JPG, PNG, GIF, PDF, DOC, DOCX<br>
                    <strong>📏 Maximum size:</strong> 10MB per file<br>
                    <strong>🔒 Files are stored securely</strong>
                </p>
            </div>
        </div>
        
        <!-- Files List Section -->
        <div>
            <h3 style="margin-bottom: 15px;">📋 Uploaded Files</h3>
            <div class="file-list" id="fileList">
                <?php if(count($files) > 0): ?>
                    <?php foreach($files as $file): ?>
                        <div class="file-item" data-file-id="<?php echo $file['id']; ?>">
                            <div class="file-info">
                                <div class="file-icon"><?php echo get_file_icon($file['original_name']); ?></div>
                                <div class="file-details">
                                    <h4><?php echo htmlspecialchars($file['original_name']); ?></h4>
                                    <p><?php echo format_file_size($file['file_size']); ?> • Uploaded: <?php echo date('M d, Y h:i A', strtotime($file['created_at'])); ?></p>
                                </div>
                            </div>
                            <div class="file-actions">
                                <a href="<?php echo $file['file_path']; ?>" download class="btn-download">⬇ Download</a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="file_id" value="<?php echo $file['id']; ?>">
                                    <input type="hidden" name="file_path" value="<?php echo $file['file_path']; ?>">
                                    <button type="submit" name="delete_file" class="btn-delete" onclick="return confirm('Delete this file?')">🗑 Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-files">
                        <div class="empty-icon">📂</div>
                        <p>No files uploaded yet.</p>
                        <p style="font-size: 0.75rem;">Click or drag files to the upload area above</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Get elements
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const uploadForm = document.getElementById('uploadForm');
        const progressBar = document.getElementById('progressBar');
        const progressFill = document.getElementById('progressFill');
        const fileList = document.getElementById('fileList');
        
        // Click to upload
        uploadArea.addEventListener('click', (e) => {
            // Prevent if clicking on child elements that might bubble
            if (e.target === uploadArea || e.target.classList.contains('upload-icon') || e.target.tagName === 'P') {
                fileInput.click();
            }
        });
        
        // Handle file selection
        fileInput.addEventListener('change', function(e) {
            if (this.files.length > 0) {
                uploadFile(this.files[0]);
            }
        });
        
        // Drag and drop handlers
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                uploadFile(files[0]);
            }
        });
        
        // Upload file function
        function uploadFile(file) {
            // Validate file size (10MB = 10,000,000 bytes)
            if (file.size > 10000000) {
                showNotification('File size exceeds 10MB limit!', 'error');
                return;
            }
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
            const fileExt = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(fileExt)) {
                showNotification('Only JPG, PNG, GIF, PDF, DOC files are allowed!', 'error');
                return;
            }
            
            // Show progress bar
            progressBar.style.display = 'block';
            progressFill.style.width = '0%';
            
            // Create form data
            const formData = new FormData();
            formData.append('file_to_upload', file);
            
            // Simulate progress
            let progress = 0;
            const interval = setInterval(() => {
                progress += 10;
                progressFill.style.width = progress + '%';
                if (progress >= 100) {
                    clearInterval(interval);
                }
            }, 100);
            
            // Send via fetch
            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(() => {
                // Reload page to show new file
                setTimeout(() => {
                    location.reload();
                }, 500);
            })
            .catch(error => {
                progressBar.style.display = 'none';
                showNotification('Upload failed. Please try again.', 'error');
            });
        }
        
        // Show notification
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.position = 'fixed';
            notification.style.bottom = '20px';
            notification.style.right = '20px';
            notification.style.padding = '12px 20px';
            notification.style.borderRadius = '12px';
            notification.style.color = 'white';
            notification.style.fontSize = '0.85rem';
            notification.style.zIndex = '9999';
            notification.style.animation = 'fadeInOut 3s ease';
            
            if (type === 'success') {
                notification.style.backgroundColor = '#10b981';
                notification.innerHTML = '✓ ' + message;
            } else {
                notification.style.backgroundColor = '#ef4444';
                notification.innerHTML = '✗ ' + message;
            }
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInOut {
                0% { opacity: 0; transform: translateX(100%); }
                15% { opacity: 1; transform: translateX(0); }
                85% { opacity: 1; transform: translateX(0); }
                100% { opacity: 0; transform: translateX(100%); }
            }
        `;
        document.head.appendChild(style);
    </script>
    
    <?php
}
?>