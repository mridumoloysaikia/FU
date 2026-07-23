<?php
include './include/db_conn.php';
session_start();

// Redirect to user login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$update_success = false;
$update_error = "";

// Handle user profile update
if (isset($_POST['btnUpdateProfile'])) {
    $mobile = mysqli_real_escape_string($con, trim($_POST['mobile']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $street = mysqli_real_escape_string($con, trim($_POST['streetName']));
    $state = mysqli_real_escape_string($con, trim($_POST['state']));
    $city = mysqli_real_escape_string($con, trim($_POST['city']));
    $zipcode = mysqli_real_escape_string($con, trim($_POST['zipcode']));
    
    if (empty($mobile) || empty($email)) {
        $update_error = "Mobile and Email are required fields.";
    } else {
        // Update users table
        $update_user_sql = "UPDATE users SET mobile='$mobile', email='$email' WHERE userid='$user_id'";
        $user_updated = mysqli_query($con, $update_user_sql);
        
        // Update address table
        $update_addr_sql = "UPDATE address SET streetName='$street', state='$state', city='$city', zipcode='$zipcode' WHERE id='$user_id'";
        $addr_updated = mysqli_query($con, $update_addr_sql);
        
        if ($user_updated && $addr_updated) {
            $update_success = true;
            // Update session if email changed
            $_SESSION['user_email'] = $email;
        } else {
            $update_error = "Failed to update profile. Please try again. " . mysqli_error($con);
        }
    }
}

// Fetch user data
$user_query = "SELECT u.*, a.streetName, a.state, a.city, a.zipcode 
               FROM users u 
               LEFT JOIN address a ON u.userid = a.id 
               WHERE u.userid = '$user_id'";
$user_result = mysqli_query($con, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Fetch membership details (latest renewal = 'yes' or any latest plan)
$membership_query = "SELECT e.*, p.planName, p.validity, p.amount, p.description 
                     FROM enrolls_to e 
                     JOIN plan p ON e.pid = p.pid 
                     WHERE e.uid = '$user_id' 
                     ORDER BY e.et_id DESC LIMIT 1";
$membership_result = mysqli_query($con, $membership_query);
$membership = mysqli_fetch_assoc($membership_result);

// Fetch workout routine (defaulting to the first routine found in the database)
$routine_query = "SELECT * FROM timetable LIMIT 1";
$routine_result = mysqli_query($con, $routine_query);
$routine = mysqli_fetch_assoc($routine_result);

// Calculate membership progress
$days_left = 0;
$total_days = 30;
$progress_percent = 0;
$is_expired = true;

if ($membership) {
    $expire_time = strtotime($membership['expire']);
    $paid_time = strtotime($membership['paid_date']);
    $now = time();
    
    $total_days = max(1, ceil(($expire_time - $paid_time) / 86400));
    $days_left = ceil(($expire_time - $now) / 86400);
    
    if ($days_left > 0) {
        $is_expired = false;
        $progress_percent = max(0, min(100, ($days_left / $total_days) * 100));
    } else {
        $days_left = 0;
        $progress_percent = 0;
        $is_expired = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Portal | Fitness Club</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/frontend.css">
    <style>
        .profile-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 15px;
        }
        
        @media (max-width: 576px) {
            .profile-info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .profile-info-item {
            background: rgba(255, 255, 255, 0.015);
            border: 1px solid rgba(255, 255, 255, 0.04);
            padding: 12px 18px;
            border-radius: 10px;
        }
        
        .profile-info-item strong {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 4px;
        }
        
        .profile-info-item span {
            font-size: 0.95rem;
            color: var(--text-main);
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .badge-active {
            background: rgba(37, 194, 180, 0.15);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .badge-expired {
            background: rgba(255, 71, 87, 0.15);
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .btn-update {
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Header & Navigation -->
    <header class="navbar">
        <div class="logo">FITNESS<span>CLUB</span></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#plans">Plans</a></li>
            <li><a href="index.php#schedule">Schedules</a></li>
            <li><a href="logout_user.php" class="btn-logout">Logout <i class="fa-solid fa-right-from-bracket"></i></a></li>
        </ul>
    </header>

    <!-- Portal Container -->
    <div class="portal-container">
        
        <!-- Welcome Header -->
        <div class="portal-header">
            <div>
                <h1>Welcome Back, <span><?php echo htmlspecialchars($user['username']); ?></span></h1>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 5px;">Member Portal & Dashboard</p>
            </div>
            <div>
                <span class="badge <?php echo $is_expired ? 'badge-expired' : 'badge-active'; ?>">
                    <?php echo $is_expired ? 'Expired / Inactive' : 'Active Membership'; ?>
                </span>
            </div>
        </div>

        <?php if ($update_success): ?>
            <div class="alert-success" style="max-width: 100%; margin-bottom: 30px;">
                <i class="fa-solid fa-circle-check"></i> Profile information updated successfully!
            </div>
        <?php endif; ?>
        
        <?php if (!empty($update_error)): ?>
            <div class="error-message" style="max-width: 100%; margin-bottom: 30px;">
                <i class="fa-solid fa-circle-xmark"></i> <?php echo $update_error; ?>
            </div>
        <?php endif; ?>

        <!-- Dashboard Content Grid -->
        <div class="dashboard-grid">
            
            <!-- Left Column: Profile and Workout Routine -->
            <div class="left-col">
                
                <!-- Profile Widget -->
                <div class="dashboard-card">
                    <h2>Member Profile Details</h2>
                    
                    <div class="user-profile-widget" style="margin-bottom: 30px;">
                        <div class="user-avatar">
                            <?php 
                            $initial = strtoupper(substr($user['username'], 0, 1));
                            echo $initial;
                            ?>
                        </div>
                        <div class="user-info-text">
                            <h3><?php echo htmlspecialchars($user['username']); ?></h3>
                            <p><i class="fa-solid fa-id-card"></i> Member ID: <?php echo htmlspecialchars($user['userid']); ?></p>
                            <p><i class="fa-solid fa-calendar-days"></i> Joined on: <?php echo htmlspecialchars($user['joining_date']); ?></p>
                        </div>
                    </div>

                    <div class="profile-info-grid">
                        <div class="profile-info-item">
                            <strong>Gender</strong>
                            <span><?php echo htmlspecialchars($user['gender']); ?></span>
                        </div>
                        <div class="profile-info-item">
                            <strong>Mobile</strong>
                            <span><?php echo htmlspecialchars($user['mobile']); ?></span>
                        </div>
                        <div class="profile-info-item">
                            <strong>Email Address</strong>
                            <span><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="profile-info-item">
                            <strong>Date of Birth</strong>
                            <span><?php echo htmlspecialchars($user['dob']); ?></span>
                        </div>
                        <div class="profile-info-item" style="grid-column: span 2;">
                            <strong>Address</strong>
                            <span>
                                <?php 
                                $address_parts = array_filter([
                                    $user['streetName'],
                                    $user['city'],
                                    $user['state'],
                                    $user['zipcode']
                                ]);
                                echo htmlspecialchars(implode(', ', $address_parts) ?: 'Not set');
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Workout Routine Card -->
                <div class="dashboard-card">
                    <h2>Assigned Workout Routine</h2>
                    <?php if ($routine): ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                            Currently following: <strong><?php echo htmlspecialchars($routine['tname']); ?></strong>
                        </p>
                        <div class="schedule-container" style="border: 1px solid rgba(255,255,255,0.06); background: transparent;">
                            <table class="schedule-table">
                                <thead>
                                    <tr>
                                        <th>Mon</th>
                                        <th>Tue</th>
                                        <th>Wed</th>
                                        <th>Thu</th>
                                        <th>Fri</th>
                                        <th>Sat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo htmlspecialchars($routine['day1']); ?></td>
                                        <td><?php echo htmlspecialchars($routine['day2']); ?></td>
                                        <td><?php echo htmlspecialchars($routine['day3']); ?></td>
                                        <td><?php echo htmlspecialchars($routine['day4']); ?></td>
                                        <td><?php echo htmlspecialchars($routine['day5']); ?></td>
                                        <td><?php echo htmlspecialchars($routine['day6']); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="color: var(--text-muted); text-align: center; padding: 20px 0;">No workout routine has been assigned to your profile yet.</p>
                    <?php endif; ?>
                </div>

                <!-- Update Profile Form -->
                <div class="dashboard-card">
                    <h2>Update Contact Information</h2>
                    <form action="user_portal.php" method="POST" class="contact-form" style="background: transparent; border: none; padding: 0;">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mobile">Mobile Number</label>
                                <input type="text" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="streetName">Street Name</label>
                            <input type="text" id="streetName" name="streetName" value="<?php echo htmlspecialchars($user['streetName']); ?>">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($user['state']); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="zipcode">Zipcode</label>
                            <input type="text" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($user['zipcode']); ?>">
                        </div>

                        <button type="submit" name="btnUpdateProfile" class="btn-primary btn-update">Save Changes</button>
                    </form>
                </div>

            </div>

            <!-- Right Column: Membership Status -->
            <div class="right-col">
                
                <div class="dashboard-card">
                    <h2>Membership Status</h2>
                    
                    <?php if ($membership): ?>
                        <div class="membership-status">
                            <div class="membership-plan-name"><?php echo htmlspecialchars($membership['planName']); ?></div>
                            
                            <div class="status-details">
                                <div class="status-item">
                                    Paid Date
                                    <span><?php echo htmlspecialchars($membership['paid_date']); ?></span>
                                </div>
                                <div class="status-item">
                                    Expiration Date
                                    <span><?php echo htmlspecialchars($membership['expire']); ?></span>
                                </div>
                                <div class="status-item">
                                    Amount Paid
                                    <span>₹<?php echo htmlspecialchars($membership['amount']); ?></span>
                                </div>
                                <div class="status-item">
                                    Validity Period
                                    <span><?php echo htmlspecialchars($membership['validity']); ?> Month(s)</span>
                                </div>
                            </div>
                            
                            <!-- Expiry Tracker Progress -->
                            <div class="progress-container">
                                <div class="progress-bar-label">
                                    <span>Remaining Time</span>
                                    <?php if ($is_expired): ?>
                                        <span class="highlight" style="color: var(--accent);">Expired</span>
                                    <?php else: ?>
                                        <span class="highlight"><?php echo $days_left; ?> Day(s) Left</span>
                                    <?php endif; ?>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill" style="width: <?php echo $progress_percent; ?>%; <?php echo $is_expired ? 'background: var(--accent);' : ''; ?>"></div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px 0;">
                            <p style="color: var(--text-muted); margin-bottom: 20px;">No active membership package found for your account.</p>
                            <a href="index.php#plans" class="btn-primary">View Pricing Plans</a>
                        </div>
                    <?php endif; ?>
                </div>
                
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> FITNESSCLUB. All Rights Reserved. Member Dashboard Portal.</p>
    </footer>

</body>
</html>
