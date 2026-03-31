<?php
session_start(); // <--- DITO DAPAT SA LINE 1

// 1. Database Connection
$host = "localhost"; 
$user = "root"; 
$password = ""; 
$dbname = "lite_pos_db";
$conn = new mysqli($host, $user, $password, $dbname);

// 2. Initialize Cart
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 3. Lahat ng Logic (Add to Cart, Remove, Checkout)
if(isset($_POST['add_cart'])){
    // ... yung code ng add cart ...
}

// 4. Dito na magsisimula ang HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Coffee POS</title>
    </head>
<body>
    </body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; background: #fdfaf6; }</style>
</head>
<body class="p-4 md:p-8">

<div class="max-w-4xl mx-auto">
    <div class="flex justify-center mb-8 space-x-4">
        <a href="pos.php" class="px-6 py-2 rounded-full <?= !isset($_GET['view']) ? 'bg-brown-600 bg-orange-800 text-white' : 'bg-gray-200' ?>">☕ Menu</a>
        <a href="pos.php?view=cart" class="px-6 py-2 rounded-full <?= isset($_GET['view']) ? 'bg-orange-800 text-white' : 'bg-gray-200' ?>">
            🛒 Cart (<?= count($_SESSION['cart']) ?>)
        </a>
    </div>

    <?php if(!isset($_GET['view'])): ?>
        <h2 class="text-2xl font-bold mb-6 text-center">Select Coffee</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php 
            $products = $conn->query("SELECT * FROM products WHERE quantity > 0");
            while($p = $products->fetch_assoc()): 
            ?>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-orange-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-lg"><?= $p['name'] ?></h3>
                    <p class="text-orange-700 font-semibold">₱<?= number_format($p['price'], 2) ?></p>
                    <span class="text-xs text-gray-400">Stock: <?= $p['quantity'] ?></span>
                </div>
                <form method="POST" class="flex items-center space-x-2">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= $p['quantity'] ?>" class="w-12 border rounded text-center p-1">
                    <button type="submit" name="add_cart" class="bg-orange-800 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition">Add</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>

    <?php else: ?>
        <h2 class="text-2xl font-bold mb-6">Review Your Order</h2>
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-orange-100">
            <?php if(empty($_SESSION['cart'])): ?>
                <div class="text-center py-10">
                    <p class="text-gray-500 mb-4">Your cart is empty.</p>
                    <a href="add_product.php" class="text-orange-800 font-bold underline">Go back to menu</a>
                </div>
            <?php else: ?>
                <table class="w-full text-left mb-6">
                    <thead>
                        <tr class="border-b text-gray-400 uppercase text-xs">
                            <th class="pb-2">Item</th>
                            <th class="pb-2">Qty</th>
                            <th class="pb-2">Subtotal</th>
                            <th class="pb-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach($_SESSION['cart'] as $pid => $qty):
                            $res = $conn->query("SELECT * FROM products WHERE id=$pid");
                            $prod = $res->fetch_assoc();
                            if($prod):
                                $subtotal = $prod['price'] * $qty;
                                $total += $subtotal;
                        ?>
                        <tr class="border-b last:border-0">
                            <td class="py-4 font-semibold"><?= $prod['name'] ?></td>
                            <td class="py-4"><?= $qty ?></td>
                            <td class="py-4">₱<?= number_format($subtotal, 2) ?></td>
                            <td class="py-4 text-right">
                                <a href="?remove=<?= $pid ?>" class="text-red-400 hover:text-red-600">Remove</a>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>

                <div class="flex justify-between items-center bg-orange-50 p-4 rounded-xl mb-6">
                    <span class="text-lg">Total Amount:</span>
                    <span class="text-2xl font-bold text-orange-900">₱<?= number_format($total, 2) ?></span>
                </div>

                <form method="POST" action="process_checkout.php" class="space-y-4">
                    <input type="number" name="payment" placeholder="Enter Cash Amount" required 
                           class="w-full p-3 border-2 border-orange-100 rounded-xl focus:border-orange-500 outline-none">
                    <div class="flex space-x-3">
                        <a href="add_product.php" class="w-1/2 text-center py-3 bg-gray-100 rounded-xl font-semibold">Keep Shopping</a>
                        <button type="submit" name="checkout" class="w-1/2 py-3 bg-green-600 text-white rounded-xl font-bold shadow-lg hover:bg-green-700">Confirm Order</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>