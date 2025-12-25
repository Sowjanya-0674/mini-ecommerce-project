<?php
session_start();

// If user not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];

// Fetch cart items for logged-in user
$stmt = $conn->prepare("
    SELECT 
        p.name,
        p.price,
        p.image,
        c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
        h2 {
            text-align: center;
        }
        .item {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .item img {
            width: 80px;
            margin-right: 20px;
        }
        .item-details {
            flex: 1;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .pay-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: green;
            color: #fff;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        .empty {
            text-align: center;
            font-size: 18px;
        }
        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>

    <?php if (empty($cart_items)) : ?>
        <p class="empty">Your cart is empty. <a href="../index.php">Go back to shop</a></p>
    <?php else : ?>

        <?php foreach ($cart_items as $item) : ?>
            <?php $subtotal = $item['price'] * $item['quantity']; ?>
            <?php $total += $subtotal; ?>

            <div class="item">
                <img src="../images/<?= htmlspecialchars($item['image']); ?>" alt="">
                <div class="item-details">
                    <p><strong><?= htmlspecialchars($item['name']); ?></strong></p>
                    <p>Price: $<?= number_format($item['price'], 2); ?></p>
                    <p>Quantity: <?= $item['quantity']; ?></p>
                </div>
                <p>$<?= number_format($subtotal, 2); ?></p>
            </div>
        <?php endforeach; ?>

        <div class="total">
            Total Amount: $<?= number_format($total, 2); ?>
        </div>

        <form action="process_payment.php" method="POST">
            <button type="submit" class="pay-btn">Proceed to Pay</button>
        </form>

    <?php endif; ?>
</div>

</body>
</html>
