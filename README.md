# 🎮 Roblox-style Web App (school project)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=flat-square&logo=jquery&logoColor=white)

A Roblox-inspired web app made for the *Aplikacje Webowe* (Web Applications) school course.
Users can create an account, log in and reach a home page with a top bar and side menu.

## ✨ Features

- Registration with nickname, password, date of birth and gender
- Login with nickname, e-mail or phone number
- Sessions — the home page is only available after logging in
- Passwords hashed with **bcrypt** (`password_hash` / `password_verify`)
- All SQL queries use **prepared statements**, user input is escaped before output
- Pop-up notifications (jQuery) for errors and success messages
- Custom Gotham SSm font and Roblox-like styling

## 📁 Structure

```
├── logowanie.php        # login page
├── rejestracja.php      # registration page
├── Z&R.php              # start page (log in / sign up)
├── main.php             # home page (after login)
├── menugora.php         # top navigation bar
├── menulewe.php         # side menu with the username
├── php_skrypty/
│   ├── connect.php      # database connection
│   ├── logowanie.php    # login logic
│   └── rejestracja.php  # registration logic
├── sql/uzytkownicy.sql  # database table
├── css/ js/ czcionki/ zdjecia/
```

## 🚀 Running locally (XAMPP)

1. Copy the project to `C:\xampp\htdocs\roblox`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. In phpMyAdmin create a database named `roblox` and import `sql/uzytkownicy.sql`.
4. Adjust the credentials in `php_skrypty/connect.php` if needed.
5. Open <http://localhost/roblox/Z&R.php>.

---

<sub>School project by [Patrixon](https://github.com/INFIINITY). Not affiliated with Roblox Corporation.</sub>
