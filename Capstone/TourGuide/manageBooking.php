<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Tour Guide'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tour Guide') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

$userID = $_SESSION['userID'];

// Prepare the query
$bookingStmt = $dbConn->prepare("
    SELECT 
        b.bookingID,
        ut.username AS touristName,
        ut.email,
        ir.city,
        ir.duration,
        (b.adultNum + b.elderlyNum + b.childNum) AS pax,
        ir.title,
        ir.pricePerPax,
        b.status,
        b.startDate,
        b.endDate
    FROM 
        booking b
    JOIN 
        Users ut ON b.userIDtourist = ut.userID
    JOIN 
        itineraryrequests ir ON b.tripID = ir.tripID
    WHERE 
        ir.userID = ?
");

// Bind & execute
$bookingStmt->bind_param("s", $userID);
$bookingStmt->execute();
$bookingStmt->bind_result($bookingID, $touristName, $touristEmail, $city, $duration, $pax, $title, $pricePerPax, $status, $startDate, $endDate);

// Collect results
$bookings = [];
while ($bookingStmt->fetch()) {
    $bookings[] = [
        'bookingID' => $bookingID,
        'touristName' => $touristName,
        'email' => $touristEmail,
        'city' => $city,
        'duration' => $duration,
        'pax' => $pax,
        'title' => $title,
        'pricePerPax' => $pricePerPax,
        'status' => $status,
        'startDate' => $startDate,
        'endDate' => $endDate
    ];
}
$bookingStmt->close();
?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GoLah!</title>
    <style>
         .filters {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .filter-group {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group label {
            font-weight: 600;
            color: #495057;
        }

        .filter-group select{
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        .trips-container {
            padding: 30px;
        }

        .trip-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 5px solid #157f27;
        }

        .trip-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .trip-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .trip-title {
            font-size: 1.3em;
            font-weight: bold;
            color: #2c3e50;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            background: #d4edda;   
            color: #155724;       
            border: 1px solid #c3e6cb; 
        }

        .trip-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-icon {
            width: 20px;
            height: 20px;
            color: #3498db;
        }

        .detail-label {
            font-weight: 600;
            color: #495057;
        }

        .detail-value {
            color: #212529;
        }

        .trip-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background: #28a745;
            color: white;
        }

        .btn-edit:hover {
            background: #218838;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
             margin-bottom: 12%;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            font-size: 1.5em;
        }

        
        @media (max-width: 880px) {
        .empty-state {
                margin-bottom: 30%;
            }
        }  

        @media (max-width: 768px) {
            .trips-container {
                font-size: smaller;
            }
            .filters{
                margin-top: -6% ;
            }
            .empty-state {
                margin-bottom: 55%;
            }
        }

        @media (max-width: 580px) {
        .filters{
            margin-top:-8.5%;
            }
        }

        @media (max-width: 468px) {
            .filter-group {
                font-size: 15px;
            }

            .trips-container {
                font-size: smaller;
            }
        }

         @media (max-width: 400px) {
        .filters{
            margin-top:-12%;
            }
        }
    </style>
</head>
<body>
    <br><br><br><br><br><br><br><br>

     <div class="filters">
            <div class="filter-group">
                <label for="statusFilter">Filter by:</label>
                <select id="statusFilter">
                    <option value="Pending" selected>Pending Only</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Completed">Completed</option>
                </select>
                
                <label for="stateFilter">State:</label>
                <select id="stateFilter">
                    <option value="all">All States</option>
                    <option value="Johor">Johor</option>
                    <option value="Kedah">Kedah</option>
                    <option value="Kelantan">Kelantan</option>
                    <option value="Melaka">Melaka</option>
                    <option value="Negeri Sembilan">Negeri Sembilan</option>
                    <option value="Pahang">Pahang</option>
                    <option value="Penang">Penang</option>
                    <option value="Perak">Perak</option>
                    <option value="Perlis">Perlis</option>
                    <option value="Sabah">Sabah</option>
                    <option value="Sarawak">Sarawak</option>
                    <option value="Klang Valley">Klang Valley</option>
                    <option value="Terengganu">Terengganu</option>
                    <option value="Labuan">Labuan</option>
                </select>

            </div>
        </div>

        <div class="trips-container">
            <?php if (count($bookings) > 0): ?>
                <?php foreach ($bookings as $booking): ?>
                    <div class="trip-card" data-status="<?= htmlspecialchars($booking['status']) ?>" data-city="<?= htmlspecialchars($booking['city']) ?>">
                        <div class="trip-header">
                            <div class="trip-title"><?= htmlspecialchars($booking['title']) ?></div>
                            <div class="status-badge">
                            <?php 
                                    if ($booking['status'] == 'Pending') {
                                        echo '⏳ Pending Approval';
                                    } elseif ($booking['status'] == 'Confirmed') {
                                        echo '🔒 Confirmed';
                                    } elseif ($booking['status'] == 'Completed') {
                                        echo '✅ Completed';
                                    }
                                ?>
                            </div>
                        </div>

                        <div class="trip-details">
                            <div class="detail-item">
                                <span class="detail-icon">👤</span>
                                <span class="detail-label">Booking by:</span>
                                <span class="detail-value"><?= htmlspecialchars($booking['touristName']) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">📍</span>
                                <span class="detail-label">Destination:</span>
                                <span class="detail-value"><?= htmlspecialchars($booking['city']) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">⏱</span>
                                <span class="detail-label">Duration:</span>
                                <span class="detail-value"><?= htmlspecialchars($booking['duration']) ?> days</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">📅</span>
                                <span class="detail-label">Start Date:</span>
                                <span class="detail-value"><?= htmlspecialchars(date('M j, Y', strtotime($booking['startDate']))) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">📅</span>
                                <span class="detail-label">End Date:</span>
                                <span class="detail-value"><?= htmlspecialchars(date('M j, Y', strtotime($booking['endDate']))) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">👥</span>
                                <span class="detail-label">Pax:</span>
                                <span class="detail-value"><?= htmlspecialchars($booking['pax']) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">👥</span>
                                <span class="detail-label">Price Per Pax (RM): </span>
                                <span class="detail-value"><?= htmlspecialchars($booking['pricePerPax']) ?></span>
                            </div>
                        </div>

                        <div class="trip-actions">
                            <?php if ($booking['status'] == 'Pending'): ?>
                                <button class="btn btn-edit" onclick="updateStatus('<?= $booking['bookingID'] ?>', 'Confirmed', '<?= addslashes($booking['email']) ?>', '<?= addslashes($booking['touristName']) ?>', '<?= htmlspecialchars(addslashes($booking['title'])) ?>')">Approve</button>
                                <button class="btn btn-delete" onclick="updateStatus('<?= $booking['bookingID'] ?>', 'Cancelled', '<?= addslashes($booking['email']) ?>', '<?= addslashes($booking['touristName']) ?>', '<?= htmlspecialchars(addslashes($booking['title'])) ?>')">Reject</button>
                            <?php elseif ($booking['status'] == 'Confirmed'): ?>
                                <button class="btn btn-edit" onclick="updateStatus('<?= $booking['bookingID'] ?>', 'Completed', '<?= addslashes($booking['email']) ?>', '<?= addslashes($booking['touristName']) ?>', '<?= htmlspecialchars(addslashes($booking['title'])) ?>')">Completed</button>
                            <?php endif; ?>
                           
                        </div>
                    </div>
                <?php endforeach; ?>

                <div id="noTripsMessage" class="empty-state" style="display: none;">
                    <h3>No matching booking found</h3>
                    <p>Try adjusting the filters above.</p>
                </div>

                <?php else: ?>
                    <script>
                        alert('No bookings found. You will be redirected to the main page.');
                        window.location.href = '/Capstone/TourGuide/tourguide.php'; // adjust this URL to your main page
                    </script>
                <?php endif; ?>

            </div>

            <br><br>
</body>
</html>


<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

<script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusFilter = document.getElementById('statusFilter');
            const stateFilter = document.getElementById('stateFilter');
            const tripCards = document.querySelectorAll('.trip-card');

            function applyFilters() {
                const selectedStatus = statusFilter.value;
                const selectedState = stateFilter.value;
                let visibleCardsCount = 0;

                tripCards.forEach(card => {
                    const cardStatus = card.getAttribute('data-status');
                    const cardCity = card.getAttribute('data-city');

                    const statusMatch = (cardStatus === selectedStatus); 
                    const stateMatch = (selectedState === 'all' || cardCity === selectedState);

                    if (statusMatch && stateMatch) {
                        card.style.display = ''; // Show the card
                        visibleCardsCount++;
                    } else {
                        card.style.display = 'none'; // Hide the card
                    }
                });

                    // Show/hide the empty state message
                    const noTripsMessage = document.getElementById('noTripsMessage');
                    if (visibleCardsCount === 0) {
                        noTripsMessage.style.display = 'block';
                    } else {
                        noTripsMessage.style.display = 'none';
                    }
            }

            // Add event listeners to the filters
            statusFilter.addEventListener('change', applyFilters);
            stateFilter.addEventListener('change', applyFilters);

            // Initial filter application to show only pending requests
            applyFilters();
        });

        function sendEmail(email, username, subject, body) { 
          fetch('/Capstone/Admin/adminSendEmail.php', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
              },
              body: `email=${encodeURIComponent(email)}&username=${encodeURIComponent(username)}&subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`
          })
          .then(response => response.json())
          .then(data => {
              if (data.status === "success") {
                  console.log("Email sent successfully!");
              } else {
                  console.error("Error sending email: " + data.message);
              }
          })
          .catch(error => console.error("Request failed: " + error));
      }


        function updateStatus(bookingID, newStatus, email, username, title) {
            let actionWord;
            if (newStatus === 'Confirmed') {
                actionWord = 'confirm';
            } else if (newStatus === 'Cancelled') {
                actionWord = 'cancel';
            } else if (newStatus === 'Completed') {
                actionWord = 'mark as completed for';
            } else {
                actionWord = 'update the status for ';
            }

            if (confirm('Are you sure you want to ' + actionWord + ' this booking?')) {
                fetch('updateBookingStatus.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `bookingID=${encodeURIComponent(bookingID)}&status=${encodeURIComponent(newStatus)}`
                })
                .then(response => response.json())
                .then(data => {
                if (data.status === "success") {
                    alert("Booking status updated successfully!");
                    const subject = "Booking Status Update";
                    let body;
                    if (newStatus === 'Completed') {
                    body = `Dear ${username},\n\nYour booking for the trip, <strong>${title}</strong> has been marked as completed. We hope you had a wonderful experience!\n\nBest regards,\nGo Lah! Team`;
                    } else {
                    body = `Dear ${username},\n\nYour booking for the trip, <strong>${title}</strong> has been ${newStatus.toLowerCase()}.\n\nThank you for choosing us.\n\nBest regards,\nGo Lah! Team`;
                    }
                    sendEmail(email, username, subject, body); 
                    location.reload(); // Refresh the page to reflect changes
                } else {
                    alert("Error: " + data.message);
                }
                })
                .catch(error => {
                    console.error(error);
                    alert('An error occurred.');
                });
            }
        }


    </script>