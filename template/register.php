<?php
include 'include/db.php';
if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_plain = trim($_POST['password']);

    // Handle profile picture
    $profile_pic = 'default.png'; 
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $profile_pic = $username . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/' . $profile_pic);
    }

    // Check if username already exists
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $_SESSION['register_error'] = "Username already exists!";
        header("Location: register.php"); // redirect to prevent resubmit
        exit;
    } else {
        $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin (username, email, password, profile_pic) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password_hashed, $profile_pic);

        if($stmt->execute()){
            $_SESSION['register_success'] = "Admin user created successfully!";
            header("Location: register.php"); // redirect to prevent resubmit
            exit;
        } else {
            $_SESSION['register_error'] = "Error: " . $stmt->error;
            header("Location: register.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Register - Corona Admin</title>
<link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
<link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="shortcut icon" href="assets/images/favicon.png" />
</head>
<body>
<div class="container-scroller">
  <div class="container-fluid page-body-wrapper full-page-wrapper">
    <div class="row w-100 m-0">
      <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
        <div class="card col-lg-4 mx-auto">
          <div class="card-body px-5 py-5">
            <h3 class="card-title text-left mb-2">Register</h3>

            <?php
if(isset($_SESSION['register_error'])){
    echo '<div class="text-danger mb-3">'.$_SESSION['register_error'].'</div>';
    unset($_SESSION['register_error']);
}
if(isset($_SESSION['register_success'])){
    echo '<div class="text-success mb-3">'.$_SESSION['register_success'].'</div>';
    unset($_SESSION['register_success']);
}
?>

            <form method="post" enctype="multipart/form-data">
              <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" class="form-control p_input" required>
              </div>
              <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" class="form-control p_input" required>
              </div>
              <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" class="form-control p_input" required>
              </div>
              <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="profile_pic" class="form-control p_input">
              </div>

              <div class="text-center">
                <button type="submit" name="register" class="btn btn-primary btn-block enter-btn">Register</button>
              </div>

              <p class="sign-up text-center mt-2">Already have an Account? <a href="index.php">Login</a></p>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="assets/vendors/js/vendor.bundle.base.js"></script>
<script src="assets/js/off-canvas.js"></script>
<script src="assets/js/hoverable-collapse.js"></script>
<script src="assets/js/misc.js"></script>
<script src="assets/js/settings.js"></script>
<script src="assets/js/todolist.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
