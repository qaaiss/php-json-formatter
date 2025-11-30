<?php
require_once __DIR__ . '/json_formatter.php';

$result = null;
$inputJson = '';
$minify = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputJson = $_POST['json'] ?? '';
    $minify    = isset($_POST['minify']);
    $result    = formatJsonString($inputJson, $minify);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP JSON Formatter</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: #f5f7fb;
            padding: 30px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 14px;
            padding: 24px 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }
        h1 {
            margin-top: 0;
        }
        textarea {
            width: 100%;
            min-height: 180px;
            font-family: Menlo, Monaco, Consolas, "Courier New", monospace;
            font-size: 14px;
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #d0d4e4;
            box-sizing: border-box;
        }
        button {
            background: #2962ff;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #1e4ed9;
        }
        .row {
            margin-top: 16px;
        }
        .label {
            font-weight: 600;
            margin-bottom: 4px;
            display: block;
        }
        .error {
            color: #c62828;
            background: #ffebee;
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 10px;
            font-size: 14px;
        }
        .success {
            color: #2e7d32;
            background: #e8f5e9;
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 10px;
            font-size: 14px;
        }
        .options {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            font-size: 14px;
        }
        pre {
            background: #111827;
            color: #f9fafb;
            padding: 12px;
            border-radius: 10px;
            overflow-x: auto;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>PHP JSON Formatter</h1>
    <p>Paste your JSON below to validate and format it. You can pretty-print or minify the output.</p>

    <form method="post">
        <div class="row">
            <label class="label" for="json">Input JSON</label>
            <textarea id="json" name="json" placeholder='{"hello":"world","items":[1,2,3]}'><?= htmlspecialchars($inputJson ?: '{"name":"Qais","skills":["SwiftUI","PHP","iOS"],"active":true}', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
        </div>

        <div class="options">
            <label>
                <input type="checkbox" name="minify" <?= $minify ? 'checked' : '' ?>>
                Minify output (no spaces/new lines)
            </label>
        </div>

        <div class="row">
            <button type="submit">Format JSON</button>
        </div>
    </form>

    <?php if ($result !== null): ?>
        <?php if ($result['success']): ?>
            <div class="success">
                ✅ Valid JSON. Below is the <?= $minify ? 'minified' : 'formatted'; ?> output.
            </div>
            <div class="row">
                <label class="label">Output</label>
                <pre><?= htmlspecialchars($result['output'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
            </div>
        <?php else: ?>
            <div class="error">
                ❌ Invalid JSON: <?= htmlspecialchars($result['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>