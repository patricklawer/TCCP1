<?php
include "db.php"; // include database connection

$adminEmail = "info@theprintpalaceconsult.com"; 
$uploadDir = "uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$product  = $_POST['product'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$size     = $_POST['size'] ?? '';
$details  = $_POST['details'] ?? '';

$uploadedFiles = [];
if (!empty($_FILES['design']['name'][0])) {
    foreach ($_FILES['design']['tmp_name'] as $key => $tmpName) {
        $fileName = basename($_FILES['design']['name'][$key]);
        $targetPath = $uploadDir . time() . "_" . $fileName;
        if (move_uploaded_file($tmpName, $targetPath)) {
            $uploadedFiles[] = $targetPath;
        }
    }
}

// Save file paths as JSON (if multiple files uploaded)
$filePaths = json_encode($uploadedFiles);

// ==============================
// INSERT INTO DATABASE
// ==============================
$stmt = $conn->prepare("INSERT INTO orders (name, email, phone, product, quantity, size, details, files) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssisss", $name, $email, $phone, $product, $quantity, $size, $details, $filePaths);

if ($stmt->execute()) {
    // ==============================
    // SEND EMAIL
    // ==============================
    $subject = "New Order from $name - $product";
    $message = "
    <h2>New Print Order Received</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Product:</strong> $product</p>
    <p><strong>Quantity:</strong> $quantity</p>
    <p><strong>Size:</strong> $size</p>
    <p><strong>Details:</strong><br>$details</p>";

    if (!empty($uploadedFiles)) {
        $message .= "<p><strong>Uploaded Files:</strong></p><ul>";
        foreach ($uploadedFiles as $file) {
            $message .= "<li><a href='https://yourdomain.com/$file'>$file</a></li>";
        }
        $message .= "</ul>";
    }

    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: <$email>" . "\r\n";

    mail($adminEmail, $subject, $message, $headers);

    echo "<h2 style='font-family:sans-serif; color:green;'>✅ Thank you $name!</h2>";
    echo "<p>Your order for <strong>$product</strong> has been submitted successfully.</p>";
    echo "<a href='index.html'>Back to Home</a>";
} else {
    echo "<p style='color:red;'>❌ Failed to save your order. Please try again.</p>";
}
?>
