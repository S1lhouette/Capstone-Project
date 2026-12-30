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


// Fetch itinerary request by ID 
$tripID = isset($_GET['tripID']) ? $_GET['tripID'] : '';

$stmt = $dbConn->prepare("
SELECT ir.duration, ir.city, ir.pax, ir.picture, ir.requestTime, u.username, ir.title, ir.pricePerPax, ir.approvalStatus, u.email, ir.description
    FROM ItineraryRequests ir
    JOIN Users u ON ir.userID = u.userID
    WHERE ir.tripID = ?");
$stmt->bind_param("s", $tripID);
$stmt->execute();
$stmt->bind_result($duration, $city, $pax, $picture, $requestTime, $username, $title, $pricePerPax, $approvalStatus, $email, $planDescription);
$stmt->fetch();
$stmt->close();

// Fetch itinerary item by ID 
$stmt = $dbConn->prepare("
    SELECT itemID, dayLabel, activityText, position, time, location, description 
    FROM itineraryitems 
    WHERE tripID = ?");
$stmt->bind_param("s", $tripID);
$stmt->execute();
$stmt->bind_result($itemID, $dayLabel, $activityText, $position, $time, $location, $description);

$items = [];
while ($stmt->fetch()) {
    $items[] = [
        'itemID' => $itemID,
        'dayLabel' => $dayLabel,
        'activityText' => $activityText,
        'position' => $position,
        'time' => $time,
        'location' => $location,
        'description' => $description,
    ];
}
$stmt->close();


//Fetch rating of the trip
if ($tripID > 0) {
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

?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>

    <style>        
        .container {
            max-width: 80%;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin-bottom: 10px;
            font-weight: 500;
        }

        .header p {
                font-size: 16px;
            }

        .content {
            padding: 30px;
        }

        .image-gallery {
            margin-bottom: 30px;
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .image-container {
            position: relative;
            height: 400px;
            overflow: hidden;
        }

        .trip-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .image-nav:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
        }

        .image-nav.prev {
            left: 20px;
        }

        .image-nav.next {
            right: 20px;
        }

        .image-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .indicator.active {
            background: white;
            transform: scale(1.2);
        }

        .trip-details-single {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
            border: 2px solid rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 10px 30px;
            margin-bottom: 40px;
            transition: all 0.3s ease;
        }

        .trip-details-single:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
        }

        .detail-row {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(102, 126, 234, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-item {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .detail-icon {
            color: #667eea;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .detail-label {
            font-weight: 600;
            color: #667eea;
            min-width: 140px;
            margin-right: 15px;
        }

        .detail-value {
            font-weight: 500;
            color: #333;
            flex: 1;
        }

        .itinerary {
            margin-bottom: 40px;
        }

        .itinerary h2 {
            color: #667eea;
            margin-bottom: 25px;
            font-size: 2rem;
            text-align: center;
        }

        .place-card {
            background: white;
            border: 2px solid #f0f0f0;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .place-card:hover {
            border-color: #667eea;
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.1);
        }

        .place-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .place-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .place-number {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }

        .place-name {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
        }

        .place-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .place-features {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .feature-tag {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .decision-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 5%
        }

        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
            justify-content: center;
        }

        .btn-approve {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .btn-approve:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.3);
        }

        .btn-deny {
            background: linear-gradient(135deg, #f44336 0%, #da190b 100%);
            color: white;
        }

        .btn-deny:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(244, 67, 54, 0.3);
        }

/* Review */
.review-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(60,60,100,0.07);
    padding: 18px 22px 12px 22px;
    margin: 20px 0;
    border-left: 4px solid rgb(111, 154, 233);
}

.review-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 8px;
}

.review-avatar img{
    width: 48px;
    height: 48px;
    background: #d3d3d3;
    border-radius: 50%;
    flex-shrink: 0;
}

.review-user-info {
    display: flex;
    flex-direction: column;
}

.review-username {
    font-size: 1.2rem;
    font-weight: 500;
    color: #222;
    margin-bottom: 2px;
}

.review-stars {
    display: flex;
    align-items: center;
    gap: 4px;
}

.star-date {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 10px;
}

.review-stars span {
    font-size: 1.2rem;
    color: #ffe066;
    margin-right: 2px;
}

.review-date span{
    font-size: 0.95rem;
    color:rgb(148, 148, 148);
    margin-left: 10px;
    font-weight: 400;
}

.review-text {
    font-size: 1rem;
    color: #333;
    line-height: 1.5;
    margin-bottom: 10px;
    text-align: justify;
    letter-spacing: 0.6px;
}

.review-more {
    margin-top: 10px;
    font-size: 0.98rem;
    text-decoration: none;
    transition: color 0.2s;
    color: blue;
}

.review-more:hover {
    color: #1a237e;
    text-decoration: underline;
}

.review-actions {
    display: flex;
    justify-content: space-between;
}

.review-delete-btn {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 4px;
}

.review-delete-btn:hover {
    background-color: #c82333;
}

/* Star Star */
.star {
    font-size: 1.3rem;
    line-height: 1;
    position: relative;
}

.star.filled {
    color: #ffe066;
}

.star.empty {
    color: #ccc;
}

.star.partial {
    position: relative;
    display: inline-block;
}

.star.partial:before {
    content: "★";
    position: absolute;
    left: 0;
    top: 0;
    width: var(--percentage, 50%);
    overflow: hidden;
    color: #ffe066;
}

.star.partial:after {
    content: "★";
    color: #ccc;
}

.rating-text {
    font-weight: 600;
    margin-left: 4px;
}

.review-count {
    color: #666;
    font-size: 0.9rem;
    margin-left: 2px;
}

.no-review-text{
    font-size: 21px;
    margin-top: 2%;
    margin-bottom: 1%;
    text-align: center;
}

        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }

            .trip-details-single {
                background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
                border: 2px solid rgba(102, 126, 234, 0.1);
                border-radius: 15px;
                padding: 20px;
                margin-bottom: 40px;
            }

            .detail-label {
                min-width: 120px;
            }

            .decision-buttons {
                flex-direction: column;
                align-items: center;
                margin-top: -5%;
                gap: 15px
            }

            .header h1 {
                font-size: 24px;
            }

             .no-review-text{
                font-size: 18px;
                margin-top: -2%;
                margin-bottom: 9%;
                text-align: center;
             }

            .header p {
                font-size: 14px;
            }

            .container{
                margin-top: -6%
            }

            .btn {
                font-size: 15px;
                padding: 10px 20px;
            }
        }

        @media (max-width: 600px) {
            .review-card {
            width: 100% !important;
            min-width: 0 !important;
            padding: 10px !important;
            margin: 15px 0 !important;
        }

        .show-all .btn-show,
        .btn-show {
            position: static !important;
            display: block !important;
            width: 100% !important;
            margin: 10px 0 0 0 !important;
            text-align: center !important;
            border-radius: 12px !important;
            font-size: 15px !important;
            padding: 10px 0 !important;
        }
    
        .star-date{
            font-size: 15px;
        }

        .review-text, .review-more, .review-delete-btn{
            font-size: 14px;
        }

        .review-stars{
            gap:0px ;
        }
    }

        @media (max-width: 510px) {
            .container{
                margin-top: -10%
            }}

        @media (max-width: 468px) {
            .trip-details-single {
                padding: 12px;
                font-size: smaller;
            }

            .detail-label {
                min-width: 90px;
            }
            .container{
                margin-top: -12%
            }

            .star-date{
            font-size: 13.5px;
        }

        .review-text, .review-more, .review-delete-btn{
            font-size: 12.5px;
        }
        }


        @media (max-width: 380px) {
            .trip-details-single {
                padding: 8px;
                font-size: 10.5px;
            }

            .detail-label {
                min-width: 68px;
            }

            .header h1 {
                font-size: 18px;
            }

            .header p {
                font-size: 13px;
            }

            .itinerary h2 {
                font-size: 20px;
            }

            .place-header, .place-name {
                font-size: 16px;
            }
            
            .place-number {
                width: 30px;
                height: 30px;
            }

            .btn {
                font-size: 12px;
                padding: 10px 20px;
            }

            .feature-tag {
                font-size: 12px;
            }

            .image-nav {
                width: 20px;
                height: 20px;
            }

            .image-nav svg {
                width: 16px;
                height: 16px;
            }

            .decision-buttons {
                margin-top: -15%;
            }

            .btn-deny{
                margin-top: 5%;
            }

        .star-date, .review-stars span, .star {
            font-size: 11.5px;
            gap: 5px
        }

         .review-count{
            font-size: 9px;
         }

        .review-username{
            font-size: 14px;
        }

        .review-text, .review-more{
            font-size: 10.5px;
        }

        .review-header {
            gap:8px;
        }

        .itinerary h2{
            margin-bottom: -5% !important;
        }

            .review-card{
                margin:15px 0 !important
            }
            .place-card{
                margin-top:8% !important
            }

            .review-avatar img{
                width: 36px;
                height: 36px;
            }

            .no-review-text{
                font-size: 14.5px;
                margin-top: 8%;
                text-align: center;
             }
        }
        
    </style>
