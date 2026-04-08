<?php
function render_settings_page($pdo) {
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $settings = $stmt->fetch();
    
    if (!$settings) {
        $insert = $pdo->prepare("INSERT INTO user_settings (user_id, dark_mode, language) VALUES (?, 0, 'en')");
        $insert->execute([$user_id]);
        $dark_mode = 0;
        $language = 'en';
    } else {
        $dark_mode = $settings['dark_mode'];
        $language = $settings['language'];
    }
    
    $message = '';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['save_settings'])) {
            $new_dark_mode = isset($_POST['dark_mode']) ? 1 : 0;
            $new_language = $_POST['language'];
            
            $update = $pdo->prepare("UPDATE user_settings SET dark_mode = ?, language = ? WHERE user_id = ?");
            $update->execute([$new_dark_mode, $new_language, $user_id]);
            $message = '<div class="alert alert-success">✓ Settings saved successfully! Page will refresh.</div>';
            echo '<script>setTimeout(() => location.reload(), 1500);</script>';
        }
        
        if (isset($_POST['change_password'])) {
            $current = $_POST['current_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];
            
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if (password_verify($current, $user['password'])) {
                if ($new === $confirm) {
                    $hashed = password_hash($new, PASSWORD_DEFAULT);
                    $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update->execute([$hashed, $user_id]);
                    $message = '<div class="alert alert-success">✓ Password changed successfully!</div>';
                } else {
                    $message = '<div class="alert alert-error">✗ New passwords do not match!</div>';
                }
            } else {
                $message = '<div class="alert alert-error">✗ Current password is incorrect!</div>';
            }
        }
    }
    
    $stmt = $pdo->prepare("SELECT created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    ?>
    
    <?php echo $message; ?>
    
    <div class="settings-container">
        <div class="settings-section">
            <h4>🎨 Appearance</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Dark Mode</label>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <input type="checkbox" name="dark_mode" value="1" <?php echo $dark_mode ? 'checked' : ''; ?> style="width: 20px; height: 20px;">
                        <span>Enable dark mode for better night viewing</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Language</label>
                    <select name="language" class="form-control">
                        <option value="en" <?php echo $language == 'en' ? 'selected' : ''; ?>>🌍 English</option>
                        <option value="tl" <?php echo $language == 'tl' ? 'selected' : ''; ?>>🇵🇭 Filipino (Tagalog)</option>
                    </select>
                </div>
                
                <button type="submit" name="save_settings" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
        
        <div class="settings-section">
            <h4>🔐 Security</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" placeholder="Enter new password">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm new password">
                </div>
                <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
            </form>
        </div>
        
        <div class="settings-section">
            <h4>📊 Account Information</h4>
            <div style="display: grid; gap: 12px;">
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                    <span style="font-weight: 500;">Username:</span>
                    <span><?php echo $_SESSION['username']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                    <span style="font-weight: 500;">Role:</span>
                    <span><span style="background: #d1fae5; color: #065f46; padding: 2px 10px; border-radius: 20px; font-size: 0.7rem;"><?php echo $_SESSION['role']; ?></span></span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 8px 0;">
                    <span style="font-weight: 500;">Member since:</span>
                    <span><?php echo date('F d, Y', strtotime($user['created_at'])); ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <?php
}
?>