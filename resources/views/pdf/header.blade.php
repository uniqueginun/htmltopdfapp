<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            margin: 0;
            padding: 0;
            position: relative;
        }
        .header-container {
            position: relative;
            width: 100%;
            height: 200px;
            margin-bottom: 3rem;
        }
        img {
            width: 100%;
            height: 200px;
            display: block;
            margin-top: 3rem;
        }
        .header-text {
            position: absolute;
            top: 120px;
            right: -90px;
            width: 50%;
            text-align: center;
            font-family: 'Sakkal Majalla', 'Traditional Arabic', Arial, sans-serif;
            font-size: 28px;
            font-weight: bold;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <img src="{{ $headerImage }}" alt="Header">
        <div class="header-text">
            إدارة حلول الأعمال
        </div>
    </div>
</body>
</html>

