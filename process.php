<?php
function getSubtotal($price, $qty) {
    return $price * $qty;
}

function getDiscount($subtotal) {
    return ($subtotal > 1000) ? $subtotal * 0.10 : 0;
}

function getTax($amount) {
    return $amount * 0.12;
}

function getFinalTotal($subtotal, $discount, $tax) {
    return ($subtotal - $discount) + $tax;
}

function formatCurrency($value) {
    return "$" . number_format($value, 2);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $raw_name = $_POST['item_name'];
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    $itemName = strtoupper($raw_name);

    $nameLength = strlen($itemName);

    $subtotal = getSubtotal($price, $quantity);
    $discount = getDiscount($subtotal);
    $tax      = getTax($subtotal - $discount);
    $total    = getFinalTotal($subtotal, $discount, $tax);
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Summary</title>
    <style>
        body { font-family: Courier, monospace; background: #f4f4f4; padding: 50px; }
        .receipt { background: white; padding: 20px; border: 1px dashed #333; width: 350px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        hr { border: 0; border-top: 1px dashed #333; }
    </style>
</head>
<body>

    <div class="receipt">
        <h3>OFFICIAL RECEIPT</h3>
        <hr>
        <div class="row"><span>Item:</span> <strong><?php echo $itemName; ?></strong></div>
        <div class="row"><span>Name Length:</span> <span><?php echo $nameLength; ?> chars</span></div>
        <div class="row"><span>Price:</span> <span><?php echo formatCurrency($price); ?></span></div>
        <div class="row"><span>Quantity:</span> <span><?php echo $quantity; ?></span></div>
        <hr>
        <div class="row"><span>Subtotal:</span> <span><?php echo formatCurrency($subtotal); ?></span></div>
        <div class="row"><span>Discount:</span> <span>- <?php echo formatCurrency($discount); ?></span></div>
        <div class="row"><span>Tax (12%):</span> <span><?php echo formatCurrency($tax); ?></span></div>
        <hr>
        <div class="row"><strong>TOTAL:</strong> <strong><?php echo formatCurrency($total); ?></strong></div>
        <br>
        <a href="index.php">New Transaction</a>
    </div>

</body>
</html>