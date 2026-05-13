<?php
    session_start();

    // 1. Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');

    // Check connection just in case
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // 2. Securely grab the POST variables (replacing the unsafe extract() method)
    $id   = mysqli_real_escape_string($conn, $_POST['id']);
    $psd  = mysqli_real_escape_string($conn, $_POST['psd']);
    $roll = mysqli_real_escape_string($conn, $_POST['roll']);

    // 3. Smarter Database Query (Only look for the exact ID and Password)
    $query = "SELECT * FROM register WHERE id = '$id' AND psd = '$psd'";
    $result = mysqli_query($conn, $query);

    // 4. Check if we found a match
    if (mysqli_num_rows($result) == 1) {
        
        // Login Success! Save the session.
        $_SESSION['id'] = $id;
        
        // Route them based on the designation they typed
        if ($roll == 'cemp') {
            header('location: employee.php');
            exit();
        } elseif ($roll == 'mng') {
            header('location: manager.php');
            exit();
        } elseif ($roll == 'adm') {
            header('location: admin.php');
            exit();
        } else {
            // If they typed a designation that doesn't exist, send them back
            header('location: login.php?login=false');
            exit();
        }

    } else {
        // Login Failed (Wrong ID or Password)
        header('location: login.php?login=false');
        exit();
    }
?>