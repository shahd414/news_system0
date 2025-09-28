<?php
require_once "partials/header.php";
check_login();

$name = "";
$name_err = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["name"]))) {
        $name_err = "الرجاء إدخال اسم الفئة.";
    } else {
        $name = trim($_POST["name"]);
    }

    if (empty($name_err)) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $name);
            if ($stmt->execute()) {
                $success_msg = "تمت إضافة الفئة بنجاح.";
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
        <h1>إضافة فئة جديدة</h1>
    </div>
    <div class="form-container">
        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>اسم الفئة</label>
                <input type="text" name="name" value="<?php echo $name; ?>">
                <span class="help-block"><?php echo $name_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="إضافة الفئة">
            </div>
        </form>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
