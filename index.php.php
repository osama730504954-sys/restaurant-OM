<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function clean($data) {
        return htmlspecialchars(trim($data));
    }

    $name   = clean($_POST['name'] ?? '');
    $phone  = clean($_POST['phone'] ?? '');
    $date   = clean($_POST['date'] ?? '');
    $time   = clean($_POST['time'] ?? '');
    $guests = clean($_POST['guests'] ?? '');
    $notes  = clean($_POST['notes'] ?? '');

    if(!$name || !$phone || !$date || !$time){
        die("⚠️ يرجى تعبئة جميع الحقول المطلوبة.");
    }

    // ===== اتصال بقاعدة البيانات =====
    $servername = "localhost"; // غالباً localhost
    $username   = "db_user";   // ضع اسم مستخدم قاعدة البيانات
    $password   = "db_pass";   // ضع كلمة المرور
    $dbname     = "restaurant_db";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }

    // استخدام Prepared Statement للحماية
    $stmt = $conn->prepare("INSERT INTO reservations (name, phone, date, time, guests, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $phone, $date, $time, $guests, $notes);

    if ($stmt->execute()) {
        echo "✅ تم حفظ الحجز في قاعدة البيانات بنجاح!";
    } else {
        echo "❌ حدث خطأ أثناء حفظ الحجز: " . $conn->error;
    }

    $stmt->close();
    $conn->close();

    // ===== (اختياري) إرسال بريد تأكيد =====
    $to      = "you@example.com";
    $subject = "حجز جديد من $name";
    $message = "الاسم: $name\nالهاتف: $phone\nالتاريخ: $date\nالوقت: $time\nعدد الأشخاص: $guests\nملاحظات: $notes\n";
    $headers = "From: no-reply@example.com";

    // إذا أردت إرسال بريد أزل علامة التعليق أدناه
    // mail($to, $subject, $message, $headers);
}
?><?php
// بيانات الاتصال بقاعدة البيانات
$servername = "localhost";
$username   = "db_user";   // اسم مستخدم قاعدة البيانات
$password   = "db_pass";   // كلمة المرور
$dbname     = "restaurant_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// جلب كل الحجوزات
$sql = "SELECT * FROM reservations ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم الحجوزات</title>
<style>
body { font-family: Tahoma, sans-serif; background:#f5f5f5; padding:20px; }
h1 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:20px; background:#fff; }
th, td { padding:10px; border:1px solid #ddd; text-align:center; }
th { background:#333; color:#fff; }
a.delete { color:#fff; background:#e74c3c; padding:5px 10px; text-decoration:none; border-radius:4px; }
a.delete:hover { background:#c0392b; }
</style>
</head>
<body>

<h1>📋 قائمة الحجوزات</h1>

<table>
<tr>
  <th>#</th>
  <th>الاسم</th>
  <th>الهاتف</th>
  <th>التاريخ</th>
  <th>الوقت</th>
  <th>الأشخاص</th>
  <th>ملاحظات</th>
  <th>تاريخ الإدخال</th>
  <th>إجراء</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['date']}</td>
                <td>{$row['time']}</td>
                <td>{$row['guests']}</td>
                <td>{$row['notes']}</td>
                <td>{$row['created_at']}</td>
                <td><a class='delete' href='delete.php?id={$row['id']}' onclick=\"return confirm('هل أنت متأكد من حذف هذا الحجز؟');\">حذف</a></td>
             </tr>";
    }
} else {
    echo "<tr><td colspan='9'>لا توجد حجوزات حالياً.</td></tr>";
}
$conn->close();
?>
</table>

</body>
</html>

