<?php 
require_once 'auth.php'; 
require_role('admin'); 
require_once 'db.php'; 

// ------------------------------
// ADD PRODUCT
// ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {

        // ADD PRODUCT
        if ($_POST['action'] === 'add') {
            $name = trim($_POST['name']);
            $flavor = trim($_POST['flavor']);
            $price = floatval($_POST['price']);
            $image_path = null;

            if (!empty($_FILES['image']['tmp_name'])) {
                $uploaddir = __DIR__ . '/uploads/';
                if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
                $fname = uniqid() . '_' . basename($_FILES['image']['name']);
                $target = $uploaddir . $fname;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_path = 'uploads/' . $fname;
                }
            }

            $stmt = $mysqli->prepare("INSERT INTO products (name, flavor, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssds', $name, $flavor, $price, $image_path);
            $stmt->execute();
            header('Location: admin.php');
            exit;
        }

        // ------------------------------
        // EDIT PRODUCT
        // ------------------------------
        if ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $name = trim($_POST['name']);
            $flavor = trim($_POST['flavor']);
            $price = floatval($_POST['price']);
            $new_image = null;

            if (!empty($_FILES['image']['tmp_name'])) {
                $uploaddir = __DIR__ . '/uploads/';
                if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
                $fname = uniqid() . '_' . basename($_FILES['image']['name']);
                $target = $uploaddir . $fname;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $new_image = 'uploads/' . $fname;
                }
            }

            if ($new_image) {
                $stmt = $mysqli->prepare("UPDATE products SET name=?, flavor=?, price=?, image=? WHERE id=?");
                $stmt->bind_param('ssdsi', $name, $flavor, $price, $new_image, $id);
            } else {
                $stmt = $mysqli->prepare("UPDATE products SET name=?, flavor=?, price=? WHERE id=?");
                $stmt->bind_param('ssdi', $name, $flavor, $price, $id);
            }

            $stmt->execute();
            header("Location: admin.php");
            exit;
        }

        // ------------------------------
        // DELETE PRODUCT
        // ------------------------------
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);

            // Delete the image file
            $img = $mysqli->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
            if ($img && !empty($img['image']) && file_exists(__DIR__ . '/' . $img['image'])) {
                unlink(__DIR__ . '/' . $img['image']);
            }

            $mysqli->query("DELETE FROM products WHERE id=$id");
            header("Location: admin.php");
            exit;
        }
    }
}

// ------------------------------
// SEARCH FILTER
// ------------------------------
$search = '';
if (isset($_GET['search']) && $_GET['search'] !== '') {
    $search = $mysqli->real_escape_string($_GET['search']);
    $res = $mysqli->query("
        SELECT id, name, flavor, price, image 
        FROM products 
        WHERE name LIKE '%$search%' OR flavor LIKE '%$search%'
        ORDER BY id DESC
    ");
} else {
    $res = $mysqli->query("SELECT id, name, flavor, price, image FROM products ORDER BY id DESC");
}

$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel - APPLE'S KITCHEN</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    font-family:'Comic Neue', cursive, sans-serif;
    background: linear-gradient(135deg,#ffe6f0,#fff0f5);
    margin:0;
    padding:0;
}

.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#ffdee8;
    padding:12px 16px;
    border-bottom-left-radius:24px;
    border-bottom-right-radius:24px;
    box-shadow:0 6px 12px rgba(255,92,138,0.15);
}
.navbar h1 {
    margin:0;
    font-size:1.5rem;
    color:#ff5c8a;
}
.nav-links {
    display:flex;
    gap:10px;
}
.nav-links a {
    background:#ffb3d1;
    padding:8px 14px;
    border-radius:16px;
    color:white;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}
