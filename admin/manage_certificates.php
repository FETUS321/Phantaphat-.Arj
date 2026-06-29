<?php
require_once 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM certificates WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if ($row['image'] && file_exists('../' . $row['image'])) {
            unlink('../' . $row['image']);
        }
    }
    $conn->query("DELETE FROM certificates WHERE id = $id");
    header("Location: manage_certificates.php");
    exit();
}

// Handle Add/Edit
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$edit_data = null;
if ($edit_id) {
    $res = $conn->query("SELECT * FROM certificates WHERE id = $edit_id");
    $edit_data = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title_th = $conn->real_escape_string($_POST['title_th']);
    $title_en = $conn->real_escape_string($_POST['title_en']);
    $desc_th = $conn->real_escape_string($_POST['desc_th']);
    $desc_en = $conn->real_escape_string($_POST['desc_en']);
    $learned = $conn->real_escape_string($_POST['learned']);
    $order_num = intval($_POST['order_num']);
    
    $image_path = $edit_data ? $edit_data['image'] : '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'cert_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
            if ($image_path && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            $image_path = 'uploads/' . $filename;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = intval($_POST['id']);
        $conn->query("UPDATE certificates SET title_th='$title_th', title_en='$title_en', image='$image_path', desc_th='$desc_th', desc_en='$desc_en', learned='$learned', order_num=$order_num WHERE id=$id");
    } else {
        $conn->query("INSERT INTO certificates (title_th, title_en, image, desc_th, desc_en, learned, order_num) VALUES ('$title_th', '$title_en', '$image_path', '$desc_th', '$desc_en', '$learned', $order_num)");
    }
    header("Location: manage_certificates.php");
    exit();
}

$certs = $conn->query("SELECT * FROM certificates ORDER BY order_num ASC, id DESC");
?>

<div class="top-bar">
    <h1>Manage Certificates</h1>
</div>

<div class="card">
    <h3><?= $edit_id ? 'Edit Certificate' : 'Add New Certificate' ?></h3>
    <form method="POST" action="manage_certificates.php" enctype="multipart/form-data">
        <?php if($edit_id): ?>
            <input type="hidden" name="id" value="<?= $edit_id ?>">
        <?php endif; ?>
        
        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>Title (TH)</label>
                <input type="text" name="title_th" class="form-control" value="<?= $edit_data['title_th'] ?? '' ?>" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Title (EN)</label>
                <input type="text" name="title_en" class="form-control" value="<?= $edit_data['title_en'] ?? '' ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Image Upload</label>
            <input type="file" name="image" class="form-control" accept="image/*" <?= $edit_id ? '' : 'required' ?>>
            <?php if($edit_id && $edit_data['image']): ?>
                <img src="../<?= $edit_data['image'] ?>" class="thumb" style="margin-top: 10px;">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Description (TH) - You can use HTML like &lt;br&gt; for line breaks</label>
            <textarea name="desc_th" class="form-control" required><?= $edit_data['desc_th'] ?? '' ?></textarea>
        </div>

        <div class="form-group">
            <label>Description (EN) - You can use HTML like &lt;br&gt; for line breaks</label>
            <textarea name="desc_en" class="form-control" required><?= $edit_data['desc_en'] ?? '' ?></textarea>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 3;">
                <label>Learned</label>
                <input type="text" name="learned" class="form-control" value="<?= $edit_data['learned'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Order</label>
                <input type="number" name="order_num" class="form-control" value="<?= $edit_data['order_num'] ?? '0' ?>">
            </div>
        </div>

        <button type="submit" class="btn"><?= $edit_id ? 'Update Certificate' : 'Add Certificate' ?></button>
        <?php if($edit_id): ?>
            <a href="manage_certificates.php" class="btn btn-sm" style="background:#888;">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Existing Certificates</h3>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title (TH)</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $certs->fetch_assoc()): ?>
            <tr>
                <td><img src="../<?= $row['image'] ?>" class="thumb"></td>
                <td><?= htmlspecialchars($row['title_th']) ?></td>
                <td><?= $row['order_num'] ?></td>
                <td>
                    <a href="manage_certificates.php?edit=<?= $row['id'] ?>" class="btn btn-sm">Edit</a>
                    <a href="manage_certificates.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div> <!-- close content -->
</body>
</html>
