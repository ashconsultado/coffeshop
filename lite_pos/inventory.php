<?php
session_start();

// 1. Database connection
$host = "localhost"; $user = "root"; $password = ""; $dbname = "lite_pos_db";
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 2. Logic: Delete product (from your inventory code)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // 1. Delete related items first to satisfy the constraint
    $conn->query("DELETE FROM sale_items WHERE product_id=$id");
    
    // 2. Now delete the product
    $conn->query("DELETE FROM products WHERE id=$id");
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
// 3. Logic: Add to cart (from your POS code)
// 3. Logic: Add to cart (from your POS code)
if(isset($_POST['add_cart'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    
    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    // DITO ANG PAGBABAGO: Imbes na alert, gagamit tayo ng header redirect
    header("Location: pos.php"); 
    exit();
}

// 4. Fetch products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop POS & Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body { background: linear-gradient(160deg, #f6f0e4, #ecd9c6); font-family: 'Poppins', sans-serif; min-height: 100vh; }
        .header-font { font-family: 'Pacifico', cursive; }
        .product-card { transition: all 0.2s; border: 1px solid rgba(0,0,0,0.05); }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="p-6">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-5xl text-center font-bold text-yellow-900 mb-8 header-font">☕ Coffee POS</h1>

        <div class="mb-10 text-center">
            <a href="add_product.php" class="bg-yellow-700 text-white px-8 py-3 rounded-full shadow-lg hover:bg-yellow-600 transition-all font-semibold">
                + Add New Product
            </a>
        </div>

        <div class="max-w-2xl mx-auto">
            <h2 class="text-2xl font-bold text-yellow-900 mb-6 border-b-2 border-yellow-800 pb-2">Available Products</h2>
            
            <div class="space-y-4">
                <?php while($row = $products->fetch_assoc()): ?>
                    <div class="product-card bg-white rounded-2xl p-5 flex justify-between items-center shadow-sm">
                        
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-800"><?php echo $row['name']; ?></h3>
                            <div class="text-gray-600 text-sm mt-1">
                                <span class="bg-gray-100 px-2 py-1 rounded">Code: <?php echo $row['product_code']; ?></span>
                                <span class="ml-2">₱<?php echo number_format($row['price'], 2); ?></span>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 font-semibold">
                                Stock: <span class="<?php echo ($row['quantity'] > 0) ? 'text-green-600' : 'text-red-500'; ?>">
                                    <?php echo $row['quantity']; ?>
                                </span>
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <form method="POST" class="flex items-center gap-2">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['quantity']; ?>" 
                                       class="w-14 border border-gray-300 rounded-lg px-2 py-1.5 text-center focus:ring-2 focus:ring-yellow-500 outline-none">
                                <button type="submit" name="add_cart" 
                                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-1.5 rounded-lg font-bold text-sm transition"
                                        <?php echo ($row['quantity'] <= 0) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
                                    Add
                                </button>
                            </form>

                            <a href="?delete=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Delete this product?')"
                               class="text-red-400 hover:text-red-600 p-2 transition" 
                               title="Delete Product">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <?php if($products->num_rows == 0): ?>
                    <p class="text-center text-gray-500 italic py-10">No products in inventory.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
<?php $conn->close(); ?>