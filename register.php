<?php
include("db.php"); // your database connection file

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (!empty($username) && !empty($password)) {
        // Check if username exists in users
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "<p style='color:red;'>Username already exists!</p>";
        } else {
            // Hash password before saving
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $userRole = 'cashier'; // default role for registered users
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed, $userRole);
            if ($stmt->execute()) {
                $message = "<p style='color:green;'>Account created successfully! <a href='admin2.php'>Login here</a></p>";
            } else {
                $message = "<p style='color:red;'>Error creating account!</p>";
            }
            $stmt->close();
        }
        $stmt->close();
    } else {
        $message = "<p style='color:red;'>Please fill in all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account - POS</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            background: orange;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
        }
        a { text-decoration: none; color: orange; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <?php echo $message; ?>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Enter username" required><br>
            <input type="password" name="password" placeholder="Enter password" required><br>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="admin2.php">Login</a></p>
    </div>
</body>
</html>
