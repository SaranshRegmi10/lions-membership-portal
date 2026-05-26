<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

$show_otp_box = false;
$show_new_pass_fields = false;

if (isset($_POST['register'])) {
    // Core Profile Data
    $fname = trim($_POST['First_Name']);
    $lname = trim($_POST['Last_Name']);
    $mail = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bgroup = trim($_POST['bgroup']);
    $status = trim($_POST['status']);
    $dateb = $_POST['DOB'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // Relational Connection Data
    $club_id   = intval($_POST['Club_ID']);
    $role_id   = intval($_POST['Role_ID']);
    $lion_year = trim($_POST['Lion_Year']);

    if ($pass !== $confirm_pass) {
        echo "<script>alert('Passwords do not match!'); window.location=window.location.href;</script>";
        exit();
    } else {
        $password_pattern = '/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{8,}$/';
        $hashed_pass = password_hash($password_pattern,$pass);

        // --- INSERT 1: Save User to 'users' Table ---
        $sql1 = "INSERT INTO users (First_Name, Last_Name, email, phone, password, blood_group, status, Date_of_Birth, Club_ID) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt1 = $conn->prepare($sql1);
        if ($stmt1 === false) { die("SQL Prepare Error 1: " . $conn->error); }

        $stmt1->bind_param("ssssssssi", $fname, $lname, $mail, $phone, $hashed_pass, $bgroup, $status, $dateb, $club_id);

        if ($stmt1->execute()) {
            $new_user_id = $stmt1->insert_id; 
            $_SESSION['user_id'] = $new_user_id; 
            $stmt1->close();
            $sql2 = "INSERT INTO club_officers (id, Role_ID, Lion_Year) VALUES (?, ?, ?)";
            
            $stmt2 = $conn->prepare($sql2);
            if ($stmt2 === false) { die("SQL Prepare Error 2: " . $conn->error); }

            $stmt2->bind_param("iis", $new_user_id, $role_id, $lion_year);
            $stmt2->execute();
            $stmt2->close();

            $new_user_json_data = [
                "id"            => intval($new_user_id), 
                "First Name"    => $fname,
                "Last Name"     => $lname,
                "email"         => $mail,
                "phone"         => $phone,
                "BloodGroup"    => $bgroup,
                "Status"        => $status,
                "Date of Birth" => $dateb,
                "Club_ID"       => $club_id,
                "Role_ID"       => $role_id,
                "Lion_Year"     => $lion_year,
                "created_at"    => date('Y-m-d')
            ];

            $json_file = 'lion_membership.json';
            $current_data = [];
            if (file_exists($json_file)) {
                $file_contents = file_get_contents($json_file);
                $current_data = json_decode($file_contents, true) ?? [];
            }
            $current_data[] = $new_user_json_data;
            file_put_contents($json_file, json_encode($current_data, JSON_PRETTY_PRINT));

            echo "<script>
                alert('Registration and Role Assignment Successful!');
                window.location.href = 'login.php'; 
            </script>";
            exit();
        } else {
            echo "<script>alert('Error: Email or phone already taken.'); window.location=window.location.href;</script>";
            $stmt1->close();
            exit();
        }
    }
}

if (isset($_POST['login'])) {
    $email = trim($conn->real_escape_string($_POST['email']));
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            
            $_SESSION['user'] = $row['First_Name']; 
            $_SESSION['firstname'] = $row['First_Name'];
            $_SESSION['lastname'] = $row['Last_Name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['phone'] = $row['phone'];
            
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Wrong Password!'); window.location='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email not found!'); window.location='login.php';</script>";
        exit();
    }
}


// if (isset($_POST['forgot_password_request'])) {
//     $email_input = $_POST['email'] ?? '';
//     $phone_input = $_POST['phone'] ?? '';

//     $email = trim($conn->real_escape_string($email_input));
//     $phone = trim($conn->real_escape_string($phone_input));

//     $check_temp = $conn->prepare("SELECT * FROM users WHERE email = ? AND phone = ?");
//     if ($check_temp === false) {
//         die("SQL Prepare Error: " . $conn->error);
//     }

//     $check_temp->bind_param("ss", $email, $phone); 
//     $check_temp->execute();
//     $check = $check_temp->get_result();

//     if ($check->num_rows > 0) {
//         $_SESSION['reset_email'] = $email;
//         $_SESSION['pending_action'] = 'forgot_password';
        
//         $_SESSION['show_new_pass_fields'] = true;
        
//         header("Location: login.php");
//         exit();
//     } else {
//         echo "<script>alert('Email/Phone Number not found in our records!'); window.location='login.php';</script>";
//         exit();
//     }
// }

if (isset($_POST['request_email_change'])) {
    $new_email = trim($conn->real_escape_string($_POST['new_email']));
    $in_phone = trim($conn->real_escape_string($_POST['verify_phone']));

    if (!isset($_SESSION['phone'])) {
        echo "<script>alert('Session expired. Please log out and log back in!'); window.location='index.php';</script>";
        exit();
    }
    $db_phone = $_SESSION['phone'];

    if ($in_phone != $db_phone) {
        echo "<script>alert('Phone Number did not match!'); window.location=window.location.href;</script>";
        exit();
    } else {
        $otp = rand(100000, 999999);
        $current_user_email = $_SESSION['email'];
        $conn->query("INSERT INTO otp_expiry(otp, is_expired, create_at, email) VALUES ('$otp', 0, NOW(), '$current_user_email')");

        $_SESSION['pending_email'] = $new_email;
        $_SESSION['pending_action'] = 'email_update';
        
        $_SESSION['show_otp_box'] = true; 
        
        echo "<script>
            let alertMessage = 'Your Email update verification OTP code is: " . $otp . "';
            let targetEmail = '" . $current_user_email . "';

            let formData = new URLSearchParams();
            formData.append('message', alertMessage);
            formData.append('email', targetEmail);
            
            fetch('send_alert.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            })
            .then(response => response.text())
            .then(data => { console.log('PHPMailer System Response:', data); })
            .catch(error => { console.error('Network Pipeline Error:', error); });  
            
            alert('An OTP verification code has been dispatched to your current email address.');
            window.location.href = 'profile.php'; // Or wherever your email settings form lives
        </script>";
        exit();
    }
}

if (isset($_POST['confirm_otp'])) {
    $user_otp = $_POST['otp_code'];
    $target_email = ($_SESSION['pending_action'] == 'forgot_password') ? $_SESSION['reset_email'] : $_SESSION['email'];

    $sql = "SELECT * FROM otp_expiry 
            WHERE otp='$user_otp' 
            AND is_expired=0 
            AND email='$target_email'
            ORDER BY id DESC LIMIT 1";

    $check_otp = $conn->query($sql);

    if (!$check_otp) {
        die("Query Error: " . $conn->error . " | SQL: " . $sql);
    }

    if ($check_otp->num_rows > 0) {
        $otp_row = $check_otp->fetch_assoc();
        $conn->query("UPDATE otp_expiry SET is_expired=1 WHERE id=".$otp_row['id']);

        if ($_SESSION['pending_action'] == 'forgot_password') {
            $_SESSION['show_new_pass_fields'] = true; 
            header("Location: login.php");
            exit();
        } elseif ($_SESSION['pending_action'] == 'email_update') {
            $upd_email = $_SESSION['pending_email'];
            $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0; 

            $conn->query("UPDATE users SET email='$upd_email' WHERE id='$current_user_id'");

            $json_file = 'lion_membership.json';
            if (file_exists($json_file)) {
                $file_contents = file_get_contents($json_file);
                $current_data = json_decode($file_contents, true) ?? [];

                $user_found_in_json = false;
                foreach ($current_data as $key => $user_row) {
                    if (intval($user_row['id']) === intval($current_user_id)) {
                        $current_data[$key]['email'] = $upd_email;
                        $current_data[$key]['Updated_at'] = date('Y-m-d');
                        $user_found_in_json = true;
                        break; 
                    }
                }

                if ($user_found_in_json) {
                    file_put_contents($json_file, json_encode($current_data, JSON_PRETTY_PRINT));
                }
            }

            $_SESSION['email'] = $upd_email;
            unset($_SESSION['pending_email'], $_SESSION['pending_action']);
            
            echo "<script>
                alert('Email updated successfully!');
                window.location.href = 'index.php';
            </script>";
            exit();
        }
    } else {
        $_SESSION['show_otp_box'] = true;
        echo "<script>alert('Invalid OTP code input!'); window.location=window.location.href;</script>";
        exit();
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php"); 
    exit();
}
?>