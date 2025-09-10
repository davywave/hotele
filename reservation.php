<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Reservations - Grand Plaza Hotel</title>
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
        }

        .nav-item:hover {
            background-color: #34495e;
            border-left-color: #3498db;
        }

        .nav-item.active {
            background-color: #3498db;
            border-left-color: #3498db;
        }

        .nav-icon {
            width: 16px;
            height: 16px;
            margin-right: 12px;
            display: inline-block;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
             text-decoration: none;
        }

        .btn {
            padding: 10px 20px;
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
        }

        .btn-success {
            background-color: #27ae60;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #3498db;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 14px;
            color: #7f8c8d;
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
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .reservations-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .table-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .search-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .search-input:focus {
            outline: none;
            border-color: #3498db;
        }

        .table-filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
        }

        .date-range {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .date-range input {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
        }

        .table-content {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            border-bottom: 1px solid #e9ecef;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f3f4;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-checked-in {
            background-color: #cce5ff;
            color: #0066cc;
        }

        .guest-info {
            font-weight: 500;
            color: #2c3e50;
        }

        .guest-email {
            font-size: 12px;
            color: #7f8c8d;
        }

        .action-buttons-table {
            display: flex;
            gap: 8px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 4px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 8px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #7f8c8d;
        }

        .close-btn:hover {
            color: #2c3e50;
        }

        .reservation-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .booking-form {
            display: grid;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .room-types {
            display: grid;
            gap: 15px;
        }

        .room-option {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .room-option:hover {
            border-color: #3498db;
            transform: translateY(-2px);
        }

        .room-option.selected {
            border-color: #3498db;
            background-color: #f8fbff;
        }

        .room-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .room-name {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
        }

        .room-price {
            font-size: 18px;
            font-weight: 700;
            color: #3498db;
        }

        .room-price-unit {
            font-size: 12px;
            color: #7f8c8d;
        }

        .room-features {
            display: flex;
            gap: 15px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .room-feature {
            font-size: 13px;
            color: #7f8c8d;
        }

        .room-description {
            font-size: 14px;
            color: #7f8c8d;
            line-height: 1.5;
        }

        .availability-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 10px;
        }

        .available {
            background-color: #d4edda;
            color: #155724;
        }

        .limited {
            background-color: #fff3cd;
            color: #856404;
        }

        .unavailable {
            background-color: #f8d7da;
            color: #721c24;
        }

        .reservation-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .summary-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .summary-row.total {
            font-weight: 600;
            font-size: 16px;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="user-profile">
                <div class="user-avatar"></div>
                <div style="display: inline-block;">
                    <div class="user-name">Sarah Williams</div>
                    <div class="user-role">Hotel Manager</div>
                </div>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <span class="nav-icon">🏠</span>
                    Dashboard
                </div>
                <div class="nav-item active">
                    <span class="nav-icon">📋</span>
                    Reservations
                </div>
                <div class="nav-item">
                    <span class="nav-icon"></span>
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
                <h1 class="page-title">Reservations</h1>
                <p class="page-subtitle">Manage bookings and room availability</p>
                
                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="window.location.href='newreservation.php';">+ New Reservation</button>
                    <button class="btn btn-secondary">📊 View Reports</button>
                    <button class="btn btn-secondary">📧 Send Updates</button>
                    <button class="btn btn-secondary">🏠 Room Status</button>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">47</div>
                    <div class="stat-label">Total Reservations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Check-ins Today</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">89%</div>
                    <div class="stat-label">Occupancy Rate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">$15,420</div>
                    <div class="stat-label">Revenue Today</div>
                </div>
            </div>

            <div class="reservations-table">
                <div class="table-header">
                    <h2 class="table-title">Current Reservations</h2>
                    <div class="search-bar">
                        <input type="text" class="search-input" placeholder="Search by guest name, email, or room number...">
                        <button class="btn btn-secondary">🔍 Search</button>
                    </div>
                    <div class="table-filters">
                        <div class="filter-group">
                            <label>Status:</label>
                            <select>
                                <option value="">All Statuses</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="pending">Pending</option>
                                <option value="checked-in">Checked In</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Room Type:</label>
                            <select>
                                <option value="">All Rooms</option>
                                <option value="standard">Standard</option>
                                <option value="deluxe">Deluxe</option>
                                <option value="suite">Suite</option>
                                <option value="presidential">Presidential</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Date Range:</label>
                            <div class="date-range">
                                <input type="date" value="2025-07-15">
                                <span>to</span>
                                <input type="date" value="2025-07-22">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="table-content">
                    <table>
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Guests</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="guest-info">Robert Johnson</div>
                                    <div class="guest-email">robert.johnson@email.com</div>
                                </td>
                                <td>501 - Presidential Suite</td>
                                <td>Jul 15, 2025</td>
                                <td>Jul 18, 2025</td>
                                <td>2 Adults</td>
                                <td><span class="status-badge status-confirmed">Confirmed</span></td>
                                <td>$1,200</td>
                                <td>
                                    <div class="action-buttons-table">
                                        <button class="btn btn-primary btn-small">Check In</button>
                                        <button class="btn btn-secondary btn-small">Edit</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="guest-info">Emily Chen</div>
                                    <div class="guest-email">emily.chen@email.com</div>
                                </td>
                                <td>204 - Family Suite</td>
                                <td>Jul 16, 2025</td>
                                <td>Jul 20, 2025</td>
                                <td>2 Adults, 2 Children</td>
                                <td><span class="status-badge status-pending">Pending</span></td>
                                <td>$800</td>
                                <td>
                                    <div class="action-buttons-table">
                                        <button class="btn btn-success btn-small">Confirm</button>
                                        <button class="btn btn-secondary btn-small">Edit</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="guest-info">Michael Davis</div>
                                    <div class="guest-email">michael.davis@email.com</div>
                                </td>
                                <td>312 - Deluxe Room</td>
                                <td>Jul 14, 2025</td>
                                <td>Jul 17, 2025</td>
                                <td>1 Adult</td>
                                <td><span class="status-badge status-checked-in">Checked In</span></td>
                                <td>$450</td>
                                <td>
                                    <div class="action-buttons-table">
                                        <button class="btn btn-secondary btn-small">View</button>
                                        <button class="btn btn-secondary btn-small">Bill</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="guest-info">Sarah Wilson</div>
                                    <div class="guest-email">sarah.wilson@email.com</div>
                                </td>
                                <td>108 - Standard Room</td>
                                <td>Jul 15, 2025</td>
                                <td>Jul 16, 2025</td>
                                <td>1 Adult</td>
                                <td><span class="status-badge status-cancelled">Cancelled</span></td>
                                <td>$150</td>
                                <td>
                                    <div class="action-buttons-table">
                                        <button class="btn btn-secondary btn-small">Refund</button>
                                        <button class="btn btn-secondary btn-small">Archive</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="guest-info">David Thompson</div>
                                    <div class="guest-email">david.thompson@email.com</div>
                                </td>
                                <td>407 - Deluxe Suite</td>
                                <td>Jul 17, 2025</td>
                                <td>Jul 21, 2025</td>
                                <td>2 Adults</td>
                                <td><span class="status-badge status-confirmed">Confirmed</span></td>
                                <td>$960</td>
                                <td>
                                    <div class="action-buttons-table">
                                        <button class="btn btn-primary btn-small">Check In</button>
                                        <button class="btn btn-secondary btn-small">Edit</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- New Reservation Modal -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">New Reservation</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            
            <div class="reservation-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Guest Information</h3>
                    </div>
                    <div class="booking-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" placeholder="Enter first name">
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" placeholder="Enter last name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" placeholder="guest@email.com">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" placeholder="+1 (555) 123-4567">
                            </div>
                            <div class="form-group">
                                <label>Country</label>
                                <select>
                                    <option>United States</option>
                                    <option>Canada</option>
                                    <option>United Kingdom</option>
                                    <option>Australia</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Check-in Date</label>
                                <input type="date" value="2025-07-15">
                            </div>
                            <div class="form-group">
                                <label>Check-out Date</label>
                                <input type="date" value="2025-07-18">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Adults</label>
                                <select>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                    <option>4</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Children</label>
                                <select>
                                    <option>0</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Room Selection</h3>
                    </div>
                    <div class="room-types">
                        <div class="room-option selected" onclick="selectRoom(this, 'Standard Room', 149)">
                            <div class="room-header">
                                <div class="room-name">Standard Room</div>
                                <div>
                                    <div class="room-price">$149</div>
                                    <div class="room-price-unit">per night</div>
                                </div>
                            </div>
                            <div class="room-features">
                                <span class="room-feature">🛏️ Queen Bed</span>
                                <span class="room-feature">📺 TV</span>
                                <span class="room-feature">🌐 WiFi</span>
                                <span class="room-feature">❄️ AC</span>
                            </div>
                            <div class="room-description">
                                Comfortable standard room with modern amenities and city view.
                            </div>
                            <div class="availability-badge available">15 Available</div>
                        </div>

                        <div class="room-option" onclick="selectRoom(this, 'Deluxe Room', 199)">
                            <div class="room-header">
                                <div class="room-name">Deluxe Room</div>
                                <div>
                                    <div class="room-price">$199</div>
                                    <div class="room-price-unit">per night</div>
                                </div>
                            </div>
                            <div class="room-features">
                                <span class="room-feature">🛏️ King Bed</span>
                                <span class="room-feature">🛋️ Seating Area</span>
                                <span class="room-feature">🌐 WiFi</span>
                                <span class="room-feature">☕ Coffee Maker</span>
                            </div>
                            <div class="room-description">
                                Spacious deluxe room with separate seating area and premium amenities.
                            </div>
                            <div class="availability-badge limited">3 Available</div>
                        </div>

                        <div class="room-option" onclick="selectRoom(this, 'Suite', 299)">
                            <div class="room-header">
                                <div class="room-name">Suite</div>
                                <div>
                                    <div class="room-price">$299</div>
                                    <div class="room-price-unit">per night</div>
                                </div>
                            </div>
                            <div class="room-features">
                                <span class="room-feature">🛏️ King Bed</span>
                                <span class="room-feature">🛋️ Living Room</span>
                                <span class="room-feature">🛁 Jacuzzi</span>
                                <span class="room-feature">🍽️ Kitchenette</span>
                            </div>
                            <div class="room-description">
                                Luxury suite with separate living room, kitchenette, and premium bath.
                            </div>
                            <div class="availability-badge available">7 Available</div>
                        </div>

                        <div class="room-option" onclick="selectRoom(this, 'Presidential Suite', 599)">
                            <div class="room-header">
                                <div class="room-name">Presidential Suite</div>
                                <div>
                                    <div class="room-price">$599</div>
                                    <div class="room-price-unit">per night</div>
                                </div>
                            </div>
                            <div class="room-features">
                                <span class="room-feature">🛏️ King Bed</span>
                                <span class="room-feature">🏠 Full Kitchen</span>
                                <span class="room-feature">🛁 Spa Bath</span>
                                <span class="room-feature">🌆 City View</span>