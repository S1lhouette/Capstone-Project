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

// Retrieve pending approvals
$stmt = $dbConn->prepare("SELECT userID, username, email FROM users WHERE approvalStatus = 'Pending'");
$stmt->execute();
$stmt->bind_result($userID, $username, $email);

// Store results in an array
$pendingApprovals = [];
while ($stmt->fetch()) {
    $pendingApprovals[] = ['userID' => $userID, 'username' => $username, 'email' => $email];
}
$stmt->close();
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
    table{
    border: 1px solid #ccc; 
    width: 80%;
    border-collapse: collapse; /*removing space between cells */
    }

    th, td {
    border: 1px solid #ccc;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 10px;
    text-align: center;
    background-color: #f9f9f9;
    }

    /* Approvals page's Button Styling */
    .options_approve, .options_deny {
        border: none;
        border-radius: 4px;
        padding: 10px 18px;
        margin: 5px;
        cursor: pointer;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        transition: all 0.2s ease-in-out;
        position: relative;
        overflow: hidden;
        font-size: 0.9em;
    }

    .options_approve {
        background-color: #4CAF50;
        color: white;
        box-shadow: 0 2px 5px rgba(76, 175, 80, 0.3);
    }

    .options_deny {
        background-color: #ff4d4d;
        color: white;
        box-shadow: 0 2px 5px rgba(255, 77, 77, 0.3);
    }

    .options_approve:hover {
        background-color: #45a049;
        box-shadow: 0 4px 8px rgba(76, 175, 80, 0.5);
    }

    .options_deny:hover {
        background-color: #e64040;
        box-shadow: 0 4px 8px rgba(255, 77, 77, 0.5);
    }

    .options_approve:active, .options_deny:active {
        transform: translateY(1px);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .noPendingMessage{
      font-size: 18px;
      margin-bottom: 8%;
    }

    @media (max-width: 1020px) {
      .noPendingMessage{
      font-size: 18px;
      margin-bottom: 13%;
    }
    }

  @media (max-width: 880px) {
      .noPendingMessage{
      font-size: 18px;
      margin-bottom: 30%;
    }
    }    


    @media (max-width: 768px) {
      .noPendingMessage{
      font-size: 12px;
      margin-bottom: 40%;
    }

      h3{
        margin-top:-6%;
        }
    }

    @media (max-width: 580px) {
      h3{
        margin-top:-8.5%;
        }
    }

    @media (max-width: 468px) {
        th, td{
        font-size: 10px;
        }

        p{
        font-size: 15px;
        }

        h3{
        font-size: 20px;
        margin-top:-10%;
        }
    }

    @media (max-width: 390px) {
      h3{
        margin-top:-16%;
        }
    }

  </style>

    <!-- <link rel="stylesheet" href="approval.css">  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Major+Mono+Display&display=swap" rel="stylesheet">
</head>
<body>
<br><br><br><br><br><br><br><br>

    <h3 style="margin-left: 7.5%;"><b>Approval</b></h2>
    <p style="margin-left: 7.5%;  margin-top:1%">
    There are (<?php echo count($pendingApprovals); ?>) pending approval(s). </p>
        
    <center>
    <?php if (count($pendingApprovals) > 0): ?>
    <table class="approvalTable">
      <tr>
        <th width="25%" height="30px">Name</th>
        <th width="50%">Email</th>
        <th>Options</th>
      </tr>
      
      <?php foreach ($pendingApprovals as $approval): ?>
      <tr>
        <td><?php echo htmlspecialchars($approval['username']); ?></td>
        <td><?php echo htmlspecialchars($approval['email']); ?></td>
        <td>
          <button class="options_approve" 
            onclick="updateApprovalStatus('<?php echo $approval['userID']; ?>', '<?php echo $approval['username']; ?>', '<?php echo $approval['email']; ?>', 'Approved')">
          Approve</button>

          <button class="options_deny" 
            onclick="updateApprovalStatus('<?php echo $approval['userID']; ?>', '<?php echo $approval['username']; ?>', '<?php echo $approval['email']; ?>', 'Denied')">
          Deny</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php else: ?>
      <p class="noPendingMessage" style="margin-top: 70px; color: #555;">No users are currently awaiting approval.</p>
<?php endif; ?>
  </center>
    <br><br><br><br><br><br><br><br><br>

    <script>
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

      function updateApprovalStatus(userID, username, email, status) {
          if (!confirm(`Are you sure you want to ${status.toLowerCase()} this user?`)) return;

          fetch('updateUserApproval.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: `userID=${userID}&status=${status}`
          })
          .then(response => response.json())
          .then(data => {
              if (data.status === "success") {
                  alert("User status updated successfully!");
                  const subject = "Account Approval Status Update";
                  const body = `Dear ${username},\n\nYour account has been ${status.toLowerCase()}.\n\nThank you for your understanding.\n\nBest regards,\nGo Lah! Team`;
                  sendEmail(email, username, subject, body); 
                  location.reload(); // Refresh after sending email
              } else {
                  alert("Error: " + data.message);
              }
          })
          .catch(error => alert("Request failed!"));
      }

    </script>
</body>
</html>

<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>