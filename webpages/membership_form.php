<?php
session_start();

require_once __DIR__ . "/../php/config.php";

// Protect page: only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    header("Location: ../webpages/login.html");
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Join Membership – Boxing Training</title>

<link rel="stylesheet" href="../webdesign/base.css">
<link rel="stylesheet" href="../webdesign/navbar.css">
<link rel="stylesheet" href="../webdesign/membership_form.css">
</head>
<body>

<?php include "../php/navbar.php"; ?>

<div class="membership-form-container">
    <form method="POST" action="http://10.135.124.3/Project_website/php/membership.php" class="membership-form">
        <h2>Join Boxing Training</h2>
        <p>Fill your information to register your plan</p>

        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Full Name"     pattern="^[A-Za-z\s]{2,50}$"
    title="Name must contain only letters and spaces" required>
        
        <input   type="tel" name="phone"   placeholder="Phone Number (e.g. 0912345678)" pattern="^(?:\+251|251|0)(9|7)\d{8}$" required>

        <input type="text" name="plan" id="plan" readonly>
        <input type="text" name="price" id="pay" readonly>

        <button type="submit">Confirm Membership</button>
    </form>
</div>

<script>
const params = new URLSearchParams(window.location.search);
document.getElementById("plan").value = params.get("plan") || "";
document.getElementById("pay").value = params.get("price") || "";
</script>

</body>
</html>
