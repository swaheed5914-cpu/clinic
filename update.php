<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "clinic_db");

// 1. جلب بيانات المريض الحالية لوضعها داخل الحقول (Input fields)
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM patients WHERE id=$id");
    $data = $res->fetch_assoc();
}

// 2. تنفيذ عملية التحديث عند الضغط على زر التحديث
if(isset($_POST['update_patient'])) {
    $id    = $_POST['id'];
    $name  = $_POST['p_name'];
    $phone = $_POST['phone'];
    $dept  = $_POST['dept'];
    $email = $_POST['email'];

    $sql = "UPDATE patients SET name='$name', phone='$phone', department='$dept', email='$email' WHERE id=$id";
    
    if($conn->query($sql)) {
        header("Location: index.php"); // العودة للصفحة الرئيسية بعد التحديث
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient Information</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f4f8; padding: 40px; }
        .update-card { background: white; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: bold; color: #34495e; }
        input, select { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 5px; font-size: 16px; }
        button:hover { background: #2980b9; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="update-card">
    <h2>🔄 Edit Patient Data</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label>Full Name:</label>
        <input type="text" name="p_name" value="<?php echo $data['name']; ?>" required>

        <label>Phone Number:</label>
        <input type="text" name="phone" value="<?php echo $data['phone']; ?>" required>

        <label>Email Address:</label>
        <input type="email" name="email" value="<?php echo $data['email']; ?>" required>

        <label>Department:</label>
        <select name="dept">
            <option value="Internal Medicine" <?php if($data['department'] == 'Internal Medicine') echo 'selected'; ?>>Internal Medicine</option>
            <option value="Pediatrics" <?php if($data['department'] == 'Pediatrics') echo 'selected'; ?>>Pediatrics</option>
            <option value="Orthopedics" <?php if($data['department'] == 'Orthopedics') echo 'selected'; ?>>Orthopedics</option>
            <option value="Surgery" <?php if($data['department'] == 'Surgery') echo 'selected'; ?>>Surgery</option>
        </select>

        <button type="submit" name="update_patient">Update Information</button>
        <a href="index.php" class="back-link">Cancel and Go Back</a>
    </form>
</div>

</body>
</html>