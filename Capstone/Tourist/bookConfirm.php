<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_now'])) {
    $userIDtourist = $_SESSION['userID'] ?? null; // Make sure user is logged in and session has userID
    $tripID = isset($_POST['tripID']) ? trim($_POST['tripID']) : '';
    $adultNum = intval($_POST['adultNum']);
    $childNum = intval($_POST['childNum']);
    $elderlyNum = intval($_POST['elderlyNum']);
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $status = 'pending';
    $request_time = date('Y-m-d H:i:s');

    if ($userIDtourist && $tripID && $startDate && $endDate) {
        $stmt = $dbConn->prepare("INSERT INTO booking (tripID, userIDtourist, status, startDate, endDate, adultNum, elderlyNum, childNum, requestTime) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssiis", $tripID, $userIDtourist, $status, $startDate, $endDate, $adultNum, $elderlyNum, $childNum, $request_time);
        if ($stmt->execute()) {
            // Fetch tour guide email for this trip
            $guideEmail = '';
            $guideName = '';
            $tripTitle = '';
            $tripQuery = $dbConn->prepare("SELECT ir.title, u.email, u.username FROM itineraryrequests ir JOIN users u ON ir.userID = u.userID WHERE ir.tripID = ?");
            $tripQuery->bind_param("s", $tripID);
            $tripQuery->execute();
            $tripQuery->bind_result($tripTitle, $guideEmail, $guideName);
            if ($tripQuery->fetch() && !empty($guideEmail)) {
                // Prepare email
                $subject = "New Booking Received for Your Trip!";
                $body = "Dear $guideName,\n\nYou have received a new booking for your trip: \"$tripTitle\".\n\nPlease log in to GoLah! to view the booking details.\n\nBest regards,\nGoLah! Team";
                // Send email using your API
                $postdata = http_build_query([
                    'email' => $guideEmail,
                    'username' => $guideName,
                    'subject' => $subject,
                    'body' => $body
                ]);
                $opts = ['http' =>
                    [
                        'method'  => 'POST',
                        'header'  => 'Content-type: application/x-www-form-urlencoded',
                        'content' => $postdata
                    ]
                ];
                $context  = stream_context_create($opts);
                @file_get_contents("http://localhost/Capstone/Admin/adminSendEmail.php", false, $context);
            }
            $tripQuery->close();

            echo "<script>alert('Booking successful!'); window.location.href='/Capstone/Main/tripDetail.php?tripID=" . $tripID . "';</script>";
            exit;
        } else {
            echo "<script>alert('Booking failed. Please try again.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Missing booking information.');</script>";
    }
}

$tripID = isset($_GET['tripID']) ? trim($_GET['tripID']) : '';
$adultNum = isset($_GET['adult']) ? intval($_GET['adult']) : 0;
$childNum = isset($_GET['child']) ? intval($_GET['child']) : 0;
$elderlyNum = isset($_GET['elderly']) ? intval($_GET['elderly']) : 0;

