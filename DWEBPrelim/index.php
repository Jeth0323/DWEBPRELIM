<?php
$username = 'James';
$greeting = 'Hello';
$offer = ['Chocolate Cake', 2, 10, 3];
$usual_price = 2 * 5;
$offer_price = $usual_price * 2 *5;
$saving = $usual_price - $offer_price;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Wonder Chocolate Factory</title>
        <link rel="stylesheet" href ="css/styles.css">
    </head>
    <body>
        <?php require_once 'includes/header.php'?>
<h1>Wonder Chocolate Factory</h1>
<h2>Multi-Buy Sale</h2>
<p><?php echo $greeting;?> <?php echo $username;?>,</p>
<p> Buy <?php echo $offer[1]?> of <?php echo $offer[0]?> for <?php echo $offer[2]?> and get discounts of <?php $offer[3]?>3 dollars. </p>
    </body>
    <?php include 'includes/footer.php'?>
</html>