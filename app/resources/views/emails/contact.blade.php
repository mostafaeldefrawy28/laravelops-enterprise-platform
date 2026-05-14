@php($data = $data ?? [])
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>رسالة تواصل جديدة</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; line-height:1.5; direction: rtl; text-align:right;">
    <h2>رسالة جديدة من {{ $data['name'] ?: 'بدون اسم' }}</h2>
    <p><strong>البريد الإلكتروني:</strong> {{ $data['email'] }}</p>
    @if(!empty($data['phone']))
        <p><strong>رقم الهاتف:</strong> {{ $data['phone'] }}</p>
    @endif
    <p><strong>الرسالة:</strong></p>
    <p>{{ $data['message'] }}</p>
</body>
</html>