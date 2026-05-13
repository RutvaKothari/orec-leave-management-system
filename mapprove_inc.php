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
        $approve_id = intval($_REQUEST['id']);

        // 3. Smart Logic: Fetch the record FIRST to make sure we don't double-deduct, 
        // and get the employee's current available days (NOT the manager's!)
        $check_query = mysqli_query($conn, "SELECT status, days, available FROM emp WHERE no = $approve_id LIMIT 1");
        
        if ($row = mysqli_fetch_assoc($check_query)) {
            
            // Only do the math if it hasn't been approved yet!
            if ($row['status'] == 'pending') {
                $days_to_deduct = $row['days'];
                $current_available = $row['available'];
                
                $new_available = $current_available - $days_to_deduct;
                $new_used = 45 - $new_available; // Based on your 45-day total limit

                // 4. Do it all in ONE single update query!
                $update_query = "UPDATE emp SET status = 'approve', available = '$new_available', used = '$new_used' WHERE no = $approve_id";
                mysqli_query($conn, $update_query);
            }
        }
    }

    // 5. Instantly redirect them back to the manager approval dashboard
    header('location: mapprove.php?approve=true');
    exit();
?>