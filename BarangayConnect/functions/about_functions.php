<?php
// About Functions - Dito lang lahat ng code para sa about page

function get_barangay_officials() {
    return [
        ['position' => 'Barangay Captain', 'name' => 'Juan Dela Cruz'],
        ['position' => 'Kagawad 1', 'name' => 'Maria Santos'],
        ['position' => 'Kagawad 2', 'name' => 'Pedro Reyes'],
        ['position' => 'Kagawad 3', 'name' => 'Josefina Lopez'],
        ['position' => 'Kagawad 4', 'name' => 'Antonio Ramirez'],
        ['position' => 'Kagawad 5', 'name' => 'Carmen Villanueva'],
        ['position' => 'Kagawad 6', 'name' => 'Roberto Fernandez'],
        ['position' => 'Kagawad 7', 'name' => 'Luzviminda Castro'],
        ['position' => 'SK Chairman', 'name' => 'Rico Dela Cruz'],
        ['position' => 'Barangay Secretary', 'name' => 'Ana Gonzales'],
        ['position' => 'Barangay Treasurer', 'name' => 'Jose Lopez']
    ];
}

function get_contact_info() {
    return [
        'address' => 'Barangay Hall, Main Street, City/Municipality',
        'phone' => '(02) 1234 5678',
        'email' => 'info@barangayconnect.gov.ph'
    ];
}

function get_office_hours() {
    return [
        'Monday - Friday' => '8:00 AM - 5:00 PM',
        'Saturday' => '9:00 AM - 12:00 PM',
        'Sunday' => 'Closed'
    ];
}

function get_emergency_hotlines() {
    return [
        'Police' => '117',
        'Fire' => '160',
        'Ambulance' => '911',
        'Disaster Response' => '911',
        'Barangay Patrol' => '0927 123 4567'
    ];
}

