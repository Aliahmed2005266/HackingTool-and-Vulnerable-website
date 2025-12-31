 Project Overview
This project analyzes a deliberately vulnerable web application to demonstrate the risks of insecure development practices and the importance of proactive defense mechanisms. The application contained the following security weaknesses:


❌ Plaintext / Unhashed Password Storage


❌ Cross-Site Scripting (XSS)


❌ SQL Injection (SQLi)


To address these risks, I designed and implemented:


A custom Intrusion Prevention System (IPS) capable of detecting and blocking malicious requests in real time.


An automated security testing tool that scans the application and simulates attacker behavior to safely identify vulnerabilities.



⚠️ This project was conducted strictly for educational and ethical-security purposes in a controlled environment.


🔐 Features
🛡️ Intrusion Prevention System (IPS)


Detects suspicious payloads (XSS, SQLi patterns, auth-bypass attempts)


Blocks malicious requests before they reach the application


Logs detected attacks for incident analysis


Supports rule-based and pattern-based detection


🧪 Automated Vulnerability Testing Tool


Simulates attack vectors on input fields and parameters


Automatically checks for:


XSS injection points


SQL injection vulnerabilities


Weak authentication handling




Generates structured vulnerability reports



🏗️ Architecture
The system operates as a security layer between the client and the web server:
Client  →  IPS Layer  →  Web Application  →  Database



Incoming traffic is analyzed


Malicious patterns are flagged or blocked


Clean requests are forwarded securely



🔎 Detected Vulnerability Examples


Passwords stored in plaintext instead of hashed securely


Unsanitized user input leading to script injection


SQL queries lacking parameterization


The project demonstrates how attackers could exploit these weaknesses — and how defensive tools can prevent them.

🛠️ Technologies Used


Web Security Concepts & Secure Coding Principles


Pattern Matching & Rule-Based Detection


Logging & Monitoring Techniques



📚 Learning Outcomes


Understanding of common web security vulnerabilities


Practical application of defensive security engineering


Experience building automated detection & prevention mechanisms


Reinforced awareness of secure development practices



🧾 Disclaimer
This project is intended solely for academic and ethical cybersecurity research.
It must not be used on real systems without explicit authorization.

👤 Author
Ali — Cybersecurity Student, AASTMT


