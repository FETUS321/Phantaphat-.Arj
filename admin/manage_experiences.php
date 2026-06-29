<?php
require_once 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image FROM experiences WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if ($row['image'] && file_exists('../' . $row['image'])) {
            unlink('../' . $row['image']);
        }
    }
    $conn->query("DELETE FROM experiences WHERE id = $id");
    header("Location: manage_experiences.php");
    exit();
}

// Handle Add/Edit
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$edit_data = null;
if ($edit_id) {
    $res = $conn->query("SELECT * FROM experiences WHERE id = $edit_id");
    $edit_data = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $conn->real_escape_string($_POST['category']);
    $title_th = $conn->real_escape_string($_POST['title_th']);
    $title_en = $conn->real_escape_string($_POST['title_en']);
    $tag = $conn->real_escape_string($_POST['tag']);
    $desc_th = $conn->real_escape_string($_POST['desc_th']);
    $desc_en = $conn->real_escape_string($_POST['desc_en']);
    $learned_th = $conn->real_escape_string($_POST['learned_th']);
    $learned_en = $conn->real_escape_string($_POST['learned_en']);
    $date_string = $conn->real_escape_string($_POST['date_string']);
    $order_num = intval($_POST['order_num']);
    
    $image_path = $edit_data ? $edit_data['image'] : '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'exp_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
            if ($image_path && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            $image_path = 'uploads/' . $filename;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = intval($_POST['id']);
        $conn->query("UPDATE experiences SET category='$category', title_th='$title_th', title_en='$title_en', tag='$tag', image='$image_path', desc_th='$desc_th', desc_en='$desc_en', learned_th='$learned_th', learned_en='$learned_en', date_string='$date_string', order_num=$order_num WHERE id=$id");
    } else {
        $conn->query("INSERT INTO experiences (category, title_th, title_en, tag, image, desc_th, desc_en, learned_th, learned_en, date_string, order_num) VALUES ('$category', '$title_th', '$title_en', '$tag', '$image_path', '$desc_th', '$desc_en', '$learned_th', '$learned_en', '$date_string', $order_num)");
    }
    header("Location: manage_experiences.php");
    exit();
}

$experiences = $conn->query("SELECT * FROM experiences ORDER BY order_num ASC, id DESC");
?>

<div class="top-bar">
    <h1>Manage Experience</h1>
</div>

<div class="card">
    <h3><?= $edit_id ? 'Edit Experience' : 'Add New Experience' ?></h3>
    <form method="POST" action="manage_experiences.php" enctype="multipart/form-data">
        <?php if($edit_id): ?>
            <input type="hidden" name="id" value="<?= $edit_id ?>">
        <?php endif; ?>
        
        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>Category Group</label>
                <input type="text" name="category" class="form-control" value="<?= $edit_data['category'] ?? 'Production Team (SoodPr)' ?>" placeholder="e.g. Production Team or Competition" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Title (TH)</label>
                <input type="text" name="title_th" class="form-control" value="<?= $edit_data['title_th'] ?? '' ?>" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Title (EN)</label>
                <input type="text" name="title_en" class="form-control" value="<?= $edit_data['title_en'] ?? '' ?>" required>
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>Tag (e.g. Film Production)</label>
                <input type="text" name="tag" class="form-control" value="<?= $edit_data['tag'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Date String (e.g. 04/09/68)</label>
                <input type="text" name="date_string" class="form-control" value="<?= $edit_data['date_string'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Image Upload</label>
                <input type="file" name="image" class="form-control" accept="image/*" <?= $edit_id ? '' : 'required' ?>>
                <?php if($edit_id && $edit_data['image']): ?>
                    <img src="../<?= $edit_data['image'] ?>" class="thumb" style="margin-top: 10px;">
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label>Description (TH) - <small>Don't include the date here, use Date String field instead</small></label>
            <textarea name="desc_th" class="form-control" required><?= $edit_data['desc_th'] ?? '' ?></textarea>
        </div>

        <div class="form-group">
            <label>Description (EN)</label>
            <textarea name="desc_en" class="form-control" required><?= $edit_data['desc_en'] ?? '' ?></textarea>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 2;">
                <label>Learned (TH)</label>
                <input type="text" name="learned_th" class="form-control" value="<?= $edit_data['learned_th'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 2;">
                <label>Learned (EN)</label>
                <input type="text" name="learned_en" class="form-control" value="<?= $edit_data['learned_en'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Order</label>
                <input type="number" name="order_num" class="form-control" value="<?= $edit_data['order_num'] ?? '0' ?>">
            </div>
        </div>

        <button type="submit" class="btn"><?= $edit_id ? 'Update Experience' : 'Add Experience' ?></button>
        <?php if($edit_id): ?>
            <a href="manage_experiences.php" class="btn btn-sm" style="background:#888;">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Existing Experience</h3>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Category</th>
                <th>Title (TH)</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $experiences->fetch_assoc()): ?>
            <tr>
                <td><img src="../<?= $row['image'] ?>" class="thumb"></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= htmlspecialchars($row['title_th']) ?></td>
                <td><?= htmlspecialchars($row['date_string']) ?></td>
                <td>
                    <a href="manage_experiences.php?edit=<?= $row['id'] ?>" class="btn btn-sm">Edit</a>
                    <a href="manage_experiences.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div> <!-- close content -->
</body>
</html>
