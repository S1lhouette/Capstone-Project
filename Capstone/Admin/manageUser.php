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

// Fetch all accounts from the database
$sql = "SELECT userID, username, role, approvalStatus FROM users WHERE approvalStatus = 'Approved'";
$result = $dbConn->query($sql);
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

    .options_view_user_account, .options_delete_user_account {
        border: none;
        border-radius: 4px;
        padding: 8px 14px;
        margin: 3px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .options_delete_user_account {
        background-color: #ff4d4d;
        color: white;
    }

    .options_view_user_account {
        background-color: #4CAF50;
        color: white;
    }

    .options_view_user_account:hover {
        background-color: #3d9c40;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
        letter-spacing: 0.8px;
    }

    .options_delete_user_account:hover {
        background-color: #e64040;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
        letter-spacing: 0.8px;
    }

    .options_view_user_account:active, .options_delete_user_account:active {
        transform: translateY(1px);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    } 

    @media (max-width: 468px) {
        th, td{
        font-size: 11px;
        }

        .options_view_user_account, .options_delete_user_account {
        font-size: 11px;
        }

        p{
        font-size: 15px;
        }

        h3{
        font-size: 20px;
        margin-top:-10%;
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

    <h3 style="margin-left: 7.5%;"><b>Manage User</b></h2>
    <p style="margin-left: 7.5%; font-size:20px; margin-top:1%">
    There are (<?php echo $result->num_rows; ?>) account(s).</p>


    <center>
    <table>
        <tr>
            <th width="200px" height="30px">ID</th>
            <th width="300px">Name</th>
            <th width="300px">Account Type</th>
            <th width="300px">Options</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['userID']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['role']); ?></td>
            <td>
                <button onclick="viewDetails('<?php echo $row['userID']; ?>')" class="options_view_user_account">View Details</button>
                <?php if ($row['userID'] != $_SESSION['userID']) { ?>
                    <button onclick="deleteUser('<?php echo $row['userID']; ?>')" class="options_delete_user_account">Delete Account</button>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</center><br><br>



    <script>
        function deleteUser(userID) {
            if (confirm("Are you sure you want to delete this account?")) {
                // Create an AJAX request to delete the user
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "deleteUser.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        alert(xhr.responseText);
                        // Reload the page to reflect the changes
                        window.location.reload();
                    }
                };
                xhr.send("userID=" + userID);
            }
        }

        function viewDetails(userID) {
            window.location.href = "viewAccount.php?userID=" + userID;
        }
    </script>
</body>
</html>


<!-- Placeholder for footer -->
<?php include '../Main/footer.php'; ?>