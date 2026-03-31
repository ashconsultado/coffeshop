<?php
session_start();

// 1. Database Connection
$host = "localhost"; 
$user = "root"; 
$password = ""; 
$dbname = "lite_pos_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Check kung may laman ang cart at kung galing sa POST ang request
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    
    $payment = floatval($_POST['payment']);
    $total_amount = 0;
    $items_to_process = [];

    // 3. Re-calculate total at i-verify ang stock bago i-save
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid = intval($pid);
        $res = $conn->query("SELECT * FROM products WHERE id=$pid");
        $product = $res->fetch_assoc();

        if ($product) {
            if ($product['quantity'] < $qty) {
                die("<script>alert('Error: Not enough stock for " . $product['name'] . "'); window.location='pos.php?view=cart';</script>");
            }
            $subtotal = $product['price'] * $qty;
            $total_amount += $subtotal;
            
            // Itabi muna natin ang data para sa pag-insert mamaya
            $items_to_process[] = [
                'id' => $pid,
                'qty' => $qty,
                'price' => $product['price'],
                'subtotal' => $subtotal,
                'new_stock' => $product['quantity'] - $qty
            ];
        }
    }

    // 4. Check kung sapat ang bayad
    if ($payment < $total_amount) {
        echo "<script>alert('Insufficient Payment! Total is ₱" . number_format($total_amount, 2) . "'); window.location='pos.php?view=cart';</script>";
        exit();
    }

    $change = $payment - $total_amount;

    // 5. Simulan ang Database Transaction (Para sigurado na safe ang data)
    $conn->begin_transaction();

    try {
        // Insert sa 'sales' table
        $stmt = $conn->prepare("INSERT INTO sales (total_amount, payment, change_amount) VALUES (?, ?, ?)");
        $stmt->bind_param("ddd", $total_amount, $payment, $change);
        $stmt->execute();
        $sale_id = $stmt->insert_id; // Kunin ang ID ng bagong benta

        // Insert sa 'sale_items' at Update Stock
        foreach ($items_to_process as $item) {
            // Record bawat item na binili
            $stmt_item = $conn->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt_item->bind_param("iiidd", $sale_id, $item['id'], $item['qty'], $item['price'], $item['subtotal']);
            $stmt_item->execute();

            // Bawasan ang stock sa products table
            $conn->query("UPDATE products SET quantity = " . $item['new_stock'] . " WHERE id = " . $item['id']);
        }

        // Commit ang lahat ng changes
        $conn->commit();

        // 6. Clear Cart at Redirect
        $_SESSION['cart'] = [];
        echo "<script>
                alert('Transaction Successful! Change: ₱" . number_format($change, 2) . "');
                window.location='pos.php'; 
              </script>";

    } catch (Exception $e) {
        // Kapag may error, bawiin lahat ng ginawa sa database
        $conn->rollback();
        echo "Error processing checkout: " . $e->getMessage();
    }

} else {
    header("Location: pos.php");
    exit();
}
?>