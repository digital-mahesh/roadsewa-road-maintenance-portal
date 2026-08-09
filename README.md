# Road Maintenance Request Portal

A BSc.CSIT e-Governance project prototype for reporting and tracking road maintenance issues.

## Technology
- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP 8+
- Database: MySQL 8+
- Local server: XAMPP / WAMP / LAMP
- Architecture: 3-tier web application

## Main Features
1. Citizen registration/login
2. Road maintenance request submission
3. Category, priority and location fields
4. Optional evidence photo upload
5. Auto-generated request tracking code
6. Public request tracking
7. Citizen dashboard
8. Request status timeline
9. Admin dashboard
10. Admin status updates and resolution notes
11. MySQL relational database
12. Prepared statements, password hashing and CSRF protection

## Installation with XAMPP
1. Copy the `Road_Maintenance_Request_Portal` folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin.
4. Create/import `database/schema.sql`.
5. Check `config/config.php`.
6. Open `http://localhost/road-maintenance-portal/`.
7. Register a citizen account.
8. Admin demo: `admin@roadportal.gov.np` / `Admin@123`.
   If the demo hash does not work on your installation, register an account and run:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`

## Recommended Demo Flow
- Register as citizen.
- Submit a pothole request with location and photo.
- Show generated request code.
- Open citizen dashboard and request details.
- Open Track Request and demonstrate tracking.
- Log in as admin.
- Open the request and change: Submitted → Under Review → Assigned → In Progress → Resolved.
- Add a resolution note.
- Return to citizen view and show the updated timeline.

## Important Academic Note
This is an educational prototype, not an official Government of Nepal service. It uses a Nepal-government-inspired visual style and workflow for demonstration purposes.
