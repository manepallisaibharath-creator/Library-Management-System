# Library Management System (PHP & MySQL)

## Overview
The Library Management System (LMS) is a web-based application built with PHP and MySQL to streamline library operations. It allows librarians to manage books, users, and transactions (issue/return books), track book availability, and search the catalog. The system uses prepared statements for secure database interactions and a simple HTML/CSS interface for usability.

## Features
- **Add Books**: Register new books with title, author, ISBN, genre, and quantity.
- **Add Users**: Register library members with name, email, phone, and membership status (active/suspended).
- **Issue Books**: Borrow books to users, checking availability and setting a 14-day due date.
- **Return Books**: Process returns with automatic fine calculation ($1/day for overdue).
- **View Available Books**: List books with available stock.
- **Search Books**: Search by title or author.
- **View Users**: Display all registered users with their details.

## Prerequisites
- **Web Server**: Apache (e.g., XAMPP, WAMP)
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Browser**: Any modern browser (Chrome, Firefox, etc.)

## Installation
1. **Set Up the Environment**:
   - Install XAMPP/WAMP or a similar stack.
   - Start Apache and MySQL services.

2. **Database Setup**:
   - Create a MySQL database (e.g., `library_db`).
   - Import the following schema:
     ```sql
     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         name VARCHAR(255) NOT NULL,
         email VARCHAR(255) NOT NULL,
         phone VARCHAR(20),
         membership_status VARCHAR(50) NOT NULL
     );

     CREATE TABLE books (
         id INT AUTO_INCREMENT PRIMARY KEY,
         title VARCHAR(255) NOT NULL,
         author VARCHAR(255) NOT NULL,
         isbn VARCHAR(13) NOT NULL,
         genre VARCHAR(100),
         quantity INT NOT NULL,
         available_quantity INT NOT NULL
     );

     CREATE TABLE transactions (
         id INT AUTO_INCREMENT PRIMARY KEY,
         user_id INT,
         book_id INT,
         issue_date DATE NOT NULL,
         due_date DATE NOT NULL,
         return_date DATE,
         fine DECIMAL(10,2),
         FOREIGN KEY (user_id) REFERENCES users(id),
         FOREIGN KEY (book_id) REFERENCES books(id)
     );
     ```

3. **Configure Database Connection**:
   - Create `config.php` in the project root:
     ```php
     <?php
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "library_db";

     $conn = new mysqli($servername, $username, $password, $dbname);
     if ($conn->connect_error) {
         die("Connection failed: " . $conn->connect_error);
     }
     ?>
     ```

4. **Deploy Files**:
   - Place all project files (e.g., `index.php`, `add_book.php`, etc.) in your web server’s root directory (e.g., `htdocs` for XAMPP).
   - Ensure `styles.css` is in the same directory for styling.

5. **Access the Application**:
   - Open a browser and navigate to `http://localhost/index.php`.

## File Structure
- `index.php`: Main dashboard with navigation.
- `add_book.php`: Form to add new books.
- `add_user.php`: Form to register new users.
- `issue_book.php`: Form to issue books to users.
- `return_book.php`: Form to process book returns.
- `available_books.php`: Lists books with available stock.
- `search_books.php`: Search books by title or author.
- `library_users.php`: Displays all registered users.
- `config.php`: Database connection configuration.
- `styles.css`: CSS file for styling the interface.

## Usage
1. **Dashboard**: Access all features from `index.php`.
2. **Add Books/Users**: Use respective forms to input details and save to the database.
3. **Issue/Return Books**: Enter user/book IDs or transaction IDs; the system handles stock and fine calculations.
4. **Search/View**: Check available books or search by title/author; view user details.

## Security Notes
- Uses prepared statements to prevent SQL injection.
- No user authentication (assumes librarian access); consider adding login for production.

## Future Enhancements
- Add user authentication for secure access.
- Implement email/SMS notifications for due dates.
- Add advanced reporting (e.g., overdue books, popular genres).
- Improve UI with responsive design and modern frameworks.

## Troubleshooting
- **Database Errors**: Ensure `config.php` credentials match your MySQL setup.
- **No Styling**: Verify `styles.css` is in the correct directory.
- **Form Issues**: Check required fields and input types in forms.

## License
This project is open-source and available under the MIT License.