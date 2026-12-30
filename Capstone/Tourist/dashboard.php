<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

$userID = $_SESSION['userID'] ?? null;

// Check if the user is logged in and has the role of 'Tourist'
if (!isset($_SESSION['userID']) || 
    $_SESSION['userID'] !== $userID || 
    $_SESSION['role'] !== 'Tourist') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Fetch tourist data
$query = "SELECT username, email, countryCode, phoneNum, bio, profilePicture FROM users WHERE userID = ? AND role = 'Tourist'";
$stmt = $dbConn->prepare($query);
if (!$stmt) {
    die("Error preparing tourist query: " . $dbConn->error); // Added error check
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$tourist = $result->fetch_assoc();
$stmt->close();

if (!$tourist) {
    echo "Tourist not found.";
    exit;
}

// Handle profile picture path
$profilePicPath = '/Capstone/Image/tourist.png'; // Default
if (!empty($tourist['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $tourist['profilePicture'])) {
    $profilePicPath = htmlspecialchars($tourist['profilePicture']);
}

// Fetch trips made by this tourist
$tourQuery = "SELECT tripID, title, city, startDate, endDate FROM ItineraryRequests WHERE userID = ?";
$tourStmt = $dbConn->prepare($tourQuery);
if (!$tourStmt) {
    die("Error preparing tour query: " . $dbConn->error); // Added error check
}
$tourStmt->bind_param("s", $userID);
$tourStmt->execute();
$tourResult = $tourStmt->get_result();
$tours = $tourResult->fetch_all(MYSQLI_ASSOC);
$tourStmt->close();

// Fetch trips favourited by this tourist
$favouriteQuery = "SELECT f.tripID, ir.title, ir.city, ir.startDate, ir.endDate, u.role, ir.picture
                   FROM favourite f
                   JOIN itineraryrequests ir ON f.tripID = ir.tripID
                   JOIN users u ON u.userID = ir.userID
                   WHERE f.userID = ?";
$favouriteStmt = $dbConn->prepare($favouriteQuery);
if (!$favouriteStmt) {
    die("Error preparing favourite query: " . $dbConn->error); // Added error check
}
$favouriteStmt->bind_param("s", $userID);
$favouriteStmt->execute();
$favouriteResult = $favouriteStmt->get_result();
$favourites = $favouriteResult->fetch_all(MYSQLI_ASSOC);
$favouriteStmt->close();

// Fetch reviews written by this tourist 
$reviewQuery = "SELECT
                    r.tourguiderating,
                    r.tourguidereview,
                    u.username AS guideUsername,
                    ir.title,
                    ir.tripID
                FROM
                    ratingandreview r
                JOIN
                    booking b ON r.bookingID = b.bookingID      -- Link review to booking
                JOIN
                    ItineraryRequests ir ON b.tripID = ir.tripID -- Link booking to itinerary
                JOIN
                    Users u ON ir.userID = u.userID AND u.role = 'Tour Guide' -- Link itinerary's userID (which is the guide's ID) to Users, and ensure it's a guide
                WHERE
                    b.userIDtourist = ?";  // Changed from r.userID to b.userID since the booking table should have the tourist's userID
                    
$reviewStmt = $dbConn->prepare($reviewQuery);
if (!$reviewStmt) {
     echo "Error preparing review query: " . $dbConn->error;
     exit;
}
$reviewStmt->bind_param("s", $userID);
$reviewStmt->execute();
$reviewResult = $reviewStmt->get_result();
$reviews = $reviewResult->fetch_all(MYSQLI_ASSOC);
$reviewStmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GoLah!</title>
  <link rel="stylesheet" href="/Capstone/TourGuide/profile.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-container {
        margin-top: 120px;
    }
  </style>
</head>
<body>
    <br><br><br>

  <?php include '../Main/header.php'; ?>

  <main class="profile-container" style="width: 80%;">
    <div class="left-panel">
      <div class="profile-pic">
         <img src="<?= $profilePicPath ?>" alt="Profile Picture" />
      </div>
      <div class="bio-section">
        <h3>Bio</h3>
        <?php if (empty($tourist['bio'])): ?>
          <p class="bio-text text-center font-italic">No bio available.</p>
        <?php else: ?>
          <p class="bio-text" style="text-align: justify;"><?= htmlspecialchars($tourist['bio']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="right-panel">
      <h2 class="guide-name"><?= htmlspecialchars($tourist['username']) ?></h2>

      <div class="tabs">
        <button class="tab active" data-tab="about">About</button>
        <button class="tab" data-tab="tour">My Trips</button>
        <button class="tab" data-tab="favourite">Favourite Trips</button>
        <button class="tab" data-tab="reviews">Reviews</button>
      </div>

      <div class="tab-content" id="about-tab">
        <h4>Personal Details</h4>
        <p><strong>Name:</strong> <?= htmlspecialchars($tourist['username']) ?></p>
        <br>
        <h4>Contact Information</h4>
        <p><strong>Phone:</strong> <?= htmlspecialchars($tourist['countryCode']) ?><?= htmlspecialchars($tourist['phoneNum']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($tourist['email']) ?></p>
      </div>

      <div class="tab-content hidden" id="tour-tab">
        <h4>My Trips</h4>
        <div class="tour-cards">
          <?php if (!empty($tours)): ?>
            <?php foreach ($tours as $tour): ?>
              <div class="tour-card">
                <div class="tour-image"><img src="/Capstone/Image/Sky.avif" style="height: 100%;"></div>
                <div class="tour-info">
                  <p><strong><?= htmlspecialchars($tour['title']) ?></strong></p>
                  <p><?= htmlspecialchars($tour['city']) ?> (<?= $tour['startDate'] ?> to <?= $tour['endDate'] ?>)</p>
                  <a class="view-btn" href="/Capstone/Main/tripDetail.php?tripID=<?= $tour['tripID'] ?>">View More</a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No trips available.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="tab-content hidden" id="favourite-tab">
        <h4>Favourite Trips</h4>
        <div class="tour-cards">
          <?php if (!empty($favourites)): ?>
            <?php foreach ($favourites as $favourite): ?>
              <div class="tour-card">
                    <div class="tour-image">
                        <?php if ($favourite['role'] === 'Tourist'): ?>
                            <img src="/Capstone/Image/Sky.avif" style="height: 100%;">
                        <?php else: ?>
                            <?php $imagePaths = json_decode($favourite['picture'], true);  ?>
                            <?php if (!empty($imagePaths)): ?>
                                <img src="<?php echo htmlspecialchars($imagePaths[0]); ?>" style="height: 100%; width: 100%;">
                            <?php else: ?>
                                <img src="/Capstone/Image/Sky.avif" style="height: 100%;">
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <div class="tour-info">
                  <p><strong><?= htmlspecialchars($favourite['title']) ?></strong></p>
                  <a class="view-btn" href="/Capstone/Main/tripDetail.php?tripID=<?= $favourite['tripID'] ?>">View More</a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No favourite trips available.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="tab-content hidden" id="reviews-tab">
        <h4>Reviews You've Given</h4>
        <div class="review-list">
          <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
              <div class="review-card">
                <div class="review-header">
                  <strong>To: <?= htmlspecialchars($review['guideUsername']) ?> - <a href="/Capstone/Main/tripDetail.php?tripID=<?= $review['tripID'] ?>"><?= htmlspecialchars($review['title'])?></a></strong>
                  <span class="review-stars">
                    <?= str_repeat("⭐", $review['tourguiderating']) ?>
                  </span>
                </div>
                <p class="review-text"><?= htmlspecialchars($review['tourguidereview']) ?></p>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p>You have not given any reviews yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
  <script src="/Capstone/TourGuide/profile.js"></script>
</body>
</html>