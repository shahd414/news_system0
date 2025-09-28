<?php
require_once "config.php";

$name = $email = $password = "";
$name_err = $email_err = $password_err = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "الرجاء إدخال الاسم.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "الرجاء إدخال البريد الإلكتروني.";
    } else {
        // Prepare a select statement
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = trim($_POST["email"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $email_err = "هذا البريد الإلكتروني مستخدم بالفعل.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else {
                echo "حدث خطأ ما. الرجاء المحاولة مرة أخرى.";
            }
            $stmt->close();
        }
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "الرجاء إدخال كلمة المرور.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Check input errors before inserting in database
    if (empty($name_err) && empty($email_err) && empty($password_err)) {
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sss", $param_name, $param_email, $param_password);
            $param_name = $name;
            $param_email = $email;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash

            if ($stmt->execute()) {
                $success_msg = "تم إنشاء الحساب بنجاح. يمكنك الآن تسجيل الدخول.";
                header("refresh:2;url=login.php");
            } else {
                echo "حدث خطأ ما. الرجاء المحاولة مرة أخرى.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form">
            <h2>إنشاء حساب جديد</h2>
            <p>الرجاء ملء هذا النموذج لإنشاء حساب.</p>
            <?php if(!empty($success_msg)): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="form-group">
                    <label>الاسم</label>
                    <input type="text" name="name" value="<?php echo $name; ?>">
                    <span class="help-block"><?php echo $name_err; ?></span>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" value="<?php echo $email; ?>">
                    <span class="help-block"><?php echo $email_err; ?></span>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password">
                    <span class="help-block"><?php echo $password_err; ?></span>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" value="إنشاء حساب">
                </div>
                <p>لديك حساب بالفعل؟ <a href="login.php">سجل الدخول من هنا</a>.</p>
            </form>
        </div>
    </div>
</body>
</html>
