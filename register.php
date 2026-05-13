<?php
    // Updated InfinityFree Database Connection
    $conn = mysqli_connect('sql300.infinityfree.com', 'if0_41890200', 'rt44diQFNKyDP8', 'if0_41890200_orec');
    
    if(isset($_REQUEST['registrationf']))
    {
?>
        <div class="notsuccess" style="text-align: center; color: red; font-weight: bold; margin-top: 10px;">
            <?php echo "Confirm password does not match!"; ?>
        </div>
<?php
    }
    elseif(isset($_REQUEST['registratione']))
    {
?>
        <div class="notsuccess" style="text-align: center; color: red; font-weight: bold; margin-top: 10px;">
            <?php echo "Account already exists!"; ?>
        </div>
<?php
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>oRec</title>

    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="images/favicon.jpeg">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="logo">
        <i class="fa-solid fa-otter"></i><a href="login.php" style="text-decoration: none; color: inherit;">oRec.</a>
    </div>

    <div class="outer">
        <div class="image">
            <img src="images/login.jpeg" alt="Registration Image">
        </div>

        <div class="wrapper">
            <form action="register_inc.php" method="post">
                <h1>Registration</h1>
                
                <div class="input-box">
                    <input type="text" placeholder="ID (e.g., adm12345, cemp12345)" name="id" required>
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="input-box">
                    <input type="password" placeholder="Password" name="psd" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
                
                <div class="input-box">
                    <input type="password" placeholder="Confirm Password" name="cpsd" required>
                    <i class="fa-solid fa-lock"></i>
                </div>                

                <button type="submit" class="btn">Register</button>

            </form>
        </div>
    </div>

</body>

</html>