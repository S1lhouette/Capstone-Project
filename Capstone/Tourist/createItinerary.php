<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';

if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tourist') {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['userID'];

// Verify user exists in database
$checkUser = $dbConn->prepare("SELECT userID FROM users WHERE userID = ?");
$checkUser->bind_param("s", $userID);
$checkUser->execute();
$result = $checkUser->get_result();

if ($result->num_rows == 0) {
    // User doesn't exist in database
    session_destroy();
    header("Location: login.php?error=invalid_user");
    exit();
}
$checkUser->close();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GoLah!</title>
    <link rel="stylesheet" href="createItinerary.css">
    <link rel="stylesheet" href="flatpickr/flatpickr.min.css">
</head>


<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/header.php'; ?>

<body>
    <div id="loadingOverlay">
        <div class="spinner"></div>
        <p>GoLah! is generating your itinerary, please wait...</p>
    </div>
    <main>
        <div class="container">
            <h1>Plan Your Trip in Malaysia</h1>
            <form action="/Capstone/Tourist/saveData.php" method="POST">
                <input type="hidden" name="userID" value="<?php echo htmlspecialchars($userID); ?>">
                <label for="city">Choose a City:</label>
                <select id="city" name="city" required>
                    <option value="">--Select City--</option>
                    <option value="Johor">Johor</option>
                    <option value="Kedah">Kedah</option>
                    <option value="Klang Valley">Klang Valley</option>
                    <option value="Labuan">Labuan</option>
                    <option value="Malacca">Malacca</option>
                    <option value="Negeri Sembilan">Negeri Sembilan</option>
                    <option value="Pahang">Pahang</option>
                    <option value="Pulau Pinang">Pulau Pinang</option>
                    <option value="Perak">Perak</option>
                    <option value="Perlis">Perlis</option>
                    <option value="Sabah">Sabah</option>
                    <option value="Sarawak">Sarawak</option>
                    <option value="Terengganu">Terengganu</option>

                </select>

                <label for="duration">Select Your Trip Duration:</label>
                <input type="text" id="duration" name="duration" required placeholder="Select date range">

                <!-- Hidden inputs to store actual start and end dates -->
                <input type="hidden" id="start_date" name="start_date">
                <input type="hidden" id="end_date" name="end_date">

                <div class="pax-selector">
                    <label>Pax Details:</label>

                    <div class="pax-group">
                        <span>Adults (18+)</span>
                        <div class="pax-controls">
                            <button type="button" class="minus" onclick="updateCount('adults', -1)">−</button>
                            <span id="adults-count">1</span>
                            <button type="button" class="plus" onclick="updateCount('adults', 1)">+</button>
                            <input type="hidden" name="adults" id="adults" value="1">
                        </div>
                    </div>

                    <div class="pax-group">
                        <span>Children (0–17)</span>
                        <div class="pax-controls">
                            <button type="button" class="minus" onclick="updateCount('children', -1)">−</button>
                            <span id="children-count">0</span>
                            <button type="button" class="plus" onclick="updateCount('children', 1)">+</button>
                            <input type="hidden" name="children" id="children" value="0">
                        </div>
                    </div>

                    <div class="pax-group">
                        <span>Elderly (60+)</span>
                        <div class="pax-controls">
                            <button type="button" class="minus" onclick="updateCount('elderly', -1)">−</button>
                            <span id="elderly-count">0</span>
                            <button type="button" class="plus" onclick="updateCount('elderly', 1)">+</button>
                            <input type="hidden" name="elderly" id="elderly" value="0">
                        </div>
                    </div>
                </div>
                <button type="submit">Generate Itinerary</button>
            </form>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="flatpickr/flatpickr.min.js"></script>
    <script src="/Capstone/Tourist/script.js"></script>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>
</body>

</html>