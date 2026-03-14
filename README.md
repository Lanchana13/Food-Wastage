# 🍱 Food Wastage Management System

A full-stack web platform that connects food donors with receivers to reduce food wastage. 
Donors post available food, receivers request it, and admins manage the entire workflow.

## ✨ Features

- **Donor Portal** — Register, login, post food donations, and track donation history
- **Receiver Portal** — Browse available donations, submit requests, and track status
- **Admin Dashboard** — Manage donors, receivers, locations, and all donation requests
- **Location Management** — Add, edit, and delete pickup locations
- **Request Workflow** — Accept or reject food requests with real-time status updates
- **Forgot Password** — Secure password recovery for all user types
- **Charts & Analytics** — Visual donation statistics via interactive dashboard charts

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap |
| Charts | Chart.js, jQuery Flot |
| Icons | Font Awesome, Themify Icons |
| Auth | PHP session-based authentication |

## 👥 User Roles

| Role | Capabilities |
|------|-------------|
| **Admin** | Full access — manage donors, receivers, locations, view all requests |
| **Donor** | Post food donations, view request status, edit profile |
| **Receiver** | Browse donations, submit requests, track approvals |

## 📁 Project Structure
```
food-wastage-management/
├── index.php                # Landing page
├── signin.php               # Login page
├── signinsave.php           # Login handler
├── db.php                   # Database connection
├── adminpage.php            # Admin dashboard
├── donar.php                # Donor dashboard
├── donarpage.php            # Donor listings
├── donarsave.php            # Save donation logic
├── donardet.php             # Donor details
├── receiver.php             # Receiver dashboard
├── receiverpage.php         # Receiver listings
├── receiversave.php         # Save receiver logic
├── receiverdet.php          # Receiver details
├── receiveralert.php        # Request alerts
├── newrequest.php           # New food request
├── selectlocation.php       # Location selector
├── selectlocationsave.php   # Save location
├── viewlocation.php         # View locations
├── addeditloc.php           # Add/edit location
├── editloc.php              # Edit location
├── deleteloc.php            # Delete location
├── deletecode.php           # Delete handler
├── rejectrequest.php        # Reject request
├── upfooddon.php            # Update food donation
├── about.php                # About page
├── contact.php              # Contact page
├── TABLES.txt               # Database schema
└── assets/                  # CSS, JS, images
```

## ⚙️ Setup & Installation
```bash
# 1. Clone the repository
git clone https://github.com/Lanchana13/food-wastage-management.git
cd food-wastage-management
```

2. Set up a local server using **XAMPP** or **WAMP**
3. Copy the project folder to `htdocs/` (XAMPP) or `www/` (WAMP)
4. Import the database schema from `TABLES.txt` into MySQL via phpMyAdmin
5. Update database credentials in `db.php`:
```php
$conn = mysqli_connect("localhost", "root", "", "your_db_name");
```

6. Visit `http://localhost/food-wastage-management`

## 📊 Dashboard

The admin dashboard includes real-time charts showing:
- Total donations over time
- Request acceptance vs rejection rates
- Active donor and receiver counts

## 📄 License

MIT
