<?php
    session_start();
    $GLOBALS['ERR'] = "<p> </p>";

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
   
    function Check($email, $password) {
        $server = "localhost";
        $username = "root";
        $password = "";
        $database = "atcatering_db";
    
        $conn = new mysqli($server, $username, $password, $database);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
    
        // SQL injection Guard
        $sql = "SELECT * FROM customers WHERE email = ? AND Password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows == 1) {
            // User exists, set session variables
            $row = $result->fetch_assoc();
            $_SESSION['CustomerID'] = $row['CustomerID'];
            $_SESSION['FirstName'] = $row['FirstName'];
            $_SESSION['LastName'] = $row['LastName'];
            $_SESSION['Email'] = $row['Email'];
            $_SESSION['Phone'] = $row['Phone'];
    

            if(isset($_SESSION["Continue"])){
                header("Location: paymentconfirmation.php");
            }else{
                header("Location: main.php");
            }

            exit();
        } else {
            $GLOBALS['ERR'] = "<p>Invalid Credentials. Please try again.</p>";
        }
    
        $stmt->close();
        $conn->close();
    }

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['btnLog'])) {
            $email = $_POST["txtEmail"];
            $password = test_input($_POST["txtPass"]);
    
            Check($email, $password);
        } elseif (isset($_POST['btnSign'])) {
            header("Location: Create.php");
            exit();
        }
    }
?>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8" />
    <title>Artisanal Catering and Delivery - Log In</title>
    <link href="Log In.css?v=1.1" rel="stylesheet" type="text/css" />
    <link rel="icon" href="catering-logo.ico" type="image/ico">
</head>
<body>
    <form id="form1" method="post">
        <div class="form_bg"></div>
        <?php
        $lblTrans = "";
        $lblErr = "";
        $lblLog = "";
        ?>

        <div class="login-box">
            <h1><img src="img/catering-logo.jpg" alt="ACT" height="70" width="70" /></h1>
            <h2>Log In</h2>
            <div class="user-box">
                <input type="text" name="txtEmail" id="txtEmail">
                <label>Email</label>
            </div>
            <div class="user-box">
                <input type="password" name="txtPass" id="txtPass">
                <label>Password</label>
                <span class="error"><?php echo $GLOBALS['ERR']; ?></span>
            </div>

            <input type="submit" name="btnLog" id = "btnLog" value="Log In">
            <input type="submit" name="btnSign" id = "btnSign" value="Sign Up">
        </div>
    </form>
</body>
</html>

