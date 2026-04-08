<div class="sidebar">
    <div class="sidebar-header">
        <h2>Barangay<span>Connect</span></h2>
    </div>
    
    <div class="sidebar-nav">
        <?php
        $current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        $nav_items = [
            'dashboard' => ['icon' => '📊', 'text' => 'Dashboard'],
            'announcements' => ['icon' => '📢', 'text' => 'Announcements'],
            'services' => ['icon' => '🛠️', 'text' => 'Services'],
            'contacts' => ['icon' => '📧', 'text' => 'Messages'],
            'files' => ['icon' => '📎', 'text' => 'Files'],
            'about' => ['icon' => 'ℹ️', 'text' => 'About Us']
        ];
        ?>
        
        <?php foreach($nav_items as $key => $item): ?>
        <div class="nav-item">
            <a href="?page=<?php echo $key; ?>" class="<?php echo $current_page == $key ? 'active' : ''; ?>">
                <span class="nav-icon"><?php echo $item['icon']; ?></span>
                <span class="nav-text"><?php echo $item['text']; ?></span>
            </a>
        </div>
        <?php endforeach; ?>
        
        <div class="nav-divider"></div>
        
        <div class="nav-item">
            <a href="?page=settings" class="<?php echo $current_page == 'settings' ? 'active' : ''; ?>">
                <span class="nav-icon">⚙️</span>
                <span class="nav-text">Settings</span>
            </a>
        </div>
        
        <div class="nav-item">
            <a href="logout.php">
                <span class="nav-icon">🚪</span>
                <span class="nav-text">Logout</span>
            </a>
        </div>
    </div>
</div>