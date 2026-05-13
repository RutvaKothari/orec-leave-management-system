<?php 
    session_start();

    // SECURITY CHECK: Ensure they are logged in!
    if(!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    $id = $_SESSION['id'];

    // Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec'); 
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch the most accurate Available and Used balances in ONE fast query
    $balance_query = mysqli_query($conn, "SELECT available, used FROM emp WHERE id = '$id' AND (status='approve' OR status='') ORDER BY no DESC LIMIT 1");
    
    if ($balance_data = mysqli_fetch_assoc($balance_query)) {
        $available_select = $balance_data['available'];
        $used_select = $balance_data['used'];
    } else {
        $available_select = 45; // Failsafe default
        $used_select = 0;       // Failsafe default
    }

    if(isset($_REQUEST['applyt']))
    {
?>
    <div class="success" style="text-align: center; color: green; font-weight: bold; margin-top: 10px;">
        <?php echo "Leave applied successfully! <i class='fa-regular fa-face-smile'></i>";?>
    </div>
<?php 
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>oRec - Employee Dashboard</title>

    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="header">

        <div class="logo">
            <i class="fa-solid fa-otter"></i><a href="employee.php" style="text-decoration: none; color: inherit;">oRec.</a>
        </div>
        
        <div class="btn">
            <a href="apply.php">Apply Leave</a>
        </div>

    </div>

    <div class="leave">
        <div class="box">
            <p>Total Leave: 45</p>
        </div>

        <div class="box">
            <p>Available Leave: <?php echo htmlspecialchars($available_select); ?></p>
        </div>

        <div class="box">
            <p>Used Leave: <?php echo htmlspecialchars($used_select); ?></p>
        </div>
    </div>

    <div class="history">
        <h2>Leave History</h2>
        <div class="table">
            <table width="75%">
                <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>

                <?php
                    // Added "status != ''" to hide the blank row created during registration
                    $select = mysqli_query($conn,"SELECT * FROM emp WHERE id = '$id' AND status != '' ORDER BY no DESC"); 
                    
                    while($row = mysqli_fetch_assoc($select))
                    { 
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['from']); ?></td>
                    <td><?php echo htmlspecialchars($row['to']); ?></td>
                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                    
                    <td style="font-weight: bold; color: <?php 
                        if($row['status'] == 'approve') echo 'green'; 
                        elseif($row['status'] == 'reject') echo 'red'; 
                        else echo 'orange'; 
                    ?>;">
                        <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</body>

</html>