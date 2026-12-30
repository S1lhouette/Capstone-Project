<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Get user ID from session
$userID = isset($_SESSION['userID']) ? urldecode($_SESSION['userID']) : '';
error_log("Received userID: '" . $userID . "'");

// Validate userID format
if (empty($userID)) {
    echo "User ID cannot be empty.";
    exit;
}

// New User ID
$userID = preg_replace('/[^A-Za-z0-9]/', '', $userID);

if (!preg_match('/^U\d+$/', $userID)) {
    echo "Invalid user ID format. ID must start with 'U' followed by numbers.";
    exit;
}

// $userID = isset($_SESSION['userID']) ? intval($_SESSION['userID']) : 0;
$query = isset($_GET['query']) ? $dbConn->real_escape_string($_GET['query']) : '';
$deliverTourAt = $_GET['deliverTourAt'] ?? ''; // Filter for Tour Guides by location
$tripCity = $_GET['city'] ?? ''; // Filter for Trips by city
$sort = $_GET['sort'] ?? 'latest';
$activeTab = $_GET['tab'] ?? 'users'; // Default active tab
$pageUsers = max(1, intval($_GET['user_page'] ?? 1));
$pageTrips = max(1, intval($_GET['trip_page'] ?? 1));
$limit = 5; // Number of results per page
$offsetUsers = ($pageUsers - 1) * $limit;
$offsetTrips = ($pageTrips - 1) * $limit;

// Define default profile picture paths
$defaultAdminPic = '/Capstone/Image/admin.png';
$defaultGuidePic = '/Capstone/Image/tourGuide.png';
$defaultTouristPic = '/Capstone/Image/tourist.png';
$defaultTripImage = '/Capstone/Image/Sky.avif'; // Fallback for trip images
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah! - Search Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Capstone/Main/search.css" rel="stylesheet">
    <style>
    .container {
        margin-top: 80px;
        margin-bottom: 50px;
        max-width: 80%;
    }

    @media (max-width: 480px) {
        .password-row {
            font-size: 8px;
            gap: 5px;
        }

        .change-password-button{
            padding: 3px 10px;
            font-size: 8.5px;
        }
    }

    /* Role badge styling */
    .role-badge {
        padding: 4px 10px;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 15px;
        white-space: nowrap;
        margin-left: auto; /* Pushes badge to the right */
        color: #495057; /* Darker text for better contrast on light pastel backgrounds */
    }

    /* Specific colors for Tour Guide and Tourist roles */
    .role-tour-guide {
        background-color:#B2F2BB; /* Pastel Green */
        color: #333; /* A slightly darker text for better readability on light blue */
    }

    .role-tourist {
        background-color: #FFFACD; /* Pastel Yellow (Lemon Chiffon) */
        color: #333; /* A slightly darker text for better readability on light yellow */
    }
    </style>
</head>
<body>
<?php include '../Main/header.php'; ?>

