# PicConnect

A small photo sharing social network written in plain PHP with MySQL. Users sign up, follow each other, share photos with a caption, and like and comment on the posts in their feed.

## Features

- **Sign up and login.** Name, surname, email, birth date and an optional profile picture. Users must be at least 13, and the password needs 8+ characters with an uppercase letter, a lowercase letter, a number and a special character. Passwords are stored with `password_hash`.
- **Feed.** Shows your own posts and the posts of people you follow, newest first, 10 per page.
- **Posts.** Share a photo (up to 500 KB) with a caption, or a text-only post. You can delete your own posts from your profile.
- **Likes and comments.** Liking, unliking and commenting happen with AJAX, without reloading the page.
- **Search and follow.** Search for other users and send a follow request. The other user sees it in the notification menu and can accept or decline.
- **Profile.** Change your name, email, password and profile picture, see your followers and remove them, and see all of your own posts.

## Built with

- PHP with PDO and prepared statements
- MySQL / MariaDB
- Bootstrap 5, Bootstrap Icons and jQuery

## Project layout

| File | What it does |
|---|---|
| `index.php` | Loading screen that sends you to the feed or the login page |
| `login.php`, `register.php`, `logout.php` | Authentication |
| `homePage.php` | Feed, new post form, likes, comments and notifications |
| `search.php` | User search and follow requests |
| `profile.php`, `update_profile.php` | Profile page and profile settings |
| `delete.php` | Deleting posts and removing followers |
| `db.php` | Database connection and shared query functions |
| `picconnect.sql` | Database schema |
| `images/` | Icons, the default profile picture and uploaded photos |

## Running it locally

The easiest way is with XAMPP (or any Apache + PHP + MySQL setup).

1. Copy the project folder into `htdocs`.
2. Open phpMyAdmin, create a database called `picconnect` and import `picconnect.sql`.
3. Check the connection settings at the top of `db.php`. By default it connects to `localhost` as `root` with no password.
4. Make sure the `images/` folder is writable, since uploaded photos are saved there.
5. Open `http://localhost/PicConnect/` and create an account.

## Notes

This was a project to learn server-side PHP, sessions and working with a relational database. It has not been through a security review, so it should not be deployed publicly as it is.
