<?php
require_once 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Get image to delete file
    $res = $conn->query("SELECT image FROM projects WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        if ($row['image'] && file_exists('../' . $row['image'])) {
            unlink('../' . $row['image']);
        }
    }
    $conn->query("DELETE FROM projects WHERE id = $id");
    header("Location: manage_projects.php");
    exit();
}

// Handle Add/Edit
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$edit_data = null;
if ($edit_id) {
    $res = $conn->query("SELECT * FROM projects WHERE id = $edit_id");
    $edit_data = $res->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $tag = $conn->real_escape_string($_POST['tag']);
    $tag_color = $conn->real_escape_string($_POST['tag_color']);
    $desc_th = $conn->real_escape_string($_POST['desc_th']);
    $desc_en = $conn->real_escape_string($_POST['desc_en']);
    $learned = $conn->real_escape_string($_POST['learned']);
    $order_num = intval($_POST['order_num']);
    
    $image_path = $edit_data ? $edit_data['image'] : '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'proj_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
            // Delete old image
            if ($image_path && file_exists('../' . $image_path)) {
                unlink('../' . $image_path);
            }
            $image_path = 'uploads/' . $filename;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $id = intval($_POST['id']);
        $conn->query("UPDATE projects SET title='$title', tag='$tag', tag_color='$tag_color', image='$image_path', desc_th='$desc_th', desc_en='$desc_en', learned='$learned', order_num=$order_num WHERE id=$id");
    } else {
        $conn->query("INSERT INTO projects (title, tag, tag_color, image, desc_th, desc_en, learned, order_num) VALUES ('$title', '$tag', '$tag_color', '$image_path', '$desc_th', '$desc_en', '$learned', $order_num)");
    }
    header("Location: manage_projects.php");
    exit();
}

$projects = $conn->query("SELECT * FROM projects ORDER BY order_num ASC, id DESC");
?>

<div class="top-bar">
    <h1>Manage Projects</h1>
</div>

<div class="card">
    <h3><?= $edit_id ? 'Edit Project' : 'Add New Project' ?></h3>
    <form method="POST" action="manage_projects.php" enctype="multipart/form-data">
        <?php if($edit_id): ?>
            <input type="hidden" name="id" value="<?= $edit_id ?>">
        <?php endif; ?>
        
        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 2;">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?= $edit_data['title'] ?? '' ?>" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Tag (e.g. Full .Stack)</label>
                <input type="text" name="tag" class="form-control" value="<?= $edit_data['tag'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Tag Color</label>
                <select name="tag_color" class="form-control">
                    <option value="rb-pink" <?= ($edit_data['tag_color'] ?? '') == 'rb-pink' ? 'selected' : '' ?>>Pink</option>
                    <option value="rb-blue" <?= ($edit_data['tag_color'] ?? '') == 'rb-blue' ? 'selected' : '' ?>>Blue</option>
                </select>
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
            <label>Description (TH)</label>
            <textarea name="desc_th" class="form-control" required><?= $edit_data['desc_th'] ?? '' ?></textarea>
        </div>

        <div class="form-group">
            <label>Description (EN)</label>
            <textarea name="desc_en" class="form-control" required><?= $edit_data['desc_en'] ?? '' ?></textarea>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 3;">
                <label>Learned (Skills)</label>
                <input type="text" name="learned" class="form-control" value="<?= $edit_data['learned'] ?? '' ?>">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Order</label>
                <input type="number" name="order_num" class="form-control" value="<?= $edit_data['order_num'] ?? '0' ?>">
            </div>
        </div>

        <button type="submit" class="btn"><?= $edit_id ? 'Update Project' : 'Add Project' ?></button>
        <?php if($edit_id): ?>
            <a href="manage_projects.php" class="btn btn-sm" style="background:#888;">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>Existing Projects</h3>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Tag</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $projects->fetch_assoc()): ?>
            <tr>
                <td><img src="../<?= $row['image'] ?>" class="thumb"></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><span style="background:#eee; padding:3px 8px; border-radius:4px; font-size:12px;"><?= htmlspecialchars($row['tag']) ?></span></td>
                <td><?= $row['order_num'] ?></td>
                <td>
                    <a href="manage_projects.php?edit=<?= $row['id'] ?>" class="btn btn-sm">Edit</a>
                    <a href="manage_projects.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div> <!-- close content -->
</body>
</html>
