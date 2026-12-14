# Campus Placement Management System

A web-based Campus Placement Management System developed to manage student registrations, placement opportunities, job applications, and placement activities.

## Project Overview

The Campus Placement Management System provides separate modules for Students, Admin, and Placement Staff. It helps manage the campus recruitment process through a centralized web application.

## Features

### Student Module
- Student Registration
- Student Login
- Search Available Placements
- Apply for Placement
- View Applied Placements
- View Placement Results
- Placement Prediction Based on Skills and Percentage

### Admin Module
- Admin Login
- Manage Students
- Approve Students
- Add and Manage Staff
- Delete Staff
- Admin Dashboard

### Placement Staff Module
- Staff Login
- Create Placement Opportunities
- View Student Applications
- Update Application Status
- Update Placement Results

## Technologies Used

- HTML
- CSS
- Bootstrap 5
- PHP
- MySQL
- JavaScript

## Project Structure

```text
Campus_Placement_System/
│
├── admin/
├── db/
│   └── connection.php
├── staff/
├── student/
├── bg.jpg
├── home.php
└── index.php
```

## Installation and Setup

1. Install XAMPP on your computer.
2. Clone or download this repository.
3. Copy the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from XAMPP Control Panel.
5. Open phpMyAdmin.
6. Create a MySQL database named `campus_placement`.
7. Import the project database SQL file if available, or create the required tables.
8. Check the database configuration in `db/connection.php`.

## Run the Project

Open your browser and visit:

```text
http://localhost/Campus_Placement_System/
```

## Author

Shivanshu Vishwakarma

GitHub: https://github.com/shivanshu-dev81

## Note

This project was developed for academic purposes as a Campus Placement Management System.