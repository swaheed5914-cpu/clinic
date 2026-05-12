<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "clinic_db");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// 1. إضافة مريض جديد (Create)
if(isset($_POST['add_patient'])) {
    $p_name = $_POST['p_name'];
    $phone  = $_POST['phone'];
    $dept   = $_POST['dept'];
    $date   = $_POST['date'];
    $email  = $_POST['email'];
    
    // تشفير كلمة المرور
    $pass   = $_POST['password'];
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT); 

    $sql = "INSERT INTO patients (name, phone, department, appointment_date, email, password) 
            VALUES ('$p_name', '$phone', '$dept', '$date', '$email', '$hashed_password')";
    
    if($conn->query($sql)) {
        header("Location: index.php"); 
        exit();
    }
}

// 2. حذف مريض (Delete)
if(isset($_GET['del'])) {
    $id = $_GET['del'];
    $conn->query("DELETE FROM patients WHERE id=$id");
    header("Location: index.php");
    exit();
}

// 3. جلب البيانات (Read / Select)
// جلب كل المرضى من القاعدة وترتيبهم من الأحدث للأقدم
$all_patients = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management System</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f4f8; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 1100px; margin: auto; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .form-group { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 30px; background: #f9f9f9; padding: 25px; border-radius: 10px; border: 1px solid #eee; }
        input, select { padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
        button { grid-column: span 2; padding: 12px; background: #27ae60; color: white; border: none; cursor: pointer; border-radius: 8px; font-size: 16px; transition: 0.3s; }
        button:hover { background: #219150; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 15px; border: 1px solid #eee; text-align: left; }
        th { background: #3498db; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-del { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .btn-edit { color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>🏥 Register New Patient</h2>
    
    <form method="POST" class="form-group">
        <input type="text" name="p_name" placeholder="Full Name" required>
        <input type="number" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="dept">
            <option value="Internal Medicine">Internal Medicine</option>
            <option value="Pediatrics">Pediatrics</option>
            <option value="Orthopedics">Orthopedics</option>
            <option value="Surgery">Surgery</option>
        </select>
        <input type="date" name="date" required>
        <button type="submit" name="add_patient">Add Patient to Database</button>
    </form>

    <h2>📋 Registered Patients List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $all_patients->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                    <span style="color:#ccc"> | </span>
                    <a href="?del=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>