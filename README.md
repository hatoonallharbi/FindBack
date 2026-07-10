# FindBack 

**FindBack** is a smart, user-centric platform designed to bridge the gap between people who have lost items and those who have found them. The system streamlines reporting, tracking, and recovering lost items efficiently within a structured and secure web environment.



##  Key Features

- **User Authentication:** Secure registration and login system for users and administrators.
- **Item Reporting:** Easy-to-use forms to report lost or found items with dynamic categories.
- **Smart Search & Filters:** Advanced search functionality to track items based on locations, categories, and dates.
- **Admin Dashboard:** A robust management backend to review reports, match items, and handle user database configurations.
- **Dynamic Database Integration:** Structured relational mapping ensuring optimal query performance and data integrity.



##  Tech Stack & Architecture

- **Backend:** PHP (OOP principles & secure authentication processing)
- **Database:** MySQL (Relational Schema Design & Query Optimization)
- **Frontend:** HTML5, CSS3, JavaScript (Clean & responsive UI/UX architecture)



##  Project Structure

 admin/          # Admin dashboard and management controls
 assets/         # JavaScript, CSS styles, and static design media
 auth/           # Login, logout, and registration logic
 process/        # Backend PHP authentication processors
 config/         # Database connection and environment configurations
 includes/       # Reusable components (headers, footers, navigation)
 uploads/        # Uploaded images of lost/found items
 user/           # User profile and individual reporting space
 findback_db.sql # Comprehensive MySQL database schema script
 index.php       # Application landing and home page



##  Setup & Installation

1. **Clone the Repository:**
   git clone https://github.com/hatoonallharbi/FindBack.git

2. **Database Configuration:**
   - Import `findback_db.sql` into your local MySQL server (e.g., via phpMyAdmin or MySQL CLI).
   - Update your connection details inside `config/database.php`.

3. **Run Locally:**
   - Move the project directory to your local server environment (XAMPP `htdocs`, WAMP, etc.).
   - Navigate to `http://localhost/FindBack` in your web browser.



##  Development & Objectives
This project showcases a solid foundation in backend architecture, relational database management, and UI/UX engineering. Developed with clean code principles, it demonstrates scalability and effective structural alignment suitable for enterprise web applications.
