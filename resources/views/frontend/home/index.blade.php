<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>آپ کا مارکیٹ پلیس</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 50px;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        .success {
            color: #4ade80;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 خوش آمدید!</h1>
        <p>آپ کا مارکیٹ پلیس <span class="success">کامیابی سے انسٹال</span> ہو گیا ہے۔</p>
        <p>✅ ڈیٹا بیس میں 40 ٹیبلز بن چکی ہیں</p>
        <p>✅ رولز، کیٹگریز، برانڈز اور ڈیفالٹ ڈیٹا شامل ہو چکا ہے</p>
        <p>✅ اب آپ ڈیولپمنٹ شروع کر سکتے ہیں</p>
        <p style="margin-top: 30px; font-size: 0.9em; opacity: 0.7;">وقت: {{ now()->format('h:i A') }}<br>تاریخ: {{ now()->format('d/m/Y') }}</p>
    </div>
</body>
</html>
