<?php
$name = 'James';
$greeting = 'Hello';
$product = 'Chocolate cake';
$cost = 5;
$counter =1;

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Wonder Chocolate Factory</title>
        <link rel="stylesheet" href ="css/styles.css">
    </head>
    <body>
<?php require_once 'includes/header.php'?>
<p><?php echo $greeting;?> <?php echo $name;?>,</p>
<table> 
    <tr>
        <th>Packs</th>
        <th>Price</th>
    </tr>

</table>
<?php 
for ($i = 1; $i <= 15; $i + 1) {
    $subtotal =$cost *$counter++;
    $discount = $cost /100 *4;
    $totals = [$counter++, $cost *$counter++]    ;
    echo  $counter++, 'packs' ;
    echo ' cost $';
    echo $cost *$i++;
    echo '<br>';
}
?>

<?php include 'includes/footer.php'?>
</html>