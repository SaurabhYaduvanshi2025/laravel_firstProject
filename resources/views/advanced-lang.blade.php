<!DOCTYPE html>
<!-- Auto LTR / RTL Switcher (Urdu ke liye apne aap RTL ho jayega) -->
<html lang="{{ app()->getLocale() }}" dir="{{ __('messages.dir') }}">
<head>
    <meta charset="UTF-8">
    <title>Advanced Localization</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; max-width: 600px; margin: auto; }
        .card { border: 1px solid #ddd; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        select { padding: 8px 12px; font-size: 16px; border-radius: 6px; margin-bottom: 20px; }
        button { padding: 10px 20px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .meta { margin-top: 20px; font-size: 14px; color: #555; background: #f5f5f5; padding: 10px; border-radius: 6px; }
    </style>
</head>
<body>

<div class="card">
    <!-- 1. Dropdown Language Switcher and Language System  -->
    <select onchange="window.location.href='/switch-lang/' + this.value">
        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
        <option value="hi" {{ app()->getLocale() == 'hi' ? 'selected' : '' }}>हिन्दी (Hindi)</option>
        <option value="ko" {{ app()->getLocale() == 'ko' ? 'selected' : '' }}>한국어 (Korean)</option>
        <option value="ur" {{ app()->getLocale() == 'ur' ? 'selected' : '' }}>اردو (Urdu - RTL)</option>
    </select>

    <!-- 2. Normal Title & Desc -->
    <h1>{{ __('messages.title') }}</h1>
    <p>{{ __('messages.desc') }}</p>

    <!-- 3. Dynamic Parameter (:name) -->
    <h3>{{ __('messages.greeting', ['name' => 'Saurabh']) }}</h3>

    <!-- 4. Pluralization (trans_choice) -->
    <p>🛒 {{ trans_choice('messages.cart', 0) }}</p>
    <p>🛒 {{ trans_choice('messages.cart', 1) }}</p>
    <p>🛒 {{ trans_choice('messages.cart', 5) }}</p>

    <button>{{ __('messages.btn') }}</button>

    <div class="meta">
        <b>Locale:</b> {{ app()->getLocale() }} |
        <b>Direction:</b> {{ strtoupper(__('messages.dir')) }}
    </div>
</div>

</body>
</html>
