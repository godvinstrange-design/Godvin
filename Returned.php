<?php
include "db.php";
$today = date("Y-m-d");

// Check Stock Logic (Idathu pakkam ulla form-ukkaga)
$check_qty = 0;
$searched_name = "";
if (isset($_POST['check'])) {
    $searched_name = mysqli_real_escape_string($conn, $_POST['pname']);
    $res = mysqli_query($conn, "SELECT SUM(quantity) as total FROM products WHERE product_name='$searched_name'");
    if($row = mysqli_fetch_assoc($res)) { 
        $check_qty = $row['total'] ? $row['total'] : 0; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock Manager - Returned Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { 
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('bg.png'); 
            background-size: cover; background-attachment: fixed; min-height: 100vh; 
            display: flex; justify-content: center; align-items: center; color: white; padding: 20px;
        }
        .main-container { 
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); 
            padding: 30px; border-radius: 20px; width: 95%; max-width: 1100px; 
            display: flex; gap: 30px; border: 1px solid rgba(255,255,255,0.1);
        }
        
        /* Left Section: Check Stock */
        .check-section { width: 30%; border-right: 1px solid rgba(255,255,255,0.1); padding-right: 20px; }
        .input-group { margin-bottom: 15px; }
        input { width: 100%; padding: 12px; border-radius: 8px; border: none; background: #d1d5db; color: #111827; }
        .btn-check { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .qty-display { margin-top: 20px; text-align: center; background: rgba(16, 185, 129, 0.2); padding: 20px; border-radius: 12px; border: 1px solid #10b981; }

        /* Right Section: Returned Table */
        .table-section { width: 70%; }
        .table-wrapper { max-height: 450px; overflow-y: auto; background: rgba(0,0,0,0.2); border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #ffffff; color: #000; padding: 15px; text-align: left; position: sticky; top: 0; font-size: 14px; }
        td { padding: 12px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; }
        .qty-highlight { color: #ef4444; font-weight: bold; }

        /* Nav Buttons */
        .nav-links { position: fixed; bottom: 20px; width: 100%; display: flex; justify-content: space-between; padding: 0 40px; pointer-events: none; }
        .btn-nav { padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; color: white; pointer-events: auto; }
        .back-btn { background: #3b82f6; }
        .logout-btn { background: #ef4444; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="check-section">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-magnifying-glass"></i> Check Stock</h3>
        <form method="POST" action="Returned.php">
            <div class="input-group">
                <label style="font-size: 12px; color: #ccc;">Product Name</label>
                <input type="text" name="pname" placeholder="Type name..." value="<?php echo $searched_name; ?>" required>
            </div>
            <button type="submit" name="check" class="btn-check">Check Quantity</button>
        </form>

        <div class="qty-display">
            <p style="font-size: 13px;">Available in Stock</p>
            <h1 style="color: #10b981; font-size: 40px;"><?php echo $check_qty; ?></h1>
        </div>
    </div>

    <div class="table-section">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-rotate-left"></i> Returned Products Today</h3>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ret_query = mysqli_query($conn, "SELECT * FROM returned_products WHERE return_date = '$today' ORDER BY id DESC");
                    
                    if(mysqli_num_rows($ret_query) > 0) {
                        while($row = mysqli_fetch_assoc($ret_query)) {
                            echo "<tr>
                                    <td>{$row['product_id']}</td>
                                    <td>{$row['product_name']}</td>
                                    <td>{$row['product_type']}</td>
                                    <td class='qty-highlight'>{$row['quantity']}</td>
                                    <td>{$row['return_date']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #888;'>No returns recorded for today.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="nav-links">
    <a href="Admin.php" class="btn-nav back-btn">← Back to Admin</a>
    <a href="Login.php" class="btn-nav logout-btn">Logout</a>
</div>

</body>
</html>