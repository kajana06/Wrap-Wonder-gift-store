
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $cart = $_POST['cart'];
    $total = floatval(str_replace(['LKR', ','], '', $_POST['cartTotal']));

    try {
        // Begin transaction
        //
        $conn->beginTransaction();
        
        // Sanitize cart data by removing any links
        $cartData = json_decode($cart, true);
        if ($cartData) {
            foreach ($cartData as &$item) {
                if (isset($item['name'])) {
                    $item['name'] = strip_tags($item['name']);
                }
                if (isset($item['description'])) {
                    $item['description'] = strip_tags($item['description']);
                }
                // Remove any other potential link fields
                unset($item['url']);
                unset($item['link']);
                unset($item['image_url']);
            }
            $sanitizedCart = json_encode($cartData);
        } else {
            $sanitizedCart = $cart;
        }

        // Store all data in orders table
        $stmt = $conn->prepare("INSERT INTO orders (name, street, city, postal_code, phone, email, cart_data, total, order_date) 
            VALUES (:name, :street, :city, :postal_code, :phone, :email, :cart_data, :total, NOW())");
        $stmt->execute([
            ':name' => htmlspecialchars($name, ENT_QUOTES),
            ':street' => htmlspecialchars($street, ENT_QUOTES),
            ':city' => htmlspecialchars($city, ENT_QUOTES),
            ':postal_code' => htmlspecialchars($postal_code, ENT_QUOTES),
            ':phone' => htmlspecialchars($phone, ENT_QUOTES),
            ':email' => htmlspecialchars($email, ENT_QUOTES),
            ':cart_data' => $sanitizedCart,
            ':total' => $total
        ]);

        $order_id = $conn->lastInsertId();
        
        // Commit transaction
        $conn->commit();
        
        // Clear cart only after successful order
        echo "<script>
            localStorage.removeItem('cart'); 
            localStorage.removeItem('cartTotal');
        </script>";
        
        // Redirect to confirmation page
        header("Location: order_confirmation.php?order_id=$order_id");
        exit();
    } catch(PDOException $e) {
        // Rollback transaction if error occurs
        $conn->rollBack();
        $error_message = "Error placing order: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wrap & Wonder - Cash on Delivery</title>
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

        .payment-section {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .payment-section h2 {
            color: #002244;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #002244;
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .order-summary, .delivery-form {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
        }

        .order-summary h3, .delivery-form h3 {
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

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #002244;
        }

        input, textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #eee;
            border-radius: 4px;
            font-size: 1rem;
        }

        input:focus, textarea:focus {
            border-color: #002244;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            background-color: #e67e22;
            color: white;
            transition: background-color 0.3s;
            width: 100%;
            font-size: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn:hover {
            background-color: #d35400;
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

        .success {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
            font-weight: 500;
        }

        .payment-method {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem 0;
            padding: 1.5rem;
            background: #f0f8ff;
            border-radius: 4px;
            border: 1px solid #eee;
            gap: 15px;
        }

        .payment-info {
            font-weight: bold;
            color: #002244;
            font-size: 18px;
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
            
            .payment-section {
                padding: 1.5rem;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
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
                    <span></span>
                    Wrap & Wonder
                </a>
            </div>
        </div>
    </header>

    <div class="container">
        <section class="payment-section">
            <h2>
                <span>💵</span>
                Cash on Delivery
            </h2>
            
            <?php if (isset($error_message)): ?>
                <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <div class="payment-method">
                <span>💵</span>
                <div class="payment-info">Pay with cash when your order is delivered</div>
            </div>
            
            <div class="order-summary">
                <h3>Your Order Summary</h3>
                <div id="cart-items"></div>
                <div class="total">Total: <span id="cart-total">LKR 0</span></div>
            </div>
            
            <div class="delivery-form">
                <h3>Delivery Information</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="street">Street Address</label>
                        <input type="text" name="street" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="postal_code">Postal Code</label>
                        <input type="text" name="postal_code" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <input type="hidden" name="cart" id="cart">
                    <input type="hidden" name="cartTotal" id="cartTotal">
                    
                    <button type="submit" class="btn">
                        <span>✓</span>
                        Place Order
                    </button>
                </form>
            </div>
        </section>
    </div>

    <footer>
        <p>© 2025 Wrap & Wonder. All rights reserved. | Cash on Delivery available islandwide</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const cartTotal = localStorage.getItem('cartTotal') || 'LKR 0';
            const cartItems = document.getElementById('cart-items');
            const totalElem = document.getElementById('cart-total');
            const cartInput = document.getElementById('cart');
            const cartTotalInput = document.getElementById('cartTotal');

            if (cart.length === 0) {
                cartItems.innerHTML = "<p class='empty-cart'>Your cart is empty. Please add items before checking out.</p>";
            } else {
                cart.forEach(item => {
                    const div = document.createElement('div');
                    div.className = "cart-item";
                    div.innerHTML = `
                        <div class="cart-item-details">
                            <img src="${item.image}" alt="${item.name}" class="item-image" onerror="this.src='banner/placeholder.png';">
                            <div>
                                <div class="cart-item-title">${item.name}</div>
                                <div>Quantity: ${item.quantity}</div>
                            </div>
                        </div>
                        <div class="cart-item-price">LKR ${(item.price * item.quantity).toFixed(2)}</div>
                    `;
                    cartItems.appendChild(div);
                });
            }

            totalElem.textContent = cartTotal;
            cartInput.value = JSON.stringify(cart);
            cartTotalInput.value = cartTotal;
        });
    </script>
</body>
</html>
