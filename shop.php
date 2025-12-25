<?php
//Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}

// Fetch all products
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group products by category
$categories = ['birthday' => [], 'wedding' => [], 'valentine' => [], 'christmas' => [], 'luxury' => []];
foreach ($products as $product) {
    $categories[$product['category']][] = $product;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wrap & Wonder - Shop</title>
    <link rel="icon" type="image/png" href="banner/icon.png">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }
        
        /*Header Styles */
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
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        nav ul li a:hover, nav ul li a.active {
            background-color: #f0f0f0;
        }
        
        .cart-count {
            background-color: #e67e22;
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.8rem;
            margin-left: 0.3rem;
        }
        
        /* Category Filter */
        .category-filter {
            background-color: white;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .filter-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 1rem;
        }
        
        select {
            padding: 0.5rem 1rem;
            border: 2px solid #002244;
            border-radius: 4px;
            font-size: 1rem;
            background-color: white;
            cursor: pointer;
        }
        
        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        /* Category Sections */
        .category-section {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .category-section h2 {
            color: #002244;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #002244;
        }
        
        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .product {
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .product-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-title {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #002244;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #e67e22;
            margin-bottom: 1rem;
            white-space: nowrap;
        }
        
        .product-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            flex: 1;
            text-align: center;
        }
        
        .btn-primary {
            background-color: #0052a3;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #003366;
        }
        
        .btn-secondary {
            background-color: #e67e22;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #d35400;
        }
        
        /* Sidebar Cart */
        .sidebar-cart {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background-color: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-cart.open {
            right: 0;
        }
        
        .sidebar-header {
            background-color: #002244;
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar-header h3 {
            font-size: 1.5rem;
        }
        
        .close-sidebar {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        .sidebar-items {
            padding: 1.5rem;
        }
        
        .cart-item {
            display: flex;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 1rem;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .cart-item-price {
            color: #e67e22;
            font-weight: bold;
        }
        
        .remove-item {
            background: none;
            border: none;
            color: #ff0000;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        
        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid #eee;
        }
        
        .sidebar-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }
        
        .sidebar-checkout {
            width: 100%;
            padding: 1rem;
            background-color: #e67e22;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .sidebar-checkout:hover {
            background-color: #d35400;
        }
        
        .empty-cart {
            text-align: center;
            padding: 2rem;
            color: #666;
        }
        
        /* Quantity Controls */
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .quantity-btn {
            background-color: #f0f0f0;
            border: none;
            padding: 0.2rem 0.5rem;
            cursor: pointer;
            border-radius: 4px;
            font-size: 1rem;
            transition: background-color 0.3s;
        }

        .quantity-btn:hover {
            background-color: #e0e0e0;
        }

        .quantity-btn:disabled {
            background-color: #f0f0f0;
            cursor: not-allowed;
            opacity: 0.5;
        }

        .quantity {
            min-width: 2rem;
            text-align: center;
        }
        
        /* Footer */
        footer {
            background-color: #0066cc;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
            
            .header-content {
                flex-wrap: wrap;
            }
            
            nav ul li a {
                margin: 0.3rem;
                padding: 0.5rem 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .product-buttons {
                flex-direction: column;
            }
            
            .sidebar-cart {
                width: 100%;
                right: -100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <a href="home.html" class="logo">Wrap & Wonder</a>
                <nav>
                    <ul>
                        <li><a href="home.html">Home</a></li>
                        <li><a href="shop.php" class="active">Shop</a></li>
                        <li><a href="login.php" class="active">Login</a></li>
                         <li><a href="about.php">About Us</a></li>
                       
                        <li><a href="#" id="cart-btn">Cart <span class="cart-count">0</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <div class="category-filter">
        <div class="filter-container">
            <select id="category-select">
                <option value="all">All Categories</option>
                <option value="birthday">Birthday Gifts</option>
                <option value="wedding">Wedding Gifts</option>
                <option value="valentine">Valentine's Gifts</option>
                <option value="christmas">Christmas Gifts</option>
                <option value="luxury">Luxury Gifts</option>
            </select>
        </div>
    </div>

    <div class="container">
        <?php foreach ($categories as $category => $items): ?>
            <?php if (!empty($items)): ?>
                <section class="category-section" id="<?php echo htmlspecialchars($category); ?>">
                    <h2><?php echo htmlspecialchars(ucfirst($category)) . ' Gifts'; ?></h2>
                    <div class="products-grid">
                        <?php foreach ($items as $product): ?>
                            <div class="product" data-id="<?php echo htmlspecialchars($product['id']); ?>">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-img">
                                <div class="product-info">
                                    <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                    <p class="product-price">LKR <?php echo number_format($product['price'], 0); ?></p>
                                    <div class="product-buttons">
                                        <button class="btn btn-primary cart-btn">Add to Cart</button>
                                        <button class="btn btn-secondary buy-btn">Buy Now</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    
    <!-- Sidebar Cart -->
    <div class="sidebar-cart" id="sidebar-cart">
        <div class="sidebar-header">
            <h3>Your Cart</h3>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <div class="sidebar-items" id="sidebar-items">
            <!-- Cart items will be inserted here -->
        </div>
        <div class="sidebar-footer">
            <div class="sidebar-total">
                <span>Total:</span>
                <span id="sidebar-total">LKR 0</span>
            </div>
            <button class="sidebar-checkout">Proceed to Checkout</button>
        </div>
    </div>
    
    <footer>
        <p>© 2025 Wrap & Wonder. All rights reserved.</p>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const cartBtn = document.getElementById('cart-btn');
            const sidebarCart = document.getElementById('sidebar-cart');
            const closeSidebar = document.getElementById('close-sidebar');
            const sidebarItemsContainer = document.getElementById('sidebar-items');
            const sidebarTotal = document.getElementById('sidebar-total');
            const cartCount = document.querySelector('.cart-count');
            const categorySelect = document.getElementById('category-select');
            const categorySections = document.querySelectorAll('.category-section');
            
            // Cart data
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            // Helper function to format LKR prices
            function formatLKR(amount) {
                return 'LKR ' + amount.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
            
            // Update cart count
            function updateCartCount() {
                const count = cart.reduce((total, item) => total + item.quantity, 0);
                cartCount.textContent = count;
                localStorage.setItem('cart', JSON.stringify(cart));
            }
            
            // Update sidebar cart
            function updateSidebarCart() {
                sidebarItemsContainer.innerHTML = '';
                
                if (cart.length === 0) {
                    sidebarItemsContainer.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
                    sidebarTotal.textContent = formatLKR(0);
                    return;
                }
                
                let total = 0;
                
                cart.forEach(item => {
                    total += item.price * item.quantity;
                    
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    cartItem.innerHTML = `
                        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                        <div class="cart-item-details">
                            <div class="cart-item-title">${item.name}</div>
                            <div class="cart-item-price">${formatLKR(item.price)} × ${item.quantity}</div>
                            <div class="quantity-controls">
                                <button class="quantity-btn decrease" data-id="${item.id}">-</button>
                                <span class="quantity">${item.quantity}</span>
                                <button class="quantity-btn increase" data-id="${item.id}" ${item.quantity >= 10 ? 'disabled' : ''}>+</button>
                            </div>
                            <button class="remove-item" data-id="${item.id}">Remove</button>
                        </div>
                    `;
                    
                    sidebarItemsContainer.appendChild(cartItem);
                });
                
                // Add event listeners for quantity buttons
                document.querySelectorAll('.quantity-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const itemId = this.dataset.id;
                        const action = this.classList.contains('increase') ? 'increase' : 'decrease';
                        const item = cart.find(item => item.id === itemId);
                        
                        if (item) {
                            if (action === 'increase' && item.quantity < 10) {
                                item.quantity += 1;
                            } else if (action === 'decrease' && item.quantity > 1) {
                                item.quantity -= 1;
                            }
                            updateCartCount();
                            updateSidebarCart();
                        }
                    });
                });
                
                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-item').forEach(button => {
                    button.addEventListener('click', function() {
                        const itemId = this.dataset.id;
                        cart = cart.filter(item => item.id !== itemId);
                        updateCartCount();
                        updateSidebarCart();
                    });
                });
                
                sidebarTotal.textContent = formatLKR(total);
            }
            
            // Add to cart
            document.querySelectorAll('.cart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const product = this.closest('.product');
                    const productId = product.dataset.id;
                    const productName = product.querySelector('.product-title').textContent;
                    const productPriceText = product.querySelector('.product-price').textContent;
                    const productPrice = parseFloat(productPriceText.replace('LKR', '').replace(/,/g, ''));
                    const productImage = product.querySelector('.product-img').src;
                    
                    const existingItem = cart.find(item => item.id === productId);
                    
                    if (existingItem) {
                        if (existingItem.quantity < 10) {
                            existingItem.quantity += 1;
                        } else {
                            alert('Maximum 10 items allowed per product!');
                        }
                    } else {
                        cart.push({
                            id: productId,
                            name: productName,
                            price: productPrice,
                            image: productImage,
                            quantity: 1
                        });
                    }
                    
                    updateCartCount();
                    updateSidebarCart();
                    sidebarCart.classList.add('open');
                });
            });
            
            // Buy now
            document.querySelectorAll('.buy-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const product = this.closest('.product');
                    const productId = product.dataset.id;
                    const productName = product.querySelector('.product-title').textContent;
                    const productPriceText = product.querySelector('.product-price').textContent;
                    const productPrice = parseFloat(productPriceText.replace('LKR', '').replace(/,/g, ''));
                    const productImage = product.querySelector('.product-img').src;
                    
                    cart = [{
                        id: productId,
                        name: productName,
                        price: productPrice,
                        image: productImage,
                        quantity: 1
                    }];
                    
                    updateCartCount();
                    updateSidebarCart();
                    sidebarCart.classList.add('open');
                });
            });
            
            // Category filter
            categorySelect.addEventListener('change', function() {
                const selectedCategory = this.value;
                
                categorySections.forEach(section => {
                    if (selectedCategory === 'all' || section.id === selectedCategory) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
                
                const firstVisible = document.querySelector('.category-section[style="display: block;"], .category-section:not([style])');
                if (firstVisible) {
                    firstVisible.scrollIntoView({ behavior: 'smooth' });
                }
            });
            
            // Cart sidebar toggle
            cartBtn.addEventListener('click', function(e) {
                e.preventDefault();
                sidebarCart.classList.toggle('open');
            });
            
            closeSidebar.addEventListener('click', function() {
                sidebarCart.classList.remove('open');
            });
            
            // Checkout button
            document.querySelector('.sidebar-checkout').addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Your cart is empty!');
                    return;
                }
                localStorage.setItem('cart', JSON.stringify(cart));
                localStorage.setItem('cartTotal', sidebarTotal.textContent);
                window.location.href = 'payment.php';
            });
            
            // Initialize
            updateCartCount();
            updateSidebarCart();
        });
    </script>
</body>
</html>