<main>
    <div class="container">
        <h3>Search Results for: <em><?= htmlspecialchars($query) ?></em></h3>

        <ul class="nav nav-tabs mt-3" id="searchTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link <?= $activeTab === 'users' ? 'active' : '' ?>" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">Users</button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $activeTab === 'trips' ? 'active' : '' ?>" id="trips-tab" data-bs-toggle="tab" data-bs-target="#trips" type="button">Trips</button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade <?= $activeTab === 'users' ? 'show active' : '' ?>" id="users" role="tabpanel">
                <form method="GET" class="row g-2 align-items-end mt-3">
                    <input type="hidden" name="query" value="<?= htmlspecialchars($query) ?>">
                    <input type="hidden" name="trip_page" value="1">
                    <input type="hidden" name="tab" value="users">
                    <div class="col-md-4">
                        <label class="form-label">Search Tour Guides by Location:</label>
                        <select name="deliverTourAt" class="form-select">
                            <option value="All" <?= $deliverTourAt === 'All' ? 'selected' : '' ?>>All</option>
                            <?php
                            $locations = ['Johor','Kedah','Kelantan','Klang Valley','Labuan','Malacca','Negeri Sembilan','Pahang','Penang','Perak','Perlis','Sabah','Sarawak','Terengganu'];
                            sort($locations);
                            foreach ($locations as $location) {
                                $selected = $location === $deliverTourAt ? 'selected' : '';
                                echo "<option value='$location' $selected>$location</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>

                <ul class="list-group mt-3">
                    <?php
                    // Base query for users
                    $sqlUsersBase = "SELECT userID, username, profilePicture, role, deliverTourAt FROM Users WHERE approvalStatus = 'Approved' AND role != 'Admin'";

                    // Apply location filter for tour guides if 'deliverTourAt' is specified and not 'All'
                    if (!empty($deliverTourAt) && $deliverTourAt !== 'All') {
                        $escapedLocation = $dbConn->real_escape_string($deliverTourAt);
                        $sqlUsersBase .= " AND role = 'Tour Guide' AND deliverTourAt LIKE '%$escapedLocation%'";
                    }
                    // If 'deliverTourAt' is 'All', specifically filter for 'Tour Guide' role
                    elseif ($deliverTourAt === 'All') {
                        $sqlUsersBase .= " AND role = 'Tour Guide'";
                    }
                    // If no 'deliverTourAt' filter is applied, but a general query exists, apply it to username
                    elseif (!empty($query)) {
                        $escapedQuery = $dbConn->real_escape_string($query);
                        $sqlUsersBase .= " AND username LIKE '%$escapedQuery%'";
                    }

                    // Get total count for pagination
                    $resUsersAll = $dbConn->query($sqlUsersBase);
                    $totalUsers = $resUsersAll->num_rows;

                    // Apply pagination
                    $sqlUsersPaginated = $sqlUsersBase . " LIMIT $limit OFFSET $offsetUsers";
                    $resUsers = $dbConn->query($sqlUsersPaginated);

                    // Role label mapping
                    $roleLabels = [
                        'Tour Guide' => 'Tour Guide',
                        'Tourist' => 'Tourist',
                    ];

                    if ($resUsers->num_rows > 0) {
                        while ($row = $resUsers->fetch_assoc()) {
                            $uid = $row['userID'];
                            $username = htmlspecialchars($row['username']);
                            $role = htmlspecialchars($row['role']);
                            $badge = $roleLabels[$role] ?? ucfirst($role);
                            $roleClass = strtolower(str_replace(' ', '-', $role));

                            // Corrected: Handle profile pictures as file paths
                            $profilePic = '';
                            if (!empty($row['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $row['profilePicture'])) {
                                $profilePic = htmlspecialchars($row['profilePicture']);
                            } else {
                                // Fallback to default image based on role
                                if ($role === 'Admin') {
                                    $profilePic = $defaultAdminPic;
                                } elseif ($role === 'Tour Guide') {
                                    $profilePic = $defaultGuidePic;
                                } else { // Tourist
                                    $profilePic = $defaultTouristPic;
                                }
                            }

                            // Determine profile link based on role
                            $profileLink = '';
                            if ($role === 'Tour Guide') {
                                $profileLink = "/Capstone/TourGuide/guideProfile.php?userID=$uid";
                            } elseif ($role === 'Tourist') {
                                $profileLink = "/Capstone/Tourist/touristProfile.php?userID=$uid";
                            }
                            // Admins typically don't have public profiles linked here, but you can add one if needed
                            // For simplicity, we'll only make Tour Guide and Tourist profiles clickable for now.
                            // If role is admin or other, profileLink will remain empty, making the <a> tag effectively inert.
                            $linkStart = !empty($profileLink) ? "<a href='$profileLink' class='text-decoration-none'>" : "";
                            $linkEnd = !empty($profileLink) ? "</a>" : "";

                            echo $linkStart . "
                                <li class='list-group-item d-flex align-items-center gap-3' style='cursor: pointer;'>
                                    <img src='$profilePic' alt='Profile Picture' class='rounded-circle' style='width: 50px; height: 50px; object-fit: cover;'>
                                    <span class='text-dark fw-semibold'>$username</span>
                                    <span class='role-badge role-$roleClass'>$badge</span>
                                </li>" . $linkEnd;
                        }
                    } else {
                        echo "<li class='list-group-item text-muted'>No users found.</li>";
                    }
                    ?>
                </ul>

                <nav class="mt-2">
                    <ul class="pagination">
                        <?php
                        $totalPagesUsers = ceil($totalUsers / $limit);
                        for ($i = 1; $i <= $totalPagesUsers; $i++) {
                            $active = $i == $pageUsers ? 'active' : '';
                            echo "<li class='page-item $active'>
                                    <a class='page-link' href='?query=" . urlencode($query) . "&user_page=$i&tab=users&deliverTourAt=" . urlencode($deliverTourAt) . "'>$i</a>
                                </li>";
                        }
                        ?>
                    </ul>
                </nav>
            </div>
            <div class="tab-pane fade <?= $activeTab === 'trips' ? 'show active' : '' ?>" id="trips" role="tabpanel">
                <form method="GET" class="row g-2 align-items-end mt-3">
                    <input type="hidden" name="query" value="<?= htmlspecialchars($query) ?>">
                    <input type="hidden" name="user_page" value="1">
                    <input type="hidden" name="tab" value="trips">
                    <div class="col-md-4">
                        <label class="form-label">Filter by City:</label>
                        <select name="city" class="form-select">
                            <option value="All" <?= $tripCity === 'All' ? 'selected' : '' ?>>All</option>
                            <?php
                            $cities = ['Johor','Kedah','Kelantan','Klang Valley','Labuan','Malacca','Negeri Sembilan','Pahang','Penang','Perak','Perlis','Sabah','Sarawak','Terengganu'];
                            sort($cities);
                            foreach ($cities as $city) {
                                $selected = $city === $tripCity ? 'selected' : '';
                                echo "<option value='$city' $selected>$city</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sort:</label>
                        <select name="sort" class="form-select">
                            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Latest</option>
                            <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Apply</button>
                    </div>
                </form>

                <ul class="list-group mt-3">
                    <?php
                    $orderBy = $sort === 'oldest' ? 'ASC' : 'DESC';
                    $sqlTripsBase = "SELECT tripID, title, picture FROM ItineraryRequests WHERE approvalStatus = 'Approved'";

                    // Filter by city (ignores search query)
                    if (!empty($tripCity) && $tripCity !== 'All') {
                        $escapedCity = $dbConn->real_escape_string($tripCity);
                        $sqlTripsBase .= " AND city = '$escapedCity'";
                    }
                    // If city is "All", show all approved trips
                    elseif ($tripCity === 'All') {
                        // No additional filter needed if "All" is selected
                    }
                    // If no city filter, apply search query to trip title
                    elseif (!empty($query)) {
                        $escapedQuery = $dbConn->real_escape_string($query);
                        $sqlTripsBase .= " AND title LIKE '%$escapedQuery%'";
                    }

                    // Apply sorting
                    $sqlTripsBase .= " ORDER BY tripID $orderBy";

                    // Get total count
                    $resTripsAll = $dbConn->query($sqlTripsBase);
                    $totalTrips = $resTripsAll->num_rows;

                    // Apply pagination
                    $sqlTripsPaginated = $sqlTripsBase . " LIMIT $limit OFFSET $offsetTrips";
                    $resTrips = $dbConn->query($sqlTripsPaginated);

                    if ($resTrips->num_rows > 0) {
                        while ($row = $resTrips->fetch_assoc()) {
                            $tripID = htmlspecialchars($row['tripID']); // Remove (int) casting and add htmlspecialchars for safety
                            $title = htmlspecialchars($row['title']);

                            $imagePathRaw = $row['picture'];
                            $imagePathArray = json_decode($imagePathRaw, true);

                            // Check if decoding was successful and the array has at least one element
                            if (is_array($imagePathArray) && count($imagePathArray) > 0 && !empty($imagePathArray[0]) && file_exists($_SERVER['DOCUMENT_ROOT'] . $imagePathArray[0])) {
                                $image = htmlspecialchars($imagePathArray[0]); // Use the first image path directly
                            } else {
                                $image = $defaultTripImage; // fallback image
                            }

                            // Fetch a short description from ItineraryRequests
                            $descQuery = "SELECT description FROM ItineraryRequests WHERE tripID = ? AND description IS NOT NULL LIMIT 1"; // Use prepared statement
                            $stmt = $dbConn->prepare($descQuery);
                            $stmt->bind_param("s", $row['tripID']); // Bind as string
                            $stmt->execute();
                            $descResult = $stmt->get_result();
                            $desc = '';
                            if ($descResult && $descResult->num_rows > 0) {
                                $descRow = $descResult->fetch_assoc();
                                $descWords = explode(' ', strip_tags($descRow['description']));
                                $desc = implode(' ', array_slice($descWords, 0, 15)) . (count($descWords) > 15 ? '...' : '');
                            }
                            $stmt->close();

                            echo "<a href='/Capstone/Main/tripDetail.php?tripID=$tripID' class='text-decoration-none'>
                                <li class='list-group-item' style='cursor: pointer;'>
                                    <div class='d-flex gap-3'>
                                        <img src='$image' alt='Trip Image' style='width: 80px; height: 80px; object-fit: cover; border-radius: 8px;'>
                                        <div>
                                            <div class='text-dark fw-semibold'>$title</div>
                                            <p class='mb-0 text-muted' style='font-size: 0.9rem;'>$desc</p>
                                        </div>
                                    </div>
                                </li>
                                </a>";
                        }
                    } else {
                        echo "<li class='list-group-item text-muted'>No trips found.</li>";
                    }
                    ?>
                </ul>

                <nav class="mt-2">
                    <ul class="pagination">
                        <?php
                        $totalPagesTrips = ceil($totalTrips / $limit);
                        for ($i = 1; $i <= $totalPagesTrips; $i++) {
                            $active = $i == $pageTrips ? 'active' : '';
                            echo "<li class='page-item $active'>
                                    <a class='page-link' href='?query=" . urlencode($query) . "&trip_page=$i&tab=trips&city=" . urlencode($tripCity) . "&sort=$sort'>$i</a>
                                </li>";
                        }
                        ?>
                    </ul>
                </nav>
            </div>
            </div>
    </div>
</main>

<?php include '../Main/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>