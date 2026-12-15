# Portfolio App

A personal portfolio with an owner-only dashboard, built for IT 110 with Laravel, Inertia, Vue, FormKit, and SQLite.

## Features

- **Public portfolio:** profile, skills, certificates, education table, and featured projects loaded from the database.
- **Manage Projects:** the owner can add, edit, and delete projects from the sidebar. Changes show on the public page after a refresh.
- **Owner access:** the starter kit's sign-in, restricted to one owner. Signed-out visitors are sent to the login page, and signed-in non-owners get a 403.
- **Validation:** Laravel Form Requests on the server, FormKit in the browser.
- **Bonus, Contact and Inbox:** visitors send a message from the public page. The owner reads messages in a private inbox and marks them as read.

## Requirements

PHP 8.3+, Composer, Node 24 (or a recent LTS), npm, and the PHP `pdo_sqlite` and `zip` extensions.

## Setup

```bash
git clone https://github.com/caithlynannemoran-design/portfolio-app.git
cd portfolio-app
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Database (SQLite)

1. Create an empty file: `database/database.sqlite`
2. In `.env`, set:
   ```
   DB_CONNECTION=sqlite
   ```
3. Create the tables:
   ```bash
   php artisan migrate
   ```

## Demo Video
https://drive.google.com/file/d/1DtFZ2o8AclMqV--ZWqePrZ4Yd6GhUSIu/view?usp=sharing

### Demo owner account

1. In `.env`, set your own values:
   ```
   PORTFOLIO_OWNER_NAME="Your Name"
   PORTFOLIO_OWNER_EMAIL=owner@example.com
   PORTFOLIO_OWNER_PASSWORD=choose-a-password
   ```
2. Run the seeder. It creates (or updates) the owner and adds three sample projects:
   ```bash
   php artisan db:seed
   ```
3. Sign in at `/login` with that email and password.

The owner is the user whose email equals `PORTFOLIO_OWNER_EMAIL`. Everyone else is a non-owner.

## Run

```bash
composer run dev
```

Open http://127.0.0.1:8000.

Project images are in `public/images/projects/`. A project's image field is a path such as `/images/projects/health-system.png`.

## Screenshots

| Public portfolio | Contact form |
|---|---|
| ![Public portfolio](docs/screenshots/public-portfolio.png) | ![Contact form](docs/screenshots/contact-form.png) |

| Manage Projects | Validation error |
|---|---|
| ![Manage Projects](docs/screenshots/manage-projects.png) | ![Validation error](docs/screenshots/validation-error.png) |

| Inbox | Access denied (non-owner) |
|---|---|
| ![Inbox](docs/screenshots/inbox.png) | ![Access denied](docs/screenshots/access-denied.png) |

## Browser checks

| Check | Result |
|---|---|
| Add, edit, and delete a project | Each change appears on the public portfolio after a refresh. Passed. |
| Submit a project without a title | A validation message appears and no record is saved. Passed. |
| Signed-out visitor opens `/projects/manage` or `/inbox` | Redirected to the login page. Passed. |
| Signed-in non-owner opens `/projects/manage` or `/inbox` | 403 Forbidden, and the sidebar hides the owner links. Passed. |
| Contact message | Sent from the public page, shown in the owner's Inbox, and stays read after "Mark as read" and a refresh. Passed. |
| Layout at phone (375px) and desktop widths | Public portfolio and dashboard are usable at both. Passed. |

## Routes

| Method | URL | Access |
|---|---|---|
| GET | `/` | Public |
| POST | `/contact` | Public, rate-limited |
| GET | `/projects/manage` | Owner |
| POST, PATCH, DELETE | `/projects`, `/projects/{project}` | Owner |
| GET | `/inbox` | Owner |
| PATCH | `/messages/{message}/read` | Owner |

## Notes

- The `.env` file and `database/database.sqlite` are not in the repository.
- The hosting bonus was not attempted.
