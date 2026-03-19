<?php
include "db.php";

if (isset($_POST['add'])) {
    $id = $_POST['pid'];
    $name = $_POST['pname'];
    $type = $_POST['ptype'];
    $brand = $_POST['brand'];

    $check = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$id'");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE products SET quantity = quantity + 1 WHERE product_id='$id'");
    } else {
        mysqli_query($conn, "INSERT INTO products(product_id,product_name,product_type,brand,quantity)
        VALUES('$id','$name','$type','$brand',1)");
    }
}

if (isset($_POST['sale'])) {
    $id = $_POST['pid'];

    mysqli_query($conn, "UPDATE products SET quantity = quantity - 1 
    WHERE product_id='$id' AND quantity>0");
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Manager - User Page</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('bg.png');
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 15px;
            display: flex;
            width: 90%;
            max-width: 1100px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-section {
            width: 40%;
            padding-right: 20px;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-section h3 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #fff;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #cbd5e1;
            color: #333;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-add {
            background: #cbd5e1;
            color: #000;
        }

        .btn-sale {
            background: #00ff88;
            color: #000;
        }

        .table-section {
            width: 60%;
            padding-left: 20px;
        }

        .search-bar {
            margin-bottom: 15px;
            text-align: right;
        }

        .search-bar input {
            width: 60%;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #000;
            border-radius: 5px;
            overflow: hidden;
        }

        th {
            background: #fff;
            color: #000;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #333;
            color: #fff;
        }

        .logout-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #ef4444;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .quantity-link-btn {
    position: fixed;
    bottom: 20px;
    left: 20px; /* 
    background: #3b82f6; /* Blue color */
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: 0.3s;
}

.quantity-link-btn:hover {
    background: #2563eb;
}
    </style>

</head>

<body>

    <div class="dashboard-container">

        <div class="form-section">

            <h3>User Operations</h3>

            <form method="POST">

                <div class="input-group">
                    <label>Product ID</label>
                    <input type="text" name="pid">
                </div>

                <div class="input-group">
                    <label>Product Name</label>
                    <input type="text" name="pname">
                </div>

                <div class="input-group">
                    <label>Product Type</label>
                    <select name="ptype">
                        <option>Mobile</option>
                        <option>Laptop</option>
                        <option>Desktop</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>Brand</label>
                    <input type="text" name="brand">
                </div>

                <div class="button-group">
                    <button class="btn btn-add" name="add">➕ Add</button>
                    <button class="btn btn-sale" name="sale">Sale</button>
                </div>

            </form>

        </div>

        <div class="table-section">

            <div class="search-bar">
                <label>Product ID/Name </label>
                <input type="text" placeholder="Search...">
            </div>

            <table>

                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Product Type</th>
                        <th>Brand</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
<td>" . $row['product_id'] . "</td>
<td>" . $row['product_name'] . "</td>
<td>" . $row['product_type'] . "</td>
<td>" . $row['brand'] . "</td>
</tr>";
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="Login.php" class="logout-btn">Logout</a>
    <a href="Quantity.php" class="quantity-link-btn">Quantity</a>

</body>

</html>