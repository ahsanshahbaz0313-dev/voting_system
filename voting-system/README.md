# VoteChain - Decentralized Voting System

VoteChain is a modern, secure, and decentralized PHP-based voting platform. Unlike traditional centralized systems where only administrators can create elections, VoteChain empowers **users to host their own elections** while giving administrators powerful moderation tools to ensure platform integrity.

## ✨ Key Features

### For Users (Voters & Organizers)
* **Modern Landing Page:** A beautiful, responsive landing page with seamless registration and login.
* **Host Elections:** Any registered user can submit a request to host a new election.
* **Manage Candidates:** Once an election is approved by an admin, the creator can add candidates, including uploading candidate photos and assigning parties/symbols.
* **Voting Arena:** A secure environment where users can cast their votes in active elections. Prevents double-voting.
* **Live Results:** View real-time results, vote counts, and percentages with visual progress bars.
* **Complaint Support:** Users can submit support tickets or complaints directly to the administration.

### For Administrators
* **Moderation Queue:** A dedicated workflow allowing admins to review, approve, or reject user-submitted election requests.
* **Premium Dashboard:** A "Pro Design" dark-mode admin panel featuring animated stat cards, live activity logs, and system overviews.
* **Complaint Management:** A centralized hub to review user tickets, write official responses, and resolve issues.
* **Full Control:** Admins retain the ability to manage all users, roles, permissions, and system announcements.

## 🛠️ Technology Stack
* **Backend:** PHP 8+ (PDO for secure database interactions)
* **Database:** MySQL
* **Frontend UI:** HTML5, CSS3, JavaScript
* **Framework:** Bootstrap 5 (for responsive layout and components)
* **Icons & Fonts:** FontAwesome 6, Google Fonts (Inter & Outfit)
* **Security:** CSRF Token protection, prepared SQL statements (SQLi prevention), password hashing (`password_hash`), and Role-Based Access Control (RBAC).

## 🚀 Installation & Setup

1. **Prerequisites:** Install XAMPP, WAMP, or any local server environment.
2. **Clone/Download:** Place the project folder (`voting-system`) inside your server's root directory (e.g., `C:\xampp\htdocs\voting-system`).
3. **Database Setup:**
   * Open phpMyAdmin (`http://localhost/phpmyadmin`).
   * Create a new database named `voting_db`.
   * Import the provided SQL schema (make sure the `elections` table has the `created_by` column).
4. **Configuration:** 
   * Ensure the database credentials in `config/database.php` match your local setup.
5. **Run the App:** Open your browser and navigate to `http://localhost/voting-system/`.

## 🔐 Default Test Accounts

For testing purposes, the following accounts are pre-configured:

* **Admin Account**
  * Username: `admin`
  * Password: `password123`
* **Voter Account**
  * Username: `haseeb`
  * Password: `password123`

## 🎨 UI/UX Highlights
The system recently underwent a massive design overhaul to provide an "Enterprise/Pro" feel. Highlights include:
* **Glassmorphism:** Auth cards and dashboard panels use modern frosted-glass effects.
* **Custom CSS Tokens:** Replaced generic Bootstrap colors with a curated palette (e.g., `#0f172a` for the admin sidebar).
* **Micro-animations:** Hover effects on tables, stat cards, and buttons to make the interface feel alive.

---
*Developed as a robust, scalable solution for secure digital voting.*
