<?php
    session_start();
    
    // SECURITY CHECK: Kick them out if they aren't logged in!
    if(!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>oRec - Approve Leaves</title>

    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="header">

        <div class="logo">
            <i class="fa-solid fa-otter"></i><a href="admin.php" style="text-decoration: none; color: inherit;">oRec.</a>
        </div>
        
        <div class="btn">
            <a href="ahistory.php">History</a>
        </div>

    </div>

    <div class="pending">
        <h2>Pending Leaves</h2>

        <table width="75%">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>From</th>
                <th>To</th>
                <th>Total Days</th>
                <th>Email</th>
                <th>Reason</th>
                <th>Action</th>
            </tr>

            <?php 
                $select = mysqli_query($conn,"SELECT * FROM emp WHERE status = 'pending' AND designation = 'mng'");

                while($row = mysqli_fetch_assoc($select))
                {
            ?>

            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['from']); ?></td>
                <td><?php echo htmlspecialchars($row['to']); ?></td>
                <td><?php echo htmlspecialchars($row['days']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                <td>
                    <a href="approve_inc.php?sr=<?php echo $row['no'];?>" style="color: green; font-weight: bold; margin-right: 10px;">Approve</a>
                    <a href="reject_inc.php?sr=<?php echo $row['no'];?>" style="color: red; font-weight: bold;">Reject</a>
                </td>
            </tr>

        <?php
            }
        ?>
        </table>

    </div>

</body>

</html>