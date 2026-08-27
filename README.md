# Spotted Unibo

Web platform for University of Bologna students to publish and manage requests related to university life — study groups, lost items, course materials, and more.

Developed as a university project for the **Web Technologies** course.  
Laurea Triennale in Ingegneria e Scienze Informatiche — Università di Bologna, Campus di Cesena (A.A. 2025/2026)

**Authors:** Federico Panzavolta, Tommaso Valeriani

---

## Features

- **User registration and authentication** — session-based login with role management (user / admin)
- **Post management** — create, edit, and mark posts as resolved once a satisfactory answer is received
- **Tagging system** — posts are categorized with tags for easier browsing and filtering
- **Threaded replies** — registered users can reply to any post
- **Archive** — browse all published posts, filterable by tag
- **Admin panel** — moderators can delete posts and replies, and fully manage tags (create, rename, delete unused ones)
- **Inline messages and modals** — JavaScript-powered interactive feedback for a smoother UX
- **Accessibility** — ARIA attributes implemented throughout for screen reader support

---

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP (template-based MVC architecture) |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript, Bootstrap |
| DB management | MySQL Workbench |
| UI design | Figma |

---

## Database schema

Four tables with foreign key constraints:

| Table | Description |
|-------|-------------|
| `autori` | Registered users — username, password, display name, admin flag |
| `tags` | Post categories (unique tag names) |
| `posts` | User posts — title, body, date, author, tag, resolved status |
| `risposte` | Replies linked to a post and an author (cascade delete on post removal) |

---

## Project structure

```
Website/
├── bootstrap.php                  # Session start, DB connection, shared requires
├── home.php                       # Homepage
├── archivio.php                   # Post archive with tag filtering
├── post.php                       # Single post view
├── login.php / logout.php         # Authentication
├── registrazione.php              # User registration
├── risposta.php                   # Submit a reply
├── gestisci.php                   # User post management
├── admin.php                      # Admin panel entry point
├── admin-gestisci-tags.php        # Tag management
├── admin-gestisci-moderation.php  # Content moderation
├── css/style.css                  # Custom styles
├── js/script.js                   # Inline messages and modals
├── template/                      # PHP view templates (MVC-style)
├── utils/functions.php            # Shared utility functions (auth, session)
└── db/
    ├── database.php               # DatabaseHelper class (PDO wrapper)
    ├── creazione_db.sql           # Full database schema
    └── inserimento_dati.sql       # Sample data for testing
```

---

## Design process

The UI was developed through an iterative three-phase process:

1. **User research** — interviews with university students to gather requirements and expectations
2. **Mockup design** — wireframes and visual mockups created in Figma (Home, Archive, Login pages), including responsive and desktop variants
3. **Focus group validation** — mockups reviewed with the same users; colors, layout, and button placement adjusted based on their feedback

---

## Local setup

1. Clone the repository
2. Import `Website/db/creazione_db.sql` into a local MySQL instance
3. Optionally import `Website/db/inserimento_dati.sql` for sample data
4. Update DB credentials in `Website/bootstrap.php`
5. Serve the `Website/` folder with a local PHP server (e.g. XAMPP, MAMP, or `php -S localhost:8000`)

---

## Known limitations and future improvements

- Passwords are currently stored in plaintext — bcrypt hashing should be implemented before any production deployment
- SQL Injection and XSS protections should be audited and hardened
- Planned features: notification system, full-text search, AI-based content moderation flag, lazy loading, AJAX for increased interactivity

---

## Notes

This project was developed for educational purposes and is not intended for production use in its current state.
