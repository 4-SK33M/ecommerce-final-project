<?php
    namespace Ecommerce_2023;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    session_start();
    if (!isset($_SESSION['FirstName'])) {
        header("Location: login.php"); 
        exit();
    }
    else{
        $firstname = isset($_POST['Firstname']) ? $_POST['Firstname'] : '';
        $email = isset($_POST['Email']) ? $_POST['Email'] : '';

        //Receipt function
        $subject = "Receipt for Your Purchase";
        $message = "Dear $firstname,\n\nThank you for your purchase!\n\nDetails of your purchase:\n\n"; 

        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            $cartItems = $_SESSION['cart'];
    
            foreach ($cartItems as $item) {
                $title = $item['title'];
                $price = $item['price'];
                $quantity = $item['quantity'];
                $message .= "\nItem: $title\nPrice: $price\nQuantity: $quantity\n\n";
            }
        } else {
            $message .= "\nNo items in the cart\n";
        }

        $total = isset($_SESSION['total']) ? $_SESSION['total'] : 'N/A';
        $message .= "Total: $total\n";

              

        require 'PHPMailer-master/src/Exception.php';
        require 'PHPMailer-master/src/PHPMailer.php';
        require 'PHPMailer-master/src/SMTP.php';

        try{
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp-mail.outlook.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'default';
        $mail->Password = 'secret'; 
        $mail->SMTPSecure = 'PHPMailer::ENCRYPTION_STARTTLS';
        //$mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('default', 'Artisinal Catering');
        $mail->addAddress($email);

        $mail->Subject = $subject;
        $mail->addAttachment('img/catering-logo.jpg');
        $mail->Body = $message;

        if ($mail->send()) {
            unset($_SESSION['cart']);
            unset($_SESSION['total']);

            echo '<script>alert("Thank you! Your purchase has been made.");</script>';
        } else {
            echo 'Error sending email: ' . $mail->ErrorInfo;
        }
    }catch(Exception $e){
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Artisanal Catering and Delivery - Order Confirmation</title>
    <link href="demo.css" rel="stylesheet" type="text/css">
    <link href="JuiciTempl.css" rel="stylesheet" type="text/css">
    <link href="all.min.css" rel="stylesheet" type="text/css">  
    <link href="footer.css" rel="stylesheet" type="text/css">
    <link rel="icon" href="catering-logo.ico" type="image/ico">
    <title>Payment Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            background: linear-gradient(to bottom right, #C59D5F, #ffe9c7); 
        }
        
        .confirmation-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        p {
            color: #666;
        }


    </style>
</head>
<body>

    <div class="confirmation-container">
        <h1>Payment Confirmation</h1>

        <p>Thank you, <?php echo htmlspecialchars($_SESSION['FirstName']); ?>, for your payment!</p>


        <p>Your order has been processed successfully. You will receive a confirmation email shortly.</p>

        <p> <i>You will be redirected shortly, if not please click <a href = "Order.php" >here</a> </i></p>

    </div>
    
    <script>
        setTimeout(function() {
            // Redirect to another page
            window.location.href = 'main.php';
        }, 200000);
    </script>
</body>
</html>
