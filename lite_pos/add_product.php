<?php

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "lite_pos_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Generate unique product code
function generateProductCode($conn) {
    $prefix = "CFS";
    $result = $conn->query("SELECT product_code FROM products ORDER BY id DESC LIMIT 1");
    if ($row = $result->fetch_assoc()) {
        $lastCode = $row['product_code'];
        $number = intval(substr($lastCode, 4)) + 1;
    } else {
        $number = 1;
    }
    return $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
}

// Add product if submitted
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $product_code = generateProductCode($conn);

    $stmt = $conn->prepare("INSERT INTO products (product_code, name, category, price, quantity) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdi", $product_code, $name, $category, $price, $quantity);
    $stmt->execute();
    $stmt->close();

    // Redirect to inventory page
    header("Location: inventory.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Coffee Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(200deg, #e5e4f6, #ecd9c6);
            font-family: 'Poppins', sans-serif;
        }
        .header {
            font-family: 'Pacifico', cursive;
        }
        .btn {
            transition: all 0.2s;
        }
        .btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="p-6">
    <div class="max-w-xl mx-auto">
        <!-- Header -->
        <h1 class="text-4xl font-bold text-center text-brown-700 mb-8 header">☕ ASH COFFEE ☕ </h1>
           <h5 class="text-4xl font-bold text-center text-brown-700 mb-8 header"> Add New Coffee</h5>

        <!-- Form Card -->
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <form method="POST" class="grid grid-cols-1 gap-4">
                <input type="text" name="name" placeholder="Product Name" required class="border rounded-lg p-3 focus:ring-2 focus:ring-yellow-300">
                <input type="text" name="category" placeholder="Category" required class="border rounded-lg p-3 focus:ring-2 focus:ring-yellow-300">
                <input type="number" step="0.01" name="price" placeholder="Price" required class="border rounded-lg p-3 focus:ring-2 focus:ring-yellow-300">
                <input type="number" name="quantity" placeholder="Quantity" required class="border rounded-lg p-3 focus:ring-2 focus:ring-yellow-300">
                <button type="submit" name="add" class="btn bg-yellow-600 text-white px-5 py-3 rounded-full shadow-lg hover:bg-yellow-500 flex items-center justify-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Add Product</span>
                </button>
            </form>
            <div class="mt-4 text-center">
                <a href="inventory.php" class="text-brown-700 hover:underline">← Back to Inventory</a>
            </div>
        </div>
    </div>
    </body>
<div class="max-w-6xl mx-auto mt-12">
    <h2 class="text-2xl font-bold text-center text-brown-800 mb-6 header-font">Our Coffee Gallery</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=1000&auto=format&fit=crop" 
                 alt="Espresso" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Classic Espresso</h3>
                <p class="text-gray-500 text-sm italic">Rich, bold, and energizing.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1572442388796-11668a67e53d?q=80&w=1000&auto=format&fit=crop" 
                 alt="Cappuccino" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Vanilla Latte</h3>
                <p class="text-gray-500 text-sm italic">Perfectly frothed milk with a cocoa dusting.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=1000&auto=format&fit=crop" 
                 alt="Iced Coffee" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Iced Caramel Latte</h3>
                <p class="text-gray-500 text-sm italic">Sweet caramel over chilled premium coffee.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1000&auto=format&fit=crop" 
                 alt="Latte Art" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Creamy Cappuccino </h3>
                <p class="text-gray-500 text-sm italic">Smooth vanilla bean infused milk.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1559496417-e7f25cb247f3?q=80&w=1000&auto=format&fit=crop" 
                 alt="Mocha" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Hot Mocha</h3>
                <p class="text-gray-500 text-sm italic">A perfect blend of chocolate and coffee.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden transform transition hover:scale-105">
            <img src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=1000&auto=format&fit=crop" 
                 alt="Macchiato" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="font-bold text-lg text-yellow-900">Cloud Macchiato</h3>
                <p class="text-gray-500 text-sm italic">Light as air with a strong caffeine kick.</p>
            </div>
        </div>

    </div>
</div>

</html>