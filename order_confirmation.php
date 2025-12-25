<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "<div class='error'>Connection failed: " . $e->getMessage() . "</div>";
    exit();
}

// Get order ID from query parameter
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;

if ($order_id > 0) {
    try {
        $stmt = $conn->prepare("SELECT * FROM orders WHERE id = :order_id");
        $stmt->execute([':order_id' => $order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            $order['cart_data'] = json_decode($order['cart_data'], true);
        }
    } catch(PDOException $e) {
        echo "<div class='error'>Error fetching order: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wrap & Wonder - Order Confirmation</title>
    <link rel="icon" type="image/png" href="banner/icon.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Georgia', serif;
        }

        body {
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            min-height: 100vh;
            padding-bottom: 60px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        header {
            background-color: #fff;
            padding: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1rem;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .confirmation-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .confirmation-section h2 {
            color: #002244;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #002244;
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .order-summary, .delivery-info {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
        }

        .order-summary h3, .delivery-info h3 {
            color: #002244;
            margin-bottom: 1.2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #002244;
            font-size: 22px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 4px;
            object-fit: cover;
        }

        .cart-item-title {
            font-weight: bold;
            margin-bottom: 0.25rem;
            color: #002244;
        }

        .cart-item-price {
            color: #e67e22;
            font-weight: bold;
        }

        .total {
            font-weight: bold;
            font-size: 1.4rem;
            text-align: right;
            padding: 1.5rem 0 0.5rem;
            color: #e67e22;
            border-top: 2px solid #eee;
            margin-top: 1rem;
        }

        .delivery-info p {
            margin-bottom: 0.5rem;
            color: #333;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            background-color: #0052a3;
            color: white;
            transition: background-color 0.3s;
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background-color: #003366;
        }

        .error {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
            font-weight: 500;
        }

        footer {
            background-color: #0066cc;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .confirmation-section {
                padding: 1.5rem;
            }
            
            .header-content {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="home.html" class="logo">
                    <span>🎁</span>
                    Wrap & Wonder
                </a>
            </div>
        </div>
    </header>

    <div class="container">
        <section class="confirmation-section">
            <h2>
                <span>✔</span>
                Order Confirmed
            </h2>

            <?php if (!$order): ?>
                <div class="error">Invalid order ID or order not found.</div>
            <?php else: ?>
                <p>Thank you for your order! Your order has been successfully placed. Below are the details:</p>
                
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <?php if (empty($order['cart_data'])): ?>
                        <p class="empty-cart">No items found in this order.</p>
                    <?php else: ?>
                        <?php foreach ($order['cart_data'] as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-details">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                         class="item-image" 
                                         onerror="this.src='banner/placeholder.png';">
                                    <div>
                                        <div class="cart-item-title"><?php echo htmlspecialchars($item['name']); ?></div>
                                        <div>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></div>
                                    </div>
                                </div>
                                <div class="cart-item-price">
                                    LKR <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="total">
                        Total: <span>LKR <?php echo number_format($order['total'] ?? 0, 2); ?></span>
                    </div>
                </div>

                <div class="delivery-info">
                    <h3>Delivery Information</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['street'] . ', ' . $order['city'] . ', ' . $order['postal_code']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                    <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
                </div>

                <a href="shop.php" class="btn">Continue Shopping</a>
            <?php endif; ?>
        </section>
    </div>

    <footer>
        <p>© 2025 Wrap & Wonder. All rights reserved.</p>
    </footer>
</body>
</html>