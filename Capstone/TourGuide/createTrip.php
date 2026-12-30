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

  // ✅ Server-side validation for images
  if (!isset($_FILES['trip_images']) || count($_FILES['trip_images']['name']) < 3) {
    echo "<script>
      alert('Please upload at least 3 images!');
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

  // Get main trip data from form
  $userID = $_SESSION['userID']; 
  $trip_name = $_POST['trip_name'];
  $state = $_POST['state'];
  $tripdescription = $_POST['trip_description'];
  $price = $_POST['price'];
  $duration = $_POST['duration'];
  $max_participants = $_POST['max_participants'];
  $title = $trip_name;
  $pax = $max_participants;
  

  // Ensure files are uploaded
  if (isset($_FILES['trip_images']) && count($_FILES['trip_images']['name']) > 0) {
      $uploaded_paths = [];
      $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Capstone/uploads/trip_images/';
      $web_dir = '/Capstone/uploads/trip_images/';


      // Create directory if it doesn't exist
      if (!file_exists($upload_dir)) {
          mkdir($upload_dir, 0777, true);
      }

      // Loop through each uploaded file
      foreach ($_FILES['trip_images']['tmp_name'] as $index => $tmp_name) {
          if ($_FILES['trip_images']['error'][$index] === UPLOAD_ERR_OK) {
              $originalName = basename($_FILES['trip_images']['name'][$index]);
              $extension = pathinfo($originalName, PATHINFO_EXTENSION);
              $uniqueName = 'trip_' . uniqid() . '.' . $extension;
              $targetPath = $upload_dir . $uniqueName;

              // Move uploaded file to target directory
              if (move_uploaded_file($tmp_name, $targetPath)) {
                  // Save web-accessible path for database
                  $uploaded_paths[] = $web_dir . $uniqueName;
              }
          }
      }

      // Encode array of image paths as JSON string for DB
      $picture = json_encode($uploaded_paths);

  } else {
      // No images uploaded: save empty JSON array
      $picture = json_encode([]);
  }


  // Insert into ItineraryRequests
  $stmt = $dbConn->prepare("INSERT INTO itineraryrequests 
                            (userID, duration, city, pax, picture, title, pricePerPax, description, approvalStatus)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
  $stmt->bind_param("sissssss", $userID, $duration, $state, $pax, $picture, $title, $price, $tripdescription);
  $stmt->execute();
  $stmt->close();

  // Get the tripID that was just inserted
  $stmt = $dbConn->prepare("SELECT tripID FROM itineraryrequests WHERE userID = ? AND title = ? AND description = ? ORDER BY requestTime DESC LIMIT 1");
  $stmt->bind_param("sss", $userID, $title, $tripdescription);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $tripID = $row['tripID'];
  $stmt->close();

  // Handle itinerary items from form (arrays)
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
      $position = $i + 1; // Add position field based on array order

      $stmt = $dbConn->prepare("INSERT INTO itineraryitems 
                              (tripID, dayLabel, activityText, time, location, description, position)
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("ssssssi", $tripID, $day, $activity, $time, $loc, $desc, $position);
      $stmt->execute();
      $stmt->close();
  }
  echo "<script>
          alert('Form created successfully! Returning to your home page...');
          window.location.href = '/Capstone/TourGuide/tourGuide.php';
        </script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link rel="stylesheet" href="/Capstone/Main/trip.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      /* Make time input clock icon white */
      input[type="time"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
      }

      input:-webkit-autofill,
      input:-webkit-autofill:hover, 
      input:-webkit-autofill:focus,
      input:-webkit-autofill:active {
          transition: background-color 5000s ease-in-out 0s;
          -webkit-text-fill-color: #fff !important;
          box-shadow: 0 0 0px 1000px transparent inset;
      }
    </style>

    
</head>

<body>

<!-- header -->
<?php include '../Main/header.php'; ?>



<main>
  <div class="login-box" style= "width: 1000px;">
    <p>Trip Form</p>
    <form id="trip-form" action="createTrip.php" method="POST" enctype="multipart/form-data">
        <div class="title-box">
      <!-- Trip Name -->
      <div class="user-box" style="flex: 1;">
        <input type="text" id="trip_name" name="trip_name" required>
        <label for="trip_name">Trip Name</label>
      </div>

      <!-- State Dropdown -->
      <div class="user-box" style="flex: 1;">
        <label for="state" style="color: #fff; position: relative; top: -10px;">State</label>
        <select id="language" name="state" required>
          <option value="" disabled selected>-- Select State --</option>
          <option value="Johor">Johor</option>
          <option value="Kedah">Kedah</option>
          <option value="Kelantan">Kelantan</option>
          <option value="Malacca">Malacca</option>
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


        <label for="description" style="color: #fff; position: relative; top: -10px;">Description</label>
        <textarea id="description" name="trip_description" rows="4" required
            style="width: 100%; background: transparent; color: white; border: 1px solid white; margin-bottom: 10px;"></textarea>  
 

      <!-- Upload Photos -->
      <label for="images" style="color: #fff; position: relative; margin-top: 0px">Images</label>
        <div id="preview-box">
        <div class="file-upload-box">
          <input type="file" id="files" name="trip_images[]" multiple accept="image/*">
          <label for="files" class="custom-file-label" id="choose-images-label">Choose Images</label>
        </div>

        <!-- Buttons appear after first upload -->
        <div id="control-buttons" style="display: none;">
          <button id="add-btn" type="button" class="control-btn">➕</button>
          <button id="delete-btn" type="button" class="control-btn">🗑️</button>
        </div>

        <div id="scroll-container">
          <div id="result">           
          </div>
        </div>

          <button id="confirm-delete" type="button">Confirm Delete</button>
        </div>


      <div class="title-box">
      <!-- duration -->
      <div class="user-box" style="flex: 1;">
        <input type="number" 
               id="duration" 
               name="duration" 
               min="1" 
               onkeypress="return event.charCode >= 48 && event.charCode <= 57"
               oninput="validity.valid||(value='');"
               required>
        <label for="duration">Duration (Days)</label>      
      </div>

      <!-- empty space -->
      <div style="flex: 1;"></div>
    </div>
      <div class="title-box">

      <!-- Price and Participants -->
      <div class="user-box" style="flex: 1;">
        <input type="number" id="price" name="price" min="0" step="0.01" 
        onkeypress="
        return (
          (event.charCode >= 48 && event.charCode <= 57) 
          || (event.charCode == 46 && this.value.indexOf('.') === -1)
        );
      "
      oninput="
        // Clear if invalid per min/step
        if (!validity.valid) { value = ''; return; }
        // Remove leading zeros except when starting with '0.'
        if (/^0[0-9]/.test(value)) { value = value.replace(/^0+/, ''); }
        // If value is zero, clear
        if (parseFloat(value) <= 0) { value = ''; }
      "
      required >
        <label for="price">Price per Person (MYR)</label>
      </div>
      <div class="user-box" style="flex: 1;">
        <input type="number" 
               id="max_participants" 
               name="max_participants" 
               min="1" 
               onkeypress="return event.charCode >= 48 && event.charCode <= 57"
               oninput="validity.valid||(value='');"
               required>
        <label for="max_participants">Maximum Participants</label>
      </div>

      
      </div>

      <br><hr><br>

      <div style="display:flex; justify-content: space-between; margin-bottom:20px;">
        <div>
          <h4>Itinerary</h4>
        </div>
        <!-- <div class="add-button">
          <p>Add button</p>
        </div> -->
      </div>

      <!-- Container for All Sections -->
    <div id="sectionContainer"></div>
     <template id="tripSectionTemplate" >
      <div style="display: flex; gap: 20px; border: 1px solid white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        
        <!-- Number label -->
        <div style="color: white; font-size: 20px; font-weight: bold; min-width: 24px;">
          1
        </div>
        <!-- Main content split into left and right columns -->
        <div style="display: flex; flex: 1; gap: 20px; flex-wrap: wrap;">

          <!-- LEFT: Activity, Description, Location -->
          <div style="flex: 1; min-width: 250px;">
            <div class="user-box">
              <input type="text" name="activity_name[]" required>
              <label>Activity</label>
            </div>

            <label for="description" style="color: #fff; position: relative; top: -10px;">Description</label>
            <textarea name="description[]" rows="4" required
              style="width: 100%; background: transparent; color: white; border: 1px solid white; margin-bottom: 10px;"></textarea>

            <div class="user-box">
              <input type="text" name="location[]" required>
              <label>Location</label>
            </div>
          </div>

          <!-- RIGHT: Day and Time -->
          <div class="user-box" style="flex: 1; min-width: 250px; margin-top: 16px;">
            <div class="itinery-box">
              <label for="state" style="color: #fff; position: relative; top: -10px;">Day</label>
              <button type="button" class="delete-itinerary-btn">Delete</button>
            </div>

            <select id="language" name="day[]" required>
              <option value="" disabled selected>-- Select Day --</option>           
            </select>

            
            <div style="margin-top: 10px;">
              <!-- <div class="time-wrapper"> -->
              <label for="time_start" style="color: #fff; position: relative; top: -10px;">Time</label><br>
              <input type="time" name="time_start[]" required>
              <!-- </div> -->
            </div>
          </div>
        </div>
        
      </div>
      </template>
       
    <div class="button-row">
      <!-- ✅ Add the hidden flag input INSIDE the form but OUTSIDE the preview box -->
    <input type="hidden" name="custom-upload-flag" value="true">

      <!-- Submit Button in the center -->
      <div class="submit-box">
        <button id="submitBtn" class="login-btn" type="submit">
          <span></span>
          <span></span>
          <span></span>
          <span></span>
          Create Trip
        </button>
      </div>

      <!-- Add Button at the right -->
      <div class="add-button">
        <p>ADD +</p>
      </div>

    </div>
    </form>
  </div>
</main>

<script src="createTrip.js"></script>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

</body>
</html>

