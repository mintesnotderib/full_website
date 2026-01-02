<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: linear-gradient(135deg, #020617, #0f172a);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: "Segoe UI", Tahoma, sans-serif;
    color: #e5e7eb;
}

/* Login card */
.card {
    background: #020617;
    border: 1px solid #1e293b;
    padding: 35px;
    width: 360px;
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.5);
}

/* Title */
.card h2 {
    margin-bottom: 25px;
    text-align: center;
    color: #f8fafc;
}

/* Inputs */
input {
    width: 100%;
    padding: 12px 14px;
    margin-top: 16px;
    border-radius: 8px;
    background: #020617;
    border: 1px solid #334155;
    color: #e5e7eb;
    font-size: 14px;
}

input:focus {
    outline: none;
    border-color: #3b82f6;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 22px;
    border-radius: 8px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59,130,246,0.4);
}

/* Links */
.card a {
    display: block;
    margin-top: 18px;
    text-align: center;
    text-decoration: none;
    color: #93c5fd;
    font-size: 14px;
}

.card a:hover {
    text-decoration: underline;
}

</style>
</head>
<body>

<div class="card">
<h2>Admin Login</h2>

<form method="POST" action="admin_login_process.php">
    <input type="text" name="username" placeholder="Admin Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
</form>
<a href="../webpages/index.html">← Return to Home</a>

</div>
</body>
</html>
