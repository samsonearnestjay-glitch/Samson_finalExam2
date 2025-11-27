<?php
session_start();
require_once 'auth.php';
require_role('customer');
require_once 'db.php';

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$subtotal = 0;

// Get product details
$ids = implode(',', array_keys($cart));
$res = $mysqli->query("SELECT id,name,flavor,price,image FROM products WHERE id IN ($ids)");
$items = []; // For JSON
$order_items = []; // For display

while($row = $res->fetch_assoc()){
    $qty = $cart[$row['id']];
    $items[$row['id']] = $qty; // product_id => qty for JSON

    $item_total = $row['price'] * $qty;
    $order_items[] = [
        'id'=>$row['id'],
        'name'=>$row['name'],
        'flavor'=>$row['flavor'],
        'qty'=>$qty,
        'price'=>$row['price'],
        'subtotal'=>$item_total,
        'image'=>$row['image']
    ];
    $subtotal += $item_total;
}

$delivery_fee = 30;

if(isset($_POST['confirm_payment'])){
    $customer_id = intval($_SESSION['user']['id'] ?? 0);
    $delivery = $_POST['delivery'] ?? 'Pickup';
    $payment_method = $_POST['payment_method'] ?? 'Cash';
    $proof_filename = null;

    // GCash validation
    if($payment_method === 'GCash'){
        if(!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK){
            echo "<script>alert('Please upload your GCash payment proof.'); history.back();</script>";
            exit;
        }

        $ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
        $proof_filename = 'uploads/payment_proofs/' . uniqid() . '.' . $ext;
        if(!is_dir('uploads/payment_proofs')) mkdir('uploads/payment_proofs', 0755, true);
        move_uploaded_file($_FILES['payment_proof']['tmp_name'], $proof_filename);
    }

    $total = $subtotal;
    if($delivery === 'Delivery') $total += $delivery_fee;
    $total = floatval($total);

    $json_items = $mysqli->real_escape_string(json_encode($items, JSON_UNESCAPED_UNICODE));

    // Philippine time
    $ph_time = new DateTime('now', new DateTimeZone('Asia/Manila'));
    $created_at = $ph_time->format('Y-m-d H:i:s');

    $stmt = $mysqli->prepare("
        INSERT INTO orders (customer_id, items, total, delivery_option, payment_method, payment_proof, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isdssss", $customer_id, $json_items, $total, $delivery, $payment_method, $proof_filename, $created_at);
    $stmt->execute();

    if($stmt->error){
        echo "❌ Order insert failed: " . $stmt->error;
        exit;
    }

    $stmt->close();
    $_SESSION['cart'] = [];
    header("Location: thank_you.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout 🛍️</title>
<style>
body { font-family:'Arial',sans-serif; background: linear-gradient(135deg,#ffe6f0,#fff0f5); padding:20px;}
h1 { text-align:center; color:#ff5c8a; margin-bottom:25px; font-size:32px; }
.kawaii-card { background:#fff0f5; padding:25px; border-radius:20px; max-width:750px; margin:0 auto; box-shadow:0 10px 20px rgba(0,0,0,0.1);}
button, .kawaii-btn { padding:12px 22px; background:#ff5c8a; color:#fff; border:none; border-radius:16px; cursor:pointer; font-weight:bold; transition:0.3s; text-decoration:none; font-size:16px;}
button:disabled, .kawaii-btn:hover { background:#ff1e62; transform:scale(1.05);}
.table { width:100%; border-collapse:collapse; margin-top:15px; }
.table th, .table td { padding:12px; border-bottom:1px solid #ffc0cb; text-align:center; font-size:14px;}
img { border-radius:8px; width:80px; }
.modal { display:none; position:fixed; z-index:999; padding-top:80px; left:0; top:0; width:100%; height:100%; overflow:auto; background: rgba(0,0,0,0.4);}
.modal-content { background:#fff0f5; margin:auto; padding:25px; border-radius:20px; width:90%; max-width:450px; text-align:center; box-shadow:0 10px 30px rgba(0,0,0,0.2);}
.close { color:#ff1e62; float:right; font-size:28px; font-weight:bold; cursor:pointer;}
.close:hover { color:#ff5c8a; }
.modal h2 { color:#ff5c8a; margin-bottom:12px; font-size:24px; }
.modal .info { background:#ffe6f0; padding:14px; border-radius:14px; margin:12px 0; text-align:left; font-size:14px;}
.modal .info p { margin:5px 0; }
.back-btn { display:block; margin-bottom:15px; text-align:left; max-width:750px; margin-left:auto; margin-right:auto; }
</style>
</head>
<body>

<h1>Checkout 🛍️</h1>

<div class="back-btn">
    <a href="cart.php" class="kawaii-btn">← Back to Cart</a>
</div>

<div class="kawaii-card">
    <h3>Order Summary ✨</h3>
    <table class="table">
    <tr><th>Image</th><th>Name</th><th>Flavor</th><th>Qty</th><th>Subtotal</th></tr>
    <?php foreach($order_items as $i): ?>
    <tr>
    <td><img src="<?= $i['image'] ?: 'https://via.placeholder.com/80x60' ?>"></td>
    <td><?= htmlspecialchars($i['name']) ?></td>
    <td><?= htmlspecialchars($i['flavor']) ?></td>
    <td><?= $i['qty'] ?></td>
    <td>₱ <?= number_format($i['subtotal'],2) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
    <td colspan="4" style="text-align:right;"><strong>Delivery Fee:</strong></td>
    <td>₱ <span id="displayDelivery">0</span></td>
    </tr>
    <tr>
    <td colspan="4" style="text-align:right;"><strong>Subtotal:</strong></td>
    <td>₱ <span id="displayTotal"><?= number_format($subtotal,2) ?></span></td>
    </tr>
    </table>

    <h3>Delivery / Pickup</h3>
    <select id="delivery">
        <option value="Pickup">Pickup</option>
        <option value="Delivery">Delivery (+₱<?= $delivery_fee ?>)</option>
    </select>

    <h3>Payment Method</h3>
    <select id="payment_method">
        <option value="Cash">Cash</option>
        <option value="GCash">GCash</option>
    </select>

    <br><br>
    <button id="checkoutBtn">Checkout 💖</button>
</div>

<div id="paymentModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Confirm Payment 💌</h2>
    <div class="info">
        <p><strong>Name: Apple's Kitchen</strong> <?= htmlspecialchars($_SESSION['user']['name']) ?></p>
        <p><strong>Email: appleskitchen@gmail.com</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
        <p><strong>Phone: 09362275809</strong> <?= htmlspecialchars($_SESSION['user']['phone'] ?? '-') ?></p>
        <p><strong>Delivery Fee:</strong> ₱ <span id="modalDeliveryFee"></span></p>
        <p><strong>Delivery Method:</strong> <span id="modalDeliveryText"></span></p>
        <p><strong>Payment Method:</strong> <span id="modalPaymentText"></span></p>
        <p><strong>Total:</strong> ₱ <span id="modalTotal"></span></p>
        <div id="gcashUpload" style="display:none; margin-top:12px;">
            <label>Upload GCash Proof:</label>
            <input type="file" name="payment_proof" form="paymentForm" accept="image/*" id="gcashInput">
        </div>
    </div>
    <form method="post" enctype="multipart/form-data" id="paymentForm">
        <input type="hidden" name="delivery" id="modalDelivery">
        <input type="hidden" name="payment_method" id="modalPayment">
        <button type="submit" name="confirm_payment" id="payBtn">I Have Paid 💖</button>
    </form>
  </div>
</div>

<script>
var subtotal = <?= $subtotal ?>;
var deliveryFee = <?= $delivery_fee ?>;
var deliverySelect = document.getElementById("delivery");
var paymentSelect = document.getElementById("payment_method");
var displayTotalEl = document.getElementById("displayTotal");
var displayDeliveryEl = document.getElementById("displayDelivery");
var modal = document.getElementById("paymentModal");
var checkoutBtn = document.getElementById("checkoutBtn");
var span = document.getElementsByClassName("close")[0];
var gcashUpload = document.getElementById("gcashUpload");
var gcashInput = document.getElementById("gcashInput");
var payBtn = document.getElementById("payBtn");

function updateTotal() {
    var total = subtotal;
    var deliveryAmount = 0;
    if(deliverySelect.value == "Delivery"){
        total += deliveryFee;
        deliveryAmount = deliveryFee;
    }
    displayDeliveryEl.textContent = deliveryAmount.toFixed(2);
    displayTotalEl.textContent = total.toFixed(2);
}

deliverySelect.addEventListener("change", updateTotal);
updateTotal();

checkoutBtn.onclick = function() {
    var delivery = deliverySelect.value;
    var payment = paymentSelect.value;
    var total = subtotal + (deliverySelect.value=="Delivery"?deliveryFee:0);

    document.getElementById("modalDelivery").value = delivery;
    document.getElementById("modalPayment").value = payment;
    document.getElementById("modalDeliveryText").textContent = delivery;
    document.getElementById("modalPaymentText").textContent = payment;
    document.getElementById("modalDeliveryFee").textContent = (deliverySelect.value=="Delivery"?deliveryFee:0).toFixed(2);
    document.getElementById("modalTotal").textContent = total.toFixed(2);

    gcashUpload.style.display = payment === "GCash" ? "block" : "none";
    payBtn.disabled = payment === "GCash"; // disable until proof uploaded
    modal.style.display = "block";
}

gcashInput.addEventListener("change", function(){
    payBtn.disabled = !gcashInput.files.length;
});

span.onclick = function(){ modal.style.display = "none"; }
window.onclick = function(event){ if(event.target == modal){ modal.style.display = "none"; } }
</script>

</body>
</html>