<?php

$key = "12345678901234567890123456789012";
$iv  = "1234567890123456";               

function encryptText($plaintext, $key, $iv) {
    $encrypted = openssl_encrypt($plaintext, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
    return base64_encode($encrypted);
}


function decryptText($ciphertext, $key, $iv) {
    $decoded = base64_decode($ciphertext);
    return openssl_decrypt($decoded, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
}

$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["encrypt"])) {
        $text = $_POST["plain"];
        $result = encryptText($text, $key, $iv);

    } elseif (isset($_POST["decrypt"])) {
        $text = $_POST["plain"];
        $result = decryptText($text, $key, $iv);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AES Encryption Assignment</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f3f3f3; }
        textarea { width: 400px; height: 150px; padding: 10px; }
        .container { background: white; padding: 30px; width: 500px; border-radius: 8px; }
        button { padding: 10px 20px; margin-top: 10px; font-size: 16px; cursor: pointer; }
        .output { background: #eee; padding: 15px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>AES-256-CBC Encryption / Decryption</h2>

    <form method="post">

        <label>Enter Text:</label><br>
        <textarea name="plain"><?php echo isset($_POST["plain"]) ? htmlspecialchars($_POST["plain"]) : ""; ?></textarea><br><br>

        <button type="submit" name="encrypt"> Encrypt</button>
        <button type="submit" name="decrypt"> Decrypt</button>
    </form>

    <?php if (!empty($result)): ?>
        <div class="output">
            <h3>Result:</h3>
            <p><?php echo htmlspecialchars($result); ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>