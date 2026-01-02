<?php
session_start();
require "../php/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../webpages/login.html");
    exit();
}

$mid = $_GET['mid'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Select Payment Method</title>
<link rel="stylesheet" href="../webdesign/navbar.css">
<style>
body {
    margin: 0;
    height: 100vh;
    background: #020617;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
}
.card {
    background: #020617;
    border: 1px solid #1e293b;
    padding: 35px;
    border-radius: 14px;
    width: 380px;
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}
h2, p { text-align: center; color: #e5e7eb; }
p { color: #94a3b8; }
select, input {
    width: 100%; padding: 12px; margin-top: 12px;
    border-radius: 8px; background: #020617;
    color: #e5e7eb; border: 1px solid #334155;
}
button {
    width: 100%; margin-top: 20px; padding: 12px;
    border-radius: 8px; border: none;
    background: #0019fdff; color: white; cursor: pointer;
}
.info { font-size: 13px; color: #94a3b8; margin-top: 10px; }
.back-link { display: inline-block; margin-bottom: 15px; color: #94a3b8; text-decoration: none; font-size: 14px; }
.back-link:hover { color: #ffffff; text-decoration: underline; }
</style>
</head>
<body>

<?php include "../php/navbar.php"; ?>

<div class="card">
    <h2>Choose Payment Method</h2>
    <p>Select how you want to pay</p>

    <a href="payment.php?mid=<?= htmlspecialchars($mid) ?>" class="back-link">← Payment Method</a>

    <form method="POST" action="../php/payment_create.php">
        <input type="hidden" name="membership_id" value="<?= htmlspecialchars($mid) ?>">

        <select name="method" id="method" required onchange="toggleFields()">
            <option value="">-- Select Method --</option>
            <option value="cash">💵 Cash</option>
            <option value="bank">🏦 Bank Transfer</option>
            <option value="mobile">📱 Mobile Payment</option>
        </select>

        <div id="bankBox" style="display:none;">
            <select name="bank_name" id="bankSelect" onchange="updateBankAccount()">
                <option value="">-- Select Bank --</option>
                <option value="CBE">Commercial Bank of Ethiopia</option>
                <option value="Awash">Awash Bank</option>
                <option value="Dashen">Dashen Bank</option>
                <option value="Abyssinia">Bank of Abyssinia</option>
            </select>
            <div class="info" id="bankAccountInfo">Select a bank to see account number</div>
            <input type="text" name="sender_account" placeholder="Your Bank Account Number" pattern="\d{5,20}" title="Enter only numbers (5-20 digits)">
        </div>

        <div id="mobileBox" style="display:none;">
            <select name="mobile_type" id="mobileSelect" onchange="updateMobileNumber()">
                <option value="">-- Select Service --</option>
                <option value="telebirr">Telebirr</option>
                <option value="mpesa">M-Pesa</option>
            </select>
            <div class="info" id="mobileReceiverInfo">Select mobile service to see receiver number</div>
            <input type="tel" name="sender_phone" placeholder="Your Phone Number" pattern="^(?:\+251|251|0)(9|7)\d{8}$" title="Enter a valid Ethiopian phone number">
        </div>

        <div id="cashBox" style="display:none;">
            <div class="info">
                Visit us at:<br>
                <b>Bahir Dar, Near Stadium Road</b>
            </div>
        </div>

        <button type="submit">Submit Payment</button>
    </form>
</div>

<script>
function toggleFields() {
    const m = document.getElementById("method").value;
    const bankInput = document.querySelector('input[name="sender_account"]');
    const mobileInput = document.querySelector('input[name="sender_phone"]');

    document.getElementById("bankBox").style.display   = m === "bank" ? "block" : "none";
    document.getElementById("mobileBox").style.display = m === "mobile" ? "block" : "none";
    document.getElementById("cashBox").style.display   = m === "cash" ? "block" : "none";

    bankInput.required = m === "bank";
    mobileInput.required = m === "mobile";
}

function updateBankAccount() {
    const bank = document.getElementById("bankSelect").value;
    const info = document.getElementById("bankAccountInfo");

    const accounts = {
        CBE: "Send to: CBE – 1000599153652",
        Awash: "Send to: Awash Bank – 747858399",
        Dashen: "Send to: Dashen Bank – 56747883",
        Abyssinia: "Send to: Bank of Abyssinia – 115738453"
    };

    info.innerHTML = bank ? `<b>${accounts[bank]}</b>` : "Select a bank to see account number";
}

function updateMobileNumber() {
    const mobile = document.getElementById("mobileSelect").value;
    const info = document.getElementById("mobileReceiverInfo");

    const numbers = {
        telebirr: "+251930145495",
        mpesa: "+251707335495"
    };

    info.innerHTML = mobile ? `<b>Send to: ${numbers[mobile]}</b>` : "Select mobile service to see receiver number";
}
</script>

</body>
</html>
