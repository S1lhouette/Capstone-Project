<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if the user is logged in and has the role of 'Tour Guide'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tour Guide') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

$userID = $_SESSION['userID']; // Retrieve userID from session

$totalTripQuery = "SELECT COUNT(*) AS totalTrip_count FROM itineraryrequests WHERE userID = ?";
$stmt = $dbConn->prepare($totalTripQuery);
if (!$stmt) {
    die("Error preparing totalTripQuery: " . $dbConn->error);
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalTripCount = $row['totalTrip_count'];
$stmt->close();

$totalPendingTripQuery = "SELECT COUNT(*) AS totalPendingTrip_count FROM itineraryrequests WHERE approvalStatus = 'Pending' AND userID = ?";
$stmt = $dbConn->prepare($totalPendingTripQuery);
if (!$stmt) {
    die("Error preparing totalPendingTripQuery: " . $dbConn->error);
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalPendingTripCount = $row['totalPendingTrip_count'];
$stmt->close();

$totalApprovedTripQuery = "SELECT COUNT(*) AS totalApprovedTrip_count FROM itineraryrequests WHERE approvalStatus = 'Approved' AND userID = ?";
$stmt = $dbConn->prepare($totalApprovedTripQuery);
if (!$stmt) {
    die("Error preparing totalApprovedTripQuery: " . $dbConn->error);
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalApprovedTripCount = $row['totalApprovedTrip_count'];
$stmt->close();

$totalBookingsQuery = "SELECT COUNT(*) AS totalBookingsCount
                       FROM booking b
                       JOIN itineraryrequests i ON b.tripID = i.tripID
                       WHERE i.userID = ?
                       AND b.status != 'Cancelled'";
$stmt = $dbConn->prepare($totalBookingsQuery);
if (!$stmt) {
    die("Error preparing totalBookingsQuery: " . $dbConn->error);
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalBookingsCount = $row['totalBookingsCount'];
$stmt->close();

// Corrected totalReviewsQuery
$totalReviewsQuery = "SELECT COUNT(*) AS totalReviewsCount
                      FROM ratingandreview rr
                      JOIN booking b ON rr.bookingID = b.bookingID  
                      JOIN itineraryrequests ir ON b.tripID = ir.tripID -- Join through booking to itineraryrequests
                      WHERE ir.userID = ?"; // Filter by the guide's userID in itineraryrequests
$stmt = $dbConn->prepare($totalReviewsQuery);
if (!$stmt) {
    die("Error preparing totalReviewsQuery: " . $dbConn->error); // Added error check
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalReviewsCount = $row['totalReviewsCount'];
$stmt->close();
?>

<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoLah!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Major+Mono+Display&display=swap" rel="stylesheet">
    <style>
        .manageBooking, .manageTrip, .manageReview {
        font-size: 17px;
            margin: 20px auto;
            display: flex;
            align-items: center; /* Center items vertically */
            border: 1px solid #cccccc52; /* Add border */
            height: 220px; 
            width: 85%; 
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            line-height: 2.2;
            }

            .manageBooking {
                background-color:rgba(215, 195, 182, 0.19);
            }
            
            .manageTrip {
                background-color:rgba(208, 175, 220, 0.16);
            }
            
            .manageReview {
                background-color:rgba(65, 198, 174, 0.18);
            }
            

            /* SVG Icons  */
            .icon-bookings {
            color: #d5bbab;
        }

        .icon-trips {
            color: rgb(208, 175, 220);
        }

        .icon-reviews {
            color: #41c6ae;
        }


        .action-button {
            /* Spacing */
            padding: 6px 15px;
            font-size: 15px;
            /* Appearance */
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer; 
            transition: all 0.5s;
        }

        /* CSS Added */
        .action-button:hover {
            background-color: #0a3dc9;
        }

        .port1 {
            margin-left: 10px;
        }

        .port1 b {
            font-size: 19px;
        }
  </style>

</head>
<body>
<br><br><br><br><br><br><br>

    <!-- Admin Action -->
    <div class="adminAction">  
        <div class="Account">
            <h2 style="margin-left: 7.5%;">Booking</h2>

            <div class="manageBooking">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-bookings"><path d="M2 6h4"/><path d="M2 10h4"/><path d="M2 14h4"/><path d="M2 18h4"/><rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9.5 8h5"/><path d="M9.5 12H16"/><path d="M9.5 16H14"/></svg>                   
                    <p><b>Manage Booking</b></p>
                    <?php if ($totalBookingsCount == 0): ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">No Bookings Found</p>
                    <?php else: ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">Manage <b><?php echo $totalBookingsCount; ?></b> bookings</p>
                    <?php endif; ?> 
                    <button class="action-button" onclick="handleBookingClick(<?php echo $totalBookingsCount; ?>)">Manage Booking</button>
            </div>
            </div>
        </div>

        <div class="Trip">
            <h2 style="margin-left: 7.5%;">Trip</h2>
            <div class="manageTrip">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-trips"><path d="m4.5 8 10.58-5.06a1 1 0 0 1 1.342.488L18.5 8"/><path d="M6 10V8"/><path d="M6 14v1"/><path d="M6 19v2"/><rect x="2" y="8" width="20" height="13" rx="2"/></svg>
                    <p><b>Create New Trips</b></p>
                    <?php if ($totalTripCount > 0): ?>
                        <p style="color: rgba(16, 1, 1, 0.637);"><b><?php echo $totalTripCount; ?></b> trip created</p>                      
                    <?php else: ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">No Trips Found</p>
                    <?php endif; ?> 
                    <button class="action-button" onclick="window.location.href='createTrip.php'">Create Trip</button>
                </div>
          </div>

            <div class="manageTrip">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-trips"><path d="M17.97 9.304A8 8 0 0 0 2 10c0 4.69 4.887 9.562 7.022 11.468"/><path d="M21.378 16.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"/><circle cx="10" cy="10" r="3"/></svg>                                      
                    <p><b>Manage Existing Trip</b></p>
                    <?php if ($totalPendingTripCount > 0): ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">Manage <b><?php echo $totalPendingTripCount; ?></b> pending trips</p>
                    <?php elseif ($totalPendingTripCount == 0 && $totalApprovedTripCount != 0): ?>  
                        <p style="color: rgba(16, 1, 1, 0.637);">Manage <b><?php echo $totalApprovedTripCount; ?></b> approved trips</p>
                    <?php else: ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">No Trips Found</p>
                    <?php endif; ?>  
                    <button class="action-button" onclick="handleTripClick(<?php echo $totalApprovedTripCount; ?>, <?php echo $totalPendingTripCount; ?>)">Manage Trip</button>
            </div>
            </div>
        </div>


        <div class="Attraction">
            <h2 style="margin-left: 7.5%;">Review</h2>
            <div class="manageReview">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-reviews"><path d="m5 19-2 2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2"/><path d="M9 10h6"/><path d="M12 7v6"/><path d="M9 17h6"/></svg>                    
                    <p><b>Trip Ratings</b></p>
                    <?php if ($totalReviewsCount > 0): ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">View <b><?php echo $totalReviewsCount; ?></b> Reviews</p>
                    <?php else: ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">No Ratings Found</p>
                    <?php endif; ?>  
                    <button class="action-button" onclick="handleReviewClick(<?php echo $totalReviewsCount; ?>)">Review Trip</button>
                </div>
          </div>
           
        </div>
    </div>

    <br><br>

<script>
function handleBookingClick(totalBookingsCount) {
    if (totalBookingsCount > 0) {
        window.location.href = '/Capstone/TourGuide/manageBooking.php';
    } else {
        alert('No bookings found.');
    }
}

function handleTripClick(totalApprovedTripCount, totalPendingTripCount) {
    if (totalApprovedTripCount > 0 || totalPendingTripCount > 0) {
        window.location.href = '/Capstone/TourGuide/manageTrip.php';
    } else {
        alert('No trips found.');
    }
}

function handleReviewClick(totalReviewsCount) {
    if (totalReviewsCount > 0) {
        window.location.href = '/Capstone/TourGuide/manageTripRating.php';
    } else {
        alert('No reviews found.');
    }
}
</script>

</body>
</html>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>