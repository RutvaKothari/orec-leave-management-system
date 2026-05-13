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
    <title>oRec - Employee Leave History</title>

    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="logo">
        <i class="fa-solid fa-otter"></i><a href="manager.php" style="text-decoration: none; color: inherit;">oRec.</a>
    </div>

    <div class="leave">
        <div class="box">
            <p>Approved Leave: 
                <?php 
                    $select_approve = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'approve' AND designation = 'cemp'");
                    echo mysqli_num_rows($select_approve); 
                ?>
            </p>
        </div>

        <div class="box">
            <p>Rejected Leave: 
                <?php 
                    $select_reject = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'reject' AND designation = 'cemp'");
                    echo mysqli_num_rows($select_reject); 
                ?>
            </p>
        </div>

        <div class="box">
            <p>Pending Leave: 
                <?php 
                    $select_pending = mysqli_query($conn,"SELECT status FROM emp WHERE status = 'pending' AND designation = 'cemp'");
                    echo mysqli_num_rows($select_pending); 
                ?>
            </p>
        </div>
    </div>

    <div class="pending margin-top">
        <h2>Leaves History</h2>

        <div class="table">
            <table width="90%">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Total Days</th>
                    <th>Email</th>
                    <th>Reason</th>
                    <th>Status</th> 
                </tr>

                <?php 
                    $select = mysqli_query($conn,"SELECT * FROM emp WHERE status != 'pending' AND designation = 'cemp'");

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
                    
                    <td style="font-weight: bold; color: <?php echo ($row['status'] == 'approve') ? 'green' : 'red'; ?>;">
                        <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                    </td>
                </tr>

                <?php
                    }
                ?>
            </table>
        </div>
    </div>

</body>

</html>