<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if the user is logged in and has the role of 'Tour Guide'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tour Guide') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// ✅ Get tripID to edit
// Fetch itinerary request by ID 
$tripID = isset($_GET['tripID']) ? $_GET['tripID'] : '';
if (empty($tripID)) {  
    echo "Invalid trip ID.";
    exit();
}

// ✅ Fetch main trip data
$stmt = $dbConn->prepare("SELECT * FROM ItineraryRequests WHERE tripID = ?");
$stmt->bind_param("s", $tripID);
$stmt->execute();
$result = $stmt->get_result();
$trip = $result->fetch_assoc();
$stmt->close();

if (!$trip) {
    echo "Trip not found.";
    exit();
}

// Decode old pictures
$existing_pictures = json_decode($trip['picture'], true);

// ✅ Fetch itinerary items
$retrievedItems = [];
$stmt = $dbConn->prepare("SELECT dayLabel, activityText, time, location, description 
                          FROM ItineraryItems 
                          WHERE tripID = ? ORDER BY position ASC");
$stmt->bind_param("s", $tripID);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $retrievedItems[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link rel="stylesheet" href="/Capstone/Main/trip.css">
    <style>
      /* Make time input clock icon white */
      input[type="time"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
      }
    </style>
    
</head>

<body>

<!-- header -->
<?php include '../Main/header.php'; ?>



<main>
  <div class="login-box" style= "width: 1000px;">
    <p>Trip Form</p>
    <form action="updateTrip.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="final_image_list" id="final_image_list">
        <input type="hidden" name="tripID" value="<?php echo htmlspecialchars($tripID); ?>">
        <div class="title-box">
      <!-- Trip Name -->
      <div class="user-box" style="flex: 1;">
        <input type="text" id="trip_name" name="trip_name" value="<?php echo htmlspecialchars($trip['title']); ?>" required>
        <label for="trip_name">Trip Name</label>
      </div>

      <!-- State Dropdown -->
      <div class="user-box" style="flex: 1;">
        <label for="state" style="color: #fff; position: relative; top: -10px;">State</label>
        <select id="language" name="state" required>
          <option value="" disabled selected>-- Select State --</option>
          <?php
            $states = ["Johor","Kedah","Kelantan","Melaka","Negeri Sembilan","Pahang",
                       "Penang","Perak","Perlis","Sabah","Sarawak","Klang Valley",
                       "Terengganu","Labuan"];
            foreach ($states as $state) {
              $selected = ($trip['city'] === $state) ? 'selected' : '';
              echo "<option value='$state' $selected>$state</option>";
            }
            ?>
        </select>
      </div>
      </div>


        <label for="description" style="color: #fff; position: relative; top: -10px;">Description</label>
        <textarea id="description" name="trip_description" rows="4" required
            style="width: 100%; background: transparent; color: white; border: 1px solid white; margin-bottom: 10px;"><?php echo htmlspecialchars($trip['description']); ?></textarea>  
 
        <!-- Upload Photos -->
        <label for="files" style="color: #fff; position: relative; margin-top: 0px">Images</label>

        <div id="preview-box">
        <div class="file-upload-box">
            <input type="file" id="files" name="trip_images[]" multiple accept="image/*">
            <label for="files" class="custom-file-label" id="choose-images-label">Choose Images</label>
        </div>

        <!-- Control buttons appear if images exist -->
        <div id="control-buttons" style="display: <?php echo (!empty($existing_pictures) ? 'block' : 'none'); ?>;">
            <button id="add-btn" class="control-btn" type="button">➕</button>
            <button id="delete-btn" class="control-btn" type="button">🗑️</button>
        </div>

        <!-- Where thumbnails go -->
        <div id="scroll-container">
            <div id="result">
            <?php
            // ✅ Render OLD images with data-path!
            if (!empty($existing_pictures)) {
                foreach ($existing_pictures as $pic) {
                    echo '<div class="image-wrapper">';
                    echo '<input type="checkbox" class="delete-checkbox" style="display: none;">';
                    echo '<img src="' . htmlspecialchars($pic) . '" class="thumbnail" data-path="' . htmlspecialchars($pic) . '">';
                    echo '</div>';
                }
            }
            ?>
            </div>
        </div>

        <!-- Confirm delete -->
        <button id="confirm-delete" type="button" style="display: none;">Confirm Delete</button>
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
               value="<?php echo htmlspecialchars($trip['duration']); ?>"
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
      value="<?php echo htmlspecialchars($trip['pricePerPax']); ?>"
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
               value="<?php echo htmlspecialchars($trip['pax']); ?>"
               required>
        <label for="max_participants">Maximum Participants</label>
      </div>

      
      </div>

      <br><hr><br>

      <div style="display:flex; justify-content: space-between; margin-bottom:20px;">
        <div>
          <h4>Itinerary</h4>
        </div>
      </div>

    <!-- Container for All Sections -->
    <div id="sectionContainer">

    <?php foreach ($retrievedItems as $index => $item) { ?>
        <div style="display: flex; gap: 20px; border: 1px solid white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">

        <!-- Number label -->
        <div style="color: white; font-size: 20px; font-weight: bold; min-width: 24px;">
            <?php echo ($index + 1); ?>
        </div>

        <!-- Main content split into left and right columns -->
        <div style="display: flex; flex: 1; gap: 20px; flex-wrap: wrap;">

            <!-- LEFT: Activity, Description, Location -->
            <div style="flex: 1; min-width: 250px;">
            <div class="user-box">
                <input type="text" name="activity_name[]" value="<?php echo htmlspecialchars($item['activityText'] ?? ''); ?>" required>
                <label>Activity</label>
            </div>

            <label for="description" style="color: #fff; position: relative; top: -10px;">Description</label>
            <textarea name="description[]" rows="4" required
                style="width: 100%; background: transparent; color: white; border: 1px solid white; margin-bottom: 10px;"><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>

            <div class="user-box">
                <input type="text" name="location[]" value="<?php echo htmlspecialchars($item['location'] ?? ''); ?>" required>
                <label>Location</label>
            </div>
            </div>

            <!-- RIGHT: Day and Time -->
            <div class="user-box" style="flex: 1; min-width: 250px; margin-top: 16px;">
            <div class="itinery-box">
                <label for="state" style="color: #fff; position: relative; top: -10px;">Day</label>
                <button type="button" class="delete-itinerary-btn">Delete</button>
            </div>

            <!-- Day dropdown -->
            <?php
            $dayNumber = isset($item['dayLabel']) ? str_replace("Day ", "", $item['dayLabel']) : '';
            $currentValue = !empty($dayNumber) ? "Day $dayNumber" : '';
            ?>
            <select id="language" name="day[]" data-original="<?php echo htmlspecialchars($currentValue); ?>" required>
            <option value="" disabled <?php echo empty($currentValue) ? 'selected' : ''; ?>>-- Select Day --</option>
            <?php 
                for ($d = 1; $d <= 10; $d++) {
                    $val = "Day $d";
                    $selected = ($val == $currentValue) ? 'selected' : '';
                    echo "<option value=\"$val\" $selected>$val</option>";
                }
            ?>
            </select>

            <!-- Time -->
            <?php
            $time = isset($item['time']) ? str_replace(".", ":", $item['time']) : '';
            ?>
            <div style="margin-top: 10px;">
                <label for="time_start" style="color: #fff; position: relative; top: -10px;">Time</label><br>
                <input type="time" name="time_start[]" value="<?php echo htmlspecialchars($time); ?>" required>
            </div>
            </div>

        </div>

        </div>
    <?php } ?>

    </div>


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
              <label for="time_start" style="color: #fff; position: relative; top: -10px;">Time</label><br>
              <input type="time" name="time_start[]" required>
            </div>
          </div>
        </div>
        
      </div>
      </template>
        
    <div class="button-row">

      <!-- Submit Button in the center -->
      <div class="submit-box">
        <button id="submitBtn" class="login-btn" type="submit">
          <span></span>
          <span></span>
          <span></span>
          <span></span>
          Save Changes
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

<script src="editTrip.js"></script>
<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

</body>
</html>
