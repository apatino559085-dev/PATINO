<?php
// Get form data
$item = $_POST['item'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

// --------------------
// User-defined functions
// --------------------

// 1. Subtotal
function getSubtotal($price, $quantity) {
    return $price * $quantity;
}

// 2. Discount (10% if subtotal > 500)
function getDiscount($subtotal) {
    if ($subtotal > 500) {
        return $subtotal * 0.10;
    }
    return 0;
}

// 3. Tax (12%)
function getTax($amount) {
    return $amount * 0.12;
}

// 4. Final Amount
function getFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

// 5. Format Currency
function formatMoney($value) {
    return "₱" . number_format($value, 2);
}

// --------------------
// Processing
// --------------------
$subtotal = getSubtotal($price, $quantity);
$discount = getDiscount($subtotal);
$tax = getTax($subtotal - $discount);
$finalAmount = getFinalAmount($subtotal, $discount, $tax);

// --------------------
// Built-in functions
// --------------------
// strtoupper() - make item name uppercase
$itemUpper = strtoupper($item);

// strlen() - count characters in item name
$itemLength = strlen($item);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Summary</title>
</head>
<body>
    <h2>Transaction Summary</h2>
    <p>Item Name: <?php echo $itemUpper; ?> (<?php echo $itemLength; ?> letters)</p>
    <p>Price: <?php echo formatMoney($price); ?></p>
    <p>Quantity: <?php echo $quantity; ?></p>
    <p>Subtotal: <?php echo formatMoney($subtotal); ?></p>
    <p>Discount: <?php echo formatMoney($discount); ?></p>
    <p>Tax: <?php echo formatMoney($tax); ?></p>
    <p><strong>Final Amount: <?php echo formatMoney($finalAmount); ?></strong></p>
</body>
</html>
