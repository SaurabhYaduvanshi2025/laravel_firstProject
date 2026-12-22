<!DOCTYPE html>
<html>
<head>
    <title>Localization Demo</title>
</head>
<body style="font-family: Arial; text-align: center; margin-top: 60px;">

    <h1>{{ __('messages.title') }}</h1>
    <p>{{ __('messages.desc') }}</p>

    <br>

    <a href="/change-lang/en" style="padding: 8px 16px; background: #007bff; color: #fff; text-decoration: none; border-radius: 4px;">
        English
    </a>
    &nbsp;
    <a href="/change-lang/hi" style="padding: 8px 16px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px;">
        Hindi
    </a>

    <p style="margin-top: 30px; color: gray;">
        Active Language: <b>{{ app()->getLocale() }}</b>
    </p>

</body>
</html>
