<?php 
    session_start();

    // SECURITY CHECK: Ensure they are actually logged in
    if(!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // Display error message if the application failed
    if(isset($_REQUEST['applyf']))
    {
?>
    <div class="applyf" style="text-align: center; color: red; font-weight: bold; margin-top: 10px;">
        <?php echo "Leave applied not successfully! <i class='fa-solid fa-face-frown'></i>";?>
    </div>
<?php } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>oRec - Manager Apply Leave</title>

    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="logo">
        <i class="fa-solid fa-otter"></i><a href="manager.php" style="text-decoration: none; color: inherit;">oRec.</a>
    </div>

    <section class="apply">

        <form action="mapply_inc.php" method="post" class="apply-form">

            <div class="flex">
                <div class="inputBox">
                    <span>Name:</span>
                    <input type="text" name="name" required>
                </div>

                <div class="inputBox">
                    <span>ID:</span>
                    <input type="text" name="id" value="<?php echo htmlspecialchars($_SESSION['id']); ?>" readonly style="background-color: #f0f0f0; cursor: not-allowed;">
                </div>

                <div class="inputBox">
                    <span>From:</span>
                    <input type="date" name="from" required>
                </div>

                <div class="inputBox">
                    <span>To:</span>
                    <input type="date" name="to" required>
                </div>

                <div class="inputBox">
                    <span>Email:</span>
                    <input type="email" name="email" required>
                </div>

                <div class="inputBox">
                    <span>Number of days of leave:</span>
                    <input type="number" name="days" required min="1">
                </div>

                <div class="inputBox">
                    <span>Reason:</span>
                    <input type="text" name="reason" required>
                </div>
            </div>

            <input type="submit" value="Apply" class="btn" name="send">

        </form>

    </section>

</body>

</html>