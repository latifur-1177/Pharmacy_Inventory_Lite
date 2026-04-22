<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Inventory - Advanced</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 30px; background: #f0f2f5; }
        .box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .form-section { background: #e9ecef; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        input, select, button { padding: 10px; margin: 5px; border: 1px solid #ccc; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #34495e; color: white; }
        .expired { background: #ff7675; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
        .low-stock { color: #d63031; font-weight: bold; }
        .search-section { margin-bottom: 20px; padding: 15px; background: #dfe6e9; border-radius: 8px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Pharmacy Inventory Lite</h2>

    <div class="form-section">
        <h3>Add New Medicine</h3>
        <form action="add_medicine.php" method="POST">
            <input type="text" name="name" placeholder="Medicine Name" required>
            <select name="category">
                <option value="Tablet">Tablet</option>
                <option value="Syrup">Syrup</option>
                <option value="Injection">Injection</option>
                <option value="Others">Others</option>
            </select>
            <input type="number" name="stock" placeholder="Stock Qty" required>
            <input type="date" name="expiry" required>
            <button type="submit" style="background: #27ae60; color: white; cursor: pointer;">Add Stock</button>
        </form>
    </div>

    <div class="search-section">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by name..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <select name="filter_category">
                <option value="">All Categories</option>
                <option value="Tablet">Tablet</option>
                <option value="Syrup">Syrup</option>
                <option value="Injection">Injection</option>
            </select>
            <button type="submit" style="background: #3498db; color: white;">Search / Filter</button>
            <a href="index.php"><button type="button">Reset</button></a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Expiry Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Logic for Search and Filter
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $cat_filter = isset($_GET['filter_category']) ? $_GET['filter_category'] : '';

            $query = "SELECT * FROM medicines WHERE name LIKE '%$search%'";
            if ($cat_filter != '') {
                $query .= " AND category = '$cat_filter'";
            }
            $query .= " ORDER BY expiry_date ASC";

            $res = $conn->query($query);

            if ($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    $today = date("Y-m-d");
                    $is_expired = ($row['expiry_date'] <= $today);
                    $is_low_stock = ($row['stock_quantity'] < 10); // Stock 10 er niche hole warning
                    
                    echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['category']}</td>
                        <td class='".($is_low_stock ? 'low-stock' : '')."'>
                            {$row['stock_quantity']} ".($is_low_stock ? "(Low!)" : "")."
                        </td>
                        <td>";
                        if($is_expired) {
                            echo "<span class='expired'>EXPIRED</span> ({$row['expiry_date']})";
                        } else {
                            echo $row['expiry_date'];
                        }
                    echo "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No medicine found!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<p>Welcome, <?php echo $_SESSION['user']; ?>! | <a href="logout.php">Logout</a></p>
</body>
</html>