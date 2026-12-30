<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Get tripID from URL, e.g., tripDetail.php?tripID=TRIP00005
$tripID = isset($_GET['tripID']) ? $_GET['tripID'] : '';
$trip = null;
$userID = $_SESSION['userID'] ?? null;

// Handle favourite button POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_favourite'])) {
    if ($userID && $tripID) {
        // Check if already in favourites
        $check = $dbConn->prepare("SELECT 1 FROM favourite WHERE userID = ? AND tripID = ?");
        $check->bind_param("ss", $userID, $tripID);
        $check->execute();
        $result = $check->get_result();
        if ($result->num_rows === 0) {
            // Not in favourites, add it
            $stmt = $dbConn->prepare("INSERT INTO favourite (userID, tripID) VALUES (?, ?)");
            $stmt->bind_param("ss", $userID, $tripID);
            $stmt->execute();
            $stmt->close();
            $favMsg = "Added to favourites!";
        } else {
            // Already in favourites, remove it
            $stmt = $dbConn->prepare("DELETE FROM favourite WHERE userID = ? AND tripID = ?");
            $stmt->bind_param("ss", $userID, $tripID);
            $stmt->execute();
            $stmt->close();
            $favMsg = "Removed from favourites!";
        }
        $check->close();
    }
    // Redirect to avoid form resubmission on refresh
    header("Location: tripDetail.php?tripID=" . $tripID);
    exit();
}

