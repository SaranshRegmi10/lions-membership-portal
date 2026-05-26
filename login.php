<?php
require_once 'process.php';

if (isset($_SESSION['user'])) {
    header("Location: profile.php");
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
<body style="font-family: sans-serif; background: #e4dfdf; padding: 20px;">
<div>
    <h1 style="text-align: center; color: #1574d4;">LIONS INTERNATIONAL</h1>
    
    <?php if (isset($show_otp_box) && $show_otp_box === true): ?>
        <!-- 1. SHOW OTP VERIFICATION BOX -->
        <section style="text-align: center;">
            <h3>Reset Verification</h3>
            <p>Enter the code sent to your email.</p>
            <form action= 'process.php' method="POST">
                <input style="margin: 5px" type="number" name="otp_code" placeholder="Enter OTP" required><br><br>
                <button style="margin: 5px" class="btn btn-outliner-success" type="submit" name="confirm_otp">Verify Code</button>
                <button type="button"><a href="login.php" style="text-decoration: none; color: black;">Cancel</a></button>
            </form>
        </section>

    <?php elseif (isset($show_new_pass_fields) && $show_new_pass_fields === true): ?>

        <!-- <section style="text-align: center;">
            <h3>Set New Password</h3>
            <form action='process.php' method="POST">
                <input style="margin: 5px" type="password" name="new_pass" placeholder="New Password" required>
                <input style="margin: 5px" type="password" name="conf_pass" placeholder="Confirm New Password" required>
                <button style="margin: 5px" type="submit" name="submit_new_password">Update Password</button>
                <button type="button" style="margin: 5px;"><a href="login.php" style="text-decoration: none; color: black;">CANCEL</a></button>
            </form>
        </section> -->

    <?php else: ?>

            <h2>Login</h2>
            <form method="POST">
                <label for="exampleFormControlInput1" class="form-label">Email Address</label>
                <input class="col-form-label" type="email" name="email" required>
                <label for="inputPassword6" class="form-label">Password</label>
                <input  class="col-form-label" type="password" name="password" required>    
                <button style="margin: 5px" class="btn btn-primary" type="submit" name="login">Login</button>
            </form>
            <br>
            <p>Don't have an account? <a href="register.php" style="cursor:pointer;">Create Account</a></p>
        </section>
        <hr>

        <!-- <section>
            <div>
                <h4>Forgot Password?</h4>
                <form action='process.php' method="POST">
                    <input style="margin: 5px;" type="email" name="email" placeholder="Registered Email" required>
                    <input style="margin: 5px;" type="text" name="phone" placeholder="Registered Phone Number" required>
                    <button style="margin: 5px; cursor: pointer;" type="submit" name="forgot_password_request">Reset via OTP</button>
                </form>
            </div>
        </section> -->

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>