<?php
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    $firstnameErr = $lastnameErr = $mobileErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
    $firstname = $lastname = $mobile = $email = $password = $confirmPassword = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        if (empty($_POST["txtFname"])) {
            $firstnameErr = "First Name is required";
        } else {
            $firstname = test_input($_POST["txtFname"]);
            // Validate First Name format (alphabetic characters and spaces)
            if (!preg_match("/^[a-zA-Z ]*$/", $firstname)) {
                $firstnameErr = "Only letters and spaces allowed";
            }
        }

        if (empty($_POST["txtLname"])) {
            $lastnameErr = "Last Name is required";
        } else {
            $lastname = test_input($_POST["txtLname"]);
            // Validate Last Name format (alphabetic characters and spaces)
            if (!preg_match("/^[a-zA-Z ]*$/", $lastname)) {
                $lastnameErr = "Only letters and spaces allowed";
            }
        }

        if (empty($_POST["txtPhone"])) {
            $mobileErr = "Phone Number is required";
        } else {
            $mobile = test_input($_POST["txtPhone"]);
            // Validate Phone Number format (10-digit number)
            if (!preg_match("/^[0-9]{10}$/", $mobile)) {
                $mobileErr = "Phone Number must be a 10-digit number";
            }
        }

        if (empty($_POST["txtEmail"])) {
            $emailErr = "Email Address is required";
        } else {
            $email = test_input($_POST["txtEmail"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Invalid email format";
            }
        }

        if (empty($_POST["txtPass"])) {
            $passwordErr = "Password is required";
        } else {
            $password = test_input($_POST["txtPass"]);
            if (strlen($password) < 8) {
                $passwordErr = "Password must be at least 8 characters long";
            }
        }

        if (empty($_POST["txtConfirm"])) {
            $confirmPasswordErr = "Confirm Password is required";
        } else {
            $confirmPassword = test_input($_POST["txtConfirm"]);
            if ($confirmPassword !== $password) {
                $confirmPasswordErr = "Passwords do not match";
            }
        }

        if (empty($firstnameErr) && empty($lastnameErr) && empty($mobileErr) && empty($emailErr) && empty($passwordErr) && empty($confirmPasswordErr)) {
           
            // Retrieve form data
            $firstName = test_input($_POST["txtFname"]);
            $lastName = test_input($_POST["txtLname"]);
            $mobile = test_input($_POST['txtPhone']);
            $email = test_input($_POST['txtEmail']);
            $password = password_hash(test_input($_POST['txtPass']), PASSWORD_DEFAULT);
            $addressLine1 = test_input($_POST["txtAddressLine1"]);
            $addressLine2 = test_input($_POST["txtAddressLine2"]);
            $address = $addressLine1 . ' ' . $addressLine2;

            $server = "localhost";
            $username = "root";
            $password = "";
            $database = "atcatering_db";


            try {
                $conn = new mysqli($server, $username, $password, $database);
                
                if ($conn->connect_error) {
                    throw new Exception("Connection failed: " . $conn->connect_error);
                }
            
                // backticks are to avoid conflicts with reserved words
                $sql = "INSERT INTO customers (`FirstName`, `LastName`, `Email`, `Password`, `Address`, `Phone`)
                        VALUES ('$firstName', '$lastName', '$email', '$password', '$address', '$mobile')";
            
                if ($conn->query($sql) === true) {
                    session_start();
                    $_SESSION['FirstName'] = $firstName;                
                    header("Location: Payment.php?welcome=" . urlencode($firstName));
                    exit();
                } else {
                    throw new Exception("Unexpected error found: " . $sql . "<br>" . $conn->error);
                }
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            } finally {
                if (isset($conn)) {
                    $conn->close();
                }
                exit();
            }
            
            // For referencing purposes this was the orginal used for learning purposes
            /*$conn = new mysqli($server, $username, $password, $database);
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            } else {
                // backticks are to avoid conflicts with reserved words
                $sql = "INSERT INTO customers (`FirstName`, `LastName`, `Email`, `Password`, `Address`, `Phone`)
                        VALUES ('$firstName', '$lastName', '$email', '$password', '$address', '$mobile')";

                if (mysqli_query($conn, $sql)) {
                    header("Location: Payment.php?welcome=" . urlencode($firstName));
                    exit();
                } else {
                    echo "Unexpected error found" . $sql . "<br>" . mysqli_error($conn);
                }
            }

            mysqli_close($conn);
            exit();*/
        }

    }
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<title>Artisanal Catering and Delivery - Create an Account</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
    <link href="all.min.css" rel="stylesheet" />
	<link href="JuiciTempl.css" rel="stylesheet" />
    <link href="footer.css" rel="stylesheet" type="text/css">
    <link href="rating.css" rel="stylesheet" type="text/css">
    <link href="demo.css" rel="stylesheet" type="text/css">
    <link href="Reg.css?v=1.1" rel="stylesheet" type="text/css" />
    <link rel="icon" href="catering-logo.ico" type="image/ico">
</head>
<body>
    <form id="form1" method="post">
        <div class="form_bg"></div>
        <div class="login-box">
            <h1><img src="img/catering-logo.jpg" alt="Act" height="70" width="70" /></h1>
            <h2>Create Account</h2>
            <div class="user-box">
                <input type="text" name="txtFname" class="input" placeholder="" title="Enter your First Name" required />
                <label>First Name</label>
                <span class="error"><?php echo $firstnameErr; ?></span>
            </div>

            <div class="user-box">
                <input type="text" name="txtLname" class="input" placeholder="" title="Enter your Last Name" required />
                <label>Last Name</label>
                <span class="error"><?php echo $lastnameErr; ?></span>
            </div>

            <div class="user-box">
                <input type="email" name="txtEmail" class="input" placeholder="" title="Enter a valid email address" required />
                <label>Email</label>
                <span class="error"><?php echo $emailErr; ?></span> 
            </div>

            <div class="user-box">
                <input type="text" name="txtAddressLine1" class="input" placeholder="Address Line 1" title="Enter your Address Line 1" required />
                <label>Address Line 1</label>
            </div>

            <div class="user-box">
                <input type="text" name="txtAddressLine2" class="input" placeholder="Optional" title="Enter your Address Line 2" />
                <label>Address Line 2</label>
            </div>

            <div class="user-box">
                <input type="tel" name="txtPhone" class="input" placeholder="" title="Enter your Phone Number" required />
                <label>Phone</label>
                <span class="error"><?php echo $mobileErr; ?></span>
            </div>

            <!--TRN-->

            <div class="user-box">
                <input type="password" name="txtPass" class="input" placeholder="" title="Use a strong password (8-16)" required />
                <label>Password</label>
                <span class="error"><?php echo $passwordErr; ?></span>
            </div>

            <div class="user-box">
                <input type="password" name="txtConfirm" class="input" placeholder="" title="Password should be the same as entered above" required />
                <label>Confirm Password</label>
                <span class="error"><?php echo $confirmPasswordErr; ?></span>
            </div>

            <br />
            <br />
            <br />

            <input type="submit" name="btnSubmit" id="btnSubmit" value="Create" />
            <input type="reset" name="btnClear" id="btnClear" value="Clear" />

            <label>&nbsp;</label>
        </div>
    </form>

</body>
</html>
