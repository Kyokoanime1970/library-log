# Library Book Borrowing Log

A web-based Library Book Borrowing Log developed using Laravel. This application helps librarians manage book collections, monitor available copies, and record book borrowing and returning transactions.

## Project Information

- **Project Title:** Library Book Borrowing Log
- **Framework:** Laravel
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, Bootstrap 5
- **Development Environment:** XAMPP
- **Project Type:** Individual Project

## Features

### 1. Book Management
- View all books in the library.
- Add new books.
- Edit existing book information.
- View book details and borrowing history.
- Delete books that have no unreturned borrowings.
- Monitor available copies.

### 2. Borrowing Management
- Select from available books.
- Record borrower names and ID numbers.
- Set borrowing due dates.
- Automatically decrease available copies when a book is borrowed.
- Prevent borrowing when no copies are available.

### 3. Returning Management
- Return borrowed books.
- Automatically record the return date.
- Automatically increase available copies after returning.
- Prevent a borrowing record from being returned more than once.

### 4. Borrowing Log
- View all borrowing transactions.
- Filter records by status:
  - All
  - Borrowed
  - Overdue
  - Returned
- Display borrowing dates, due dates, and return dates.
- Highlight overdue transactions.

### 5. Dashboard
- Display total books.
- Display available copies.
- Display currently borrowed books.
- Display overdue books.

## Technologies Used

| Technology | Purpose |
|---|---|
| Laravel | Backend framework |
| PHP | Server-side programming |
| MySQL / MariaDB | Database management |
| HTML | Web page structure |
| CSS | Custom styling |
| Bootstrap 5 | Responsive interface |
| Blade | Laravel templating engine |

## Installation and Setup

Follow these steps to run the project on your local computer.

### Prerequisites

Make sure you have installed:

- XAMPP
- PHP
- Composer
- Git (optional)

### 1. Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Navigate to the project folder:

```bash
cd library-log
```

### 2. Install Dependencies

Run:

```bash
composer install
```

### 3. Configure Environment

Create your `.env` file by copying the example:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Create the Database

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Create a database named:

```text
library_log
```

### 5. Configure the Database

Open the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_log
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations and Seeders

Run:

```bash
php artisan migrate --seed
```

This will create the database tables and insert the sample books and borrowing records.

### 7. Start the Application

Run:

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## Project Screenshots

### Library Dashboard
![Library Dashboard](img/dashboard.png.png)

### Book Inventory
![Book Inventory](img/dashboard.png.png)

### Add New Book
![Add New Book](img/add_book.png)

### Edit Book
![Edit Book](img/edit_book.png)

### Book Details
![Book Details](img/book_details.png)

### Borrow a Book
![Borrow a Book](img/borrow_book.png)

### Borrowing Log
![Borrowing Log](img/borrow_log.png)

## Project Structure

```text
library-log/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── BookController.php
│   │       └── BorrowingController.php
│   └── Models/
│       ├── Book.php
│       └── Borrowing.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── css/
│       └── style.css
├── resources/
│   └── views/
│       ├── books/
│       ├── borrowings/
│       └── layouts/
├── routes/
│   └── web.php
├── .env.example
└── README.md
```

## Important Notes

- Do not upload the `.env` file to GitHub.
- Do not upload the `vendor` folder.
- Make sure your database is running before starting the application.
- Run `composer install` after cloning the repository.
- Run the migrations and seeders before using the application.

## Author

**Daniel Jerald E. Cicat**

Bachelor of Science in Information Technology (BSIT)

Caraga State University
