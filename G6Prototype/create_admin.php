<?php
require_once 'config/config.php';

$email = 'admin@bpc.edu.ph';
$password = 'admin123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

try {
    $conn->exec("INSERT IGNORE INTO Roles (role_name, description) 
                 VALUES ('Administrator', 'System administrators')");
    
    $conn->prepare("DELETE FROM Users WHERE email = ?")->execute([$email]);
    
    $stmt = $conn->prepare("INSERT INTO Users (role_id, email, password_hash, status, last_login) 
                            SELECT role_id, ?, ?, 'Active', NOW() FROM Roles WHERE role_name = 'Administrator'");
    $stmt->execute([$email, $hashed]);
    $user_id = $conn->lastInsertId();
    
    $stmt = $conn->prepare("INSERT INTO Administrators 
                            (user_id, employee_number, first_name, last_name, position, department, access_level) 
                            VALUES (?, 'EMP-2024-0001', 'System', 'Administrator', 'IT Head', 'IT Department', 'Super Admin')");
    $stmt->execute([$user_id]);
    
    echo "<h2>✅ Admin Created!</h2>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Password:</strong> $password</p>";
    echo "<p><strong>Hash used:</strong> $hashed</p>";
    echo "<a href='auth/login.php'>Go to Login</a>";
    echo "<p style='color:red;'>⚠️ DELETE this file after!</p>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
