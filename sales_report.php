<?php
date_default_timezone_set('Asia/Manila');

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth.php';
require_role('admin'); 
require_once 'db.php';

// Fetch all products for reference
$products_res = $mysqli->query("SELECT id, name, price, flavor, image FROM products");
$products_map = [];
while($p = $products_res->fetch_assoc()) {
    $products_map[$p['id']] = $p;
}

// Fetch all orders (latest first)
$res = $mysqli->query("
    SELECT id, customer_id, items, total, payment_method, delivery_option, created_at, payment_proof 
    FROM orders 
    ORDER BY created_at DESC
");

$orders = $res->fetch_all(MYSQLI_ASSOC);

// Group orders by date
$sales_by_date = [];

foreach ($orders as $order) {
    $items_json = stripslashes($order['items']);
    $items = json_decode($items_json, true);
    if (!$items || !is_array($items)) continue;

    // guard created_at
    if (empty($order['created_at']) || strtotime($order['created_at']) === false) continue;

    $order_date = date("Y-m-d", strtotime($order['created_at']));
    $order_time = date("H:i:s", strtotime($order['created_at']));

    foreach ($items as $pid => $qty) {
        $product = $products_map[$pid] ?? null;
        if (!$product) continue;

        $sales_by_date[$order_date][] = [
            'name' => $product['name'],
            'flavor' => $product['flavor'],
            'image' => $product['image'],
            'qty' => (int)$qty,
            'price' => (float)$product['price'],
            'total' => $qty * $product['price'],
            'order_total' => (float)$order['total'],
            'payment' => $order['payment_method'],
            'delivery' => $order['delivery_option'],
            'time' => $order_time,
            'payment_proof' => $order['payment_proof']
        ];
    }
}

// -----------------------------
// Build list of dates (descending)
// -----------------------------
$dates_list = array_keys($sales_by_date);
usort($dates_list, function($a, $b){
    return strtotime($b) <=> strtotime($a);
});

// -----------------------------
// Selected date from filter
// -----------------------------
$selected_date = isset($_GET['date']) ? trim($_GET['date']) : '';

// -----------------------------
// Determine which dates to show
// -----------------------------
if ($selected_date === '' || $selected_date === 'all') {
    // show all dates
    $dates_to_show = $dates_list;
} else {
    // show only selected date if it exists in data
    if (in_array($selected_date, $dates_list, true)) {
        $dates_to_show = [$selected_date];
    } else {
        // if selected date not present, show none
        $dates_to_show = [];
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>📈 Sales Report 📈</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    font-family: Arial, sans-serif;
    background: #ffeef8;
    padding: 25px;
}
h1, h2 {
    color: #ff5c8a;
    text-align: center;
    margin-bottom: 15px;
}
.kawaii-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #ff5c8a;
    color: white;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 15px;
    font-weight: bold;
}

/* Table - Admin panel pink pastel match */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #fff0fa;
    border-radius: 10px;
    overflow: hidden;
}

table th {
    background: #ff9dc4;
    padding: 10px;
    color: white;
    text-align: center;
}

table td {
    padding: 10px;
    border: 1px solid #ffcce6;
    text-align: center;
}

.product-img, .proof-img {
    width: 65px;
    height: 65px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid #ff9dc4;
}

.date-section {
    margin-top: 30px;
}

.filter-box {
    text-align: center;
    margin-bottom: 20px;
}

select, button {
    padding: 8px 12px;
    font-size: 16px;
    border-radius: 8px;
    border: 1px solid #ff9dc4;
    margin-left: 8px;
}
</style>
</head>
<body>

<h1>📈 Sales Report 📈</h1>  
<a href="admin.php" class="kawaii-btn">← Back</a>

<!-- FILTER -->
<div class="filter-box">
    <form method="GET">
        <label><b>Select Date:</b></label>
        <select name="date">
            <option value="all" <?= ($selected_date === 'all' || $selected_date === '') ? 'selected' : '' ?>>📅 Show All Dates</option>
            <?php foreach ($dates_list as $d): ?>
                <option value="<?= htmlspecialchars($d) ?>" <?= ($selected_date === $d) ? 'selected' : '' ?>>
                    <?= date("F j, Y", strtotime($d)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="kawaii-btn">Filter</button>
    </form>
</div>

<?php if (empty($dates_to_show)): ?>
    <p style="text-align:center; color:#ff5c8a;">No sales data found for the selected date.</p>
<?php else: ?>

    <?php foreach ($dates_to_show as $date): ?>
        <?php if (!isset($sales_by_date[$date]) || empty($sales_by_date[$date])) continue; ?>
        <div class="date-section">
            <h2>📅 <?= date("F j, Y", strtotime($date)) ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Flavor</th>
                        <th>Quantity</th>
                        <th>Revenue</th>
                        <th>Order Total</th>
                        <th>Payment</th>
                        <th>Delivery</th>
                        <th>Time</th>
                        <th>GCash Proof</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sales_by_date[$date] as $sale): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($sale['image']) ?>" class="product-img"></td>
                        <td><?= htmlspecialchars($sale['name']) ?></td>
                        <td><?= htmlspecialchars($sale['flavor']) ?></td>
                        <td><?= (int)$sale['qty'] ?></td>
                        <td>₱ <?= number_format($sale['total'], 2) ?></td>
                        <td>₱ <?= number_format($sale['order_total'], 2) ?></td>
                        <td><?= htmlspecialchars($sale['payment']) ?></td>
                        <td><?= htmlspecialchars($sale['delivery']) ?></td>
                        <td><?= htmlspecialchars($sale['time']) ?></td>
                        <td>
                            <?php if($sale['payment'] === 'GCash' && !empty($sale['payment_proof'])): ?>
                                <img src="<?= htmlspecialchars($sale['payment_proof']) ?>" class="proof-img">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