.nav-links a:hover { background:#ff5c8a; }

section {
    margin:20px;
    background:#fff0f5;
    padding:16px;
    border-radius:20px;
    box-shadow:0 8px 20px rgba(255,92,138,0.15);
}

form input, form select {
    padding:8px;
    border-radius:12px;
    border:1px solid #ffb3d1;
    width:100%;
    margin-bottom:10px;
    box-sizing:border-box;
}
form button {
    background:#ffb3d1;
    color:white;
    border:none;
    border-radius:16px;
    padding:10px 16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
form button:hover { background:#ff5c8a; }

button, .kawaii-btn {
    background:#ffb3d1;
    color:white;
    border:none;
    border-radius:16px;
    padding:10px 16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
button:hover, .kawaii-btn:hover { background:#ff5c8a; transform:scale(1.05); }

table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    background:#ffe6f0;
    border-radius:20px;
    overflow:hidden;
}
table th {
    background:#ff9dc4;
    color:white;
    padding:10px;
    text-align:center;
}
table td {
    padding:10px;
    border:1px solid #ffcce6;
    text-align:center;
}
table img {
    width:65px;
    height:65px;
    border-radius:12px;
    object-fit:cover;
}

/* Hide the ID column using CSS */
table th:first-child, 
table td:first-child {
    display: none;
}

.modal {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.4);
    justify-content:center;
    align-items:center;
}
.modal-content {
    background:#fff0f5;
    padding:20px;
    border-radius:20px;
    width:90%;
    max-width:400px;
    position:relative;
    transform:scale(0.8);
    opacity:0;
    transition:all 0.3s ease;
}
.modal.show .modal-content {
    transform:scale(1);
    opacity:1;
}
</style>
</head>
<body>

<div class="navbar">
    <h1>Admin Panel 🌸</h1>
    <div class="nav-links">
        <a href="index.php"><i class="fa-solid fa-house"></i> Back</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </div>
</div>

<section style="display:flex; justify-content:space-between; align-items:center;">
    <button class="heart-btn" onclick="openModal('addModal')"><i class="fa-solid fa-plus"></i> Add New Product</button>
    <a href="sales_report.php" class="kawaii-btn heart-btn"><i class="fa-solid fa-chart-bar"></i> View Sales Report</a>
</section>

<section>

    <!-- ⭐⭐⭐ SEARCH BAR ADDED HERE ⭐⭐⭐ -->
    <form method="get" style="margin-bottom: 15px;">
        <input type="text" name="search" placeholder="Search by name or flavor..."
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
               style="padding:10px; width:250px; border-radius:12px; border:1px solid #ffb3d1;">
        <button class="kawaii-btn" type="submit">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>
    </form>

    <h3>Existing Products 🍹</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Flavor</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $counter = 1;
            foreach($products as $p): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><img src="<?= $p['image'] ?: 'https://via.placeholder.com/80' ?>"></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['flavor']) ?></td>
                <td>₱ <?= number_format($p['price'],2) ?></td>
                <td>
                    <button class="heart-btn" 
                        onclick="openEditModal(
                            <?= $p['id'] ?>,
                            '<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($p['flavor'],ENT_QUOTES) ?>',
                            <?= $p['price'] ?>
                        )">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>

                    <button class="heart-btn" onclick="openDeleteModal(<?= $p['id'] ?>)">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<!-- ADD MODAL -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span style="position:absolute;top:10px;right:12px;cursor:pointer;" onclick="closeModal('addModal')">×</span>
        <h3>Add New Product</h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <input name="name" placeholder="Name" required>
            <input name="flavor" placeholder="Flavor" required>
            <input name="price" type="number" step="0.01" placeholder="Price" required>
            <input name="image" type="file" accept="image/*">
            <button class="heart-btn" type="submit"><i class="fa-solid fa-plus"></i> Add Product</button>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span style="position:absolute;top:10px;right:12px;cursor:pointer;" onclick="closeModal('editModal')">×</span>
        <h3>Edit Product</h3>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="editId" name="id">

            <input id="editName" name="name" required>
            <input id="editFlavor" name="flavor" required>
            <input id="editPrice" type="number" step="0.01" name="price" required>

            <label>Change Image (optional):</label>
            <input type="file" name="image" accept="image/*">

            <button class="heart-btn" type="submit"><i class="fa-solid fa-pen"></i> Update</button>
        </form>
    </div>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <span style="position:absolute;top:10px;right:12px;cursor:pointer;" onclick="closeModal('deleteModal')">×</span>
        <h3>Are you sure you want to delete this product?</h3>

        <form method="post">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" id="deleteId" name="id">

            <button class="heart-btn" style="background:#ff5c8a;" type="submit">
                <i class="fa-solid fa-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

<script>
function openModal(id){
    document.getElementById(id).style.display='flex';
    document.getElementById(id).classList.add('show');
}
function closeModal(id){
    const m=document.getElementById(id); 
    m.classList.remove('show'); 
    setTimeout(()=>{m.style.display='none';},300);
}

function openEditModal(id,name,flavor,price){
    openModal('editModal');
    document.getElementById('editId').value=id;
    document.getElementById('editName').value=name;
    document.getElementById('editFlavor').value=flavor;
    document.getElementById('editPrice').value=price;
}

function openDeleteModal(id){
    openModal('deleteModal');
    document.getElementById('deleteId').value=id;
}
</script>

</body>
</html>