</head>
<body>
    <br><br><br><br><br><br><br><br>

<div class="container">
        <div class="header">
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <p><?php echo htmlspecialchars($planDescription); ?></p>
        </div>

        <div class="content">
            <!-- Image Gallery -->
             <?php $imagePaths = json_decode($picture, true);  ?>
             <?php if (!empty($imagePaths)): ?>
                <div class="image-gallery">
                    <div class="image-container">
                        <img id="currentImage" class="trip-image" src="<?php echo htmlspecialchars($imagePaths[0]); ?>" alt="Trip Image">
                        
                        <?php if (count($imagePaths)>1): ?>
                            <button class="image-nav prev" onclick="changeImage(-1)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m15 18-6-6 6-6"/>
                                </svg>
                            </button>
                            <button class="image-nav next" onclick="changeImage(1)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </button>
                            <div class="image-indicators" id="indicators"></div>
                        <?php endif; ?>
                    </div>
                    
                </div>
                <?php endif; ?>
            
            <!-- Trip Details -->
            <div class="trip-details-single">
                <div class="detail-row">
                    <div class="detail-item">
                        <svg  xmlns="http://www.w3.org/2000/svg" class="detail-icon" width="20"  height="20"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-empathize"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5.5m-2.5 0a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" /><path d="M12 21.368l5.095 -5.096a3.088 3.088 0 1 0 -4.367 -4.367l-.728 .727l-.728 -.727a3.088 3.088 0 1 0 -4.367 4.367l5.095 5.096z" /></svg>
                        <span class="detail-label">Tour Guide:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($username); ?></span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-item">
                        <svg class="detail-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                        <span class="detail-label">Trip Name:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($title); ?></span>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-item">
                        <svg class="detail-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span class="detail-label">City:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($city); ?></span>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-item">
                        <svg class="detail-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="m22 21-3-3"/>
                            <path d="m16 16-3-3"/>
                        </svg>
                        <span class="detail-label">Number of Pax:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($pax); ?> (maximum)</span>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-item">
                        <svg class="detail-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                        <span class="detail-label">Price Per Pax:</span>
                        <span class="detail-value">RM <?php echo htmlspecialchars($pricePerPax); ?></span>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-item">
                        <svg class="detail-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                        <span class="detail-label">Duration:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($duration); ?> day(s)</span>
                    </div>
                </div>
                
                <?php if ($approvalStatus === 'Approved'): ?>
                    <div class="detail-row">
                        <div class="detail-item">
                            <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg"  width="20"  height="20"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-heart-star"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9.73 17.753l-5.23 -5.181a5 5 0 1 1 7.5 -6.566a5 5 0 0 1 8.563 5.041" /><path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z" /></svg>
                            <span class="detail-label">Rating:</span>
                            <div class="detail-value">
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
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Itinerary -->
            <div class="itinerary">
                <h2>Trip Itinerary</h2>

                <?php foreach ($items as $index => $item): ?>
                    <div class="place-card">
                        <div class="place-header">
                            <div class="place-number"><?php echo $index + 1; ?></div>
                            <div class="place-name"><?php echo htmlspecialchars($item['activityText']); ?></div>
                        </div>
                        <div class="place-description"><?php echo htmlspecialchars($item['description']); ?></div>
                        <div class="place-features">
                            <span class="feature-tag"><?php echo htmlspecialchars($item['dayLabel']); ?></span>
                            <span class="feature-tag">Location: <?php echo htmlspecialchars($item['location']); ?></span>
                            <span class="feature-tag">Time: <?php echo htmlspecialchars($item['time']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>


            <!-- Trip Rating -->
            <?php if ($approvalStatus === 'Approved'): ?>
            <div class="itinerary">
                <h2>Trip Review</h2>
                <?php
                    // Fetch reviews for this trip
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
                                <div class="review-card" style=>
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
                                                <span class="review-date">
                                                    <?php echo date('F Y', strtotime($review['submittedAt'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="review-text">
                                        <?php echo htmlspecialchars($review['tripReview'] ?? 'No review text available.'); ?>
                                    </p>
                                    <div class="review-actions">
                                        <a href="#" class="review-more">View More</a>

                                        <!-- Delete button form -->
                                        <form method="POST" action="deleteReview.php" onsubmit="return confirm('Are you sure you want to delete this review?');" style="display:inline;">
                                            <input type="hidden" name="tripRatingID" value="<?php echo $review['tripRatingID']; ?>">
                                            <input type="hidden" name="tripID" value="<?php echo $tripID; ?>">
                                            <button type="submit" class="review-delete-btn">🗑️</button>
                                        </form>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<p class="no-review-text">No reviews available for this trip yet.</p>';
                        }
                        $stmt->close();
                    }
                ?>
            <?php endif; ?>
            </div>

            <!-- Decision Section -->
             <?php if ($approvalStatus === 'Pending'): ?>
                <div class="decision-section">
                    <div class="decision-buttons" id="decisionButtons">
                        <button class="btn btn-approve" onclick="updateApprovalStatus('<?php echo $tripID; ?>', 'Approved', '<?php echo $email; ?>', '<?php echo $username; ?>', '<?php echo htmlspecialchars(string:$title) ; ?>')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                            Approve Plan
                        </button>
                        <button class="btn btn-deny" onclick="deleteTrip('<?php echo $tripID; ?>', 'Denied', '<?php echo $email; ?>', '<?php echo $username; ?>', '<?php echo htmlspecialchars(string:$title); ?>')">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m18 6-12 12"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                            Deny Plan
                        </button>
                    </div>
                </div>
            <?php elseif ($approvalStatus === 'Approved'): ?>
                <div class="decision-section">
                    <div class="decision-buttons" id="decisionButtons">
                        <button class="btn btn-deny" onclick="deleteTrip('<?php echo $tripID; ?>', 'Deleted', '<?php echo $email; ?>', '<?php echo $username; ?>', '<?php echo $title; ?>')">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="20"  height="20"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-square-rounded-minus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12h6" /><path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" /></svg>
                            Delete Plan
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

<br><br>

</body>
</html>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>

<script>
    const images = <?php echo json_encode($imagePaths); ?>;
    let currentImageIndex = 0;

    function changeImage(direction) {
        currentImageIndex = (currentImageIndex + direction + images.length) % images.length;
        document.getElementById('currentImage').src = images[currentImageIndex];
        updateIndicators();
    }

    function updateIndicators() {
        const indicators = document.getElementById('indicators');
        indicators.innerHTML = images.map((_, i) =>
            `<div class="indicator ${i === currentImageIndex ? 'active' : ''}" onclick="goToImage(${i})"></div>`
        ).join('');
    }

    function goToImage(index) {
        currentImageIndex = index;
        document.getElementById('currentImage').src = images[currentImageIndex];
        updateIndicators();
    }

    document.addEventListener("DOMContentLoaded", updateIndicators);


    function sendEmail(email, username, subject, body) { 
          fetch('adminSendEmail.php', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
              },
              body: `email=${encodeURIComponent(email)}&username=${encodeURIComponent(username)}&subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`
          })
          .then(response => response.json())
          .then(data => {
              if (data.status === "success") {
                  console.log("Email sent successfully!");
              } else {
                  console.error("Error sending email: " + data.message);
              }
          })
          .catch(error => console.error("Request failed: " + error));
      }

    function updateApprovalStatus(tripID, status, email, username, title) {
          if (!confirm(`Are you sure you want to ${status.toLowerCase()} this trip?`)) return;

          fetch('updateTripApproval.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: `tripID=${tripID}&status=${status}`
          })
          .then(response => response.json())
          .then(data => {
              if (data.status === "success") {
                  alert("Trip status updated successfully!");
                  const subject = "Trip Plan Approval Status Update";
                  const body = `Dear ${username},\n\nYour trip plan, <strong>${title}</strong> has been ${status.toLowerCase()}.\n\nThank you for your understanding.\n\nBest regards,\nGo Lah! Team`;
                  sendEmail(email, username, subject, body); 
                  window.location.href = 'approveTrip.php';
              } else {
                  alert("Error: " + data.message);
              }
          })
          .catch(error => alert("Request failed!"));

          
      }

    function deleteTrip(tripID, status, email, username, title) {
        if (confirm(`Are you sure you want to ${status.toLowerCase()} this trip?`)) {
            fetch('deleteTrip.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `tripID=${encodeURIComponent(tripID)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Trip deleted/rejected successfully.');
                    const subject = "Trip Plan Deletion/Rejection Notification";
                    const body = `Dear ${username},\n\nYour trip plan, <strong>${title}</strong> has been ${status.toLowerCase()}.\n\nThank you for your understanding.\n\nBest regards,\nGo Lah! Team`;
                    sendEmail(email, username, subject, body); 
                    window.location.href = 'approveTrip.php';
                } else {
                    alert('Failed to delete trip: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the trip.');
            });
    }
    }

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
});
</script>


