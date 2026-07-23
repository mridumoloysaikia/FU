<?php
include './include/db_conn.php';
session_start();

// Handle mock contact form submit
$message_sent = false;
if (isset($_POST['btnContact'])) {
    $message_sent = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Club | Premium Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/frontend.css">
    <style>
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        .alert-success {
            background: rgba(37, 194, 180, 0.1);
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Header & Navigation -->
    <header class="navbar">
        <div class="logo">FITNESS<span>CLUB</span></div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#plans">Plans</a></li>
            <li><a href="#schedule">Schedule</a></li>
            <li><a href="#contact">Contact</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="user_portal.php" class="btn-nav-portal">User Portal</a></li>
            <?php elseif (isset($_SESSION['user_data'])): ?>
                <li><a href="dashboard/admin/" class="btn-nav-portal">Admin Panel</a></li>
            <?php else: ?>
                <li><a href="user_login.php" class="btn-nav-portal">Member Login</a></li>
                <li><a href="admin_login.php" style="color: var(--text-muted); font-size: 0.85rem;"><i class="fa-solid fa-lock"></i> Admin</a></li>
            <?php endif; ?>
        </ul>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>UNLEASH YOUR <span>POTENTIAL</span></h1>
            <p>Experience the ultimate fitness journey with state-of-the-art equipment, personalized workout routines, and flexible pricing structures tailored to your lifestyle.</p>
            <div class="hero-btns">
                <a href="#plans" class="btn-primary">View Plans</a>
                <a href="#contact" class="btn-secondary">Get In Touch</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features">
        <div class="section-header">
            <h2>Why Choose <span>Us</span>?</h2>
            <p>We provide everything you need to hit your fitness goals, from premium machines to dedicated professional support.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-dumbbell"></i></div>
                <h3>Modern Equipment</h3>
                <p>Train with industry-leading weight training machines, free weights, and advanced cardio systems.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <h3>Expert Trainers</h3>
                <p>Work out under the guidance of certified trainers who specialize in weight loss, strength, and endurance coaching.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-calendar-check"></i></div>
                <h3>Custom Timetables</h3>
                <p>Receive custom weekly workout routines assigned by our trainers to align perfectly with your body goals.</p>
            </div>
        </div>
    </section>

    <!-- Membership Plans Section -->
    <section id="plans" style="background: rgba(255,255,255,0.01);">
        <div class="section-header">
            <h2>Membership <span>Plans</span></h2>
            <p>Select the plan that fits your lifestyle. Flexible subscriptions with complete access to all club amenities.</p>
        </div>
        
        <div class="pricing-grid">
            <?php
            $query = "SELECT * FROM plan WHERE active='yes'";
            $result = mysqli_query($con, $query);
            
            if (mysqli_num_rows($result) > 0) {
                $featured_count = 0;
                while ($row = mysqli_fetch_assoc($result)) {
                    $is_featured = ($row['planName'] == 'Monthly Plan' || $featured_count == 1);
                    $featured_class = $is_featured ? 'featured' : '';
                    $featured_count++;
                    
                    echo '<div class="price-card ' . $featured_class . '">';
                    echo '<h3>' . htmlspecialchars($row['planName']) . '</h3>';
                    echo '<div class="price">₹' . htmlspecialchars($row['amount']) . '<span> / subscription</span></div>';
                    echo '<div class="validity">Validity: ' . htmlspecialchars($row['validity']) . ' Month(s)</div>';
                    echo '<p class="description">' . htmlspecialchars($row['description']) . '</p>';
                    echo '<a href="#contact" class="btn-primary" style="width: 100%; text-align: center;">Choose Plan</a>';
                    echo '</div>';
                }
            } else {
                echo '<p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No active plans available currently. Contact us for custom rates.</p>';
            }
            ?>
        </div>
    </section>

    <!-- Workout Schedule Section -->
    <section id="schedule">
        <div class="section-header">
            <h2>Workout <span>Schedules</span></h2>
            <p>Our weekly training structure designed to target all key muscle groups for maximum results.</p>
        </div>
        
        <div class="schedule-container">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Routine Name</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM timetable";
                    $result = mysqli_query($con, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td><strong>' . htmlspecialchars($row['tname']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars($row['day1']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['day2']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['day3']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['day4']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['day5']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['day6']) . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="7" style="text-align: center; color: var(--text-muted);">No schedules configured in the database yet.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" style="background: rgba(255,255,255,0.01);">
        <div class="section-header">
            <h2>Get In <span>Touch</span></h2>
            <p>Have questions about membership, coaching, or facilities? Drop us a line and we'll reply shortly.</p>
        </div>
        
        <div class="contact-container">
            <div class="contact-info">
                <h3>Start Your Journey Today</h3>
                <p>Join the community and train with the best. Fill out the contact form or reach us directly at the details below.</p>
                
                <div class="info-details">
                    <div class="info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <strong>Location</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">100 Fit Club Street, Greensboro, NC</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <strong>Phone</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">+1 (336) 555-0199</p>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <p style="color: var(--text-muted); font-size: 0.9rem;">info@fitnessclub.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <?php if ($message_sent): ?>
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i> Thank you! Your request has been sent. Our team will contact you soon.
                    </div>
                <?php endif; ?>
                
                <form action="#contact" method="POST">
                    <div class="form-group">
                        <label for="cname">Full Name</label>
                        <input type="text" id="cname" name="contactName" placeholder="Enter your name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cemail">Email Address</label>
                        <input type="email" id="cemail" name="contactEmail" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cmessage">Message</label>
                        <textarea id="cmessage" name="contactMessage" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    
                    <button type="submit" name="btnContact" class="btn-primary" style="width: 100%; border: none; cursor: pointer;">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> FITNESSCLUB. All Rights Reserved. Designed for premium health & wellness.</p>
    </footer>

</body>
</html>
