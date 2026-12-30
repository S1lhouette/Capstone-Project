<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Tourist'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tourist') {
    header("Location: login.php");
    exit();
}


// Fetch booking history for the logged-in user
$userID = $_SESSION['userID'];

// Modified query to also check if user has already rated the trip
$bookingStmt = $dbConn->prepare("
    SELECT 
        ir.tripID, ir.title, ir.duration, ir.city, ir.pricePerPax, 
        b.bookingID, b.startDate, b.endDate, b.status, ir.picture,
        CASE WHEN rr.bookingID IS NOT NULL THEN 1 ELSE 0 END AS has_rated
    FROM Booking b
    JOIN ItineraryRequests ir ON b.tripID = ir.tripID
    LEFT JOIN ratingandreview rr ON rr.bookingID = b.bookingID
    WHERE b.userIDtourist = ?
");


$bookingStmt->bind_param("s", $userID); 
$bookingStmt->execute();
$bookingStmt->bind_result(
    $tripID,
    $title,
    $duration,
    $city,
    $pricePerPax,
    $bookingID,
    $startDate,
    $endDate,
    $status,
    $picture,
    $hasRated
);

$bookingHistory = [];
while ($bookingStmt->fetch()) {
    $bookingHistory[] = [
        'tripID' => $tripID,
        'title' => $title,
        'duration' => $duration,
        'city' => $city,
        'pricePerPax' => $pricePerPax,
        'bookingID' => $bookingID,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'status' => $status,
        'picture' => json_decode($picture, true),
        'hasRated' => $hasRated > 0
    ];
}
$bookingStmt->close();


?>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GoLah!</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<style>

        .container {
            width: 85%;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .tabs {
            display: flex;
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
        }

        .tab {
            flex: 1;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab:hover {
            background: #e9ecef;
        }

        .tab.active {
            background: white;
            color: #3498db;
        }

        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: #3498db;
        }

        .content {
            padding: 30px;
        }

        .booking-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        }

        .booking-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid transparent;
        }

        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .booking-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 2px solid #ffeaa7;
        }

        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
            border: 2px solid #74b9ff;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
            border: 2px solid #00b894;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #ff7675;
        }


        .booking-info {
            padding: 20px;
        }

        .booking-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .booking-location {
            color: #7f8c8d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .booking-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #5a6c7d;
        }

        .booking-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 15px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
            flex: 1;
            justify-content: center;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .day-item {
            margin-bottom: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .day-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .rating-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-top: 20px;
        }

        .rating-stars {
            display: flex;
            gap: 5px;
            margin: 15px 0;
        }

        .star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .star.active,
        .star:hover {
            color: #f39c12;
        }

        .rating-comment {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-family: inherit;
            resize: vertical;
            min-height: 80px;
        }

        .rating-comment:focus {
            outline: none;
            border-color: #3498db;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }

        .empty-state img {
            width: 150px;
            opacity: 0.5;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .tabs {
                flex-direction: column;
            }
            .tab {
                padding: 15px;
                font-size: 0.9rem;
            }

            .tab:hover {
                background: #e9ecef;
                font-weight: 700; /* Make font bolder on hover */
            }
            
            .booking-grid {
                grid-template-columns: 1fr;
            }
            
            .booking-details {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 2rem;
            }

            .header p {
                font-size: 1rem;
            }

        }

        @media (max-width: 380px) {
            .booking-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <br><br><br><br><br><br><br><br>


    <div class="container">
        <div class="header">
            <h1>My Booking History</h1>
            <p>Track your travel adventures and experiences</p>
        </div>

        <div class="tabs">
            <div class="tab active" data-tab="all">All Bookings</div>
            <div class="tab" data-tab="pending">Pending Confirmed</div>
            <div class="tab" data-tab="confirmed">Confirmed</div>
            <div class="tab" data-tab="completed">Completed</div>
            <div class="tab" data-tab="cancelled">Cancelled</div>
        </div>

        <div class="content">
            <div id="bookings-container" class="booking-grid">
                <?php if (!empty($bookingHistory)): ?>
                    <?php foreach ($bookingHistory as $booking): ?>
                        <div class="booking-card" data-status="<?php echo htmlspecialchars($booking['status']); ?>">
                            <div class="booking-image" style="background-image: url('<?php echo htmlspecialchars($booking['picture'][0]); ?>')">
                                <div class="status-badge status-<?php echo htmlspecialchars(strtolower($booking['status'])); ?>" id="statusFilter">
                                    <?php echo htmlspecialchars($booking['status']); ?>
                                </div>
                            </div>
                            <div class="booking-info">
                                <h3 class="booking-title"><?php echo htmlspecialchars($booking['title']); ?></h3>
                                <div class="booking-location">
                                    <span>📍<?php echo htmlspecialchars($booking['city']); ?></span> 
                                </div>
                                <div class="booking-details">
                                    <div class="detail-item">
                                        <span>📅</span> <?php echo htmlspecialchars(date('M d, Y', strtotime($booking['startDate']))); ?>
                                    </div>
                                    <div class="detail-item">
                                        <span>⏱️</span> <?php echo htmlspecialchars($booking['duration']); ?> day(s)
                                    </div>
                                    <div class="detail-item">
                                        <span>💰</span> RM<?php echo htmlspecialchars($booking['pricePerPax']); ?> per pax
                                    </div>
                                </div>
                                <div class="booking-actions">
                                    <button class="btn btn-primary" onclick="viewTripPlan('<?php echo $booking['tripID']; ?>')">
                                        <span>👁️</span> View Trip Plan
                                    </button>
                                    <?php if ($booking['status'] === 'Completed' && !$booking['hasRated']): ?>
                                        <button class="btn btn-secondary" onclick="rateTrip('<?php echo $booking['bookingID']; ?>')">
                                            <span>⭐</span> Rate Trip
                                        </button>
                                    <?php elseif ($booking['status'] === 'Completed' && $booking['hasRated']): ?>
                                        <button class="btn btn-secondary" disabled style="background-color: #d3d3d3; cursor: not-allowed; opacity: 0.7;">
                                            <span>✓</span> Already Rated
                                        </button>
                                    <?php elseif ($booking['status'] === 'Pending'): ?>
                                        <button class="btn btn-secondary" onclick="cancelTrip('<?php echo $booking['bookingID']; ?>')" style="background-color:rgb(246, 4, 4); opacity: 0.7;">
                                            <span></span> Cancel Trip
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    echo "<script>alert('No bookings found. Start your adventure today!'); window.location.href='tourist.php';</script>";
                <?php endif; ?>
            </div>
        </div>
    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tab');
        const bookingCards = document.querySelectorAll('.booking-card');
        const bookingsContainer = document.getElementById('bookings-container');

        function applyFilters() {
            const activeTab = document.querySelector('.tab.active');
            const selectedStatus = activeTab.getAttribute('data-tab'); // 'all', 'pending', 'confirmed', etc.
            let visibleCardsCount = 0;

            bookingCards.forEach(card => {
                const cardStatus = card.getAttribute('data-status').toLowerCase(); // Get status from data-status attribute
                let isVisible = false;

                if (selectedStatus === 'all') {
                    isVisible = true;
                } else {
                    isVisible = (cardStatus === selectedStatus);
                }

                if (isVisible) {
                    card.style.display = ''; // Show the card
                    visibleCardsCount++;
                } else {
                    card.style.display = 'none'; // Hide the card
                }
            });

            // Display empty state if no bookings are found for the selected filter
            const emptyState = document.getElementById('empty-state');
            if (visibleCardsCount === 0) {
                if (!emptyState) { // Create empty state div if it doesn't exist
                    const newEmptyState = document.createElement('div');
                    newEmptyState.id = 'empty-state';
                    newEmptyState.className = 'empty-state';
                    newEmptyState.innerHTML = `
                        <h2>No bookings found for this category.</h2>
                        <p>It seems there are no trips matching your selected filter. Start a new adventure!</p>
                    `;
                    bookingsContainer.appendChild(newEmptyState);
                } else {
                    emptyState.style.display = ''; // Show existing empty state
                }
            } else {
                if (emptyState) {
                    emptyState.style.display = 'none'; // Hide empty state
                }
            }
        }

        // Add event listeners to the tabs
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove 'active' class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                // Add 'active' class to the clicked tab
                this.classList.add('active');
                applyFilters(); // Apply filters based on the new active tab
            });
        });

        // Initial filter application to show all bookings by default
        applyFilters();
    });

    function viewTripPlan(tripID) {
        window.location.href = '/Capstone/Main/tripDetail.php?tripID=' + tripID;
    }

    function rateTrip(bookingID) {
        window.location.href = 'feedback.php?bookingID=' + bookingID;
    }

    function cancelTrip(bookingID) {
        if (!confirm(`Are you sure you want to cancel this trip?`)) return;

          fetch('cancelTrip.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: `bookingID=${bookingID}`
          })
          .then(response => response.json())
          .then(data => {
              if (data.status === "success") {
                  alert("Trip cancel successfully!");
                  location.reload(); // Refresh the page to reflect changes
              } else {
                  alert("Error: " + data.message);
              }
          })
          .catch(error => alert("Request failed!"));
      }
</script>
<br><br>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?> 
</body>
</html>