<?php
// Services Functions - Dito lang lahat ng code para sa services

// Data ng services (pwede mong gawing database to later)
function get_services_list() {
    return [
        ['icon' => '📄', 'name' => 'Barangay Clearance', 'desc' => 'Get your barangay clearance online', 'status' => 'Available'],
        ['icon' => '📝', 'name' => 'Certificate of Residency', 'desc' => 'Official proof of residency', 'status' => 'Available'],
        ['icon' => '💡', 'name' => 'Business Permit', 'desc' => 'Business permit assistance', 'status' => 'Available'],
        ['icon' => '🏥', 'name' => 'Health Services', 'desc' => 'Free check-ups and vaccination', 'status' => 'Available'],
        ['icon' => '👮', 'name' => 'Peace and Order', 'desc' => 'Report incidents and concerns', 'status' => 'Available'],
        ['icon' => '🌿', 'name' => 'Environmental Programs', 'desc' => 'Clean-up drives and tree planting', 'status' => 'Available'],
        ['icon' => '📚', 'name' => 'Scholarship Program', 'desc' => 'Educational assistance for students', 'status' => 'Coming Soon'],
        ['icon' => '🏠', 'name' => 'Housing Assistance', 'desc' => 'Housing programs for residents', 'status' => 'Coming Soon']
    ];
}

function render_services_page($pdo) {
    $services = get_services_list();
    ?>
    
    <div style="margin-bottom: 20px;">
        <p>Below are the services offered by BarangayConnect. Click on any service to learn more.</p>
    </div>
    
    <div class="services-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        <?php foreach($services as $service): ?>
            <div class="stat-card" style="flex-direction: column; text-align: center; cursor: pointer;" onclick="alert('<?php echo $service['name']; ?>: <?php echo $service['desc']; ?>')">
                <div class="stat-icon" style="font-size: 3rem; opacity: 1;"><?php echo $service['icon']; ?></div>
                <h3><?php echo $service['name']; ?></h3>
                <p><?php echo $service['desc']; ?></p>
                <span style="background: <?php echo $service['status'] == 'Available' ? '#27ae60' : '#f39c12'; ?>; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; margin-top: 10px; display: inline-block;">
                    <?php echo $service['status']; ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php
}
?>