function render_about_page($pdo) {
    $officials = get_barangay_officials();
    $contact = get_contact_info();
    $hours = get_office_hours();
    $hotlines = get_emergency_hotlines();
    
    // Split officials into two columns para pantay
    $half = ceil(count($officials) / 2);
    $officials_col1 = array_slice($officials, 0, $half);
    $officials_col2 = array_slice($officials, $half);
    ?>
    
    <style>
        .about-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        
        .about-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s;
        }
        
        .about-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .about-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
            display: inline-block;
        }
        
        .about-card h4 {
            color: #2c3e50;
            margin: 15px 0 10px 0;
        }
        
        .officials-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 10px;
        }
        
        .official-item {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }
        
        .official-position {
            font-weight: bold;
            color: #3498db;
            font-size: 0.85rem;
        }
        
        .official-name {
            color: #2c3e50;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .contact-detail {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .contact-icon {
            font-size: 1.3rem;
            width: 35px;
        }
        
        .hours-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .hotline-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .hotline-number {
            font-weight: bold;
            color: #e74c3c;
            font-size: 1.1rem;
        }
        
        .mission-vision {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
        
        .mission-vision p {
            margin-top: 10px;
            line-height: 1.6;
        }
        
        .full-width {
            grid-column: span 2;
        }
        
        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
        }
    </style>
    
    <!-- Mission and Vision - Full Width -->
    <div class="mission-vision full-width">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <h3>🎯 Our Mission</h3>
                <p>To provide efficient and accessible digital services to every resident, making government transactions easier, faster, and more transparent.</p>
            </div>
            <div>
                <h3>👁️ Our Vision</h3>
                <p>A fully digitized barangay where every resident can access government services conveniently from their homes, anytime, anywhere.</p>
            </div>
        </div>
    </div>
    
    <!-- Main Grid -->
    <div class="about-grid">
        
        <!-- About BarangayConnect Card -->
        <div class="about-card">
            <h3>🏠 About BarangayConnect</h3>
            <p style="margin-top: 15px; line-height: 1.8;">BarangayConnect is a digital platform designed to bridge the gap between barangay officials and residents. We provide online access to essential barangay services, announcements, and communication channels.</p>
            <p style="margin-top: 15px; line-height: 1.8;">Established in 2024, we aim to modernize barangay services and make them more accessible to everyone in the community.</p>
        </div>
        
        <!-- Contact Information Card -->
        <div class="about-card">
            <h3>📞 Contact Information</h3>
            <div class="contact-detail">
                <span class="contact-icon">📍</span>
                <span><?php echo $contact['address']; ?></span>
            </div>
            <div class="contact-detail">
                <span class="contact-icon">📞</span>
                <span><?php echo $contact['phone']; ?></span>
            </div>
            <div class="contact-detail">
                <span class="contact-icon">✉️</span>
                <span><?php echo $contact['email']; ?></span>
            </div>
            <div class="contact-detail">
                <span class="contact-icon">🌐</span>
                <span>www.barangayconnect.gov.ph</span>
            </div>
        </div>
        
        <!-- Office Hours Card -->
        <div class="about-card">
            <h3>🕐 Office Hours</h3>
            <?php foreach($hours as $day => $time): ?>
                <div class="hours-item">
                    <strong><?php echo $day; ?></strong>
                    <span><?php echo $time; ?></span>
                </div>
            <?php endforeach; ?>
            <div class="hours-item" style="border-bottom: none; margin-top: 10px;">
                <span>📅 <strong>Lunch Break:</strong></span>
                <span>12:00 NN - 1:00 PM</span>
            </div>
        </div>
        
        <!-- Emergency Hotlines Card -->
        <div class="about-card" style="background: #fff3cd;">
            <h3>🚨 Emergency Hotlines</h3>
            <?php foreach($hotlines as $service => $number): ?>
                <div class="hotline-item">
                    <strong><?php echo $service; ?></strong>
                    <span class="hotline-number"><?php echo $number; ?></span>
                </div>
            <?php endforeach; ?>
            <div style="margin-top: 15px; text-align: center; font-size: 0.85rem; color: #856404;">
                📞 In case of emergency, please call these numbers immediately
            </div>
        </div>
        
        <!-- Barangay Officials Card - Full Width sa ilalim -->
        <div class="about-card full-width">
            <h3>👥 Barangay Officials</h3>
            <div class="officials-grid">
                <!-- Column 1 -->
                <div>
                    <?php foreach($officials_col1 as $official): ?>
                        <div class="official-item">
                            <div class="official-position"><?php echo $official['position']; ?></div>
                            <div class="official-name"><?php echo $official['name']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Column 2 -->
                <div>
                    <?php foreach($officials_col2 as $official): ?>
                        <div class="official-item">
                            <div class="official-position"><?php echo $official['position']; ?></div>
                            <div class="official-name"><?php echo $official['name']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Statistics Card -->
        <div class="about-card" style="text-align: center;">
            <h3>📊 Barangay Statistics</h3>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 15px;">
                <div>
                    <div style="font-size: 2rem; color: #3498db;">5,000+</div>
                    <div style="font-size: 0.8rem; color: #7f8c8d;">Residents</div>
                </div>
                <div>
                    <div style="font-size: 2rem; color: #3498db;">1,200+</div>
                    <div style="font-size: 0.8rem; color: #7f8c8d;">Households</div>
                </div>
                <div>
                    <div style="font-size: 2rem; color: #3498db;">25+</div>
                    <div style="font-size: 0.8rem; color: #7f8c8d;">Barangay Projects</div>
                </div>
            </div>
        </div>
        
        <!-- Location Card -->
        <div class="about-card" style="text-align: center;">
            <h3>🗺️ Barangay Map</h3>
            <div style="background: #ecf0f1; padding: 30px; border-radius: 10px; margin-top: 15px;">
                <div style="font-size: 3rem;">📍</div>
                <p style="margin-top: 10px;">Barangay Hall is located at</p>
                <p><strong><?php echo $contact['address']; ?></strong></p>
                <p style="margin-top: 10px; font-size: 0.85rem;">Landmarks: Near the Public Market, beside the Church</p>
            </div>
        </div>
        
    </div>
    
    <?php
}
?>