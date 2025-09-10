<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Reservation System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #2c3e50;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            padding: 0 20px;
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: #e74c3c;
            border-radius: 50%;
            margin-right: 15px;
        }

        .user-details h3 {
            color: white;
            font-size: 16px;
            margin-bottom: 2px;
        }

        .user-details p {
            color: #bdc3c7;
            font-size: 12px;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .nav-link:hover {
            background-color: #34495e;
        }

        .nav-link.active {
            background-color: #3498db;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .header {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #7f8c8d;
        }

        .reservation-form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .room-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }

        .room-type {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .room-type:hover {
            border-color: #3498db;
            box-shadow: 0 2px 8px rgba(52, 152, 219, 0.2);
        }

        .room-type.selected {
            border-color: #3498db;
            background-color: #ebf3fd;
        }

        .room-type h3 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .room-type p {
            color: #7f8c8d;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .room-price {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .back-btn {
            background-color: #95a5a6;
            color: white;
        }

        .back-btn:hover {
            background-color: #7f8c8d;
        }

        .submit-btn {
            background-color: #27ae60;
            color: white;
        }

        .submit-btn:hover {
            background-color: #219a52;
        }

        .hidden {
            display: none;
        }

        .show {
            display: block;
        }
    </style>


 <?php include("includes/db.php"); ?>
   <?php
      if (isset($_POST['reserve'])) {
   
    $name    = $_POST['firstname'];
    $email      = $_POST['email'];
    $phone = $_POST['phone'];
    $checkin = $_POST['checkin'];
    $adults = $_POST['adults'];
    $children =  $_POST['children'];
   

$query = "INSERT INTO `tbl_reservation`(`name`, `email`, `phone`, `check-in/out dates`, `Adults`, `children`) VALUES ('$name','$email','$phone','$checkin','$adults','$children')";

    $result = $conn->query(query: $query);
   if ($result == true) {                                       
        $message = "";
       
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}

// Display message if any
if (isset($_GET['message'])) {
    echo "<div class='alert'>" . htmlspecialchars($_GET['message']) . "</div>";
}
?>




   ?>

</head>
<body>
 



    <div class="sidebar">
        <div class="user-info">
            <div class="user-avatar"></div>
            <div class="user-details">
                <h3>Sarah Williams</h3>
                <p>Hotel Manager</p>
            </div>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link active">📋 Reservations</a>
            </li class="nav-item">
                <a href="#" class="nav-link active">✅ Check-ins</a>
            </li class="nav-item">
                <a href="#" class="nav-link active">📧 Guest Messages</a>
            </li class="nav-item">
                <a href="#" class="nav-link active">📅 Calendar</a>
            </li>
             </li class="nav-item">
                <a href="#" class="nav-link active">📊 Reports & Analytics</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div id="reservations-page">
            <div class="header">
                <h1>Reservations</h1>
                <p>Manage bookings and room availability</p>
                <div class="action-buttons">
                    <button class="btn btn-primary" id="newReservationBtn">
                        + New Reservation
                    </button>
                    <button class="btn btn-secondary">
                        📊 View Reports
                    </button>
                    <button class="btn btn-secondary">
                        📧 Send Updates
                    </button>
                    <button class="btn btn-secondary">
                        🔒 Room Status
                    </button>
                </div>
            </div>
        </div>

        <div id="new-reservation-page" class="reservation-form">
            <h2>New Reservation</h2>
            <form id="reservationForm" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="" name="firstname" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="" name="lastname" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="" name="phone" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="checkIn">Check-in Date *</label>
                        <input type="date" id="" name="checkin" required>
                    </div>
                    <div class="form-group">
                        <label for="checkOut">Check-out Date *</label>
                        <input type="date" id="" name="checkout" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="adults">Adults</label>
                        <select id="" name="adults">
                            <option value="1">1 Adult</option>
                            <option value="2" selected>2 Adults</option>
                            <option value="3">3 Adults</option>
                            <option value="4">4 Adults</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="children">Children</label>
                        <select id="children" name="children">
                            <option value="0" selected>0 Children</option>
                            <option value="1">1 Child</option>
                            <option value="2">2 Children</option>
                            <option value="3">3 Children</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Room Type *</label>
                    <div class="room-types" >
                        <div class="room-type" data-type="standard">
                            <h3>Standard</h3>
                            <p>Comfortable room with basic amenities</p>
                            <div class="room-price">$120/night</div>
                        </div>
                        <div class="room-type" data-type="deluxe">
                            <h3>Deluxe</h3>
                            <p>Spacious room with premium amenities</p>
                            <div class="room-price">$180/night</div>
                        </div>
                        <div class="room-type" data-type="suite">
                            <h3>Suite</h3>
                            <p>Large suite with separate living area</p>
                            <div class="room-price">$280/night</div>
                        </div>
                        <div class="room-type" data-type="presidential">
                            <h3>Presidential</h3>
                            <p>Luxury suite with exclusive amenities</p>
                            <div class="room-price">$500/night</div>
                        </div>
                    </div>
                    <input type="hidden" id="roomType" name="roomType" required>
                </div>

                <div class="form-group">
                    <label for="specialRequests">Special Requests</label>
                    <textarea id="specialRequests" name="specialRequests" rows="3" placeholder="Any special requirements or requests..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn back-btn" id="backBtn">Back</button>
                    <button type="submit" name="reserve" class="btn submit-btn">Create Reservation</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Get DOM elements
        const newReservationBtn = document.getElementById('newReservationBtn');
        const backBtn = document.getElementById('backBtn');
        const reservationsPage = document.getElementById('reservations-page');
        const newReservationPage = document.getElementById('new-reservation-page');
        const roomTypes = document.querySelectorAll('.room-type');
        const roomTypeInput = document.getElementById('roomType');
        const reservationForm = document.getElementById('reservationForm');

        // Show new reservation form
        newReservationBtn.addEventListener('click', function() {
            reservationsPage.classList.add('hidden');
            newReservationPage.classList.remove('hidden');
            newReservationPage.classList.add('show');
        });

        // Go back to reservations page
        backBtn.addEventListener('click', function() {
            newReservationPage.classList.remove('show');
            newReservationPage.classList.add('hidden');
            reservationsPage.classList.remove('hidden');
        });
in the { $POST}
        // Handle room type selection
        roomTypes.forEach(function(roomType) {
            roomType.addEventListener('click', function() {
                // Remove selected class from all room types
                roomTypes.forEach(function(rt) {
                    rt.classList.remove('selected');
                });
               
                // Add selected class to clicked room type
                this.classList.add('selected');
                
                // Set the hidden input value
                roomTypeInput.value = this.dataset.type;
            });
        });

        // Handle form submission
        reservationForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            // Check if room type is selected
            if (!roomTypeInput.value) {
                alert('Please select a room type.');
                return;
            }
            
            // Get form data
            const formData = new FormData(this);
            const reservationData = {};
            
            for (let [key, value] of formData.entries()) {
                reservationData[key] = value;
            }
            
            // Show success message (in real app, this would submit to server)
            alert('Reservation created successfully!\n\nGuest: ' + reservationData.firstName + ' ' + reservationData.lastName + '\nRoom Type: ' + reservationData.roomType.charAt(0).toUpperCase() + reservationData.roomType.slice(1) + '\nCheck-in: ' + reservationData.checkIn + '\nCheck-out: ' + reservationData.checkOut);
            
            // Reset form and go back
            this.reset();
            roomTypes.forEach(function(rt) {
                rt.classList.remove('selected');
            });
            roomTypeInput.value = '';
            
            newReservationPage.classList.remove('show');
            newReservationPage.classList.add('hidden');
            reservationsPage.classList.remove('hidden');
        });

        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('checkIn').min = today;
        document.getElementById('checkOut').min = today;

        // Update checkout minimum date when checkin changes
        document.getElementById('checkIn').addEventListener('change', function() {
            document.getElementById('checkOut').min = this.value;
        });
    </script>
</body>
</html>
