# TaskForge – Full Stack Project & Task Management System

![Status](https://img.shields.io/badge/Status-Completed-success)
![PHP](https://img.shields.io/badge/PHP-8.x-blue)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple)
![License](https://img.shields.io/badge/License-MIT-green)
![Author](https://img.shields.io/badge/Author-Suvra%20Chakraborty-orange)

A clean, modern **full-stack web application** for managing projects and tasks. Built as a realistic portfolio project for Full Stack Developer roles.

Users can register, create projects, add tasks with priorities & due dates, track progress with visual dashboards, and manage everything through an intuitive interface.

---

## Overview

**TaskForge** is a complete project management tool that demonstrates core full-stack skills:

- User authentication (Register / Login / Logout)
- Session-based security
- Full CRUD for Projects and Tasks
- Dashboard with real-time statistics & Chart.js visualizations
- Priority & status management
- Progress tracking with visual progress bars
- Responsive modern UI

Perfect for showcasing practical full-stack development ability in internships and junior developer applications.

---

## Features

### Authentication
- User Registration with validation
- Secure Login (password hashing)
- Session management
- Profile page

### Project Management
- Create, view, and delete projects
- Custom color themes for projects
- Project status (Planning / In Progress)
- Progress calculation based on completed tasks

### Task Management
- Add tasks to projects
- Priority levels: High / Medium / Low
- Status workflow: To Do → In Progress → Done
- Due dates
- Quick status update from dropdown
- Global “All Tasks” view

### Dashboard
- Welcome banner
- Key metrics cards
- Doughnut chart of task status distribution
- Recent tasks list
- Project overview cards with progress bars

---

## Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Projects
![Projects](screenshots/projects.png)

### Project Detail (Tasks)
![Project Detail](screenshots/project-detail.png)

### Login
![Login](screenshots/login.png)

---

## Technology Stack

- **Backend:** PHP 8 (procedural + light OOP helpers)
- **Storage:** JSON files (zero database setup required)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Chart.js, Vanilla JS
- **Security:** Password hashing (`password_hash`), session auth, input escaping
- **Architecture:** Simple clean structure – easy to understand and extend

---

## Requirements

- PHP 8.0 or higher
- Any modern browser
- No database, no Composer, no external services needed

---

## How to Run

1. **Clone or Download**
   ```bash
   git clone https://github.com/YOUR_USERNAME/TaskForge.git
   cd TaskForge
   ```

2. **Start PHP built-in server**
   ```bash
   php -S localhost:8000
   ```

3. **Open in browser**
   ```
   http://localhost:8000
   ```

4. **Demo Login**
   - Email: `suvra@taskforge.dev`
   - Password: `demo1234`

---

## Project Structure

```
TaskForge/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── data/                     # JSON storage (auto-created)
│   ├── users.json
│   ├── projects.json
│   └── tasks.json
├── includes/
│   ├── config.php            # Core helpers + seed data
│   ├── header.php
│   └── footer.php
├── screenshots/              # UI screenshots for README
├── index.php                 # Dashboard
├── login.php
├── register.php
├── logout.php
├── projects.php              # Project list + create
├── project.php               # Single project + tasks
├── tasks.php                 # All tasks view
├── profile.php
├── LICENSE
└── README.md
```

---

## Demo Credentials

| Field    | Value                  |
|----------|------------------------|
| Email    | suvra@taskforge.dev    |
| Password | demo1234               |

You can also register a new account anytime.

---

## Learning Outcomes

By exploring this project you practice:

- Building complete authentication flows
- Designing clean CRUD interfaces
- Creating meaningful dashboards with charts
- Managing application state with sessions
- Writing maintainable PHP without heavy frameworks
- Responsive UI with Bootstrap 5
- Portfolio-ready documentation and screenshots

---

## Author

**Suvra Chakraborty**  
Full Stack Developer Portfolio Project  
MIT License

---

## Disclaimer

This is an educational portfolio project. It uses simple JSON file storage for easy setup and demonstration. For production applications, replace the storage layer with a proper database (MySQL/PostgreSQL) and add more robust security measures.

---

## License

MIT License – free to use, modify and share for learning purposes.
