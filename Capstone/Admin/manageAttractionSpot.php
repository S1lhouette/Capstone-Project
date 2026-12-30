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

// Fetch the list of attractions 
$spotStmt = $dbConn->prepare("SELECT a.spotID, a.city, a.description, a.picture, u.username 
                              FROM attractionspot a
                              JOIN users u ON a.userIDadmin = u.userID");
$spotStmt->execute();
$spotStmt->bind_result($spotID, $city, $description, $picture, $username);

$spotList = [];
while ($spotStmt->fetch()) {
    $spotList[] = [
        'spotID' => $spotID,
        'city' => $city,
        'description' => $description,
        'picture' => $picture,
        'username' => $username
    ];
}
$spotStmt->close();
?>

<!-- header -->
<?php include '../Main/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link rel="stylesheet" href="attraction.css">

    <style>
        .empty-state {
            text-align: center;
            padding: 90px 20px;
            color: #6c757d;
            margin-bottom: 5%
        }
        .empty-state h3 {
            margin-bottom: 10px;
            font-size: 1.5em;
        }

        .attractions-grid.single-column {
            display: flex !important;
            flex-direction: column;
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .filters{
                margin-top: -6% ;
            }

            .empty-state {
                margin-bottom: 70%;
            }
        }

        @media (max-width: 580px) {
        .filters{
            margin-top:-8.5%;
            }
        }

        @media (max-width: 468px) {
            .filter-group {
                font-size: 15px;
            }
        }

         @media (max-width: 400px) {
        .filters{
            margin-top:-12%;
            }
        }
    </style>
</head>
<body>
    <br><br><br><br><br><br>

    <br><br>
        <div class="filters">
            <div class="filter-group">
                <label for="stateFilter">Filter by State:</label>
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

        <div class="container">
            <div class="attractions-grid">
                <?php if (!empty($spotList)): ?>
                    <?php foreach ($spotList as $spot): ?>
                        <div class="attraction-card" data-city="<?php echo htmlspecialchars($spot['city']); ?>">
                            <?php $imagePaths = json_decode($spot['picture'], true); ?>
                                <img src="<?php echo htmlspecialchars($imagePaths[0]); ?>" class="attraction-image" alt="<?php echo htmlspecialchars($spot['city']); ?>">

                            <div class="attraction-content">
                                <h3 class="attraction-title" >📍 <?php echo htmlspecialchars($spot['city']); ?></h3> 
                                <p class="attraction-description">👤 Added by: <strong><?php echo htmlspecialchars($spot['username']); ?></strong></p>
                                <p class="attraction-description"><?php echo htmlspecialchars($spot['description']); ?></p>
                                
                                <div class="attraction-actions">
                                    <button class="btn btn-delete" onclick="deleteSpot('<?php echo $spot['spotID']; ?>')">🗑️ Delete </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div id="noAttractionsMessage" class="empty-state" style="display: none;">
                        <h3>No matching attractions found</h3>
                        <p>Try selecting a different state.</p>

                    </div>

                <?php else: ?>
                        <script>
                            alert('No attraction spots. Please add at least 1.'); 
                            window.location.href='addAttractionSpot.php';
                        </script>
                <?php endif; ?>
            </div>
        </div>
            
        <br><br><br><br>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const stateFilter = document.getElementById('stateFilter');
                const attractionCards = document.querySelectorAll('.attraction-card');

                function applyFilters() {
                    const selectedState = stateFilter.value;
                    const noMsg = document.getElementById('noAttractionsMessage');
                    const grid = document.querySelector('.attractions-grid'); //add this line to remove the multi column layout when no attractions 
                    let visibleCount = 0;

                    attractionCards.forEach(card => {
                        const cardCity = card.getAttribute('data-city');
                        const isMatch = (selectedState === 'all' || cardCity === selectedState);

                        if (isMatch) {
                            card.style.display = '';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    // Show or hide the empty message
                    noMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
                    if (visibleCount === 0) {
                        grid.classList.add('single-column');
                    } else {
                        grid.classList.remove('single-column');
                    }
                }


            // Add event listeners to the filters
            stateFilter.addEventListener('change', applyFilters);

            // Initial filter application to show only chosen state
            applyFilters();
        });
        

        function deleteSpot(spotID) {
            if (confirm("Are you sure you want to delete this attraction spot?")) {
                // Create an AJAX request to delete the spot
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "deleteSpot.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        alert(xhr.responseText);
                        // Reload the page to reflect the changes
                        window.location.reload();
                    }
                };
                xhr.send("spotID=" + spotID);
            }
        }
    </script>

</body>
</html>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>