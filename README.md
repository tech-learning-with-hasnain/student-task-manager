# StudyFlow — Student Task Manager

StudyFlow is a small, beginner-friendly task manager for students, built with PHP, HTML and CSS. It is intended as a learning project that can be extended and maintained by its owner.

## Features

- Add tasks with an optional description
- Mark tasks as completed or pending
- Delete tasks
- Dashboard counts for total, pending and completed tasks
- Responsive layout for desktop and mobile
- Server-side validation, output escaping and CSRF token checks
- Stores tasks in a local JSON file (no database setup required)

## Requirements

- PHP 8.0 or newer
- A local PHP server such as XAMPP, WAMP, or PHP's built-in development server
- The PHP `mbstring` extension

## Run locally with XAMPP

1. Extract the project folder into `C:\xampp\htdocs\`.
2. Start Apache from the XAMPP Control Panel.
3. Open `http://localhost/student-task-manager/` in your browser.
4. Add a task to confirm the app is working.

If you use a different folder name, update the URL to match it.

## Run with PHP's built-in server

From this folder, run:

```bash
php -S localhost:8000
```

Then visit `http://localhost:8000`.

## Data storage

Tasks are stored in `data/tasks.json`. The web server needs permission to write to this file. Do not use this JSON-file storage approach for a public production service with multiple users. A production version should use a database, authentication, backups and stronger operational controls.

## Project structure

```text
student-task-manager/
├── assets/
│   └── style.css
├── data/
│   └── tasks.json
├── .gitignore
├── includes.php
├── index.php
├── LICENSE
└── README.md
```

## Roadmap

- [ ] Add task due dates and priorities
- [ ] Add search and filtering
- [ ] Add user accounts and database storage
- [ ] Add automated tests

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) before submitting changes. Bug reports and focused improvements are welcome.

## Maintainer note

This repository is a starter project. The person publishing it should run it, understand it, make meaningful improvements, and maintain it before presenting it as an actively maintained open-source project.
