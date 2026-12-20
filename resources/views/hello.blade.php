<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World - Laravel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
            padding: 1.5rem;
        }

        main {
            text-align: center;
            max-width: 32rem;
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 1rem;
            padding: 3rem 2rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.75rem;
            color: #ffffff;
        }

        p {
            font-size: 1rem;
            line-height: 1.6;
            color: #cbd5e1;
        }

        .badge {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.375rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 9999px;
            background: rgba(244, 63, 94, 0.18);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.35);
        }
    </style>
</head>
<body>
    <main>
        <h1>Hello World!</h1>
        <p>Aplikasi web sederhana ini dibuat menggunakan framework Laravel.</p>
        <span class="badge">Laravel v{{ app()->version() }}</span>
    </main>
</body>
</html>
