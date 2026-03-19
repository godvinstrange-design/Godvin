<?php
include "db.php";
$today = date("Y-m-d");

// Check Stock Logic
$sold_qty = 0;
$searched_name = "";
if (isset($_POST['check'])) {
    $searched_name = mysqli_real_escape_string($conn, $_POST['pname']);
    $res = mysqli_query($conn, "SELECT SUM(quantity) as total FROM sold_products WHERE product_name='$searched_name'");
    if($row = mysqli_fetch_assoc($res)) { 
        $sold_qty = $row['total'] ? $row['total'] : 0; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock Manager - Sold Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { 
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('bg.png'); 
            background-size: cover; background-attachment: fixed; min-height: 100vh; color: white; padding: 40px;
        }
        .container { max-width: 1000px; margin: auto; display: flex; gap: 30px; }
        
        .check-card { 
            width: 30%; background: rgba(255,255,255,0.05); backdrop-filter: blur(15px);
            padding: 25px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); height: fit-content;
        }
        
        .list-section { width: 70%; }
        
        /* 10 products-ukkum melai scroll aagum design */
        .table-wrapper { 
            background: rgba(255,255,255,0.05); backdrop-filter: blur(15px);
            border-radius: 15px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
            max-height: 480px; /* Ingu height-ai control seithu 10 products-kku appuram scroll aagumpadi seithirukkiren */
            overflow-y: auto;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #fff; color: #000; padding: 15px; text-align: left; position: sticky; top: 0; z-index: 1; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .qty-highlight { color: #10b981; font-weight: bold; }

        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: none; }
        .btn-check { background: #10b981; color: white; width: 100%; border: none; padding: 10px; cursor: pointer; border-radius: 5px; font-weight: bold; }
        
        .nav-links { position: fixed; bottom: 20px; width: 100%; left: 0; display: flex; justify-content: center; gap: 20px; }
        .btn-nav { padding: 12px 25px; text-decoration: none; border-radius: 8px; font-weight: bold; color: white; }
        .back-btn { background: #3b82f6; }
        .logout-btn { background: #ef4444; }
    </style>
</head>
<body>

<div class="container">
    <div class="check-card">
        <h3><i class="fa-solid fa-chart-line"></i> Sale Summary</h3>
        <p style="font-size: 13px; color: #ccc; margin-top: 10px;">Check total units sold for a product.</p>
        <form method="POST">
            <input type="text" name="pname" placeholder="Enter Product Name" value="<?php echo $searched_name; ?>" required>
            <button type="submit" name="check" class="btn-check">Get Total Sold</button>
        </form>
        <?php if(isset($_POST['check'])): ?>
            <div style="margin-top: 20px; padding: 15px; background: rgba(16, 185, 129, 0.2); border-radius: 10px; text-align: center;">
                <h2 style="color: #10b981;"><?php echo $sold_qty; ?></h2>
                <p>Units Sold</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="list-section">
        <h2 style="margin-bottom: 20px;"><i class="fa-solid fa-receipt"></i> Today's Sales History</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Type</th>
                        <th>Qty Sold</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sale_query = mysqli_query($conn, "SELECT * FROM sold_products WHERE sale_date = '$today' ORDER BY id DESC");
                    if(mysqli_num_rows($sale_query) > 0) {
                        while($row = mysqli_fetch_assoc($sale_query)) {
                            echo "<tr>
                                    <td>{$row['product_id']}</td>
                                    <td>{$row['product_name']}</td>
                                    <td>{$row['product_type']}</td>
                                    <td class='qty-highlight'>{$row['quantity']}</td>
                                    <td>{$row['sale_date']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #888;'>No sales recorded for today.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="nav-links">
    <a href="Admin.php" class="btn-nav back-btn">← Back to Admin</a>
    <a href="Returned.php" class="btn-nav back-btn"><i class="fa-solid fa-rotate-left"></i> View Returns</a>
    <a href="Login.php" class="btn-nav logout-btn">Logout</a>
</div>

</body>
</html>