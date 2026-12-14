# StudyMindExchange

A PHP-based community forum where students can exchange ideas, ask questions, and share knowledge across various study topics.

## Features

- **User Accounts** – Register, log in, and log out securely
- **Topics** – Posts are organised by topics (e.g. *Allgemein*, *Programmieren*, *Prüfungsvorbereitung*)
- **Posts** – Authenticated users can create posts with a subject and body text
- **Comments** – Logged-in users can comment on any post
- **Likes** – Posts and comments can be liked/unliked by logged-in users
- **Comment Reports** – Users can report inappropriate comments
- **Filter** – The home page supports live keyword filtering of posts
- **CSRF Protection** – All mutating forms are protected against cross-site request forgery

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.4 |
| Database | MySQL (Docker image: `mysql:latest`) |
| Frontend | HTML, [Tailwind CSS](https://tailwindcss.com/) (CDN) |
| Web Server | Apache 2 (mod_rewrite) |
| Containerisation | Docker / Docker Compose |

## Project Structure

```
StudyMindExchange/
├── controllers/          # Request handlers (MVC controllers)
│   ├── CommentController.php
│   ├── HomeController.php
│   ├── PostController.php
│   └── UserController.php
├── models/               # Data access layer
│   ├── Comment.php
│   ├── Post.php
│   ├── Topic.php
│   └── User.php
├── views/                # PHP view templates
│   ├── partials/         # Shared header and footer
│   │   ├── header.view.php
│   │   └── footer.view.php
│   ├── error.view.php
│   ├── home.view.php
│   ├── login.view.php
│   ├── register.view.php
│   ├── new_post.view.php
│   └── post.view.php
├── includes/             # Shared helpers
│   ├── auth.php
│   ├── csrf.php
│   ├── db.php
│   └── helpers.php
├── public/               # Web root (entry point + static assets)
│   ├── index.php
│   └── assets/
├── sql/
│   └── schema.sql        # Database schema and seed data
├── docker/               # Docker build files
│   └── php/
├── docker-compose.yml
├── .env.example
└── tailwind.config.js
```

## Getting Started

### Prerequisites

- [Docker](https://www.docker.com/) and [Docker Compose](https://docs.docker.com/compose/)

### Setup

1. **Clone the repository**

   ```bash
   git clone https://github.com/jeffrey-roessler/StudyMindExchange.git
   cd StudyMindExchange
   ```

2. **Create your environment file**

   ```bash
   cp .env.example .env
   ```

   Edit `.env` and set a strong password for `DB_PASS` and `MYSQL_ROOT_PASSWORD`.  
   If you keep the default `DB_USER=root`, **`DB_PASS` must be identical to `MYSQL_ROOT_PASSWORD`**, because the app logs in as root using `DB_USER`/`DB_PASS` while the MySQL container configures the root password from `MYSQL_ROOT_PASSWORD`.  
   (Advanced: If you change `DB_USER` to a non-root account, also configure the MySQL container to create that user with the matching password.)

3. **Start the containers**

   ```bash
   docker compose up -d
   ```

4. **Import the database schema**

   ```bash
   docker exec -i StudyMindExchange-Database \
     mysql -u root -p"$(grep MYSQL_ROOT_PASSWORD .env | cut -d= -f2)" "$(grep DB_NAME .env | cut -d= -f2)" \
     < sql/schema.sql
   ```

5. **Open the application**

   Navigate to [http://localhost:8080](http://localhost:8080) (or the port you configured via `PHP_PORT`).

## Environment Variables

All configuration is managed through the `.env` file.  
Copy `.env.example` to `.env` and adjust the values as needed.

| Variable | Default | Description |
|----------|---------|-------------|
| `DB_HOST` | `mysql` | Database hostname (service name in Docker) |
| `DB_PORT` | `3306` | Database port |
| `DB_NAME` | `StudyMindExchange` | Database name |
| `DB_USER` | `root` | Database user |
| `DB_PASS` | *(set this)* | Database password |
| `DB_CHARSET` | `utf8mb4` | Database character set |
| `PHP_PORT` | `8080` | Host port mapped to the PHP container |
| `MYSQL_PORT` | `3306` | Host port mapped to the MySQL container |
| `MYSQL_ROOT_PASSWORD` | *(set this)* | MySQL root password |

## Routing

The application uses a front-controller pattern. All requests go through `public/index.php`.

| Method | Path | Description |
|--------|------|-------------|
| GET | `/` or `/home` | Home page (list of topics and posts) |
| GET/POST | `/register` | User registration |
| GET/POST | `/login` | User login |
| GET | `/logout` | User logout |
| GET/POST | `/post` | Create a new post |
| GET | `/post/{id}` | View a post with its comments |
| POST | `/post/{id}/like` | Toggle like on a post |
| POST | `/post/{id}/comment` | Add a comment to a post |
| POST | `/post/{postId}/comment/{id}/like` | Toggle like on a comment |
| POST | `/post/{postId}/comment/{id}/delete` | Delete a comment |
| POST | `/post/{postId}/comment/{id}/report` | Report a comment |
