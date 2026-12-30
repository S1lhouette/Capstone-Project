<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

/// Get user ID from session
$userID = isset($_SESSION['userID']) ? urldecode($_SESSION['userID']) : '';
error_log("Received userID: '" . $userID . "'");

// Validate userID format
if (empty($userID)) {
    echo "User ID cannot be empty.";
    exit;
}

// New User ID
$userID = preg_replace('/[^A-Za-z0-9]/', '', $userID);

if (!preg_match('/^U\d+$/', $userID)) {
    echo "Invalid user ID format. ID must start with 'U' followed by numbers.";
    exit;
}

$userID = $_SESSION['userID'];
$role = $_SESSION['role'];

// Prevent Admins from deleting their account
if ($role === 'Admin') {
    $_SESSION['errorMessage'] = "Admins are not allowed to delete their account.";
    header("Location: /Capstone/Main/deleteAccount.php");
    exit();
}

    if ($role === 'Tour Guide') {
        // 1. Find trips created by this user (if any)
        $stmt = $dbConn->prepare("SELECT tripID FROM ItineraryRequests WHERE userID = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $result = $stmt->get_result();
        $tripIDs = [];
        while ($row = $result->fetch_assoc()) {
            $tripIDs[] = $row['tripID'];
        }
        $stmt->close();

        foreach ($tripIDs as $tripID) {
            // 2. Delete itinerary items
            $stmt = $dbConn->prepare("DELETE FROM itineraryitems WHERE tripID = ?");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();

            // 3. Delete from favourites
            $stmt = $dbConn->prepare("DELETE FROM favourite WHERE tripID = ?");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();

            // 4. Delete trip ratings
            $stmt = $dbConn->prepare("
                DELETE FROM ratingandreview 
                WHERE bookingID IN (
                    SELECT bookingID FROM booking WHERE tripID = ?
                )
            ");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();

            // 5. Delete bookings for this trip
            $stmt = $dbConn->prepare("DELETE FROM booking WHERE tripID = ?");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();
        }

        // Delete certificate
        $getCertQuery = "SELECT certificate FROM users WHERE userID = ?";
        $stmt = $dbConn->prepare($getCertQuery);
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row && !empty($row['certificate'])) {
            $path = $row['certificate'];  
            $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
                
        // Delete trip pictures
        $getIRPicQuery = "SELECT picture FROM itineraryrequests WHERE tripID = ?";
        $stmt = $dbConn->prepare($getIRPicQuery);
        $stmt->bind_param("s", $tripID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row3 = $result->fetch_assoc();
        $stmt->close();

        if ($row3 && !empty($row3['picture'])) {
            $pictures = json_decode($row3['picture'], true);

            if (is_array($pictures)) {
                foreach ($pictures as $path) {
                    $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;

                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }

        // 8. Delete itineraries created by this guide
        $stmt = $dbConn->prepare("DELETE FROM itineraryrequests WHERE userID = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $stmt->close();

    }else {
        // 1. Find trips created by this user (if any)
        $stmt = $dbConn->prepare("SELECT tripID FROM ItineraryRequests WHERE userID = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $result = $stmt->get_result();
        $tripIDs = [];
        while ($row = $result->fetch_assoc()) {
            $tripIDs[] = $row['tripID'];
        }
        $stmt->close();

        foreach ($tripIDs as $tripID) {
            // 2. Delete itinerary items
            $stmt = $dbConn->prepare("DELETE FROM itineraryitems WHERE tripID = ?");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();

            // 3. Delete from favourites
            $stmt = $dbConn->prepare("DELETE FROM favourite WHERE tripID = ?");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $stmt->close();
        }

        //  Delete itineraries created by this tourist
        $stmt = $dbConn->prepare("DELETE FROM itineraryrequests WHERE userID = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $stmt->close();


        // 1. Delete trip ratings made by this user (if any)
        $stmt = $dbConn->prepare("
            DELETE FROM ratingandreview 
            WHERE bookingID IN (
                SELECT bookingID FROM booking WHERE userIDtourist = ?
            )
        ");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $stmt->close();

        // 2. Delete bookings made by this user (if any)
        $stmt = $dbConn->prepare("DELETE FROM booking WHERE userIDtourist = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $stmt->close();

        // 3. Delete from favourites (if any)
        $stmt = $dbConn->prepare("DELETE FROM favourite WHERE userID = ?");
            $stmt->bind_param("s", $userID);
            $stmt->execute();
            $stmt->close();
    }

    // Delete profile picture
    $getPicQuery = "SELECT profilePicture FROM users WHERE userID = ?";
    $stmt = $dbConn->prepare($getPicQuery);
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $result = $stmt->get_result();
    $row2 = $result->fetch_assoc();
    $stmt->close();

    if ($row2 && !empty($row2['profilePicture'])) {
        $path = $row2['profilePicture'];  // stored as plain string
        $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    // 9. Finally, mark user as deleted
    $stmt = $dbConn->prepare("DELETE FROM users WHERE userID = ?");
    $stmt->bind_param("s", $userID);

if ($stmt->execute()) {
    $stmt->close();
    session_destroy();
    echo "<script>alert('Account deleted successfully.'); window.location.href='/Capstone/Main/login.php';</script>";
    exit();
} else {
    $_SESSION['errorMessage'] = "Failed to delete account. Please try again.";
    header("Location: /Capstone/Main/deleteAccount.php");
    exit();
}
?>
