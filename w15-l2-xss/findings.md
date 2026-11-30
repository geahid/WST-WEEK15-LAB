# Week 15 L2 - XSS in depth: findings

Own XAMPP only, localhost. Code written with an AI assistant, say so in
ai-usage-log.md. Fill in what you really see.

## 1. Stored XSS
Payload posted in stored-vulnerable.php: `<script>alert(1)</script>`
- What happened on reload:
Same payload in stored-fixed.php:
- View Source shows:
- Ordinary data test, `O'Brien & Sons`, on the fixed page:

## 2. Context page (contexts.php)
- ?name="><script>alert(1)</script>  ->
- ?site=javascript:alert(1)           ->
- View Source of the <script> line:

## 3. DOM XSS
dom-vulnerable.html#<img src=x onerror=alert(1)>  ->
dom-fixed.html with the same hash  ->
Why the server could not have stopped this:

## 4. CSP (csp.php)
- External script (app.js):
- Inline script:
- DevTools Console message:
What happens if I add 'unsafe-inline' to script-src:
