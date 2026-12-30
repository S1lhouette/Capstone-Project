<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Get userID from URL
$userID = isset($_GET['userID']) ? urldecode($_GET['userID']) : '';
error_log("Received userID: '" . $userID . "'");

if (empty($userID) || !preg_match('/^U\d+$/', $userID)) {
    echo "Invalid user ID format. ID must start with 'U' followed by numbers.";
    exit;
}

// Fetch tour guide data
$query = "SELECT username, email, phoneNum, bio, languagesSpoken, deliverTourAt, profilePicture, certificate
          FROM Users
          WHERE userID = ? AND role = 'Tour Guide' AND approvalStatus = 'Approved'";
$stmt = $dbConn->prepare($query);
if (!$stmt) {
    echo "Error preparing guide query: " . $dbConn->error;
    exit;
}
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$guide = $result->fetch_assoc();
$stmt->close();

if (!$guide) {
    echo "Tour guide not found.";
    exit;
}

// Convert SET fields to arrays
$languages = explode(',', $guide['languagesSpoken']);
$locations = explode(',', $guide['deliverTourAt']);

// Fetch tours for the guide (as userID in ItineraryRequests.userID)
$tourQuery = "SELECT tripID, title, city, startDate, endDate, picture
              FROM ItineraryRequests
              WHERE userID = ? AND approvalStatus = 'Approved'"; // Only approved tours
$tourStmt = $dbConn->prepare($tourQuery);
if (!$tourStmt) {
    echo "Error preparing tour query: " . $dbConn->error;
    exit;
}
$tourStmt->bind_param("s", $userID);
$tourStmt->execute();
$tourResult = $tourStmt->get_result();
$tours = $tourResult->fetch_all(MYSQLI_ASSOC);
$tourStmt->close();

// Fetch reviews for the guide, joining through booking
$reviewQuery = "SELECT
                    r.tourGuideRating,
                    r.tourGuideReview,
                    u.username AS guideUsername,
                    t.username AS touristUsername,
                    ir.title,
                    ir.tripID
                FROM
                    ratingandreview r
                JOIN
                    booking b ON r.bookingID = b.bookingID      
                JOIN
                    ItineraryRequests ir ON b.tripID = ir.tripID 
                JOIN
                    Users u ON ir.userID = u.userID AND u.role = 'Tour Guide' 
                JOIN
                  Users t ON b.userIDtourist = t.userID
                WHERE
                    ir.userID = ?";  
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

// Fetch average rating
$avgRatingQuery = "SELECT AVG(tourguiderating) AS averageRating
                   FROM ratingandreview r
                   JOIN booking b ON r.bookingID = b.bookingID
                   JOIN itineraryrequests ir ON b.tripID = ir.tripID
                   WHERE ir.userID = ?";
$avgRatingStmt = $dbConn->prepare($avgRatingQuery);
if (!$avgRatingStmt) {
    echo "Error preparing average rating query: " . $dbConn->error;
    exit;
}
$avgRatingStmt->bind_param("s", $userID);
$avgRatingStmt->execute();
$avgRatingResult = $avgRatingStmt->get_result();
$avgRatingRow = $avgRatingResult->fetch_assoc();
$averageRating = round($avgRatingRow['averageRating'], 1); // rounded to 1 decimal
$avgRatingStmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GoLah! - Tour Guide Profile</title>
  <link rel="stylesheet" href="/Capstone/TourGuide/profile.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .profile-container {
        margin-top: 80px;
        margin-bottom: 50px;
        max-width: 80%;
    }
    </style>
