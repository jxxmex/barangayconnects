<?php 
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'config/db.php';

// Get user settings for dark mode and language
$user_id = $_SESSION['user_id'];
$settings = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$settings->execute([$user_id]);
$user_settings = $settings->fetch();

if (!$user_settings) {
    // Create default settings
    $insert = $pdo->prepare("INSERT INTO user_settings (user_id, dark_mode, language) VALUES (?, 0, 'en')");
    $insert->execute([$user_id]);
    $dark_mode = 0;
    $language = 'en';
} else {
    $dark_mode = $user_settings['dark_mode'];
    $language = $user_settings['language'];
}

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = ['dashboard', 'announcements', 'services', 'contacts', 'about', 'settings', 'files'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarangayConnect | <?php echo ucfirst($page); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="<?php echo $dark_mode ? 'dark-mode' : ''; ?>">

<!-- Include Sidebar -->
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content">
    <div class="top-bar">
        <div class="page-title">
            <h1><?php 
                $titles = [
                    'dashboard' => 'Dashboard',
                    'announcements' => 'Announcements',
                    'services' => 'Our Services',
                    'contacts' => 'Contact Messages',
                    'about' => 'About Us',
                    'settings' => 'Settings',
                    'files' => 'File Manager'
                ];
                echo $titles[$page];
            ?></h1>
        </div>
        <div class="user-info">
            <select id="language-selector" class="language-selector" onchange="changeLanguage(this.value)">
                <option value="en" <?php echo $language == 'en' ? 'selected' : ''; ?>>🌍 English</option>
                <option value="tl" <?php echo $language == 'tl' ? 'selected' : ''; ?>>🇵🇭 Filipino</option>
            </select>
            <button class="dark-mode-toggle" onclick="toggleDarkMode()">🌙</button>
            <span><?php echo $_SESSION['username']; ?></span>
            <div class="user-avatar">👤</div>
        </div>
    </div>
    
    <div class="content-area">
        <?php 
        $function_file = 'functions/' . $page . '_functions.php';
        if (file_exists($function_file)) {
            include $function_file;
            $function_name = 'render_' . $page . '_page';
            if (function_exists($function_name)) {
                $function_name($pdo);
            }
        } else {
            echo '<p>Page not found.</p>';
        }
        ?>
    </div>
</div>

<script>
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        
        fetch('ajax/save_settings.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'dark_mode=' + (isDark ? 1 : 0)
        });
    }
    
    function changeLanguage(lang) {
        fetch('ajax/save_settings.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'language=' + lang
        }).then(() => location.reload());
    }
</script>

</body>
</html>