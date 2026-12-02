<?php
// راوتر للسيرفر المدمج في PHP: يمنع الوصول إلى الملفات المخفية مثل .env
// الاستخدام: php -S localhost:8000 router.php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// منع أي ملف أو مجلد اسمه يبدأ بنقطة (.env, .git, ...)
if (preg_match('#(^|/)\.#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// باقي الطلبات تُعالج بشكل طبيعي
return false;
