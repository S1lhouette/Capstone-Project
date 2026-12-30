<?php
    // echo "<pre>";
    // echo "------ DEBUG: POST ------\n";
    // print_r($_POST);

    // echo "\n------ DEBUG: FILES ------\n";
    // print_r($_FILES);

    // echo "</pre>";
    // exit();

    session_start();
    include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

    if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tour Guide') {
        header("Location: /Capstone/Main/login.php");
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ✅ Server-side validation for main fields
    if (
        empty($_POST['trip_name']) ||
        empty($_POST['state']) ||
        empty($_POST['trip_description']) ||
        empty($_POST['duration']) || $_POST['duration'] <= 0 ||
        empty($_POST['price']) || $_POST['price'] <= 0 ||
        empty($_POST['max_participants']) || $_POST['max_participants'] <= 0
    ) {
        echo "<script>
        alert('Please fill in all trip details!');
        window.history.back();
        </script>";
        exit();
    }

    // ✅ Server-side validation for images: old kept + new uploaded
    $final_kept = json_decode($_POST['final_image_list'], true);
    $final_kept = is_array($final_kept) ? $final_kept : [];
    $new_uploaded_count = isset($_FILES['trip_images']['name']) ? count($_FILES['trip_images']['name']) : 0;

    $total_images = count($final_kept) + $new_uploaded_count;

    if ($total_images < 3) {
        echo "<script>
        alert('Please ensure you have at least 3 images!');
        window.history.back();
        </script>";
        exit();
}

    // Optional: check duration matches last day
    $days = $_POST['day'];
    if (is_array($days)) {
        $maxDay = 0;
        foreach ($days as $day) {
        $num = intval(str_replace('Day ', '', $day));
        if ($num > $maxDay) {
            $maxDay = $num;
        }
        }
        if ($maxDay < intval($_POST['duration'])) {
        echo "<script>
        alert('Your itinerary must cover all days up to the entered duration.');
        window.history.back();
        </script>";
        exit();
        }
    }

    $userID = $_SESSION['userID'];
    $tripID = $_POST['tripID']; // must be in the form

    // your same form data
    $trip_name = $_POST['trip_name'];
    $state = $_POST['state'];
    $tripdescription = $_POST['trip_description'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $max_participants = $_POST['max_participants'];
    $title = $trip_name;
    $pax = $max_participants;

    // 1️⃣ Get current images from DB
    $stmt = $dbConn->prepare("SELECT picture FROM ItineraryRequests WHERE tripID = ? AND userID = ?");
    $stmt->bind_param("ss", $tripID, $userID);
    $stmt->execute();
    $stmt->bind_result($existing_picture);
    $stmt->fetch();
    $stmt->close();

    // 2️⃣ Decode existing list
    $existing_pictures = json_decode($existing_picture, true);

    // 3️⃣ Get final kept images from hidden input
    $final_kept = json_decode($_POST['final_image_list'], true);  // e.g. ["path1", "path2"]

    if (!is_array($final_kept)) {
        $final_kept = [];
    }

    // 4️⃣ Delete removed old images (in DB but not in kept list)
    $removed = array_diff($existing_pictures ?? [], $final_kept);
    foreach ($removed as $old) {
        $full = $_SERVER['DOCUMENT_ROOT'] . $old;
        if (file_exists($full)) {
            unlink($full);
        }
    }

    // 5️⃣ Handle newly uploaded files
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Capstone/uploads/trip_images/';
    $web_dir = '/Capstone/uploads/trip_images/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $new_uploaded = [];
    if (isset($_FILES['trip_images']) && count($_FILES['trip_images']['name']) > 0 && $_FILES['trip_images']['error'][0] !== UPLOAD_ERR_NO_FILE) {
        foreach ($_FILES['trip_images']['tmp_name'] as $index => $tmp_name) {
            if ($_FILES['trip_images']['error'][$index] === UPLOAD_ERR_OK) {
                $originalName = basename($_FILES['trip_images']['name'][$index]);
                $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                $uniqueName = 'trip_' . uniqid() . '.' . $extension;
                $targetPath = $upload_dir . $uniqueName;
                if (move_uploaded_file($tmp_name, $targetPath)) {
                    $new_uploaded[] = $web_dir . $uniqueName;
                }
            }
        }
    }

    // 6️⃣ Combine final kept + new uploaded
    $final_picture_list = array_merge($final_kept, $new_uploaded);

    // 7️⃣ Encode JSON for DB
    $picture = json_encode($final_picture_list);

    // 8️⃣ Update main request (including new picture list)
    $stmt = $dbConn->prepare("UPDATE ItineraryRequests 
        SET duration = ?, city = ?, pax = ?, picture = ?, title = ?, pricePerPax = ?, description = ?, approvalStatus = 'Pending'
        WHERE tripID = ? AND userID = ?");
    $stmt->bind_param("isissdsss", $duration, $state, $pax, $picture, $title, $price, $tripdescription, $tripID, $userID);
    $stmt->execute();
    $stmt->close();

    // Remove old itinerary items
    $stmt = $dbConn->prepare("DELETE FROM ItineraryItems WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $stmt->close();

    // Insert updated items
    $activity_names = $_POST['activity_name'];
    $activity_descriptions = $_POST['description'];
    $locations = $_POST['location'];
    $days = $_POST['day'];
    $times = $_POST['time_start'];

    for ($i = 0; $i < count($activity_names); $i++) {
        $activity = $dbConn->real_escape_string($activity_names[$i]);
        $desc = $dbConn->real_escape_string($activity_descriptions[$i]);
        $loc = $dbConn->real_escape_string($locations[$i]);
        $day = $dbConn->real_escape_string($days[$i]);
        $time = $dbConn->real_escape_string($times[$i]);

        $stmt = $dbConn->prepare("INSERT INTO ItineraryItems (tripID, dayLabel, activityText, time, location, description)
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $tripID, $day, $activity, $time, $loc, $desc);
        $stmt->execute();
        $stmt->close();
    }

    echo "<script>
            alert('Trip updated successfully!');
            window.location.href = '/Capstone/TourGuide/manageTrip.php';
            </script>";
    exit();
    }
?>>