$trip = null;
if ($tripID > 0) {
    $stmt = $dbConn->prepare("SELECT * FROM itineraryrequests WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $result = $stmt->get_result();
    $trip = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GoLah!</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:wght@400;700&family=Josefin+Slab:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e6e6e6 0%, #b3e0f2 100%);
      margin: 0;
      padding: 0;
    }
    main {
        min-height: 100vh;
        padding: 200px;
    }
    html {
    scroll-behavior: smooth;
    }
    .container {
      background: #fff;
      width: 420px;
      margin: 40px auto;
      border-radius: 14px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.10);
      padding: 28px 28px 36px 28px;
      border: 1px solid #e0e0e0;
      padding: 30px;
      box-sizing: border-box;
    }
    .trip-image {
      width: 400px;
      height: 160px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
      border: 1px solid #d0d0d0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .trip-details {
      margin-bottom: 18px;
    }
    .trip-details p {
      margin: 7px 0;
      font-size: 17px;
      color: #333;
    }
    .party-breakdown {
      display: flex;
      gap: 14px;
      margin-bottom: 20px;
    }
    .party-btn {
      background: #f2faff;
      border: 1px solid #b3e0f2;
      border-radius: 8px;
      padding: 7px 20px;
      font-size: 15px;
      color: #2176ae;
      font-weight: bold;
      cursor: default;
      box-shadow: 0 1px 2px rgba(33,118,174,0.05);
    }
    hr {
      border: none;
      border-top: 1px solid #e0e0e0;
      margin: 20px 0 14px 0;
    }
    .payment-section {
      margin-bottom: 28px;
    }
    .payment-title {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 10px;
      color: #2176ae;
    }
    .payment-details {
      background: #f8fafd;
      border: 1px solid #b3e0f2;
      border-radius: 8px;
      padding: 14px 22px;
      width: 100%;
      font-size: 16px;
      margin-bottom: 12px;
      color: #333;
    }
    .payment-details div {
      margin-bottom: 7px;
    }
    .total {
      font-weight: bold;
      margin-top: 10px;
      color: #2176ae;
      font-size: 17px;
    }
    .book-btn {
      display: block;
      width: 100%;
      background: linear-gradient(90deg, #2176ae 0%, #57b8ff 100%);
      color: #fff;
      font-size: 21px;
      font-weight: bold;
      border: none;
      border-radius: 22px;
      padding: 12px 0;
      margin-top: 12px;
      cursor: pointer;
      transition: background 0.2s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(33,118,174,0.08);
      letter-spacing: 1px;
    }
    .book-btn:hover {
      background: linear-gradient(90deg, #185a8c 0%, #57b8ff 100%);
      box-shadow: 0 4px 16px rgba(33,118,174,0.12);
    }

    @media (max-width: 900px) {
      main {
        padding: 200px 0 40px 0; 
      }
      .container {
        width: 95vw;
        min-width: 0;
        max-width: 600px;
        padding: 18px 6vw 24px 6vw;
      }
      .trip-image {
        width: 100%;
        height: 140px;
      }
    }

    @media (max-width: 600px) {
      main {
        padding: 120px 0 10px 0; 
      }
      .container {
        width: 99vw;
        padding: 10px 2vw 16px 2vw;
        min-width: 0;
        box-shadow: none;
        border-radius: 0;
      }
      .trip-image {
        width: 100%;
        height: 90px;
        min-width: 0;
      }
      .payment-details {
        font-size: 15px;
        padding: 10px 8px;
      }
      .party-breakdown {
        flex-direction: column;
        gap: 8px;
      }
      .book-btn {
        font-size: 18px;
        padding: 10px 0;
        border-radius: 14px;
      }
    }
  </style>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>

<main>
  <div class="container">
    <?php
      // Show the first image from the picture JSON array, or fallback to default
      $imgSrc = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';
      if ($trip && !empty($trip['picture'])) {
          $imgArr = json_decode($trip['picture'], true);
          if (is_array($imgArr) && count($imgArr) > 0) {
              $imgSrc = htmlspecialchars($imgArr[0]);
          }
      }
    ?>
    
    <img class="trip-image" src="<?php echo $imgSrc; ?>" alt="<?php echo $trip ? htmlspecialchars($trip['title']) : 'Trip Image'; ?>">
    <div class="trip-details">
      <p><strong>Trip Name :</strong> <?php echo $trip ? htmlspecialchars($trip['title']) : '-'; ?></p>
      <p><strong>Duration :</strong> <?php echo $trip ? htmlspecialchars($trip['duration']) . ' days' : '-'; ?></p>
      <p><strong>Party Size :</strong> <?php echo ($adultNum + $childNum + $elderlyNum) . ' person'; ?></p>
      <p><strong>Start Date :</strong> <?php echo isset($_GET['startDate']) ? htmlspecialchars($_GET['startDate']) : '-'; ?></p>
      <p><strong>End Date :</strong> <?php echo isset($_GET['endDate']) ? htmlspecialchars($_GET['endDate']) : '-'; ?></p>
    </div>
    <div class="party-breakdown">
      <div class="party-btn">Adult : <?php echo $adultNum; ?></div>
      <div class="party-btn">Children : <?php echo $childNum; ?></div>
      <div class="party-btn">Elderly : <?php echo $elderlyNum; ?></div>
    </div>
    <hr>
    <div class="payment-section">
      <div class="payment-title">Payment Details</div>
      <div class="payment-details">
        <?php
          $partySize = $adultNum + $childNum + $elderlyNum;
          $pricePerPax = $trip ? floatval($trip['pricePerPax']) : 0;
          $baseFee = $pricePerPax * $partySize;
          $tax = $baseFee * 0.10;
          $insurance = 10 * $partySize;
          $total = $baseFee + $tax + $insurance;
        ?>
        <div>Base Fee : RM <?php echo number_format($baseFee, 2); ?></div>
        <div>Tax (10%) : RM <?php echo number_format($tax, 2); ?></div>
        <div>Insurance : RM <?php echo number_format($insurance, 2); ?></div>
        <div class="total">Total : RM <?php echo number_format($total, 2); ?></div>
      </div>
    </div>
    <form method="post" style="margin-top:20px;">
      <input type="hidden" name="tripID" value="<?php echo $tripID; ?>">
      <input type="hidden" name="adultNum" value="<?php echo $adultNum; ?>">
      <input type="hidden" name="childNum" value="<?php echo $childNum; ?>">
      <input type="hidden" name="elderlyNum" value="<?php echo $elderlyNum; ?>">
      <input type="hidden" name="startDate" value="<?php echo isset($_GET['startDate']) ? htmlspecialchars($_GET['startDate']) : ''; ?>">
      <input type="hidden" name="endDate" value="<?php echo isset($_GET['endDate']) ? htmlspecialchars($_GET['endDate']) : ''; ?>">
      <button class="book-btn" type="submit" name="book_now">Book Now</button>
    </form>
  </div>
</main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
</body>
</html>

