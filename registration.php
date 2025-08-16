<?php
include_once("header.php");
include_once("Database/connect.php");

// Start session only if not already started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['submit'])) {
    // Collect and sanitize user input
    $name = mysqli_real_escape_string($con, $_POST['nm']);
    $surname = mysqli_real_escape_string($con, $_POST['surnm']);
    $username = mysqli_real_escape_string($con, $_POST['unm']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['pswd']);
    $mobile = mysqli_real_escape_string($con, $_POST['mo']);
    $gender = mysqli_real_escape_string($con, $_POST['gen']); // gender added
    $address = mysqli_real_escape_string($con, $_POST['adrs']);

    // Check if username already exists
    $check_user = mysqli_query($con, "SELECT unm FROM registration WHERE unm='$username'");
    if(mysqli_num_rows($check_user) > 0) {
        echo "<script>alert('Username already exists. Please choose another.');</script>";
    } else {
        // Insert into registration table
        $insert_reg = mysqli_query($con, "INSERT INTO registration 
            (id, nm, surnm, unm, email, pswd, mo, gen, adrs) 
            VALUES (NULL, '$name', '$surname', '$username', '$email', '$password', '$mobile', '$gender', '$address')")
            or die(mysqli_error($con));

        if($insert_reg) {
            // Insert into login table
            $insert_login = mysqli_query($con, "INSERT INTO login 
                (id, unm, pswd) 
                VALUES (NULL, '$username', '$password')")
                or die(mysqli_error($con));

            if($insert_login) {
                echo "<script>alert('Registration successful! Please login.');</script>";
                echo "<script>window.location.assign('login.php');</script>";
                exit();
            } else {
                echo "<script>alert('Error: Could not insert into login table.');</script>";
            }
        } else {
            echo "<script>alert('Error: Could not insert into registration table.');</script>";
        }
    }
}
?>

<div class="banner about-bnr">
    <div class="container"></div>
</div>

<div class="codes">
    <div class="container">
        <h2 class="w3ls-hdg" align="center">Registration Form</h2>

        <div class="grid_3 grid_4">
            <div class="tab-content">
                <div class="tab-pane active" id="horizontal-form">
                    <form class="form-horizontal" action="" method="post" name="reg" onsubmit="return validate(this)">
                        <!-- Name -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control1" pattern="[A-Za-z\s]{2,30}" 
                                       title="Only letters for name" name="nm" placeholder="Name" required>
                            </div>
                        </div>
                        <!-- Surname -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Surname</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control1" pattern="[A-Za-z\s]{2,30}" 
                                       name="surnm" placeholder="Surname" required>
                            </div>
                        </div>
                        <!-- Username -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">User Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control1" name="unm" placeholder="User Name" required>
                            </div>
                        </div>
                        <!-- Email -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Email</label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control1" name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <!-- Password -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Password</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control1" name="pswd" 
                                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                                       title="Must contain at least 1 number, 1 uppercase, 1 lowercase letter and 8+ characters"
                                       placeholder="Password" required>
                            </div>
                        </div>
                        <!-- Mobile -->
                        <div class="form-group">
  <label for="mobile" class="col-sm-2 control-label label-input-sm">Mobile no</label>
  <div class="col-sm-8">
    <input type="tel" 
           onkeydown="return onlyNumbers(event);" 
           pattern="01[3-9][0-9]{8}" 
           title="Enter a valid 11-digit Bangladeshi mobile number starting with 01" 
           class="form-control1 input-sm" 
           name="mo" 
           maxlength="11" 
           id="mobile" 
           placeholder="Mobile no" 
           required />
  </div>
</div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Gender</label>
                            <div class="col-sm-8">
                                <select name="gen" class="form-control1" required>
                                    <option value="">--Select Gender--</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                        <!-- Address -->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Address</label>
                            <div class="col-sm-8">
                                <textarea name="adrs" cols="50" rows="4" class="form-control1"></textarea>
                            </div>
                        </div>
                        <div class="contact-w3form" align="center">
                            <input type="submit" name="submit" value="REGISTER">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("footer.php");
?>
