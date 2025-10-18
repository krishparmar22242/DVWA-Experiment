# 🛡️ Experiment 7: Web Security Vulnerability Analysis

This repository documents the practical identification, exploitation, and mitigation of common web application vulnerabilities using the **Damn Vulnerable Web Application (DVWA)**. The goal of this experiment is to gain a hands-on understanding of both offensive and defensive web security principles.

---

### ✨ Vulnerabilities Covered

*   💉 SQL Injection (SQLi)
*   📜 Cross-Site Scripting (XSS) - Reflected & Stored
*   🔑 Brute Force Attack
*   🔄 Cross-Site Request Forgery (CSRF)
*   📁 File Upload Vulnerability
*   💻 Command Injection
*   📄 File Inclusion (LFI)

---

### 🛠️ Environment Setup

The experiment was conducted on a **LAMP stack** in a controlled virtual environment. The key setup commands are listed below:

# Repository Structure
This repository is organized into two main directories:

/codes:Contains the patched PHP source files (low.php) for each remediatedvulnerability. These files demonstrate the secure coding practices implemented.

# 1. Package Installation
sudo apt update
sudo apt install -y apache2 mariadb-server php php-mysqli git

# 2. Database Security
sudo mariadb-secure-installation

# 3. DVWA Setup
sudo mv DVWA /var/www/html/dvwa
sudo chown -R www-data:www-data /var/www/html/dvwa

### Vulnerability Analysis and Exploitation
# 💉 1. SQL Injection (SQLi) 
Vulnerable Page: /vulnerabilities/sqli/
Description: This vulnerability occurs when an application includes unsanitized user input in its SQL queries, allowing an attacker to manipulate the database.
Exploitation: By injecting a malicious SQL fragment into the User ID field, we can bypass the original query's logic and dump sensitive data from the database, such as usernames and hashed passwords.
Payload: ' UNION SELECT user, password FROM users #
Mitigation: The most effective fix is to use parameterized queries (prepared statements). This ensures that user input is always treated as data and never as executable SQL code.

# 📜 2. Cross-Site Scripting (XSS) 
Vulnerable Pages: Reflected (/vulnerabilities/xss_r/) and Stored (/vulnerabilities/xss_s/)
Description: XSS allows an attacker to inject malicious client-side scripts into web pages viewed by other users. Reflected XSS is delivered via a single request and response, while Stored XSS involves the malicious script being permanently stored on the server.
Exploitation: A JavaScript payload was injected into an input field. For the Reflected attack, the script was executed immediately. For the Stored attack, the script was saved in the guestbook and executed for every user who visited the page.
Payload: <script>alert('XSS Vulnerability Found!')</script> or <script>alert(document.cookie)</script>
Mitigation: All user-supplied input must be sanitized before being rendered on a page. The htmlspecialchars() function in PHP is used to convert special characters into their HTML entities, preventing the browser from executing the script.

# 🔑 3. Brute Force Attack
Vulnerable Page: /vulnerabilities/brute/
Description: This attack involves systematically trying a large number of possible credentials to gain unauthorized access. The application is vulnerable because it does not limit the rate of login attempts.
Exploitation: A tool like Burp Suite Intruder was used to automate login attempts against the admin user with a password list. The correct password was identified by observing a unique HTTP response length for the successful attempt.
Mitigation: A multi-layered defense is required, including account lockout policies after several failed attempts, IP-based rate limiting, and implementing CAPTCHA.

# 🔄 4. Cross-Site Request Forgery (CSRF)
Vulnerable Page: /vulnerabilities/csrf/
Description: CSRF tricks an authenticated user into performing an unintended action. The application is vulnerable because it does not validate that a state-changing request came from its own forms.
Exploitation: A malicious HTML page was crafted with an invisible <img> tag. The src attribute pointed to the password change URL. When a logged-in user visited this page, their browser automatically sent the request and changed their password without their knowledge.
Mitigation: Implement the Synchronizer Token Pattern. A unique, unpredictable token (anti-CSRF token) must be generated for each session, embedded in forms, and validated on the server side for every sensitive request.

# 📁 5. File Upload Vulnerability
Vulnerable Page: /vulnerabilities/upload/
Description: The application has weak validation controls, allowing an attacker to upload a file with a malicious extension (e.g., .php), which can then be executed on the server.
Exploitation: A simple PHP web shell was created and uploaded. By navigating to the shell's URL, we gained the ability to execute arbitrary system commands on the server.
Mitigation: A robust defense includes: whitelisting allowed file extensions, verifying the file's MIME type, renaming uploaded files to a random string, and storing them in a directory outside of the web root.


# 💻 6. Command Injection
Vulnerable Page: /vulnerabilities/exec/
Description: This vulnerability occurs when an application passes unsanitized user input to a system shell. An attacker can inject system commands by using shell metacharacters.
Exploitation: A command was appended to a legitimate IP address using the && operator. The server executed both the intended ping command and the injected command.
Payload: 8.8.8.8 && ls -la
Mitigation: The best practice is to avoid calling system commands with user input. If unavoidable, all input must be sanitized and passed through an escaping function like escapeshellarg() in PHP.

# 📄 7. File Inclusion
Vulnerable Page: /vulnerabilities/fi/
Description: The application uses a URL parameter to include a file without proper validation. This allows an attacker to manipulate the path to include and view sensitive files from anywhere on the server.
Exploitation: A path traversal payload was used in the page parameter to navigate outside the web directory and access a system file.
Payload: ../../../../etc/passwd
Mitigation: Never include files based on direct user input. If necessary, use a strict whitelist of allowed file names and reject any input that does not match.


### Disclaimer
The information in this repository is for educational purposes only. The vulnerabilities and exploits described were performed in a controlled, isolated lab environment (a local virtual machine). 
