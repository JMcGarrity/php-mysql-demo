# Raw PHP + MySQL Connection Demo

## Purpose

This project demonstrates a direct database connection using PHP's `mysqli` extension, **without** any framework or CMS abstraction layer. It was built to show a clear understanding of what's happening "under the hood" when a system like WordPress's `$wpdb` class queries a database — connecting, querying, looping through results, and closing the connection.

---

## Software & Versions Used

| Software | Version Used | Purpose |
|---|---|---|
| [Local](https://localwp.com/) | Latest | Provides a local MySQL database and bundled PHP, used to run this script via its Site Shell |
| PHP | 8.2.29 | Runs the script and connects to MySQL via `mysqli` |
| MySQL | (bundled with Local) | Stores the `contacts` table this script queries |
| [Adminer](https://www.adminer.org/) | Bundled with Local | Browser-based database management tool used to create the table and test data |

---

## How to Run This Project

### 1. Install Local
Download here: https://localwp.com/
Create any WordPress site (this gives you a MySQL database and bundled PHP to use, even though this script doesn't use WordPress itself).

### 2. Open Adminer and create the table
- In Local, click your site → **Database** tab → **Open Adminer**
- Create a new table called `contacts` with these columns:
  - `id` — INT, Auto Increment, Primary Key
  - `name` — VARCHAR(255)
  - `email` — VARCHAR(255)
- Add at least one test row of data (click the table → **New item**)

### 3. Get your database connection details
Still on Local's **Database** tab, note down:
- Port number (Local assigns a custom port, e.g. `10005`, not the default 3306)
- Database name (often `local`)
- Username/password (usually `root` / `root`)

### 4. Update the connection details in `db-test.php`
Open the file and adjust this line to match your own values:
```php
$conn = new mysqli('127.0.0.1', 'root', 'root', 'local', 10005);
```

### 5. Open Local's Site Shell
In Local, click your site → look for **"Open Site Shell"**. This opens a terminal with Local's bundled PHP already configured on your system PATH for that site.

### 6. Run the PHP built-in server
Navigate to the folder containing `db-test.php`:
```bash
cd path/to/this/folder
php -S localhost:8000
```

### 7. View the result
Open your browser to:
```
http://localhost:8000/db-test.php
```
You should see your contact's name and email printed on the page.

---

## File Overview & Core Logic

### `db-test.php`

The script runs through five clear steps:

1. **Connect** — `new mysqli(host, username, password, database, port)` opens a connection to MySQL. The port is passed as a separate fifth argument, not appended to the host string — a common mistake.

2. **Check for connection errors** — `$conn->connect_error` is checked immediately, and the script stops (`die()`) if the connection failed, rather than continuing and producing confusing downstream errors.

3. **Query** — `$conn->query("SELECT * FROM contacts")` sends a raw SQL query and returns a result object.

4. **Loop through results** — `fetch_assoc()` pulls one row at a time as an associative array, where the array keys match the **exact column names** from the database (this is case-sensitive — a real bug encountered while building this, where `Name`/`E-Mail` in the database didn't match `name`/`email` in the code).

5. **Close the connection** — `$conn->close()` cleanly ends the database session once done.

---

## Known Issues / Things Learned Building This
- MySQL column names are case-sensitive when referenced in PHP — `Name` and `name` are treated as different keys by `fetch_assoc()`
- Column names containing special characters (like `E-Mail`) require backtick-escaping in SQL and bracket-syntax in PHP arrays; simple lowercase names without special characters (`email`) are easier to work with
- This script uses hardcoded credentials for local development simplicity only — in any real/production project, credentials would be stored in environment variables, never committed to a public repo