</head>
<body>

  <?php include '../Main/header.php'; ?>

  <main>
    <div class="profile-container">
      <div class="left-panel">
        <div class="profile-pic">
          <?php if (!empty($guide['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $guide['profilePicture'])): ?>
            <img src="<?= htmlspecialchars($guide['profilePicture']) ?>" alt="Profile Picture" />
          <?php else: ?>
            <img src="/Capstone/Image/tourGuide.png" alt="Profile Picture" />
          <?php endif; ?>
        </div>
        <div class="bio-section">
          <h3>Bio</h3>
          <?php if (empty($guide['bio'])): ?>
            <p class="bio-text text-center font-italic">No bio available.</p>
          <?php else: ?>
            <p class="bio-text" style="text-align: justify;"><?= htmlspecialchars($guide['bio']) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <div class="right-panel">
        <h2 class="guide-name"><?= htmlspecialchars($guide['username']) ?></h2>

        <div class="rating">
          <span>
            Rating:
            <?php
              // Calculate review count for guide
              $reviewCount = count($reviews);
              // Display stars based on average rating with decimal
              $fullStars = floor($averageRating);
              $decimal = $averageRating - $fullStars;
              $showPartialStar = $decimal > 0;
              // Full stars
              for ($i = 0; $i < $fullStars; $i++) {
                  echo '<span class="star filled">★</span>';
              }
              // Partial star
              if ($showPartialStar) {
                  $percentage = round($decimal * 100);
                  // FIX: Removed the extra ">" after % in style attribute
                  echo '<span class="star partial" style="--percentage: ' . $percentage . '%"></span>';
                  $i++;
              }
              // Empty stars
              for (; $i < 5; $i++) {
                  echo '<span class="star empty">★</span>';
              }
              // Average and review count
              echo ' <span class="rating-text">' . ($averageRating ? $averageRating : '0') . '/5</span>';
              echo ' <span class="review-count">(' . $reviewCount . ' reviews)</span>';
            ?>
          </span>
        </div>

        <div class="tabs">
          <button class="tab active" data-tab="about">About</button>
          <button class="tab" data-tab="cert">Certificates</button>
          <button class="tab" data-tab="tour">Tour</button>
          <button class="tab" data-tab="reviews">Reviews</button>
          
        </div>

        <div class="tab-content" id="about-tab">
          <h4>Personal Details</h4>
          <p><strong>Name:</strong> <?= htmlspecialchars($guide['username']) ?></p>
          <p><strong>Languages:</strong> <?= implode(', ', $languages) ?></p>
          <br>
          <h4>Contact Information</h4>
          <p><strong>Phone:</strong> +60<?= htmlspecialchars($guide['phoneNum']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($guide['email']) ?></p>
          <br>
          <h4>Delivers Tour At</h4>
          <ul class="locations">
            <?php foreach ($locations as $loc): ?>
              <li><?= htmlspecialchars($loc) ?></li>
            <?php endforeach; ?>
          </ul>
          
        </div>

        <div class="tab-content" id="cert-tab">
              <h4>Certificate</h4>
          <?php if (!empty($guide['phoneNum'])): ?>
                      <div class="input-group">
                       <?php $certLink = '/Capstone/Admin/view_certificate.php?file=' . urlencode(basename($guide['certificate'])); ?>
                      <iframe src="<?php echo $certLink; ?>" width="100%" height="500px" style="border:1px solid #ccc;"></iframe>
                      
                      </div>

                    <?php endif; ?>
        </div>

        <div class="tab-content hidden" id="tour-tab">
          <h4>Tour Plan</h4>
          <div class="tour-cards">
            <?php if (!empty($tours)): ?>
              <?php foreach ($tours as $tour): ?>
                <div class="tour-card">
                  <div class="tour-image">
                    <?php $imagePaths = json_decode($tour['picture'], true);  ?>
                    <?php if (!empty($imagePaths)): ?>
                      <img src="<?php echo htmlspecialchars($imagePaths[0]); ?>" style="height: 100%; width: 100%;" alt="Tour Image">
                    <?php else: ?>
                      <img src="/Capstone/Image/Sky.avif" style="height: 100%;">
                    <?php endif; ?>
                  </div>
                
                  <div class="tour-info">
                    <p><strong><?= htmlspecialchars($tour['title']) ?></strong></p>
                    <p><?= htmlspecialchars($tour['city']) ?></p>
                    <a class="view-btn" href="/Capstone/Main/tripDetail.php?tripID=<?= $tour['tripID'] ?>">View More</a>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No tours available.</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="tab-content hidden" id="reviews-tab">
          <h4>Reviews from Tourists</h4>
          <div class="review-list">
            <?php if (!empty($reviews)): ?>
              <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                  <div class="review-header">
                    <strong><?= htmlspecialchars($review['touristUsername']) ?></strong>
                    <span class="review-stars">
                      <?php
                        // Logic for individual review stars (copied from average rating)
                        $individualRating = (float)$review['tourGuideRating']; // Ensure it's a float
                        $fullStarsIndividual = floor($individualRating);
                        $decimalIndividual = $individualRating - $fullStarsIndividual;
                        $showPartialStarIndividual = $decimalIndividual > 0;
                        $i_individual = 0;

                        // Full stars
                        for ($i_individual = 0; $i_individual < $fullStarsIndividual; $i_individual++) {
                            echo '<span class="star filled">★</span>';
                        }
                        // Partial star
                        if ($showPartialStarIndividual) {
                            $percentageIndividual = round($decimalIndividual * 100);
                            // FIX: Removed the extra ">" after % in style attribute
                            echo '<span class="star partial" style="--percentage: ' . $percentageIndividual . '%"></span>';
                            $i_individual++;
                        }
                        // Empty stars
                        for (; $i_individual < 5; $i_individual++) {
                            echo '<span class="star empty">★</span>';
                        }
                      ?>
                    </span>
                  </div>
                  <p class="review-text"><?= htmlspecialchars($review['tourGuideReview']) ?></p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p>No reviews yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include '../Main/footer.php'; ?>

  <script src="/Capstone/TourGuide/profile.js"></script>
  <script>
      document.addEventListener('DOMContentLoaded', function() {
          const tabs = document.querySelectorAll('.tabs .tab');
          const tabContents = document.querySelectorAll('.tab-content');

          // Function to show a specific tab
          function showTab(tabId) {
              tabs.forEach(t => t.classList.remove('active'));
              tabContents.forEach(tc => tc.classList.add('hidden'));

              const activeTabButton = document.querySelector(`.tabs .tab[data-tab="${tabId}"]`);
              if (activeTabButton) {
                  activeTabButton.classList.add('active');
              }
              const targetTabContent = document.getElementById(tabId + '-tab');
              if (targetTabContent) {
                  targetTabContent.classList.remove('hidden');
              }
          }

          // Add click listeners to tabs
          tabs.forEach(tab => {
              tab.addEventListener('click', function() {
                  showTab(this.dataset.tab);
              });
          });

          // Show the initial active tab (default to 'about' if none explicitly active)
          const urlParams = new URLSearchParams(window.location.search);
          const activeTabFromUrl = urlParams.get('tab');

          if (activeTabFromUrl && document.querySelector(`.tabs .tab[data-tab="${activeTabFromUrl}"]`)) {
              showTab(activeTabFromUrl);
          } else {
              // Default to 'about' tab if no valid tab specified in URL
              showTab('about');
          }
      });
  </script>
</body>
</html>