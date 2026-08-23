<?php 
session_start();
error_reporting(0);
require_once('include/config.php');

// ✅ Ensure admin is logged in
if(strlen($_SESSION["adminid"])==0){   
    header('location:login.php');
    exit();
}

if(isset($_POST['submit'])) {
    $currentPassword = md5($_POST['password']);
    $newPassword = md5($_POST['newpassword']);
    $email = $_SESSION['email'];

    // ✅ Check current password
    $sql = "SELECT password FROM tbladmin WHERE email=:email AND password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $currentPassword, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() > 0) {
        // ✅ Update password
        $update = "UPDATE tbladmin SET password=:newpassword WHERE email=:email";
        $stmt = $dbh->prepare($update);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':newpassword', $newPassword, PDO::PARAM_STR);
        $stmt->execute();
        $msg = "Your Password successfully changed";
    } else {
        $error = "Your current password is not valid."; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .errorWrap { padding: 10px; margin:0 0 20px 0; background:#fff; border-left:4px solid #dd3d36; box-shadow:0 1px 1px rgba(0,0,0,.1); }
        .succWrap { padding: 10px; margin:0 0 20px 0; background:#fff; border-left:4px solid #5cb85c; box-shadow:0 1px 1px rgba(0,0,0,.1); }
        .toggle-password { float:right; margin-right:10px; margin-top:-30px; position:relative; z-index:2; cursor:pointer; }
    </style>
</head>
<body class="app sidebar-mini rtl">
<?php include 'include/header.php'; ?>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<?php include 'include/sidebar.php'; ?>
<main class="app-content">
    <div class="row">
        <div class="col-md-6">
            <div class="tile">
                <h2 align="center">Change Password</h2>
                <hr />
                <?php if(isset($error)){ ?>
                    <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?></div>
                <?php } else if(isset($msg)){ ?>
                    <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?></div>
                <?php } ?>
                <div class="tile-body">
                    <form class="row" method="post" onsubmit="return validatePassword(this);">
                        <div class="form-group col-md-12">
                            <label>Old Password</label>
                            <input type="password" name="password" id="password" placeholder="Old Password" class="form-control" required>
                            <span class="toggle-password" toggle="#password"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="form-group col-md-12">
                            <label>New Password</label>
                            <input type="password" name="newpassword" id="newpassword" placeholder="New Password" class="form-control" required>
                            <span class="toggle-password" toggle="#newpassword"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Confirm Password</label>
                            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" class="form-control" required>
                            <span class="toggle-password" toggle="#confirmpassword"><i class="fa fa-eye"></i></span>
                        </div>
                        <div class="form-group col-md-4 align-self-end">
                            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script>
function validatePassword(form) {
    if(form.newpassword.value != form.confirmpassword.value){
        alert("New Password and Confirm Password Field do not match!");
        form.confirmpassword.focus();
        return false;
    }
    return true;
}

// Toggle eye icon for password fields
$(".toggle-password").click(function() {
    let input = $($(this).attr("toggle"));
    if(input.attr("type") === "password") {
        input.attr("type", "text");
        $(this).html('<i class="fa fa-eye-slash"></i>');
    } else {
        input.attr("type", "password");
        $(this).html('<i class="fa fa-eye"></i>');
    }
});
</script>
</body>
</html>
