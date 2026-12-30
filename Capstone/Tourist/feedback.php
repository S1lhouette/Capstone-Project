<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  // Include database connection

// Check if bookingID is provided in the URL
if (!isset($_GET['bookingID'])) {
    $_SESSION['feedback_error'] = "No booking selected. Please booking a trip to provide feedback.";
    header("Location: /Capstone/Tourist/bookingHistory.php");
    exit();
}

$bookingID = isset($_GET['bookingID']) ? trim($_GET['bookingID']) : '';

if (empty($bookingID)) {
    $_SESSION['feedback_error'] = "Invalid booking.";
    header("Location: /Capstone/Tourist/bookingHistory.php");
    exit();
}

// Step 1: Get tripID from Booking
$tripIDQuery = $dbConn->prepare("SELECT tripID FROM booking WHERE bookingID = ?");
$tripIDQuery->bind_param("s", $bookingID);
$tripIDQuery->execute();
$tripIDQuery->bind_result($tripID);

if (!$tripIDQuery->fetch()) {
    $_SESSION['feedback_error'] = "Booking not found.";
    $tripIDQuery->close();
    header("Location: /Capstone/Tourist/bookingHistory.php");
    exit();
}
$tripIDQuery->close();

// Step 2: Get trip and guide details
$tripStmt = $dbConn->prepare("
    SELECT 
        ir.title,
        u.username AS guideName
    FROM itineraryrequests ir
    JOIN Users u ON ir.userID = u.userID
    WHERE ir.tripID = ?
");
$tripStmt->bind_param("s", $tripID);
$tripStmt->execute();
$tripStmt->bind_result($tripTitle, $guideName);

if (!$tripStmt->fetch()) {
    $_SESSION['feedback_error'] = "Trip not found.";
    $tripStmt->close();
    header("Location: /Capstone/Tourist/bookingHistory.php");
    exit();
}
$tripStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoLah!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Josefin+Slab:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>

<style>
.feedback-container {
  max-width: 800px;
  margin: 40px auto;
  padding: 30px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 0 20px rgba(0,0,0,0.1);
  width: 100%;
  margin: 40px auto;
}

h1 {
  text-align: center;
  color: #333;
  margin-bottom: 20px;
  font-size: 2.5em;
  letter-spacing: 1px;
}

.form-group {
  margin-bottom: 25px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #444;
  font-size: 1.1em;
}

input[type="text"],
textarea {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e1e1e1;
  border-radius: 8px;
  font-size: 16px;
  transition: all 0.3s ease;
}

input[type="text"]:focus,
textarea:focus {
  border-color: #4CAF50;
  outline: none;
  box-shadow: 0 0 5px rgba(76,175,80,0.2);
}

.rating {
  display: flex;
  flex-direction: row-reverse;
  gap: 10px;
  justify-content: center;
  margin: 15px 0;
}

.rating input {
  display: none;
}

.rating label {
  cursor: pointer;
  font-size: 40px;
  color: #ddd;
  transition: all 0.2s ease;
}

.rating input:checked ~ label {
  color: #FFD700;
  text-shadow: 0 0 10px rgba(255,215,0,0.5);
}

.rating label:hover,
.rating label:hover ~ label {
  color: #FFD700;
  transform: scale(1.1);
}

.submit-btn {
  background-color: #4CAF50;
  color: white;
  padding: 15px 30px;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  font-size: 18px;
  display: block;
  margin: 30px auto;
  transition: all 0.3s ease;
  text-transform: uppercase;
  letter-spacing: 1.4px;
  font-weight: 600;
}

.submit-btn:hover {
  background-color: #45a049;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(76,175,80,0.3);
}

/* Add these new styles for better spacing and visual hierarchy */
main {
  background-color: #f9f9f9;
  min-height: 100vh;
  padding: 150px 20px;
}

textarea {
  min-height: 120px;
  resize: vertical;
}

/* Add success message styling */
.center-success-message {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 70vh;
  animation: fadeInBg 1s;
}

@keyframes fadeInBg {
  from { opacity: 0; }
  to { opacity: 1; }
}

.success-message {
  background: linear-gradient(120deg, #e8f5e9 60%, #c8e6c9 100%);
  color: #256029;
  padding: 40px 50px;
  border-radius: 18px;
  text-align: center;
  font-size: 2.2em;
  max-width: 500px;
  box-shadow: 0 8px 32px rgba(60, 118, 61, 0.15), 0 1.5px 8px rgba(60, 118, 61, 0.08);
  font-weight: 700;
  margin: 0 auto;
  letter-spacing: 1px;
  animation: popIn 0.7s cubic-bezier(.68,-0.55,.27,1.55);
}

@keyframes popIn {
  0% { transform: scale(0.8); opacity: 0; }
  80% { transform: scale(1.05); opacity: 1; }
  100% { transform: scale(1); }
}

.success-message .icon {
  font-size: 2.5em;
  margin-bottom: 18px;
  display: block;
  animation: bounceIn 0.8s;
}

@keyframes bounceIn {
  0% { transform: scale(0.5); opacity: 0; }
  60% { transform: scale(1.2); opacity: 1; }
  100% { transform: scale(1); }
}

.back-home-btn {
  display: inline-block;
  margin-top: 28px;
  padding: 10px 25px;
  background: #4CAF50;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 1em;
  text-decoration: none;
  font-weight: 600;
  letter-spacing: 1.3px;
  cursor: pointer;
  transition: background 0.2s, transform 0.15s;
}

.back-home-btn:hover {
  background: #388e3c;
  transform: translateY(-2px);
}

/* Add error message styling */
.error-message {
  background-color: #f2dede;
  color: #a94442;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 20px;
  text-align: center;
}
</style>

<body>
<!-- Placeholder for header -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>

<main>
  <h1>Feedback</h1>
  
  <?php if (isset($_SESSION['feedback_success'])): ?>
    <div class="center-success-message">
      <div class="success-message">
        <span class="icon">🎉</span>
        <?php 
          echo $_SESSION['feedback_success']; 
          unset($_SESSION['feedback_success']);
        ?>
        <br><br>
        <a href="/Capstone/Tourist/bookingHistory.php" class="back-home-btn">Back to Bookings</a>
      </div>
    </div>
  <?php else: ?>
    <div class="feedback-container">
      <?php
        if (isset($_SESSION['feedback_error'])) {
            echo '<div class="error-message">' . $_SESSION['feedback_error'] . '</div>';
            unset($_SESSION['feedback_error']);
        }
      ?>
      <form action="processFeedback.php" method="POST" onsubmit="return confirm('Submit your feedback?');">
        <!-- Hidden input for tripID -->
        <input type="hidden" name="bookingID" value="<?= htmlspecialchars($bookingID) ?>">
        <input type="hidden" name="guideName" value="<?= htmlspecialchars($guideName) ?>">
        
        <div class="form-group">
          <label for="tripName">Trip Name:</label>
          <p><strong><?= htmlspecialchars($tripTitle) ?></strong> by <?= htmlspecialchars($guideName) ?></p>
        </div>

        <div class="form-group">
          <label>Trip Rating:</label>
          <div class="rating" aria-label="Trip Rating">
            <input type="radio" id="tripstar5" name="triprating" value="5" required>
            <label for="tripstar5">★</label>
            <input type="radio" id="tripstar4" name="triprating" value="4">
            <label for="tripstar4">★</label>
            <input type="radio" id="tripstar3" name="triprating" value="3">
            <label for="tripstar3">★</label>
            <input type="radio" id="tripstar2" name="triprating" value="2">
            <label for="tripstar2">★</label>
            <input type="radio" id="tripstar1" name="triprating" value="1">
            <label for="tripstar1">★</label>
          </div>
        </div>

        <div class="form-group">
          <label>Tour Guide Rating:</label>
          <div class="rating" aria-label="Guide Rating">
            <input type="radio" id="guidestar5" name="guiderating" value="5" required>
            <label for="guidestar5">★</label>
            <input type="radio" id="guidestar4" name="guiderating" value="4">
            <label for="guidestar4">★</label>
            <input type="radio" id="guidestar3" name="guiderating" value="3">
            <label for="guidestar3">★</label>
            <input type="radio" id="guidestar2" name="guiderating" value="2">
            <label for="guidestar2">★</label>
            <input type="radio" id="guidestar1" name="guiderating" value="1">
            <label for="guidestar1">★</label>
          </div>
        </div>

        <div class="form-group">
          <label for="tripFeedback">Trip Feedback:</label>
          <textarea id="tripFeedback" name="tripFeedback" rows="4" required minlength="10"></textarea>
        </div>

        <div class="form-group">
          <label for="guideFeedback">Tour Guide Feedback (Optional):</label>
          <textarea id="guideFeedback" name="guideFeedback" rows="4"></textarea>
        </div>

        <button type="submit" class="submit-btn">Submit Feedback</button>
      </form>
    </div>
  <?php endif; ?>
</main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?> 

</body>
</html>

