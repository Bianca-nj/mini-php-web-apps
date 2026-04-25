# Mini Web Apps

A collection of small web applications built with HTML, CSS, JavaScript and PHP.

## Apps Included

### 1. Calculator
A basic calculator with history tracking. Supports standard operations, brackets, decimals, and an ANS button to recall the last result. 
History is saved to a database and displayed in a sidebar.

### 2. To-Do Planner
A task planner that groups tasks by date. Supports adding, completing, and deleting tasks. Includes a dark mode toggle.

### 3. Counter App
A simple counter with increase, decrease, and reset buttons.

### 4. Home Page
A landing page linking to all three apps with a live clock display.

## Tech Stack
- HTML, CSS, JavaScript
- PHP
- MySQL (via XAMPP)

## Database
Uses a MySQL database named `calculator` with two tables:

### history
Stores calculator history.
- id (Primary Key)
- expression
- result
- created_at

### tasks
Stores to-do tasks.
- id (Primary Key)
- task
- task_date
- done (0 or 1)

## Setup
1. Clone the repo into your XAMPP `htdocs` folder
2. Start Apache and MySQL in XAMPP
3. Open phpMyAdmin and create a database called `calculator`
4. Create the tables above
5. Open `http://localhost/your-folder-name/home.php` in your browser
