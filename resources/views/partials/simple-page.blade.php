<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gym Hub</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: #0b0e11; color: #e5e7eb; font-family: Tahoma, system-ui, sans-serif; }
    main { width: 100%; max-width: 400px; background: #12161b; border: 1px solid #1f252d; border-radius: 16px; padding: 28px; text-align: center; }
    h1 { font-size: 1.4rem; margin-top: 0; }
    label { display: block; text-align: start; margin-bottom: 6px; }
    input { width: 100%; padding: 12px; margin-bottom: 14px; background: #0b0e11; color: #fff; border: 1px solid #2b3140; border-radius: 12px; }
    input:focus { border-color: #22c55e; outline: none; }
    button, .btn { display: block; width: 100%; padding: 12px; border: 0; border-radius: 12px; background: #16a34a; color: #fff; font-weight: 700; cursor: pointer; text-decoration: none; }
    a { color: #4ade80; }
    .note { color: #4ade80; }
    .error { color: #f87171; }
  </style>
</head>
<body>
  <main>
    @yield('body')
  </main>
</body>
</html>
