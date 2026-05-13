<?php
    session_start();
    
    // SECURITY CHECK: Kick them out to login.php if they aren't logged in!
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
    <title>oRec - Admin</title>

    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="header">
        <div class="logo">
            <i class="fa-solid fa-otter"></i><a href="login.php" style="text-decoration: none; color: inherit;">oRec.</a>
        </div>
        
        <div class="btn">
            <a href="approve.php">Approve Leave</a>
        </div>
    </div>

    <div class="leave">
        <div class="box">
            <p>Approved Leave: 
                <?php 
                    $select_approve = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'approve' AND designation = 'mng'");
                    echo mysqli_num_rows($select_approve); 
                ?>
            </p>
        </div>

        <div class="box">
            <p>Rejected Leave:
                <?php 
                    $select_reject = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'reject' AND designation = 'mng'");
                    echo mysqli_num_rows($select_reject); 
                ?>
            </p>
        </div>

        <div class="box">
            <p>Pending Leave:
                <?php 
                    $select_pending = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'pending' AND designation = 'mng'");
                    echo mysqli_num_rows($select_pending); 
                ?> 
            </p>
        </div>
    </div>

    <div class="history">
        <h2>Leave History</h2>
        <div class="table">
            <table width="75%">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Days Of Leave</th>
                    <th>Email</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>

                <?php
                    $select = mysqli_query($conn,"SELECT * FROM emp WHERE designation = 'mng' and status != 'pending'"); 
                    while($row = mysqli_fetch_array($select))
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
                    
                    <td style="font-weight: bold; color: <?php echo ($row['status'] == 'approve') ? 'green' : 'red'; ?>;">
                        <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</body>

</html>