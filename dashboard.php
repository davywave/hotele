<?php include 'includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #2c3e50;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }

        .user-profile {
            padding: 0 20px 20px;
            border-bottom: 1px solid #34495e;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #e74c3c;
            display: inline-block;
            margin-right: 10px;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: #95a5a6;
        }

        .nav-menu {
            margin-top: 20px;
        }

        .nav-item {
            padding: 12px 20px;
            cursor: pointer;
            border-left: 3px solid transparent;
            transition: all 0.3s;
            text-decoration: none;
        }

        .nav-item:hover, .nav-item.active {
            background-color: #34495e;
            border-left-color: #3498db;
        }

        .nav-item.active {
            background-color: #3498db;
        }

        .nav-icon {
            width: 16px;
            height: 16px;
            margin-right: 12px;
            display: inline-block;
            text-decoration: none;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 16px;
            color: #3498db;
            margin-bottom: 20px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
               text-decoration: none;
        }

        .btn-secondary {
            background-color: white;
            color: #2c3e50;
            border: 1px solid #ddd;
               text-decoration: none;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }

        .card-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .card-actions {
            display: flex;
            gap: 8px;
        }

        .icon-btn {
            width: 24px;
            height: 24px;
            border: none;
            background: none;
            cursor: pointer;
            color: #7f8c8d;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .icon-btn:hover {
            background-color: #f8f9fa;
        }

        .status-section {
            margin-bottom: 20px;
        }

        .status-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .status-icon {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .status-count {
            margin-left: auto;
            font-size: 14px;
            color: #7f8c8d;
        }

        .booking-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f3f4;
        }

        .booking-item:last-child {
            border-bottom: none;
        }

        .booking-info {
            flex: 1;
        }

        .booking-guest {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .booking-details {
            font-size: 13px;
            color: #7f8c8d;
        }

        .booking-priority {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            margin-right: 12px;
        }

        .priority-high {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .priority-medium {
            background-color: #fef3c7;
            color: #d97706;
        }

        .priority-low {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .booking-date {
            font-size: 13px;
            color: #7f8c8d;
            min-width: 80px;
            text-align: right;
        }

        .in-progress {
            background-color: #3498db;
        }

        .pending {
            background-color: #f39c12;
        }

        .completed {
            background-color: #27ae60;
        }

        .goals-section {
            margin-top: 30px;
        }

        .goal-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #f1f3f4;
        }

        .goal-item:last-child {
            border-bottom: none;
        }

        .goal-info h4 {
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .goal-details {
            font-size: 13px;
            color: #7f8c8d;
        }

        .goal-progress {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
        }

        .progress-bar {
            width: 100px;
            height: 4px;
            background-color: #e9ecef;
            border-radius: 2px;
            margin-left: 12px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 2px;
            transition: width 0.3s;
        }+498db; width: 79%; }
        .progress-11 { background-color: #f39c12; width: 11%; }
        .progress-63 { background-color: #3498db; width: 63%; }

        .calendar-section {
            margin-top: 30px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .calendar-nav {
            display: flex;
            gap: 8px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .calendar-day:hover {
            background-color: #f8f9fa;
        }

        .calendar-day.active {
            background-color: #3498db;
            color: white;
        }

        .calendar-day.today {
            background-color: #e3f2fd;
            color: #1976d2;
            font-weight: 600;
        }

        .meeting-item {
            display: flex;
            align-items: center;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .meeting-time {
            font-size: 12px;
            color: #7f8c8d;
            margin-right: 12px;
        }

        .meeting-title {
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
            flex: 1;
        }

        .meeting-avatars {
            display: flex;
            gap: 4px;
        }

        .avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: #e74c3c;
            border: 2px solid white;
        }

        .avatar:nth-child(2) { background-color: #3498db; }
        .avatar:nth-child(3) { background-color: #27ae60; }
        .avatar:nth-child(4) { background-color: #f39c12; }
        .avatar:nth-child(5) { background-color: #9b59b6; }

        .reminders-section {
            margin-top: 20px;
        }

        .reminder-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            font-size: 14px;
            color: #2c3e50;
        }

        .reminder-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #3498db;
            margin-right: 12px;
        }

        .prodify-section {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px;
            border-radius: 12px;
            width: 200px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .prodify-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .prodify-subtitle {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 12px;
        }

        .invite-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .invite-btn:hover {
            background: rgba(255,255,255,0.3);
        }
       
    </style>




</head>





<body>
    <div class="container">
        <div class="sidebar">
            <div class="user-profile">
                <div class="user-avatar"> <img src=""></div>
                <div style="display: inline-block;">
                    <div class="user-name">Sarah Williams</div>
                    <div class="user-role">Hotel Manager</div>
                </div>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item active">
                    <a href="dashboard.php"><span class="nav-icon">🏠</span></a>
                    Dashboard
                </div>
                <div class="nav-item" >
                   <a href="reservation.php"> <span class="nav-icon" >📋</span></a>
                   Reservations
                </div>
                <div class="nav-item">
                    <span class="nav-icon">✅</span>
                    Check-ins
                </div>
                <div class="nav-item">
                    <span class="nav-icon">📧</span>
                    Guest Messages
                </div> 
                <div class="nav-item">
                    <span class="nav-icon">📅</span>
                    Calendar
                </div>
                <div class="nav-item">
                    <span class="nav-icon">📊</span>
                    Reports & Analytics
                </div>
            </div>
        </div>

        <div class="main-content">
            <div class="header">
                <?php 
                
                if (isset($_GET['id'])) {
                    echo "";
                }
               
                ?>
                <h1 class="welcome-title">Hello, <?php
                 if (isset($_GET['fullname'])){
                    echo "<h3>". $_GET['fullname']."</h1>";
                }?></h1>
                <p class="welcome-subtitle">How can I help you today?</p>
                
                <div class="action-buttons">
                    <button class="btn btn-primary">📧 Check Messages</button>
                    <button class="btn btn-secondary">Get booking updates</button>
                    <button class="btn btn-secondary">Create new reservation</button>
                    <button class="btn btn-secondary">Connect apps</button>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">📋 My Reservations</h2>
                        <div class="card-actions">
                            <button class="icon-btn">📤</button>
                            <button class="icon-btn">⋮</button>
                        </div>
                    </div>

                    <div class="status-section">
                        <div class="status-header">
                            <div class="status-icon in-progress"></div>
                            <span>CHECK-IN TODAY</span>
                            <span class="status-count">4 guests</span>
                        </div>
                        
                        <div class="booking-item">
                            <div class="booking-info">
                                <div class="booking-guest">VIP Suite Welcome</div>
                                <div class="booking-details">Room 501 • Presidential Suite</div>
                            </div>
                            <div class="booking-priority priority-high">VIP</div>
                            <div class="booking-date">Today</div>
                        </div>
                        
                        <div class="booking-item">
                            <div class="booking-info">
                                <div class="booking-guest">Family Room Setup</div>
                                <div class="booking-details">Room 204 • Family Suite</div>
                            </div>
                            <div class="booking-priority priority-medium">Standard</div>
                            <div class="booking-date">2 hours</div>
                        </div>
                    </div>

                    <div class="status-section">
                        <div class="status-header">
                            <div class="status-icon pending"></div>
                            <span>PENDING</span>
                            <span class="status-count">3 tasks</span>
                        </div>
                        
                        <div class="booking-item">
                            <div class="booking-info">
                                <div class="booking-guest">Room Service Request</div>
                                <div class="booking-details">Room 312 • Dinner for 2</div>
                            </div>
                            <div class="booking-priority priority-high">Urgent</div>
                            <div class="booking-date">30 min</div>
                        </div>
                    </div>

                    <div class="status-section">
                        <div class="status-header">
                            <div class="status-icon completed"></div>
                            <span>COMPLETED</span>
                            <span class="status-count">1 task</span>
                        </div>
                        
                        <div class="booking-item">
                            <div class="booking-info">
                                <div class="booking-guest">Housekeeping Complete</div>
                                <div class="booking-details">Room 108 • Ready for check-in</div>
                            </div>
                            <div class="booking-priority priority-low">Complete</div>
                            <div class="booking-date">Done</div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">📊 Hotel Metrics</h2>
                        </div>
                        
                        <div class="goals-section">
                            <div class="goal-item">
                                <div class="goal-info">
                                    <h4>Check Guest Satisfaction</h4>
                                    <div class="goal-details">Guest surveys • 156 responses</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <div class="goal-progress">79%</div>
                                    <div class="progress-bar">
                                        <div class="progress-fill progress-79"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="goal-item">
                                <div class="goal-info">
                                    <h4>Room Occupancy Status</h4>
                                    <div class="goal-details">Daily target • 98% capacity</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <div class="goal-progress">11%</div>
                                    <div class="progress-bar">
                                        <div class="progress-fill progress-11"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="goal-item">
                                <div class="goal-info">
                                    <h4>Staff Performance Review</h4>
                                    <div class="goal-details">Monthly review • 24 staff members</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <div class="goal-progress">63%</div>
                                    <div class="progress-bar">
                                        <div class="progress-fill progress-63"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="calendar-section">
                        <div class="card">
                            <div class="calendar-header">
                                <h3 class="card-title">📅 Calendar</h3>
                                <div class="calendar-nav">
                                    <button class="icon-btn">‹</button>
                                    <span>July</span>
                                    <button class="icon-btn">›</button>
                                </div>
                            </div>
                            
                            <div class="calendar-grid">
                                <div class="calendar-day">04</div>
                                <div class="calendar-day">05</div>
                                <div class="calendar-day">06</div>
                                <div class="calendar-day active">07</div>
                                <div class="calendar-day">08</div>
                                <div class="calendar-day">09</div>
                                <div class="calendar-day">10</div>
                            </div>
                            
                            <div class="meeting-item">
                                <div class="meeting-time">Today • 2:00 PM</div>
                                <div class="meeting-title">Staff Meeting - Lobby</div>
                                <div class="meeting-avatars">
                                    <div class="avatar"></div>
                                    <div class="avatar"></div>
                                    <div class="avatar"></div>
                                    <div class="avatar"></div>
                                    <div class="avatar"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="reminders-section">
                            <h4>📝 Reminders</h4>
                            <div class="reminder-item">
                                <div class="reminder-dot"></div>
                                <span>Review new guest requests from morning shift</span>
                            </div>
                            <div class="reminder-item">
                                <div class="reminder-dot"></div>
                                <span>Check inventory for tomorrow's events</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="prodify-section">
        <div class="prodify-title">🏨 hotelify</div>
        <div class="prodify-subtitle">New staff members will gain access to guest management tools</div>
        <button class="invite-btn">+ Invite people</button>
    </div>
</body>
</html>