if (!empty($tripID)) {
    $stmt = $dbConn->prepare("SELECT * FROM itineraryrequests WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $result = $stmt->get_result();
    $trip = $result->fetch_assoc();
    $stmt->close();
    
    // Get average trip rating
    $ratingStmt = $dbConn->prepare("
        SELECT AVG(rr.triprating) AS avgRating, COUNT(*) AS reviewCount
        FROM ratingandreview rr
        JOIN Booking b ON rr.bookingID = b.bookingID
        WHERE b.tripID = ?
    ");

    $ratingStmt->bind_param("s", $tripID);
    $ratingStmt->execute();
    $ratingResult = $ratingStmt->get_result();
    $ratingData = $ratingResult->fetch_assoc();
    $avgRating = $ratingData['avgRating'] ? round($ratingData['avgRating'], 1) : 0;
    $reviewCount = $ratingData['reviewCount'];
    $ratingStmt->close();
}

// Fetch tour guide info for this trip and get creator's role
$guideUserID = null;
$guideUsername = null;
$creatorRole = null;
if ($trip && isset($trip['userID'])) {
    $guideStmt = $dbConn->prepare("SELECT userID, username, role FROM users WHERE userID = ?");
    $guideStmt->bind_param("s", $trip['userID']);
    $guideStmt->execute();
    $guideResult = $guideStmt->get_result();
    if ($guideRow = $guideResult->fetch_assoc()) {
        $guideUserID = $guideRow['userID'];
        $guideUsername = $guideRow['username'];
        $creatorRole = $guideRow['role'];
    }
    $guideStmt->close();
}

// Check if user is logged in and is a tourist
$userLoggedIn = isset($_SESSION['userID']);
$userRole = $_SESSION['role'] ?? '';
$isTourist = strtolower($userRole) === 'tourist';

// Check if trip is already in favourite for this user
$isFav = false;
if ($userID && $tripID) {
    $check = $dbConn->prepare("SELECT 1 FROM favourite WHERE userID = ? AND tripID = ?");
    $check->bind_param("ss", $userID, $tripID);
    $check->execute();
    $result = $check->get_result();
    $isFav = $result->num_rows > 0;
    $check->close();
}

// Handle trip deletion by tourist creator
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_trip'])) {
    if ($userID && $tripID) {
        // Check if the user is the creator and is a tourist
        $stmt = $dbConn->prepare("SELECT userID FROM itineraryrequests WHERE tripID = ? AND userID = ?");
        $stmt->bind_param("ss", $tripID, $userID);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0 && strtolower($_SESSION['role'] ?? '') === 'tourist') {
            // Delete from favourite table first
            $delFavStmt = $dbConn->prepare("DELETE FROM favourite WHERE tripID = ?");
            $delFavStmt->bind_param("s", $tripID);
            $delFavStmt->execute();
            $delFavStmt->close();

            // Delete from itineraryitems table
            $delItemsStmt = $dbConn->prepare("DELETE FROM itineraryitems WHERE tripID = ?");
            $delItemsStmt->bind_param("s", $tripID);
            $delItemsStmt->execute();
            $delItemsStmt->close();

            // Delete the trip
            $delStmt = $dbConn->prepare("DELETE FROM itineraryrequests WHERE tripID = ?");
            $delStmt->bind_param("s", $tripID);
            $delStmt->execute();
            $delStmt->close();

             echo "<script>alert('Trip Deleted!'); window.location.href='/Capstone/Tourist/dashboard.php';</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoLah!</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="tripDetail.css?v=<?= time() ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">  
</head>

<style>
body {
    background: #fff;
    background-size: 400% 400%;
    color:rgb(0, 0, 0);
    margin: 0;
    padding: 0;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 75px; 
}

main {
    max-width: 1500px;
    margin: 10px 50px 10px 50px;
    padding: 180px 10px 8px;
    min-height: 90vh;
    color:rgb(0, 0, 0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Review Card Expand/Collapse ---
    document.querySelectorAll('.review-card').forEach(function(card) {
        const reviewText = card.querySelector('.review-text');
        const viewMoreBtn = card.querySelector('.review-more');
        const fullText = reviewText.textContent.trim();
        const words = fullText.split(/\s+/);
        const wordLimit = 20;
        let expanded = false;

        if (words.length > wordLimit) {
            const shortText = words.slice(0, wordLimit).join(' ') + '...';
            reviewText.textContent = shortText;
            viewMoreBtn.style.display = 'inline';

            viewMoreBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (!expanded) {
                    reviewText.textContent = fullText;
                    viewMoreBtn.textContent = 'Show Less';
                    expanded = true;
                } else {
                    reviewText.textContent = shortText;
                    viewMoreBtn.textContent = 'View More';
                    expanded = false;
                }
            });
        } else {
            viewMoreBtn.style.display = 'none';
        }
    });

    // --- Party Size Counter with Pax Limit ---
    const paxLimit = <?php echo $trip ? intval($trip['pax']) : 0; ?>;

    function getTotalCount() {
        const adult = parseInt(document.getElementById('adult-count').textContent, 10);
        const elderly = parseInt(document.getElementById('elderly-count').textContent, 10);
        const child = parseInt(document.getElementById('child-count').textContent, 10);
        return adult + elderly + child;
    }

    document.querySelectorAll('.counter').forEach(function(counter) {
        const minusBtn = counter.querySelector('.minus');
        const plusBtn = counter.querySelector('.plus');
        const countSpan = counter.querySelector('.count');

        minusBtn.addEventListener('click', function() {
            let value = parseInt(countSpan.textContent, 10);
            if (value > 0) {
                value--;
                countSpan.textContent = value;
            }
        });

        plusBtn.addEventListener('click', function() {
            let value = parseInt(countSpan.textContent, 10);
            if (getTotalCount() < paxLimit) {
                value++;
                countSpan.textContent = value;
            }
        });
    });

    // --- Date Picker: Prevent selecting before today ---
    const today = new Date();
    today.setDate(today.getDate() + 1);
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    const minDate = `${yyyy}-${mm}-${dd}`;


    // Set min for start date
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    if (startDateInput) {
        startDateInput.setAttribute('min', minDate);
    }

    // Get trip duration from PHP
    const tripDuration = <?php echo $trip ? intval($trip['duration']) : 1; ?>;

    // When start date changes, set end date
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', function() {
            const start = new Date(this.value);
            if (this.value && !isNaN(start.getTime())) {
                // Add (duration - 1) days to start date for end date
                const end = new Date(start);
                end.setDate(start.getDate() + tripDuration - 1);
                const endY = end.getFullYear();
                const endM = String(end.getMonth() + 1).padStart(2, '0');
                const endD = String(end.getDate()).padStart(2, '0');
                endDateInput.value = `${endY}-${endM}-${endD}`;

            } else {
                endDateInput.value = '';
            }
        });
        // Optionally, clear end date if start date is cleared
        startDateInput.addEventListener('input', function() {
            if (!this.value) endDateInput.value = '';
        });
    }

    document.getElementById('book-now-btn').addEventListener('click', function() {
        const adult = parseInt(document.getElementById('adult-count').textContent, 10);
        const child = parseInt(document.getElementById('child-count').textContent, 10);
        const elderly = parseInt(document.getElementById('elderly-count').textContent, 10);
        const total = adult + child + elderly;
        const startDate = document.getElementById('start-date').value;

        if (total === 0) {
            alert('Party size cannot be 0. Please select at least one person.');
            return;
        }
        if (!startDate) {
            alert('Please select a start date.');
            return;
        }
        // Redirect if party size and date are valid
        window.location.href = '/Capstone/Tourist/bookConfirm.php?tripID=<?php echo $tripID; ?>'
            + '&adult=' + adult
            + '&child=' + child
            + '&elderly=' + elderly
            + '&startDate=' + encodeURIComponent(startDate)
            + '&endDate=' + encodeURIComponent(document.getElementById('end-date').value);
    });
});
</script>

