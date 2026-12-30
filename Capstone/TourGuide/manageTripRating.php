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

$userID = $_SESSION['userID'];

$ratingStmt = $dbConn->prepare("
    SELECT 
        ir.tripID,
        ir.title,
        ir.city,
        ir.picture,
        AVG(rr.triprating) AS avgTripRating,
        COUNT(rr.tripRatingID) AS reviewCount
    FROM 
        ItineraryRequests ir
    JOIN 
        Booking b ON ir.tripID = b.tripID
    JOIN 
        Ratingandreview rr ON b.bookingID = rr.bookingID
    WHERE 
        ir.userID = ?
    GROUP BY 
        ir.tripID, ir.title, ir.city, ir.picture
");

$ratingStmt->bind_param("s", $userID);
$ratingStmt->execute();
$ratingStmt->bind_result(
    $tripID,
    $title,
    $city,
    $picture,
    $avgTripRating,
    $reviewCount
);

$tripRatings = [];
while ($ratingStmt->fetch()) {
    $tripRatings[] = [
        'tripID' => $tripID,
        'title' => $title,
        'city' => $city,
        'picture' => $picture,
        'avgTripRating' => round($avgTripRating, 1),
        'reviewCount' => $reviewCount
    ];
}
$ratingStmt->close();

//Fetch rating of the trip
// if ($tripID > 0) {
//     $stmt = $dbConn->prepare("SELECT * FROM itineraryrequests WHERE tripID = ?");
//     $stmt->bind_param("i", $tripID);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $trip = $result->fetch_assoc();
//     $stmt->close();
    
//     // Get average trip rating
//     $ratingStmt = $dbConn->prepare("
//         SELECT AVG(rr.triprating) AS avgRating, COUNT(*) AS reviewCount
//         FROM ratingandreview rr
//         JOIN Booking b ON rr.bookingID = b.bookingID
//         WHERE b.tripID = ?
//     ");

//     $ratingStmt->bind_param("i", $tripID);
//     $ratingStmt->execute();
//     $ratingResult = $ratingStmt->get_result();
//     $ratingData = $ratingResult->fetch_assoc();
//     $avgRating = $ratingData['avgRating'] ? round($ratingData['avgRating'], 1) : 0;
//     $reviewCount = $ratingData['reviewCount'];
//     $ratingStmt->close();
// }

?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GoLah!</title>
    <style>
         .filters {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .filter-group {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group label {
            font-weight: 600;
            color: #495057;
        }

        .filter-group select{
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        .content2-cards {
            display: flex;
            flex-wrap: wrap; 
            gap: 30px;  /* Increased gap between cards */
            padding: 40px;
            justify-content: flex-start;
            max-width: 1200px;      /* Slightly increased max-width to accommodate larger gaps */
            margin: 0 auto;         
        }

        .card-img-top {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card {
            background-color: #f5f5f5;
            border-radius: 8px;      
            padding: 25px;          
            width: calc((100% - 60px) / 3); 
            min-width: 280px;  
            margin-bottom: 5px;  
            text-align: center;      
        }

        .card-body {
            text-align: center;
            padding: 15px 0;        
        }

        .star-filter {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 5px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            cursor: pointer;
            font-size: 24px;
            color: #ddd;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: gold;
        }

        .trips-container {
            display: flex;
            justify-content: center;
        }

        .star-date {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 10px;  /* space between stars and (avg) text */
            font-size: 1.2rem; /* base font size for stars and number */
        }

        /* === Stars inside === */
        .review-stars {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .review-stars span {
            font-size: 1.2rem;   /* star size */
            color: #ffe066;      /* yellow star color */
            margin-right: 2px;
        }
        .card-title {
            font-size: 1.3rem;   /* Base size for large screens */
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
             margin-bottom: 12%;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            font-size: 1.5em;
        }

        @media (max-width: 1020px) {
        .empty-state {
                margin-bottom: 30%;
            }
        }

        
        @media (max-width: 880px) {
        .empty-state {
                margin-bottom: 70%;
            }
        }  

    @media (max-width: 980px) {
            .content2-cards { 
                justify-content: center;
            }
            .card {
                width: 100%; 
                max-width: 400px; 
            }
            .star-date {
                font-size: 1.1rem;
            }
            .review-stars span {
                font-size: 1.1rem;
            }
            .rating-text {
                font-size: 0.95rem;
            }
            .card-title {
                font-size: 1.2rem;
            }
        }
    
    @media (max-width: 768px) {
        .filter-group {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .star-filter {
            width: 100%;
        }
        
        .filter-group select {
            width: 100%;
            max-width: 300px;
        }
        
        .card {
            padding: 15px;
        }
        
        .card-img-top {
            height: 120px;
        }
        .star-date {
            font-size: 1rem;
        }
        .review-stars span {
            font-size: 1rem;
        }
        .rating-text {
            font-size: 0.9rem;
        }
        .card-title {
            font-size: 1.1rem;
        }
            .empty-state {
                margin-bottom: 55%;
            }
    }


    @media (max-width: 480px) {
        .filters {
            padding: 15px;
        }
        
        .content2-cards {
            padding: 15px;
            gap: 20px;
        }
        
        .card {
            min-width: 220px;
            padding: 10px;
        }
        
        .card-body {
            padding: 10px 0;
        }
        
        .star-rating label {
            font-size: 20px;
        }
        
        br {
            display: none;
        }
        
        body {
            padding-top: 125px; 
        }
        .star-date {
            font-size: 0.9rem;
        }
        .review-stars span {
            font-size: 0.9rem;
        }
        .rating-text {
            font-size: 0.85rem;
        }
        .card-title {
            font-size: 1rem;
        }

        .empty-state {
                margin-bottom: 80%;
            }
    }

    </style>
</head>
<body>
    <br><br><br><br><br><br><br><br>

     <div class="filters">
            <div class="filter-group">
                <label>Filter by minimum rating:</label>
                    <div class="star-filter">
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5">
                            <label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1">★</label>
                        </div>
                    </div>


                
                <label for="stateFilter">State:</label>
                <select id="stateFilter">
                    <option value="all">All States</option>
                    <option value="Johor">Johor</option>
                    <option value="Kedah">Kedah</option>
                    <option value="Kelantan">Kelantan</option>
                    <option value="Melaka">Melaka</option>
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

        <div class="trips-container">
            <?php if (count($tripRatings) > 0): ?>
                <div class="content2-cards">
                    <?php foreach ($tripRatings as $rating): ?>
                        <div class="card" data-stars="<?php echo (float)$rating['avgTripRating']; ?>" data-city="<?php echo htmlspecialchars($rating['city']); ?>">
                            <?php $imagePaths = json_decode($rating['picture'], true);  ?>
                            <?php if (!empty($imagePaths)): ?>
                                <img src="<?php echo htmlspecialchars($imagePaths[0]); ?>" class="card-img-top" alt="Trip Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <a href="/Capstone/TourGuide/viewOwnTrip.php?tripID=<?php echo $rating['tripID']; ?>">
                                    <h5 class="card-title"><?php echo htmlspecialchars($rating['title']); ?> 
                                </a>
                                <div class="star-date">
                                    <div class="review-stars">
                                        <?php 
                                        $avg = round($rating['avgTripRating'], 1);  // e.g. 4.2
                                        $fullStars = floor($avg);
                                        $decimal = $avg - $fullStars;

                                        // Full stars
                                        for ($i = 0; $i < $fullStars; $i++) {
                                            echo '<span>★</span>';
                                        }

                                        // Partial star (optional)
                                        if ($decimal > 0 && $fullStars < 5) {
                                            echo '<span style="color:#ffe066; position: relative; display: inline-block;">
                                                <span style="position: absolute; width: '.($decimal*100).'%; overflow: hidden;">★</span>
                                                <span style="color:#ccc;">★</span>
                                            </span>';
                                            $fullStars++;
                                        }

                                        // Empty stars
                                        for ($i = $fullStars; $i < 5; $i++) {
                                            echo '<span style="color:#ccc">★</span>';
                                        }
                                        ?>
                                    </div>
                                    <span class="rating-text">(<?php echo $avg; ?>/5)</span>
                                </div>

                            </h5>
                                <p class="card-text">Total Reviews: <?php echo $rating['reviewCount']; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                     <div id="noTripsMessage" class="empty-state" style="display: none;">
                        <h3>No matching review found</h3>
                        <p>Try adjusting the filters above.</p>
                    </div>
                    
                </div>
            <?php else: ?>
                <script>
                    alert('No reviews found. You will be redirected to the main page.');
                    window.location.href = '/Capstone/TourGuide/tourguide.php';
                </script>
            <?php endif; ?>
        </div>

            <br><br>
</body>
</html>


<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stateFilter = document.getElementById('stateFilter');
    const starRadios = document.querySelectorAll('input[name="rating"]');
    const reviewCards = document.querySelectorAll('.card');

    let selectedStars = 0;

    // Listen for star radio changes
    starRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            selectedStars = parseInt(this.value);
            applyFilters();
        });
    });

    // Handle state change
    stateFilter.addEventListener('change', applyFilters);


    function applyFilters() {
        const selectedState = stateFilter.value;
        let visibleCardsCount = 0; 

        reviewCards.forEach(card => {
            const cardCity = card.getAttribute('data-city');
            const cardStars = parseFloat(card.getAttribute('data-stars')) || 0;

            const stateMatch = (selectedState === 'all' || cardCity === selectedState);
            const starsMatch = (cardStars >= selectedStars);

            if (stateMatch && starsMatch) {
                card.style.display = '';
                visibleCardsCount++;
            } else {
                card.style.display = 'none';
            }
        });

         // Show/hide the empty state message
                    const noTripsMessage = document.getElementById('noTripsMessage');
                    if (visibleCardsCount === 0) {
                        noTripsMessage.style.display = 'block';
                    } else {
                        noTripsMessage.style.display = 'none';
                    }
    }
    // Apply filters initially to show all cards
    applyFilters();
});
</script>
