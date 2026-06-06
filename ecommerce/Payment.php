<?php
    session_start();
    
    //$skipVisible = isset($_SESSION['Created']);
    //<?php if ($skipVisible) { echo 'style="display: none;"'; }
    $welcomeMessage = "";

    if (isset($_SESSION['FirstName'])) {
        $userFirstName = $_SESSION['FirstName'];
        $welcomeMessage = "Welcome, " . $userFirstName . ". This is our secure payment gateway. Please enter your payment credentials below";
    }
    //Less secure
    /*if (isset($_GET['welcome'])){
        $welcomeMessage = "Welcome " . htmlspecialchars($_GET['welcome']);
    }*/    
    else{
        $welcomeMessage = "Welcome";
    }

    if (isset($_POST['submit'])) {

        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        $firstName = test_input($_POST["firstname"]);
        $lastName = test_input($_POST["lastname"]);
        $email = test_input($_POST["email"]);
        $address = test_input($_POST["address"]);
        $phone = test_input($_POST["phone"]);
        $cardName = test_input($_POST["cardname"]);
        $cardNumber = test_input($_POST["cardnumber"]);
        $expMonth = test_input($_POST["expmonth"]);
        $expYear = test_input($_POST["expyear"]);
        $cvv = test_input($_POST["cvv"]);
    
        $password = password_hash(test_input($_POST['password']), PASSWORD_DEFAULT);
    
        $server = "localhost";
        $username = "root";
        $dbpassword = ""; 
        $database = "atcatering_db";
    
        try {
            $conn = new mysqli($server, $username, $dbpassword, $database);
    
            if ($conn->connect_error) {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
    
            $sql = "INSERT INTO `Payment` (`FirstName`, `LastName`, `Email`, `Password`, `Address`, `Phone`, `CardName`, `CardNumber`, `ExpMonth`, `ExpYear`, `CVV`)
                    VALUES ('$firstName', '$lastName', '$email', '$password', '$address', '$phone', '$cardName', '$cardNumber', '$expMonth', '$expYear', '$cvv')";

            if ($conn->query($sql) === true) {
                session_start();
                if(!isset($_SESSION['FirstName'])){
                    $_SESSION['FirstName'] = $firstName;
                }
                header("Location: Order.php");
                exit();
            } else {
                // Handle errors if the query fails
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

        $paymentoption = $_SESSION['Created'];

               
    }

                    
?>

<!DOCTYPE html>
<html>
<head>
    <title>Artisanal Catering and Delivery - Payment</title>
    <link href="Pay.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="icon" href="catering-logo.ico" type="image/ico">
</head>
<body>
    <h1><?php echo $welcomeMessage; ?></h1>

    <form id="form3" method="post">
        <label id="lblp" style="color: Lime;"></label>
        <div class="row">
            <div class="col-75">
                <div class="container">
                    <div class="row">
                        <div class="col-50">
                            <h3>Billing Address</h3>
                            <div class = "row">
                            <div class = "col-50">
                            <label for="fname"><i class="fa fa-user"></i> First Name</label>
                            <input type="text" id="fname" name="firstname" placeholder="Sandwich jr" required>
                            </div>
                            <div class = "col-50">
                            <label for="fname"><i class="fa fa-user"></i> Last Name</label>
                            <input type="text" id="lname" name="lastname" placeholder="Lettuce" required>

                            </div>
                            </div>
                            <label for="email"><i class="fa fa-envelope"></i> Email</label>
                            <input type="text" id="email" name="email" placeholder="" value="<?php echo isset($_SESSION['Email']) ? htmlspecialchars($_SESSION['Email']) : ''; ?>" readonly>
                            <label for="adr"><i class="fa fa-address-card-o"></i> Address</label>
                            <input type="text" id="adr" name="address" placeholder="Alice Eldermire Drive" required>
                            <label for="zip">Zip</label>
                            <input type="text" id="zip" name="zip" placeholder="00000" required>
                            <div class="row">
                                <div class="col-50">
                                    <label for="parish">Parish</label>
                                        <select id="parish" name="state" id = "state" required onchange="loadCities()">
                                            <option value="" selected disabled>Select Parish</option>
                                            <option value="clarendon">Clarendon</option>
                                            <option value="hanover">Hanover</option>
                                            <option value="kingston_st_andrew">Kingston & St. Andrew</option>
                                            <option value="manchester">Manchester</option>
                                            <option value="portland">Portland</option>
                                            <option value="st_ann">St. Ann</option>
                                            <option value="st_catherine">St. Catherine</option>
                                            <option value="st_elizabeth">St. Elizabeth</option>
                                            <option value="st_james">St. James</option>
                                            <option value="st_mary">St. Mary</option>
                                            <option value="st_thomas">St. Thomas</option>
                                            <option value="trelawny">Trelawny</option>
                                            <option value="westmoreland">Westmoreland</option>
                                        </select>
                                </div>
                                <div class="col-50">
                                    <label for="city"><i class="fa fa-institution"></i> City</label> 
                                    <select id="city" name="city" required>
                                        <option value="" selected disabled>Select City</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-50">
                            <h3>Payment</h3>
                            <label for="fname">Accepted Cards</label>
                            <div class="icon-container">
                                <i class="fa fa-cc-visa" style="color:navy;"></i>
                                <i class="fa fa-cc-amex" style="color:blue;"></i>
                                <i class="fa fa-cc-mastercard" style="color:red;"></i>
                                <i class="fa fa-cc-discover" style="color:orange;"></i>
                            </div>
                            <label for="cname">Name on Card</label>
                            <input type="text" id="cname" name="cardname" placeholder="Mandwich Humber King" required>
                            <label for="ccnum">Credit card number</label>
                            <input type="text" id="ccnum" name="cardnumber" placeholder="1111-2222-3333-4444" required>
                            <label for="expmonth">Exp Month</label>
                            <select id="expmonth" name="expmonth" required>
                                <option value="" selected disabled>Select Month</option>
                                <option value="01">January</option>
                                <option value="02">February</option>
                                <option value="03">March</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">June</option>
                                <option value="07">July</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                            <div class="row">
                                <div class="col-50">
                                    <label for="expyear">Exp Year</label>
                                    <input type="text" id="expyear" name="expyear" placeholder="2018" required>
                                </div>
                                <div class="col-50">
                                    <label for="cvv">CVV/CCV</label>
                                    <input type="text" id="cvv" name="cvv" placeholder="352" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn" name="submit">Continue</button>
                </div>
            </div>
        </div>
    </form>

    <script src="payContent.js"></script>
    <?php
        ?>
</body>
</html>