<body>

<!-- Placeholder for header -->
<?php include 'header.php'; ?>

<main>
    <div class="trip-1" style="display: flex; align-items: flex-start; gap: 10px;">
        <div class="trip-hero">
            <div style="display: flex; align-items: center; gap: 12px;">
                <h1 style="margin-bottom:0;"><?php echo $trip ? htmlspecialchars($trip['title']) : 'Trip Details'; ?></h1>
                <?php if ($userLoggedIn && $isTourist): ?>
                    <form method="post" style="display:inline;">
                        <button type="submit" name="toggle_favourite" title="<?php echo $isFav ? 'Remove from Favourites' : 'Add to Favourites'; ?>"
                            style="background:none;border:none;cursor:pointer;font-size:1.7em;
                            color:<?php echo $isFav ? '#e74c3c' : '#bbb'; ?>;transition:color 0.2s;position:relative;top:2px;">
                            ♥
                        </button>
                    </form>
                <?php endif; ?>
            </div>
            <?php if ($guideUserID && $guideUsername): ?>
                <div class="guide-name-row">
                    by 
                    <?php if (strtolower($creatorRole) === 'tourist'): ?>
                        <a href="/Capstone/Tourist/touristProfile.php?userID=<?php echo $guideUserID; ?>">
                            <?php echo htmlspecialchars($guideUsername); ?>
                        </a>
                    <?php else: ?>
                        <a href="/Capstone/TourGuide/guideProfile.php?userID=<?php echo $guideUserID; ?>">
                            <?php echo htmlspecialchars($guideUsername); ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if (isset($favMsg)): ?>
                <span style="position:relative;top:2px;color:#2176ae;font-size:0.9em;"><?php echo htmlspecialchars($favMsg); ?></span>
            <?php endif; ?>
        </div>
        <?php if (strtolower($creatorRole) !== 'tourist'): // Hide rating for tourist-created trips ?>
        <div class="rating-display">
            <p>
                Rating: 
                <?php
                // Display stars based on average rating with more accurate decimal representation
                $fullStars = floor($avgRating);
                $decimal = $avgRating - $fullStars;
                $showPartialStar = $decimal > 0;
                
                // Display full stars
                for ($i = 0; $i < $fullStars; $i++) {
                    echo '<span class="star filled">★</span>';
                }
                
                // Display partial star if needed with the appropriate width percentage
                if ($showPartialStar) {
                    // Convert decimal to percentage (0.2 becomes 20%, 0.8 becomes 80%)
                    $percentage = round($decimal * 100);
                    echo '<span class="star partial" style="--percentage: ' . $percentage . '%"></span>';
                    $i++;
                }
                
                // Display empty stars
                for (; $i < 5; $i++) {
                    echo '<span class="star empty">★</span>';
                }
                
                // Display average rating value and review count
                echo ' <span class="rating-text">' . $avgRating . '/5</span>';
                echo ' <span class="review-count">(' . $reviewCount . ' reviews)</span>';
                ?>
            </p>
        </div>
        <?php endif; ?>
    </div>

    <section class="trip-2">
        <!-- Image Part -->
        <?php if (strtolower($creatorRole) !== 'tourist'): ?>
        <div class="image-part">
            <div class="img-text">
                <?php
                $imagePathRaw = $trip['picture'] ?? null;
                $imagePathArray = json_decode($imagePathRaw, true);
                $defaultImage = '/Capstone/Image/Bird.webp'; 

                // Main image
                $mainImage = (is_array($imagePathArray) && count($imagePathArray) > 0) 
                    ? htmlspecialchars(rtrim($imagePathArray[0], '/'))
                    : $defaultImage;
                
                // Second image 
                $secondImage = (is_array($imagePathArray) && count($imagePathArray) > 1) 
                    ? htmlspecialchars(rtrim($imagePathArray[1], '/'))
                    : $defaultImage;
                
                // Third image 
                $thirdImage = (is_array($imagePathArray) && count($imagePathArray) > 2) 
                    ? htmlspecialchars(rtrim($imagePathArray[2], '/'))
                    : $defaultImage;

                // Count the total number of additional images
                $additionalImages = is_array($imagePathArray) ? max(0, count($imagePathArray) - 3) : 0;
                ?>
                
                <img src="<?php echo $mainImage; ?>" alt="Trip Image" class="large-container">
                <div class="right">
                    <img src="<?php echo $secondImage; ?>" alt="Trip Image" class="small-container">
                    <div class="show-all">
                        <?php if (is_array($imagePathArray) && count($imagePathArray) > 2): ?>
                            <div class="third-image-container">
                                <img src="<?php echo $thirdImage; ?>" alt="Trip Image" class="small-container">
                                <?php if ($additionalImages > 0): ?>
                                    <div class="image-overlay">
                                        <span>+<?php echo $additionalImages; ?> more</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if (count($imagePathArray) > 3): ?>
                                <a href="moreImage.php?tripID=<?php echo $tripID; ?>" class="btn-show">View All Photos</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <img src="<?php echo $thirdImage; ?>" alt="Trip Image" class="small-container">
                        <?php endif; ?>
                    </div> 
                </div>
            </div>

            <!-- Trip Overview -->
            <div class="overview">
                <h2>Trip Overview</h2>
                <p><?php echo $trip && !empty($trip['description']) ? htmlspecialchars($trip['description']) : 'No description available.'; ?></p>
            </div>

        </div>
        <?php endif; ?>

        <?php
        // Hide booking card if the trip was created by a tourist OR if the viewer is a tour guide
        if (
            strtolower($creatorRole) !== 'tourist' // trip not created by tourist
            && !($userLoggedIn && strtolower($userRole) === 'tourguide') // and not a tour guide viewing
        ):
        ?>
        <!-- Payment Details -->
        <div class="booking-card">
            <div class="price">
                <h2>
                    <?php echo $trip ? 'RM ' . htmlspecialchars($trip['pricePerPax']) : 'RM -'; ?>
                </h2>
                <p class="subtitle">per pax</p>
            </div>

            <div class="booking-details">
                <div class="detail-row">
                    <span class="icon">👥</span>
                    <span>Size:</span>
                    <span>
                        <?php echo $trip ? 'up to ' . htmlspecialchars($trip['pax']) . ' people' : '-'; ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="icon">⏱</span>
                    <span>Duration:</span>
                    <span>
                        <?php echo $trip ? htmlspecialchars($trip['duration']) . ' days' : '-' ; ?>
                    </span>
                </div>
            </div>

            <div class="party-size">
                <h3>Party Size</h3>
                <div class="counter-group">
                    <label>Adult</label>
                    <div class="counter">
                        <button class="minus" type="button" data-type="adult">-</button>
                        <span class="count" id="adult-count"><?php echo $trip ? intval($trip['adultNum']) : 0; ?></span>
                        <button class="plus" type="button" data-type="adult">+</button>
                    </div>
                </div>
                <div class="counter-group">
                    <label>Elderly</label>
                    <div class="counter">
                        <button class="minus" type="button" data-type="elderly">-</button>
                        <span class="count" id="elderly-count"><?php echo $trip ? intval($trip['elderlyNum']) : 0; ?></span>
                        <button class="plus" type="button" data-type="elderly">+</button>
                    </div>
                </div>
                <div class="counter-group">
                    <label>Child</label>
                    <div class="counter">
                        <button class="minus" type="button" data-type="child">-</button>
                        <span class="count" id="child-count"><?php echo $trip ? intval($trip['childNum']) : 0; ?></span>
                        <button class="plus" type="button" data-type="child">+</button>
                    </div>
                </div>
            </div>

            <div class="date-selection">
                <h3>Date</h3>
                <label for="start-date">Start Date</label>
                <input type="date" id="start-date" name="start-date" placeholder="Select Start Date" min="">
                <label for="end-date">End Date</label>
                <input type="date" id="end-date" name="end-date" placeholder="End Date" readonly>
            </div>

            <?php if ($userLoggedIn && $isTourist): ?>
                <button class="book-now" id="book-now-btn" type="button">
                    Book Now
                </button>
            <?php elseif (!$userLoggedIn): ?>
                <button class="book-now unavailable" type="button" onclick="window.location.href='/Capstone/Main/login.php'">
                    Login to Book
                </button>
            <?php else: ?>
                <button class="book-now unavailable" type="button" disabled>
                    Unavailable
                </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </section>

    <br>
    <hr class="nav-underline">

    <section>
    <!-- Trip Itinerary -->
    <div class="itinerary">
        <h2>Trip Itinerary</h2>
        <?php
        // Fetch itinerary items for this trip
        $itineraryItems = [];
        if (!empty($tripID)) {
            $stmt = $dbConn->prepare("SELECT dayLabel, time, activityText, location, description FROM itineraryitems WHERE tripID = ? ORDER BY dayLabel, time");
            $stmt->bind_param("s", $tripID);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $itineraryItems[] = $row;
            }
            $stmt->close();
        }

        // Group by dayLabel
        $grouped = [];
        foreach ($itineraryItems as $item) {
            $grouped[$item['dayLabel']][] = $item;
        }

        if (!empty($grouped)):
            foreach ($grouped as $dayLabel => $items):
        ?>
            <h5><?php echo htmlspecialchars($dayLabel); ?></h5>
            <?php foreach ($items as $item): ?>
                <div class="itinerary-item">
                    <?php
                        // Convert 24-hour time to 12-hour format with am/pm
                        $time24 = $item['time'];
                        $time12 = date("g:i a", strtotime($time24));
                    ?>
                    <strong><?php echo htmlspecialchars($time12); ?></strong>
                    <span>- <?php echo htmlspecialchars($item['activityText']); ?></span>
                    <?php if (!empty($item['location'])): ?>
                        <span class="itinerary-location">@ <?php echo htmlspecialchars($item['location']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($item['description'])): ?>
                        <div class="itinerary-description">
                            <?php
                            $desc = $item['description'];
                            $desc = str_replace(['\\r\\n', '\\n', '\\r'], "\n", $desc);
                            echo nl2br(htmlspecialchars($desc));
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php
            endforeach;
        else:
        ?>
            <p>No itinerary available for this trip.</p>
        <?php endif; ?>
    </div>

    <!-- Review -->
    <?php if (strtolower($creatorRole) !== 'tourist'): // Hide reviews for tourist-created trips ?>
    <h2>Review</h2>

    <?php
    // Fetch reviews for this trip
    $reviews = [];
    if (!empty($tripID)) {
        // Join with Booking and Users table to get reviews for the trip
        $stmt = $dbConn->prepare("
                        SELECT r.*, u.username, u.profilePicture
                        FROM ratingandreview r
                        JOIN booking b ON r.bookingID = b.bookingID
                        JOIN users u ON b.userIDtourist = u.userID
                        WHERE b.tripID = ?
                        ORDER BY r.submittedAt DESC
                    ");
        $stmt->bind_param("s", $tripID);
        $stmt->execute();
        $reviewResult = $stmt->get_result();
        
        if ($reviewResult->num_rows > 0) {
            while ($review = $reviewResult->fetch_assoc()) {
                // Default avatar path
                $avatarPath = '/Capstone/Image/tourist.png';
                
                // Check if profile picture exists
                if (!empty($review['profilePicture'])) {
                    $profilePic = $review['profilePicture'];
                    $avatarPath = htmlspecialchars($profilePic);;
                }
                ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar">
                            <img src="<?php echo $avatarPath; ?>" alt="User Avatar">
                        </div>
                        <div class="review-user-info">
                            <div class="review-username">
                                <?php echo htmlspecialchars($review['username'] ?? 'Anonymous User'); ?>
                            </div>
                            <div class="star-date">
                                <div class="review-stars">
                                    <?php 
                                    $rating = intval($review['tripRating']);
                                    for ($i = 0; $i < 5; $i++) {
                                        echo $i < $rating ? '<span>★</span>' : '<span style="color:#ccc">★</span>';
                                    }
                                    ?>
                                </div>
                                <spa~n class="review-date">
                                    <?php echo date('F Y', strtotime($review['submittedAt'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <p class="review-text">
                        <?php echo htmlspecialchars($review['tripReview'] ?? 'No review text available.'); ?>
                    </p>
                    <a href="#" class="review-more">View More</a>
                </div>
                <?php
            }
        } else {
            echo '<p>No reviews available for this trip yet.</p>';
        }
        $stmt->close();
    }
    ?>
    <?php endif; ?>
    </section>

</main>

<?php
// Show delete button only for the tourist who created the trip
if ($userLoggedIn && strtolower($userRole) === 'tourist' && $userID == ($trip['userID'] ?? null)):
?>
    <div style="text-align:center; margin: 0 50px 40px;">
        <form method="post" onsubmit="return confirm('Are you sure you want to delete this trip? This action cannot be undone.');" style="display:inline;">
            <button type="submit" name="delete_trip" class="deleteTripTourist">
                Delete Trip
            </button>
        </form>
    </div>
<?php endif; ?>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?> 
</body>
</html>