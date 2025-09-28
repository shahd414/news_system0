<?php
require_once "partials/header.php";
check_login();

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location: dashboard.php");
    exit();
}

$news_id = $_GET['id'];
$title = $details = $category_id = $current_image = "";
$title_err = $details_err = $category_id_err = $image_err = "";
$success_msg = "";

// Handle form submission for update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate title, details, category
    // ... (validation logic similar to add_news.php)
    $title = trim($_POST["title"]);
    $details = trim($_POST["details"]);
    $category_id = $_POST["category_id"];
    $current_image = $_POST["current_image"];
    $new_image_name = $current_image;

    // Process new image upload if provided
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        // ... (image validation and upload logic similar to add_news.php)
        $target_dir = "uploads/";
        $new_image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $new_image_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            // New image uploaded successfully
        } else {
            $image_err = "Error uploading new image.";
        }
    }

    if (empty($title_err) && empty($details_err) && empty($category_id_err) && empty($image_err)) {
        $sql = "UPDATE news SET title = ?, details = ?, image = ?, category_id = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssis", $title, $details, $new_image_name, $category_id, $news_id);
            if ($stmt->execute()) {
                $success_msg = "تم تحديث الخبر بنجاح.";
                echo "<script>setTimeout(function(){ window.location.href = 'dashboard.php'; }, 2000);</script>";
            } else {
                echo "حدث خطأ ما. الرجاء المحاولة مرة أخرى.";
            }
            $stmt->close();
        }
    }
} else {
    // Fetch current news data to populate the form
    $sql = "SELECT title, details, image, category_id FROM news WHERE id = ?";
    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $news_id);
        if($stmt->execute()) {
            $stmt->store_result();
            if($stmt->num_rows == 1) {
                $stmt->bind_result($title, $details, $current_image, $category_id);
                $stmt->fetch();
            } else {
                // URL doesn't contain valid id. Redirect to error page or dashboard
                header("location: dashboard.php");
                exit();
            }
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <div class="header">
        <h1>تعديل الخبر</h1>
    </div>
    <div class="form-container">
        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>عنوان الخبر</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
            </div>
            <div class="form-group">
                <label>الفئة</label>
                <select name="category_id">
                    <?php
                    $sql_cat = "SELECT id, name FROM categories ORDER BY name";
                    $result_cat = $conn->query($sql_cat);
                    if ($result_cat->num_rows > 0) {
                        while($row_cat = $result_cat->fetch_assoc()) {
                            $selected = ($row_cat['id'] == $category_id) ? "selected" : "";
                            echo "<option value='" . $row_cat['id'] . "' " . $selected . ">" . htmlspecialchars($row_cat['name']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>تفاصيل الخبر</label>
                <textarea name="details" rows="5"><?php echo htmlspecialchars($details); ?></textarea>
            </div>
            <div class="form-group">
                <label>الصورة الحالية</label>
                <div><img src="uploads/<?php echo htmlspecialchars($current_image); ?>" width="150"></div>
                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($current_image); ?>"/>
            </div>
             <div class="form-group">
                <label>تغيير الصورة (اختياري)</label>
                <input type="file" name="image">
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="تحديث الخبر">
            </div>
        </form>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
