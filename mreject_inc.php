<?php 
    session_start();

    // SECURITY CHECK: Ensure they are logged in!
    if(!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // 1. Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // 2. Safely grab the request ID from the URL using intval()
    if(isset($_REQUEST['id'])) {
        $reject_id = intval($_REQUEST['id']);

        // 3. Smart Logic: Just update the status! 
        // If a leave is rejected, no days are deducted, so we don't need to do any math.
        // We also check to make sure it's currently 'pending' so we don't accidentally overwrite an already processed request.
        $update_query = "UPDATE emp SET status = 'reject' WHERE no = $reject_id AND status = 'pending'";
        mysqli_query($conn, $update_query);
    }

    // 4. Instantly redirect them back to the manager approval dashboard
    header('location: mapprove.php?reject=true');
    exit();
?>