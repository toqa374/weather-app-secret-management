<?php
// ============================================================
// تطبيق ويب بسيط: رسالة ترحيبية + معلومات الطقس من OpenWeatherMap
// ملف واحد (PHP + HTML + CSS) - بدون قاعدة بيانات
// التشغيل:  php -S localhost:8000 router.php   ثم افتح http://localhost:8000
// المفتاح يُقرأ من ملف .env (انظر .env.example)
// ============================================================

// قراءة ملف .env وتحميل متغيراته (بدون أي مكتبات خارجية)
function loadEnv(string $path): void
{
    if (!is_readable($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name  = trim($name);
        $value = trim($value, " \t\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}

loadEnv(__DIR__ . '/.env');

// احصل على مفتاح مجاني من: https://openweathermap.org/api
define('API_KEY', (string) (getenv('OPENWEATHER_API_KEY') ?: ''));

// المدينة الافتراضية (يمكن تغييرها من خلال النموذج)
$city = isset($_GET['city']) && trim($_GET['city']) !== '' ? trim($_GET['city']) : 'Muscat';

$weather = null;
$error   = null;

// دالة لجلب البيانات من الـ API
function fetchWeather(string $city): array
{
    $url = 'https://api.openweathermap.org/data/2.5/weather?' . http_build_query([
        'q'     => $city,
        'appid' => API_KEY,
        'units' => 'metric',
        'lang'  => 'ar',
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('تعذر الاتصال بالخدمة: ' . $curlErr);
    }

    $data = json_decode($response, true);

    if ($status !== 200) {
        $msg = $data['message'] ?? 'خطأ غير معروف';
        throw new RuntimeException("فشل الطلب (HTTP $status): $msg");
    }

    return $data;
}

if (API_KEY === '' || API_KEY === 'ضع_مفتاحك_هنا') {
    $error = 'لم يتم ضبط مفتاح API. أنشئ ملف .env وضع فيه OPENWEATHER_API_KEY.';
} else {
    try {
        $weather = fetchWeather($city);
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

// رسالة ترحيبية حسب الوقت
$hour = (int) date('H');
$greeting = $hour < 12 ? 'صباح الخير' : ($hour < 18 ? 'مساء الخير' : 'مساء النور');

// دالة آمنة لعرض النصوص
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تطبيق الطقس البسيط</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #fff;
            padding: 20px;
        }
        .card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        h1 { font-size: 1.6rem; margin-bottom: 6px; }
        .sub { opacity: .8; margin-bottom: 22px; }
        form { display: flex; gap: 8px; margin-bottom: 22px; }
        input[type=text] {
            flex: 1; padding: 10px 14px; border: none;
            border-radius: 10px; font-size: 1rem;
        }
        button {
            padding: 10px 18px; border: none; border-radius: 10px;
            background: #ffb400; color: #222; font-weight: bold;
            cursor: pointer; font-size: 1rem;
        }
        button:hover { background: #ffc933; }
        .temp { font-size: 3.2rem; font-weight: bold; }
        .desc { font-size: 1.2rem; margin-bottom: 14px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .item { background: rgba(255,255,255,.15); border-radius: 12px; padding: 12px; }
        .item span { display: block; opacity: .75; font-size: .85rem; }
        .error {
            background: rgba(255, 70, 70, .25);
            border: 1px solid rgba(255, 120, 120, .6);
            padding: 12px; border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= e($greeting) ?>، أهلاً بك! 👋</h1>
        <p class="sub">تعرّف على حالة الطقس في أي مدينة</p>

        <form method="get">
            <input type="text" name="city" value="<?= e($city) ?>" placeholder="اسم المدينة بالإنجليزية">
            <button type="submit">بحث</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php elseif ($weather): ?>
            <h2><?= e($weather['name']) ?>، <?= e($weather['sys']['country'] ?? '') ?></h2>
            <div class="temp"><?= round($weather['main']['temp']) ?>°C</div>
            <div class="desc"><?= e($weather['weather'][0]['description'] ?? '') ?></div>
            <div class="grid">
                <div class="item"><span>الإحساس</span><?= round($weather['main']['feels_like']) ?>°C</div>
                <div class="item"><span>الرطوبة</span><?= (int) $weather['main']['humidity'] ?>%</div>
                <div class="item"><span>الرياح</span><?= e((string) $weather['wind']['speed']) ?> م/ث</div>
                <div class="item"><span>الضغط</span><?= (int) $weather['main']['pressure'] ?> hPa</div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
