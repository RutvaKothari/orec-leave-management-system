<?php
    // 1. Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // 2. Securely grab the POST variables
    $id   = mysqli_real_escape_string($conn, $_POST['id']);
    $psd  = mysqli_real_escape_string($conn, $_POST['psd']);
    $cpsd = mysqli_real_escape_string($conn, $_POST['cpsd']);

    // 3. First, check if passwords match
    if ($psd === $cpsd) {
        
        // 4. Smarter Query: Check if the ID already exists in the database
        $check_query = "SELECT * FROM register WHERE id = '$id'";
        $result = mysqli_query($conn, $check_query);

        // If it finds 1 or more rows, the account exists!
        if (mysqli_num_rows($result) > 0) {
            header('location: register.php?registratione=true');
            exit();
        } else {
            // ID does not exist, so let's create the new user
            $insert_registration = mysqli_query($conn, "INSERT INTO register (id, psd) VALUES ('$id', '$psd')");
            
            // Also insert them into the employee table with 45 available days
            $insert_employee = mysqli_query($conn, "INSERT INTO emp (id, available, used) VALUES ('$id', '45', '0')");

            // If registration was successful, send them to the login page to see the success message
            if ($insert_registration && $insert_employee) {
                header('location: login.php?registrationt=true');
                exit();
            } else {
                // Failsafe in case the database insert fails
                echo "Error: Could not register user.";
            }
        }
    } else {
        // Passwords did not match
        header('location: register.php?registrationf=false');
        exit();
    }
?>