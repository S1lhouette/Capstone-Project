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


// Retrieve the user ID from the query string
$userID = isset($_GET['userID']) ? $_GET['userID'] : '';

// Fetch the user details from the database
$stmt = $dbConn->prepare("SELECT username, email, role, profilePicture, languagesSpoken, deliverTourAt, bio, phoneNum, certificate, countryCode FROM users WHERE userID = ?");
$stmt->bind_param("s", $userID);
$stmt->execute();
$stmt->bind_result($username, $email, $userRole, $profilePicPath, $languagesSpoken, $deliverTourAt, $bio, $phoneNum, $certificate, $countryCode);
$stmt->fetch();
$stmt->close();


// Check if the profile picture is empty or NULL
if (!empty($profilePicPath)) {
  $profilePicture = htmlspecialchars($profilePicPath);
} else {
  if ($userRole == 'Tourist'){
    $profilePicture = "/Capstone/Image/tourist.png"; // Default avatar
  }elseif($userRole == 'Tour Guide'){
    $profilePicture = "/Capstone/Image/tourGuide.png"; // Default avatar
  }elseif($userRole == 'Admin'){
    $profilePicture = "/Capstone/Image/admin.png"; // Default avatar
  }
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
    /* edit profile */
    .profile-container {
      width: 70%;
      background-color: #ffffff;
      border: 1px solid #cccccc;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .picture-wrapper { 
      position: relative;
      width: 80px;
      height: 80px;
    }

    .edit-profile-img{
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 1px solid #cccccc;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }


    .input-group {
      margin-bottom: 15px;
      text-align: left;
      position: relative;
    }

    .input-group input{
      width: 100%;
      padding: 8px;
      border: 1px solid #cccccc;
      border-radius: 4px;
      background-color: #f9f9f9;
    }

    .input-group input:read-only {
      background-color: #eaeaea;
      cursor: not-allowed;
    }

    @media (max-width: 468px) {
        p{
        font-size: 15px;
        }

        .profile-container {
          font-size: smaller;
        }
        .h3{
          margin-top:-15%;
        }
    }

    @media (max-width: 768px) {
      h3{
        margin-top:-6%;
        }
    }

     @media (max-width: 580px) {
      h3{
        margin-top:-8.5%;
        }
    }

    @media (max-width: 390px) {
      h3{
        margin-top:-14%;
        }
    }
  </style>
</head>
<body>
<br><br><br><br><br><br><br><br>

    <h3 style="margin-left: 7.5%;"><b>View Account Details</b></h2>
    <p style="margin-left: 7.5%; margin-top:1%">
    You are currently viewing ID : <?php echo htmlspecialchars($userID); ?> </p>
    
    <center>
        <div class="profile-container">
            <!-- Profile Picture Section -->
            <div class="profile-picture">
              <div class="picture-wrapper">
                <img src="<?php echo $profilePicture; ?>" alt="Profile Pic" class="edit-profile-img">
              </div>
            </div>
        
            <!-- Form Section -->
            <form class="profile-form">
                <!-- Role Field -->
                <div class="input-group">
                    <label for="role"><b>Role</b></label>
                    <input type="text" id="role" value="<?php echo htmlspecialchars($userRole); ?>" readonly>
                </div>

            <!-- Username Field -->
                <div class="input-group">
                    <label for="username"><b>Username</b></label>
                    <input type="text" id="username" value="<?php echo htmlspecialchars($username); ?>" readonly>
                </div>

                <!-- Email Field -->
                <div class="input-group">
                    <label for="email"><b>Email</b></label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                </div>

                <!-- Phone Num Field -->
                    <div class="input-group">
                        <label for="phoneNum"><b>Phone Number</b></label>
                        <input type="text" id="phoneNum" value="<?php echo htmlspecialchars($countryCode); ?> <?php echo htmlspecialchars($phoneNum); ?>" readonly>
                    </div>


                <?php if ($userRole == 'Tour Guide'): ?>
                    <!-- Languages Spoken Field -->
                    <div class="input-group">
                        <label for="languagesSpoken">Language(s) Spoken</label>
                        <input type="text" id="languagesSpoken" value="<?php echo htmlspecialchars($languagesSpoken); ?>" readonly>
                    </div>

                    <!-- Deliver Tour Field -->
                    <div class="input-group">
                        <label for="deliverTourAt">Deliver Tour At</label>
                        <input type="text" id="deliverTourAt" value="<?php echo htmlspecialchars($deliverTourAt); ?>" readonly>
                    </div>

                    <!-- Bio Field -->
                    <div class="input-group">
                        <label for="bio">Bio</label>
                        <?php if (empty($bio)) {
                            $bio = "No bio available.";
                        } ?>
                        <input type="text" id="bio" value="<?php echo htmlspecialchars($bio); ?>" readonly>
                    </div>

                    <!-- certificate Field -->
                    <?php if (!empty($certificate)): ?>
                      <div class="input-group">
                        <label for="certificate">Certificate</label><br> 
                       <?php $certLink = '/Capstone/Admin/view_certificate.php?file=' . urlencode(basename($certificate)); ?>
                      <iframe src="<?php echo $certLink; ?>" width="100%" height="500px" style="border:1px solid #ccc;"></iframe>
                      
                      </div>

                    <?php endif; ?>
                    
                <?php elseif ($userRole == 'Tourist'): ?>
                    <!-- Bio Field -->
                    <div class="input-group">
                        <label for="bio">Bio</label>
                        <?php if (empty($bio)) {
                            $bio = "No bio available.";
                        } ?>
                        <input type="text" id="bio" value="<?php echo htmlspecialchars($bio); ?>" readonly>
                    </div>
                <?php endif; ?>
        
            </form>

          </div>
    </center><br><br>

</body>
</html>

<?php include '../Main/footer.php'; ?>