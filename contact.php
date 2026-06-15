<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // جلب البيانات من الفورم
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // التحقق من البيانات
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($message)) $errors[] = "Message is required";
    
    if (empty($errors)) {
        
        // ========== إعدادات الإيميل ==========
        $to = "elgmely200@gmail.com";  // 🔴 غير هذا إلى إيميلك الحقيقي
        
        $email_subject = "New Message from Elite Motors - $name";
        
        $email_body = "
        ===================================
        New Message from Elite Motors Website
        ===================================
        
        Name: $name
        Phone: $phone
        Email: $email
        Subject: $subject
        
        Message:
        -----------------------------------
        $message
        -----------------------------------
        
        Sent from: Elite Motors Contact Page
        Date: " . date('Y-m-d H:i:s') . "
        ";
        
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        // إرسال الإيميل
        if (mail($to, $email_subject, $email_body, $headers)) {
            $response = ['success' => true, 'message' => 'Thank you! We will contact you soon.'];
        } else {
            $response = ['success' => false, 'message' => 'Failed to send message. Please try again.'];
        }
        
    } else {
        $response = ['success' => false, 'message' => implode(', ', $errors)];
    }
    
    // إرجاع النتيجة
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>