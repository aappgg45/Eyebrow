<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);

    // احفظ رسالة المستخدم في ملف
    file_put_contents("user_messages.txt", $msg . "\n", FILE_APPEND);

    $replyFiles = ['reply1.txt', 'reply2.txt', 'reply3.txt', 'reply4.txt', 'reply5.txt'];
    $found = false;
    $response = "";

    foreach ($replyFiles as $file) {
        if (!file_exists($file)) continue;
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (stripos($line, $msg) !== false) {
                $response = $line;
                $found = true;
                break 2;
            }
        }
    }

    if (!$found) {
        // مفيش رد مناسب؟ نختار رد مصري عشوائي
        $fallbacks = [
            "يا عم انا فاهمك 😄",
            "قول تاني كده؟",
            "وضحلي أكتر بالله عليك.",
            "هو انت بتقول ايه؟",
            "تمام، سجلتها وهشوفها بعدين."
        ];
        $response = $fallbacks[array_rand($fallbacks)];
    }

    echo $response;
} else {
    echo "رسالة غير صالحة";
}
?>