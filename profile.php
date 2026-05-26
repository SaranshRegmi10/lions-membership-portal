<?php
require_once 'process.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lions Membership Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
<body style="font-family: sans-serif; background: #f1efef; padding: 20px;">
<div>
    <h1 style="text-align: center; color: #1574d4;">LIONS INTERNATIONAL</h1>

    <section>
        <h1>Welcome, <?php echo strtoupper(htmlspecialchars($_SESSION['firstname'])); ?></h1>
        <p>Name: <strong><?php echo htmlspecialchars($_SESSION['firstname']); ?> <?php echo htmlspecialchars($_SESSION['lastname']); ?></strong></p>
        <p>Email: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
        <p>Phone: <strong><?php echo htmlspecialchars($_SESSION['phone']);?></strong></p>   
        <hr>

        <form action="process.php" method="POST" enctype="multipart/form-data" class="row g-3">

            <div class="col-md-12">
                <label class="form-label">Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Register</button>
        </form>
        
        <?php if ($show_otp_box): ?>
            <div>
                <h3>Enter OTP to Confirm Email Update</h3>
                <form method="POST">
                    <input style="margin: 5px" type="number" name="otp_code" placeholder="Enter OTP" required><br><br>
                    <button style="margin: 5px" class="btn btn-success" type="submit" name="confirm_otp">Verify & Update</button>
                    <button type="button" class='btn btn-danger'><a href="profile.php" style="text-decoration: none; color: black;">Cancel</a></button>
                </form>
            </div>
        <?php else: ?>
            <div class="row g-3 align-items-center">
            <h3>Update Email</h3>
            <form method="POST">
                <input style="margin:5px" class="col-md-2 rounded" type="text" disabled name="verify_phone" value = <?php echo
                (htmlspecialchars($_SESSION['firstname']));?>><br>
                <input style="margin:5px" class="col-md-2 shadow-sm rounded" type="text" name="verify_phone" placeholder="Confirm Current Phone" required><br>
                <input type="email" style="margin:5px" class="col-md-2 shadow-sm rounded" name='verify_email' placeholder="Confirm Current Email" required><br>
                <input style="margin:5px" class="col-md-2 shadow-sm rounded" type="email" name="new_email" placeholder="New Email" required><br>
                <button style="margin:5px" class="btn btn-info shadow-sm" type="submit" name="request_email_change">Update</button>
            </form>
        </div>
        <?php endif; ?>

        <hr>
        <button type="button" class="btn btn-warning">
            <a href="profile.php?logout=1"  style="text-decoration: none; color: black;">Logout</a>
        </button>
    </section>
</div>
<br>


</div>
</body>
</html>