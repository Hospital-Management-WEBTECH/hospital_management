# Hospital Management System

CSC 3215 Web Technologies, Group 09, Section H.
Built with PHP, MySQL, HTML, CSS, JavaScript and AJAX, using the MVC pattern.

## MVC structure

| Folder | Job |
| --- | --- |
| `Model/` | Talks to the database (all SQL queries) |
| `View/` | The pages the user sees, with `css/`, `js/` and `icon/` |
| `Controller/` | Checks the input, calls the Model and prepares data for the View |

`setup.php` creates the database, the tables and the demo data.

## Members

| Member | Part |
| --- | --- |
| Ashfaq Khandaker | Doctor and common features (login, registration, profile, dashboard) |
| Soharab Hossain | Administrator |
| Syeda Tanha Hossain Progga | Patient |
| Md. Ahnaf Azam Jafin | Pharmacist |

## How to run

1. Install XAMPP and start Apache and MySQL.
2. Put this folder in `htdocs` with the name `hospital-system`.
3. Open `http://localhost/hospital-system/setup.php` once.
4. Open `http://localhost/hospital-system/View/login.php`.

## Demo accounts

The password is `123456` for all of them.

| Role | Email |
| --- | --- |
| Administrator | admin@hms.com |
| Doctor | doctor@hms.com |
| Patient | patient@hms.com |
| Pharmacist | pharmacist@hms.com |
