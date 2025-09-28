<?php
require_once "partials/header.php";
check_login();
?>

<div class="container">
    <div class="header">
        <h1>جميع الفئات</h1>
        <a href="add_category.php" class="btn btn-primary">إضافة فئة جديدة</a>
    </div>

    <div class="content-table">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الفئة</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM categories ORDER BY name ASC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $count = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $count++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='2' class='text-center'>لا يوجد فئات لعرضها.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "partials/footer.php"; ?>
