
<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Directory for image uploads
$uploadDir = 'images/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_product'])) {
        // Add product
        $title = $_POST['title'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $imagePath = '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileType, $allowedTypes)) {
                $newFileName = uniqid() . '.' . $fileType;
                $destPath = $uploadDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $imagePath = $destPath;
                } else {
                    echo "<div class='error'>Error uploading image.</div>";
                }
            } else {
                echo "<div class='error'>Invalid image format. Only JPG, JPEG, PNG, or GIF allowed.</div>";
            }
        }

        if ($imagePath) {
            $stmt = $conn->prepare("INSERT INTO products (title, category, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $title, $category, $price, $imagePath);
            $stmt->execute();
            $stmt->close();
        }
    } elseif (isset($_POST['update_product'])) {
        // Update product
        $id = $_POST['id'];
        $title = $_POST['title'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $imagePath = $_POST['existing_image']; // Keep existing image by default

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileType, $allowedTypes)) {
                $newFileName = uniqid() . '.' . $fileType;
                $destPath = $uploadDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $imagePath = $destPath;
                    // Optionally delete old image
                    if (file_exists($_POST['existing_image'])) {
                        unlink($_POST['existing_image']);
                    }
                } else {
                    echo "<div class='error'>Error uploading image.</div>";
                }
            } else {
                echo "<div class='error'>Invalid image format. Only JPG, JPEG, PNG, or GIF allowed.</div>";
            }
        }

        $stmt = $conn->prepare("UPDATE products SET title = ?, category = ?, price = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $title, $category, $price, $imagePath, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete_product'])) {
        // Delete product
        $id = $_POST['id'];
        // Fetch image path to delete the file
        $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (file_exists($row['image'])) {
                unlink($row['image']);
            }
        }
        $stmt->close();

        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch all products
$result = $conn->query("SELECT * FROM products");
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wrap & Wonder - Admin Panel</title>
    <link rel="icon" type="image/png" href="banner/icon.png">
    <style>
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
            align-items: center;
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

        nav ul li a:hover {
            background-color: #f0f0f0;
        }

        .btn-logout {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            background-color: #ff0000;
            color: white;
        }

        .btn-logout:hover {
            background-color: #cc0000;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .admin-section {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .admin-section h2 {
            color: #002244;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #002244;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.5rem;
            border: 2px solid #002244;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group input[type="file"] {
            padding: 0.2rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: #0052a3;
            color: white;
        }

        .btn-primary:hover {
            background-color: #003366;
        }

        .btn-danger {
            background-color: #ff0000;
            color: white;
        }

        .btn-danger:hover {
            background-color: #cc0000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #002244;
            color: white;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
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
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <a href="home.html" class="logo">Wrap & Wonder - Admin</a>
            <nav>
                <ul>
                    <li><a href="home.html">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="admin_dashboard.php" class="active">Admin</a></li>
                    <li>
                        <form method="POST" style="display:inline;">
                            <button type="submit" name="logout" class="btn-logout">Logout</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <section class="admin-section">
            <h2>Add New Product</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Product Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="birthday">Birthday Gifts</option>
                        <option value="wedding">Wedding Gifts</option>
                        <option value="valentine">Valentine's Gifts</option>
                        <option value="christmas">Christmas Gifts</option>
                        <option value="luxury">Luxury Gifts</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price (LKR)</label>
                    <input type="number" id="price" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
            </form>
        </section>

        <section class="admin-section">
            <h2>Manage Products</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product" class="product-img" onerror="this.src='banner/placeholder.png';"></td>
                            <td><?php echo htmlspecialchars($product['title']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($product['category'])); ?> Gifts</td>
                            <td>LKR <?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <form method="POST" enctype="multipart/form-data" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($product['title']); ?>" required>
                                    <select name="category" required>
                                        <option value="birthday" <?php if ($product['category'] == 'birthday') echo 'selected'; ?>>Birthday Gifts</option>
                                        <option value="wedding" <?php if ($product['category'] == 'wedding') echo 'selected'; ?>>Wedding Gifts</option>
                                        <option value="valentine" <?php if ($product['category'] == 'valentine') echo 'selected'; ?>>Valentine's Gifts</option>
                                        <option value="christmas" <?php if ($product['category'] == 'christmas') echo 'selected'; ?>>Christmas Gifts</option>
                                        <option value="luxury" <?php if ($product['category'] == 'luxury') echo 'selected'; ?>>Luxury Gifts</option>
                                    </select>
                                    <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required>
                                    <input type="file" name="image" accept="image/*">
                                    <button type="submit" name="update_product" class="btn btn-primary">Update</button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="delete_product" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>

    <footer>
        <p>© 2025 Wrap & Wonder. All rights reserved.</p>
    </footer>
</body>
</html>