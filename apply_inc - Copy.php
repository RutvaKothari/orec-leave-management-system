<?php
    session_start();

    // SECURITY CHECK: Ensure they are actually logged in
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
    // Using the session ID instead of a POST ID so employees can't forge requests for others
    $id     = $sid; 
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $from   = mysqli_real_escape_string($conn, $_POST['from']);
    $to     = mysqli_real_escape_string($conn, $_POST['to']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $days   = mysqli_real_escape_string($conn, $_POST['days']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // 3. Get current available and used leave without a while loop
    $available_query = mysqli_query($conn, "SELECT available, used FROM emp WHERE id = '$sid' LIMIT 1"); 
    
    if ($available_data = mysqli_fetch_assoc($available_query)) {
        $available_select = $available_data['available'];
        $used_select = $available_data['used'];
    } else {
        // Failsafe in case we can't find the user's data
        $available_select = 45;
        $used_select = 0;
    }

    $status = "pending";
    // Keeping your hardcoded head for now as it was in your original code
    $head = "mahi shah"; 

    // 4. Safely insert the new leave application
    // Notice I used backticks around `from` and `to` because they are reserved SQL words!
    $insert_query = "INSERT INTO emp (id, name, `from`, `to`, email, days, reason, status, head, available, used, designation) 
                     VALUES ('$id', '$name', '$from', '$to', '$email', '$days', '$reason', '$status', '$head', '$available_select', '$used_select', 'cemp')";
                     
    $insert = mysqli_query($conn, $insert_query);

    if($insert){
        header('location: employee.php?applyt=true');
        exit();
    } else {    
        header('location: apply.php?applyf=false');
        exit();
    }
?>