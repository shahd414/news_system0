<?php
require_once "partials/header.php";
check_login();

$title = $details = $category_id = "";
$title_err = $details_err = $category_id_err = $image_err = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate title
    if (empty(trim($_POST["title"]))) {
        $title_err = "الرجاء إدخال عنوان الخبر.";
    } else {
        $title = trim($_POST["title"]);
    }

    // Validate details
    if (empty(trim($_POST["details"]))) {
        $details_err = "الرجاء إدخال تفاصيل الخبر.";
    } else {
        $details = trim($_POST["details"]);
    }

    // Validate category
    if (empty($_POST["category_id"])) {
        $category_id_err = "الرجاء اختيار فئة.";
    } else {
        $category_id = $_POST["category_id"];
    }

    // Validate and process image
    $image_name = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "uploads/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $image_err = "الملف المرفق ليس صورة.";
        }
        
        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            $image_err = "عذراً, فقط JPG, JPEG, PNG & GIF مسموح بها.";
        }

        // Move file if no errors
        if(empty($image_err)) {
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_err = "حدث خطأ أثناء رفع الصورة.";
            }
        }
    } else {
        $image_err = "الرجاء رفع صورة للخبر.";
    }

    // Check input errors before inserting in database
    if (empty($title_err) && empty($details_err) && empty($category_id_err) && empty($image_err)) {
        $sql = "INSERT INTO news (title, details, image, category_id, user_id) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssis", $title, $details, $image_name, $category_id, $_SESSION["id"]);
            if ($stmt->execute()) {
                $success_msg = "تمت إضافة الخبر بنجاح.";
            } else {
                echo "حدث خطأ ما. الرجاء المحاولة مرة أخرى.";
            }
            $stmt->close();
        }
    }
}
?>

<div class="container">
    <div class="header">
        <h1>إضافة خبر جديد</h1>
    </div>
    <div class="form-container">
        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>عنوان الخبر</label>
                <input type="text" name="title" value="<?php echo $title; ?>">
                <span class="help-block"><?php echo $title_err; ?></span>
            </div>
             <div class="form-group">
                <label>الفئة</label>
                <select name="category_id">
                    <option value="">اختر فئة</option>
                    <?php
                    $sql = "SELECT id, name FROM categories ORDER BY name";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                        }
                    }
                    ?>
                </select>
                <span class="help-block"><?php echo $category_id_err; ?></span>
            </div>
            <div class="form-group">
                <label>تفاصيل الخبر</label>
                <textarea name="details" rows="5"><?php echo $details; ?></textarea>
                <span class="help-block"><?php echo $details_err; ?></span>
            </div>
            <div class="form-group">
                <label>صورة الخبر</label>
                <input type="file" name="image">
                <span class="help-block"><?php echo $image_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="إضافة الخبر">
            </div>
        </form>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
