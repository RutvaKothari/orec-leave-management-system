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
    if(isset($_REQUEST['sr'])) {
        $reject_id = intval($_REQUEST['sr']);

        // 3. Smart Logic: Just update the status! 
        // We check to make sure it's currently 'pending' so we don't accidentally overwrite an already processed request.
        $update_query = "UPDATE emp SET status = 'reject' WHERE no = $reject_id AND status = 'pending'";
        mysqli_query($conn, $update_query);
    }

    // 4. Instantly redirect them back to the admin approval dashboard
    header('location: approve.php?reject=true');
    exit();
?>