<?php
/**
 * Generic Error Page Template (500 errors, etc.)
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance | Cleopatra Jones</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .error-container {
            text-align: center;
            max-width: 500px;
        }
        .error-code {
            font-size: 6rem;
            font-weight: 300;
            color: #212529;
            line-height: 1;
            margin-bottom: 1rem;
        }
        .error-title {
            font-size: 1.5rem;
            font-weight: 400;
            color: #495057;
            margin-bottom: 1rem;
        }
        .error-message {
            color: #6c757d;
            margin-bottom: 2rem;
        }
        .error-link {
            display: inline-block;
            padding: 0.75rem 2rem;
            background: #212529;
            color: #fff;
            text-decoration: none;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            transition: background 0.2s;
        }
        .error-link:hover {
            background: #343a40;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-code">503</h1>
        <h2 class="error-title">Under Maintenance</h2>
        <p class="error-message">We're performing scheduled maintenance. Please check back shortly.</p>
        <a href="/cleopatra-jones/public_html/" class="error-link">Try Again</a>
    </div>
</body>
</html>
