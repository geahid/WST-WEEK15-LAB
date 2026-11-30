# Week 15 L1 - findings

Everything here was tested on my own XAMPP only (localhost).
Fill in what you really saw. The code in this folder was written with an AI
assistant, say so in ai-usage-log.md.

## Task 1 - SQL injection
Input used in search-vulnerable.php: `' OR '1'='1`
- What came back:
- Screenshot: (add task1-before.png)
Same input in search-fixed.php:
- What came back:
- Screenshot: (add task1-after.png)
Line at fault:
Why the fix works (not "it filters"):

## Task 2 - Validation
- Submitted with JavaScript disabled:
- Edited the <option> value in DevTools to "hacked" and submitted:
- Error shown:
- Row added to messages table? (check phpMyAdmin)

## Task 3 - Upload
Folder used:
| Attack | What my code did | What would happen without the control |
|--------|------------------|----------------------------------------|
| shell.php renamed to shell.jpg | | |
| file named ../../index.php | | |
Size limit test (file over 2 MB):
