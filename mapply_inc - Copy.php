<?php
    session_start();

    // SECURITY CHECK: Ensure they are logged in!
    if(!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    $sid = $_SESSION['id'];

    // 1. Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // 2. Securely grab the POST variables (No more extract()!)
    $id     = $sid; // Force the ID to be the logged-in user's ID
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $from   = mysqli_real_escape_string($conn, $_POST['from']);
    $to     = mysqli_real_escape_string($conn, $_POST['to']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $days   = mysqli_real_escape_string($conn, $_POST['days']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // 3. Fetch the most accurate Available and Used balances in ONE fast query
    $balance_query = mysqli_query($conn, "SELECT available, used FROM emp WHERE id = '$sid' AND (status='approve' OR status='') ORDER BY no DESC LIMIT 1");

    if ($balance_data = mysqli_fetch_assoc($balance_query)) {
        $available_select = $balance_data['available'];
        $used_select = $balance_data['used'];
    } else {
        // Failsafe in case we can't find the data
        $available_select = 45;
        $used_select = 0;
    }

    $status = "pending";
    $head = "admin"; // Managers are approved directly by the admin!

    // 4. Safely insert the new leave application
    $insert_query = "INSERT INTO emp (id, name, `from`, `to`, email, days, reason, status, head, available, used, designation) 
                     VALUES ('$id', '$name', '$from', '$to', '$email', '$days', '$reason', '$status', '$head', '$available_select', '$used_select', 'mng')";

    $insert = mysqli_query($conn, $insert_query);

    // 5. Filled in your empty IF/ELSE blocks to handle the redirects!
    if($insert){
        // Success! Send them back to their dashboard
        header('location: manager.php?applyt=true');
        exit();
    } else {
        // Failed! Send them back to the form
        header('location: mapply.php?applyf=false');
        exit();
    }
?>