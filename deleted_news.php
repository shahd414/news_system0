<?php
require_once "partials/header.php";
check_login();

// Handle permanent delete or restore
if(isset($_GET['action']) && isset($_GET['id'])) {
    $news_id = $_GET['id'];
    if($_GET['action'] == 'restore') {
        $sql = "UPDATE news SET status = 'published' WHERE id = ?";
        $msg = "تم استعادة الخبر بنجاح.";
    } elseif ($_GET['action'] == 'perm_delete') {
        // First get the image name to delete the file
        $img_sql = "SELECT image FROM news WHERE id = ?";
        if($stmt_img = $conn->prepare($img_sql)){
            $stmt_img->bind_param("i", $news_id);
            $stmt_img->execute();
            $stmt_img->bind_result($image_name);
            if($stmt_img->fetch()) {
                if(file_exists("uploads/" . $image_name)){
                    unlink("uploads/" . $image_name);
                }
            }
            $stmt_img->close();
        }
        $sql = "DELETE FROM news WHERE id = ?";
        $msg = "تم حذف الخبر نهائياً.";
    }

    if(isset($sql)){
        if($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $news_id);
            if($stmt->execute()) {
                echo "<div class='alert alert-success'>$msg</div>";
            } else {
                echo "<div class='alert alert-danger'>حدث خطأ.</div>";
            }
            $stmt->close();
        }
    }
}
?>

<div class="container">
    <div class="header">
        <h1>الأخبار المحذوفة</h1>
    </div>

    <div class="content-table">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان الخبر</th>
                    <th>الفئة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT news.id, news.title, categories.name AS category_name
                        FROM news
                        JOIN categories ON news.category_id = categories.id
                        WHERE news.status = 'deleted'
                        ORDER BY news.created_at DESC";
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $count++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                        echo "<td class='actions'>";
                        echo "<a href='deleted_news.php?action=restore&id=" . $row['id'] . "' class='btn btn-secondary'>استعادة</a>";
                        echo "<a href='deleted_news.php?action=perm_delete&id=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"هل أنت متأكد؟ سيتم حذف هذا الخبر بشكل نهائي!\")'>حذف نهائي</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center'>لا يوجد أخبار محذوفة لعرضها.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
