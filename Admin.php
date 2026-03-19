<?php
include "db.php";

// Form filling variables
$f_id = ""; $f_name = ""; $f_type = ""; $f_brand = ""; $f_qty = 1;

if (isset($_GET['edit_id'])) {
    $f_id = mysqli_real_escape_string($conn, $_GET['edit_id']);
    $f_name = mysqli_real_escape_string($conn, $_GET['edit_name']);
    $f_type = mysqli_real_escape_string($conn, $_GET['edit_type']);
    $f_brand = mysqli_real_escape_string($conn, $_GET['edit_brand']);
    $f_qty = (int)$_GET['edit_qty'];
}

function showToast($msg) {
    echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                var box = document.getElementById('messageBox');
                box.innerHTML = '$msg';
                box.style.display = 'block';
                setTimeout(function() { box.style.display = 'none'; }, 2000);
            });
          </script>";
}

// 1. Add/Update Logic
if (isset($_POST['add'])) {
    $id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $type = mysqli_real_escape_string($conn, $_POST['product_type']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $qty = (int)$_POST['quantity'];

    $check = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$id'");
    $msg = (mysqli_num_rows($check) > 0) ? "Stock Updated Successfully!" : "New Product Added Successfully!";
    
    $sql = "INSERT INTO products (product_id, product_name, product_type, brand, quantity) VALUES ('$id', '$name', '$type', '$brand', $qty) 
            ON DUPLICATE KEY UPDATE quantity = quantity + $qty, product_name = '$name', product_type = '$type', brand = '$brand'";
    mysqli_query($conn, $sql);
    showToast($msg);
}

// 2. Sale
if (isset($_POST['sale'])) {
    $id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $type_input = mysqli_real_escape_string($conn, $_POST['product_type']);
    $qty_to_sale = (int)$_POST['quantity'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$id'");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['product_type'] !== $type_input) { showToast("Error: Invalid Product Type!"); }
        else if ($row['quantity'] >= $qty_to_sale && $qty_to_sale > 0) {
            mysqli_query($conn, "INSERT INTO sold_products (product_id, product_name, product_type, quantity, sale_date) VALUES ('$id', '{$row['product_name']}', '{$row['product_type']}', $qty_to_sale, CURDATE())");
            $new_qty = $row['quantity'] - $qty_to_sale;
            ($new_qty > 0) ? mysqli_query($conn, "UPDATE products SET quantity = $new_qty WHERE product_id='$id'") : mysqli_query($conn, "DELETE FROM products WHERE product_id='$id'");
            showToast("Product Sold Successfully!");
        } else { showToast("Error: Insufficient Stock!"); }
    } else { showToast("Error: ID not found!"); }
}

// 3. Update Button
if (isset($_POST['update_btn'])) {
    $id = mysqli_real_escape_string($conn, $_POST['product_id']);
    mysqli_query($conn, "UPDATE products SET product_name='{$_POST['product_name']}', product_type='{$_POST['product_type']}', brand='{$_POST['brand']}', quantity='{$_POST['quantity']}' WHERE product_id='$id'");
    showToast("Updated Successfully!");
}

// 4. Return
if (isset($_POST['return'])) {
    $id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $return_qty = (int)$_POST['quantity'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$id'");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['quantity'] >= $return_qty && $return_qty > 0) {
            mysqli_query($conn, "INSERT INTO returned_products (product_id, product_name, product_type, quantity, return_date) VALUES ('$id', '{$row['product_name']}', '{$row['product_type']}', $return_qty, CURDATE())");
            mysqli_query($conn, "UPDATE products SET quantity = quantity - $return_qty WHERE product_id='$id'");
            showToast("Returned Successfully!");
        } else { showToast("Error: Insufficient Stock!"); }
    } else { showToast("Error: ID not found!"); }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Stock Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('bg.png'); background-size: cover; min-height: 100vh; display: flex; justify-content: center; align-items: center; color: white; }
        .container { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); padding: 30px; border-radius: 20px; display: flex; width: 95%; max-width: 1200px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .form-section { width: 30%; border-right: 1px solid rgba(255,255,255,0.1); padding-right: 20px; }
        .table-section { width: 70%; padding-left: 20px; }
        .table-wrapper { max-height: 480px; overflow-y: auto; background: rgba(0,0,0,0.2); border-radius: 10px; }
        
        /* Sidebar Styles - Modified for Left Alignment */
        .sidebar { height: 100%; width: 0; position: fixed; top: 0; left: 0; background: rgba(0, 0, 0, 0.95); overflow-x: hidden; transition: 0.5s; padding-top: 60px; z-index: 10000; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 18px; color: #fff; display: block; transition: 0.3s; }
        .sidebar a:hover { background: #3b82f6; }
        .sidebar-footer { position: absolute; bottom: 20px; width: 100%; }
        
        .close-btn { position: absolute; top: 10px; left: 25px; font-size: 36px; cursor: pointer; }
        .menu-icon { position: fixed; top: 20px; left: 30px; cursor: pointer; font-size: 28px; color: white; z-index: 999; }

        #messageBox { position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: #10b981; color: white; border-radius: 8px; display: none; z-index: 9999; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border-radius: 6px; border: none; background: #d1d5db; color: #000; }
        .button-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px; }
        .btn { padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-add { background: #cbd5e1; } .btn-sale { background: #10b981; color: white; }
        .btn-update { background: #3b82f6; color: white; } .btn-return { background: #ef4444; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #fff; color: #000; padding: 15px; position: sticky; top: 0; text-align: left; }
        td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="menu-icon" onclick="openNav()">&#9776;</div>

<div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" class="close-btn" onclick="closeNav()">&times;</a>
    <a href="Sold.php"><i class="fa-solid fa-receipt"></i> View Sales</a>
    <a href="Returned.php"><i class="fa-solid fa-rotate-left"></i> View Returns</a>
    <a href="Signin.php"><i class="fa-solid fa-user-plus"></i> Register User</a>
    
    <div class="sidebar-footer">
        <a href="Login.php" style="color: #ef4444;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div id="messageBox"></div>

<div class="container">
    <div class="form-section">
        <h3><i class="fa-solid fa-boxes-stacked"></i> Stock Control</h3>
        <form method="POST">
            <div class="input-group">
                <label>Product ID</label>
                <input type="text" name="product_id" value="<?php echo $f_id; ?>" required>
            </div>
            <div class="input-group">
                <label>Product Name</label>
                <input type="text" name="product_name" value="<?php echo $f_name; ?>">
            </div>
            <div class="input-group">
                <label>Product Type</label>
                <select name="product_type">
                    <option <?php if($f_type=="Mobile") echo "selected";?>>Mobile</option>
                    <option <?php if($f_type=="Laptop") echo "selected";?>>Laptop</option>
                    <option <?php if($f_type=="Desktop") echo "selected";?>>Desktop</option>
                </select>
            </div>
            <div class="input-group">
                <label>Brand</label>
                <input type="text" name="brand" value="<?php echo $f_brand; ?>">
            </div>
            <div class="input-group">
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?php echo $f_qty; ?>">
            </div>
            <div class="button-grid">
                <button type="submit" name="add" class="btn btn-add">Add</button>
                <button type="submit" name="sale" class="btn btn-sale">Sale</button>
                <button type="submit" name="update_btn" class="btn btn-update">Update</button>
                <button type="submit" name="return" class="btn btn-return">Return</button>
            </div>
        </form>
    </div>

    <div class="table-section">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Brand</th><th>Qty</th><th>Edit</th></tr></thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $edit_url = "Admin.php?edit_id={$row['product_id']}&edit_name=".urlencode($row['product_name'])."&edit_type={$row['product_type']}&edit_brand=".urlencode($row['brand'])."&edit_qty={$row['quantity']}";
                        echo "<tr>
                                <td>{$row['product_id']}</td>
                                <td>{$row['product_name']}</td>
                                <td>{$row['product_type']}</td>
                                <td>{$row['brand']}</td>
                                <td style='font-weight:bold; color:#10b981;'>{$row['quantity']}</td>
                                <td><a href='$edit_url' style='color:#3b82f6;'><i class='fa-solid fa-pen-to-square'></i></a></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function openNav() { document.getElementById("mySidebar").style.width = "250px"; }
    function closeNav() { document.getElementById("mySidebar").style.width = "0"; }
</script>

</body>
</html>