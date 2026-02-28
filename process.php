<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$item_name = trim($_POST['item_name'] ?? '');
$price     = (float) ($_POST['price']    ?? 0);
$quantity  = (int)   ($_POST['quantity'] ?? 0);

if (empty($item_name) || $price <= 0 || $quantity <= 0) {
    header("Location: index.php");
    exit();
}

function computeSubtotal(float $price, int $quantity): float {
    return $price * $quantity;
}

function computeDiscount(float $subtotal): float {
    $rate = ($subtotal >= 1000) ? 0.10 : 0.05;
    return $subtotal * $rate;
}

function computeTax(float $subtotal, float $discount): float {
    return ($subtotal - $discount) * 0.12;
}

function computeFinalAmount(float $subtotal, float $discount, float $tax): float {
    return $subtotal - $discount + $tax;
}

function formatCurrency(float $amount): string {
    return "PHP " . number_format($amount, 2);
}

$display_name  = strtoupper($item_name);
$name_length   = strlen($item_name);

$subtotal      = computeSubtotal($price, $quantity);
$discount      = computeDiscount($subtotal);
$tax           = computeTax($subtotal, $discount);
$final_amount  = computeFinalAmount($subtotal, $discount, $tax);
$discount_rate = ($subtotal >= 1000) ? "10%" : "5%";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Summary</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #ffffff;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #000000;
        }

        .topbar {
            border-bottom: 1px solid #000000;
            padding: 0 40px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .store-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #000000;
            letter-spacing: 0.04em;
        }

        .back-link {
            font-size: 0.875rem;
            color: #000000;
            text-decoration: none;
            border: 1px solid #000000;
            border-radius: 6px;
            padding: 6px 16px;
            transition: background 0.15s;
        }

        .back-link:hover { background: #f5f5f5; }

        .container {
            max-width: 560px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .page-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-sub {
            font-size: 0.875rem;
            color: #555555;
            margin-bottom: 32px;
        }

        .receipt {
            border: 1px solid #000000;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .receipt-header {
            background: #f9f9f9;
            border-bottom: 1px solid #000000;
            padding: 12px 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #000000;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 20px;
            border-bottom: 1px solid #eeeeee;
            font-size: 0.9rem;
        }

        .receipt-row:last-child { border-bottom: none; }

        .row-label { color: #444444; }

        .row-value { font-weight: 600; color: #000000; }

        .row-value.red { color: #991b1b; }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border: 1px solid #000000;
            border-radius: 8px;
            background: #f0fdf4;
            margin-bottom: 20px;
        }

        .total-label {
            font-size: 1rem;
            font-weight: 700;
            color: #000000;
        }

        .total-value {
            font-size: 1.15rem;
            font-weight: 700;
            color: #14532d;
        }

        .meta {
            border: 1px solid #000000;
            border-radius: 8px;
            overflow: hidden;
        }

        .meta-header {
            background: #f9f9f9;
            border-bottom: 1px solid #000000;
            padding: 12px 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            padding: 11px 20px;
            border-bottom: 1px solid #eeeeee;
            font-size: 0.875rem;
        }

        .meta-row:last-child { border-bottom: none; }

        .meta-label { color: #555555; }
        .meta-value { color: #000000; font-weight: 600; font-family: monospace; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="store-name">MY STORE</div>
    <a href="index.php" class="back-link">New Transaction</a>
</div>

<div class="container">

    <div class="page-title">Transaction Summary</div>
    <div class="page-sub">Review the computed details for this transaction.</div>

    <div class="receipt">
        <div class="receipt-header">Item Details</div>
        <div class="receipt-row">
            <span class="row-label">Item Name</span>
            <span class="row-value"><?php echo $display_name; ?></span>
        </div>
        <div class="receipt-row">
            <span class="row-label">Price per Item</span>
            <span class="row-value"><?php echo formatCurrency($price); ?></span>
        </div>
        <div class="receipt-row">
            <span class="row-label">Quantity</span>
            <span class="row-value"><?php echo $quantity; ?></span>
        </div>
    </div>

    <div class="receipt">
        <div class="receipt-header">Computation Breakdown</div>
        <div class="receipt-row">
            <span class="row-label">Subtotal</span>
            <span class="row-value"><?php echo formatCurrency($subtotal); ?></span>
        </div>
        <div class="receipt-row">
            <span class="row-label">Discount (<?php echo $discount_rate; ?>)</span>
            <span class="row-value red">- <?php echo formatCurrency($discount); ?></span>
        </div>
        <div class="receipt-row">
            <span class="row-label">Tax (12% VAT)</span>
            <span class="row-value">+ <?php echo formatCurrency($tax); ?></span>
        </div>
    </div>

    <div class="total-row">
        <span class="total-label">Final Amount to Pay</span>
        <span class="total-value"><?php echo formatCurrency($final_amount); ?></span>
    </div>


</div>
</body>
</html>