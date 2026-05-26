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

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  </head>
<body style="font-family: sans-serif; background: #e4dfdf; padding: 20px;">
<div>
    <h1 style="text-align: center; color: #1574d4;">LIONS INTERNATIONAL</h1>
    <h2>Create Account</h2>
</div>


<form class="row g-3" method="POST">
  <div class="col-md-4">
    <label for="inputEmail4" class="form-label">First Name </label>
    <input type="text" required name="First_Name" class="form-control" id="inputEmail4">
  </div>
  <div class="col-md-4">
    <label for="inputEmail4" class="form-label">Last Name </label>
    <input type="text" required name="Last_Name" class="form-control" id="inputEmail4">
  </div>
  <div class="col-md-4">
    <label for="inputAddress2" class="form-label">Phone Number</label>
    <input type="number" required name="phone" class="form-control" id="inputAddress2" >
  </div>
  <div class="col-md-4">
    <label for="inputEmail4" class="form-label">Email</label>
    <input type="email" required name="email" class="form-control" id="inputEmail4">
  </div>
  <div class="col-md-4">
    <label for="inputPassword4" class="form-label">Password</label>
    <input type="password" required name="password" class="form-control" id="inputPassword4">
  </div>
  <div class="col-md-4">
    <label for="inputAddress" class="form-label">Confirm Password</label>
    <input type="password"required name="confirm_password" class="form-control" id="inputAddress" >
  </div>
  <div class="col-md-4"> 
    <label for="inputAddress"  class="form-label">Status</label>
      <select class="form-select" required name="status" aria-label="Default select example">
        <option value="">-- Select your Status --</option>
        <option >Active</option>
        <option value="Inactive">Inactive</option>
        <option value="Honory">Honory</option>
      </select>
  </div>

  <div class="col-md-4">
    <label for="inputAddress" class="form-label">Blood Group</label>
    <select  class="form-select" required name="bgroup" aria-label="Default select example">
      <option value="">-- Choose a Blood Group --</option>
      <option value="A+">A+</option>
      <option value="A-">A-</option>
      <option value="B+">B+</option>
      <option value="B-">B-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
      </select>
  </div>

  <div class="col-md-4">
    <label for="inputAddress" class="form-label">Date of Birth</label>
    <input type="date" required name="DOB" class="form-control" id="inputAddress" >
  </div>

  <div class="col-md-6">
  <label class="form-label">Select Your Lions Club</label>
    <select name="Club_ID" class="form-select searchable-dropdown" required>
      <option value="">-- Choose a Club --</option>
      <?php
        $clubs = $conn->query("SELECT club_id, club_name FROM club ORDER BY club_name ASC");
        while($c = $clubs->fetch_assoc()) {
            echo "<option value='{$c['club_id']}'>{$c['club_name']}</option>";
        }
      ?>
    </select>
  </div>  
    <div class="col-md-6">
    <label class="form-label">Role</label>
    <select name="Role_ID" class="form-select searchable-dropdown" required>
      <option value="">-- Select Role --</option>
      <?php
        $roles = $conn->query("SELECT role_id, role_name FROM roles ORDER BY role_id");
        while($r = $roles->fetch_assoc()) {
            echo "<option value='{$r['role_id']}'>{$r['role_name']}</option>";
        }
      ?>
    </select>
    </div>
    <script>
      $(document).ready(function() {
          $('.searchable-dropdown').select2({
              allowClear: true,
              width: '100%' 
          });
      });
      </script>

  <div class="col-md-4">
    <label class="form-label">Lion Year</label>
    <input type="text" name="Lion_Year" class="form-control" placeholder="2026-2027" maxlength="9" required>
  </div>

  <div class="col-12">
    <button type="submit" name="register" class="btn btn-primary">Sign in</button>
  </div>
   <p>Already have an account? <a href="login.php">Login here</a></p>
</form>
</body>
</html>
