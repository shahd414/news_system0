<?php
require_once "partials/header.php";
check_login();

// Handle soft delete
if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $news_id = $_GET['id'];
    $sql = "UPDATE news SET status = 'deleted' WHERE id = ?";
    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $news_id);
        if($stmt->execute()) {
            echo "<div class='alert alert-success'>تم حذف الخبر بنجاح.</div>";
        } else {
            echo "<div class='alert alert-danger'>حدث خطأ. لم يتم حذف الخبر.</div>";
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <div class="header">
        <h1>جميع الأخبار</h1>
        <a href="add_news.php" class="btn btn-primary">إضافة خبر جديد</a>
    </div>

    <div class="content-table">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>صورة الخبر</th>
                    <th>عنوان الخبر</th>
                    <th>الفئة</th>
                    <th>أضيف بواسطة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT news.id, news.title, news.image, categories.name AS category_name, users.name AS user_name
                        FROM news
                        JOIN categories ON news.category_id = categories.id
                        JOIN users ON news.user_id = users.id
                        WHERE news.status = 'published'
                        ORDER BY news.created_at DESC";
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $count++ . "</td>";
                        echo "<td><img src='uploads/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['title']) . "' width='100'></td>";
                        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                        echo "<td class='actions'>";
                        echo "<a href='edit_news.php?id=" . $row['id'] . "' class='btn btn-secondary'>تعديل</a>";
                        echo "<a href='dashboard.php?action=delete&id=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"هل أنت متأكد من رغبتك في حذف هذا الخبر؟\")'>حذف</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>لا يوجد أخبار لعرضها.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
