# WST-WEEK15-LAB

Web security practice on my own app (Weeks 15-16).

- task1-xss: page with an XSS hole, then fixed with htmlspecialchars
- task2-auth: signup (password_hash) and login (password_verify + session)
- task3-csrf: note form protected with a CSRF token and hash_equals

## Run
1. XAMPP: start Apache and MySQL
2. Import schema.sql in phpMyAdmin
3. Put this folder in htdocs
4. Open http://localhost/WST-WEEK15-LAB/task2-auth/signup.php

## Tests I did
- ?msg=<b>hi</b> renders bold before the fix, shows as text after
- Password column holds a hash, not the password
- Wrong password is rejected
- Form without CSRF token returns 403
