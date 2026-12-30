<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Admin'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

$userID = $_SESSION['userID']; // Retrieve userID from session

// Fetch the pending user count
$pendingUserQuery = "SELECT COUNT(*) AS pendingUser_count FROM users WHERE approvalStatus = 'Pending'";
$stmt = $dbConn->prepare($pendingUserQuery);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$pendingUserCount = $row['pendingUser_count'];
$stmt->close(); // Close statement after use

// Fetch the total user count
$totalUserQuery = "SELECT COUNT(*) AS totalUser_count FROM users WHERE approvalStatus IN ('Approved', 'Pending')";
$stmt = $dbConn->prepare($totalUserQuery);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalUserCount = $row['totalUser_count'];
$stmt->close(); // Close statement after use

// Fetch the pending trip count
$pendingTripQuery = "SELECT COUNT(*) AS pendingTrip_count FROM itineraryrequests WHERE approvalStatus = 'Pending'";
$stmt = $dbConn->prepare($pendingTripQuery);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$pendingTripCount = $row['pendingTrip_count'];
$stmt->close(); // Close statement after use

// Fetch the total APPROVED trip count
$totalTripQuery = "SELECT COUNT(*) AS totalTrip_count
FROM itineraryrequests ir
JOIN Users u ON ir.userID = u.userID
WHERE ir.approvalStatus = 'Approved'
  AND u.role = 'Tour Guide';";
$stmt = $dbConn->prepare($totalTripQuery);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalTripCount = $row['totalTrip_count'];
$stmt->close(); // Close statement after use

// Fetch the total attraction spot count
$totalSpotQuery = "SELECT COUNT(*) AS totalSpot_count FROM attractionspot";
$stmt = $dbConn->prepare($totalSpotQuery);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$totalSpotCount = $row['totalSpot_count'];
$stmt->close(); // Close statement after use
?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GoLah!</title>
  <style>
        .manageUser, .manageTrip, .manageAttraction {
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

            .manageUser {
                background-color: #d1e7f855;
            }
            
            .manageTrip {
                background-color: #17b86216;
            }
            
            .manageAttraction {
                background-color: #9652c417;
            }
            

            /* SVG Icons  */
            .icon-users {
            color: #0e69e0;
            }

            .icon-trips {
                color: #2ab46a;
            }

            .icon-attraction {
                color: #8c0ee0;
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

        @media (max-width: 768px) {
            .manageUser, .manageTrip, .manageAttraction{
                font-size: 15px;
                height: 200px; 
            }

            .details p{
                margin-bottom: 4%;
                font-size: 14px;
            }

            .action-button {
                padding: 5px 10px;
                font-size: 14px;
            }

            .Account{
                margin-top: -7%;
            }
        }

        @media (max-width: 468px) {
            .Account{
                margin-top: -13.5%;
            }}
  </style>
    
</head>
<body>
    <br><br><br><br><br><br><br><br>


    <!-- Admin Action -->
    <div class="adminAction">
        <div class="Account">
            <h2 style="margin-left: 7.7%;"><b>Account</b></h2>
            <div class="manageUser">
                <div class="details">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon-users"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 4.55a8 8 0 0 1 6 14.9m0 -4.45v5h5" /><path d="M5.63 7.16l0 .01" /><path d="M4.06 11l0 .01" /><path d="M4.63 15.1l0 .01" /><path d="M7.16 18.37l0 .01" /><path d="M11 19.94l0 .01" /></svg>              <p><b>Approve Guides</b></p>
                    <p style="color: rgba(16, 1, 1, 0.637);"><b><?php echo $pendingUserCount; ?></b> awaiting approval</p>
                    <button class="action-button" onclick="handleApproveClick(<?php echo $pendingUserCount; ?>)">Approve Guides</button>
                </div>
          </div>

            <div class="manageUser">
                <div class="details">
                    <svg xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon-users"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                    <p><b>Manage User</b></p>
                    <p style="color: rgba(16, 1, 1, 0.637);">Review all <b><?php echo $totalUserCount; ?></b> users</p>
                    <button class="action-button"><a onclick="location.href='/Capstone/Admin/manageUser.php'">Manage User</button>
            </div>
            </div>
        </div>
        
        <div class="Trip">
            <h2 style="margin-left: 7.7%;"><b>Trip</b></h2>
            <div class="manageTrip">
                <div class="details"> 
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class= "icon-trips"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.972 11.291a9 9 0 1 0 -8.322 9.686" /><path d="M3.6 9h16.8" /><path d="M3.6 15h8.9" /><path d="M11.5 3a17 17 0 0 0 0 18" /><path d="M12.5 3a16.986 16.986 0 0 1 2.578 9.018" /><path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879z" /><path d="M19 18v.01" /></svg>                    
                    <p><b>Approve & Manage Trips</b></p>
                    <?php if ($pendingTripCount > 0): ?>
                        <p style="color: rgba(16, 1, 1, 0.637);"><b><?php echo $pendingTripCount; ?></b> awaiting approval</p>
                    <?php else: ?>
                        <p style="color: rgba(16, 1, 1, 0.637);">Review all <b><?php echo $totalTripCount; ?></b> trips</p>
                    <?php endif; ?>
                    <button class="action-button"><a onclick="location.href='/Capstone/Admin/approveTrip.php'">Approve & Manage Trips</button>
                </div>
          </div>

        </div>

        <div class="Attraction">
            <h2 style="margin-left: 7.7%;"><b>Attraction Spot</b></h2>
            <div class="manageAttraction">
                <div class="details">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon-attraction"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" /></svg>                    
                    <p><b>Add Attraction Spots</b></p>
                    <p style="color: rgba(16, 1, 1, 0.637);"> Add new attraction spots to the platform</p>
                    <button class="action-button"><a onclick="location.href='/Capstone/Admin/addAttractionSpot.php'">+ Add Attraction</button>
                </div>
          </div>

            <div class="manageAttraction">
                <div class="details">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class=" icon-attraction"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.475 13.551a5.001 5.001 0 0 0 -6.475 .449v-9a5 5 0 0 1 7 0a5 5 0 0 0 7 0v5" /><path d="M5 21v-7" /><path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z" /></svg>                    
                    <p><b>Manage Attraction Spots</b></p>
                    <p style="color: rgba(16, 1, 1, 0.637);">Review all <b><?php echo $totalSpotCount; ?></b> trips</p>
                    <button class="action-button"><a onclick="location.href='/Capstone/Admin/manageAttractionSpot.php'">Manage Attraction Spots</button>
            </div>
            </div>
        </div>
    </div>

    <br><br><br>
</body>
</html>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

<script>
function handleApproveClick(pendingCount) {
    if (pendingCount > 0) {
        window.location.href = '/Capstone/Admin/approveUser.php';
    } else {
        alert('No pending users to approve.');
    }
}
</script>
