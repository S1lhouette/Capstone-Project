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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userID = $_POST['userID'];

    // Check if the user is a Tour Guide
    $stmt = $dbConn->prepare("SELECT role FROM Users WHERE userID = ?");
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $stmt->bind_result($role);
    $stmt->fetch();
    $stmt->close();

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
        $getIRPicQuery = "SELECT picture FROM itineraryrequests WHERE userID = ?";
        $stmt = $dbConn->prepare($getIRPicQuery);
        $stmt->bind_param("s", $userID);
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
        echo "Account deleted successfully.";
    } else {
        echo "<script>alert('Error deleting user.'); window.location.href='/Capstone/Admin/manageUser.php';</script>";
    }
    $stmt->close();
} 
?>