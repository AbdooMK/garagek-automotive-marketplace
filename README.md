<p align="center">
  <img src="image/logo22.png" alt="GarageK logo" width="160">
</p>

<h1 align="center">GarageK</h1>

<p align="center">
  <strong>Automotive Marketplace</strong><br>
  Discover cars. Compare listings. Put your car on the market.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-Server--Side-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/HTML5-Markup-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/Bootstrap-UI-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
</p>

<p align="center">
  <a href="#overview">Overview</a> ·
  <a href="#features">Features</a> ·
  <a href="#how-it-works">How It Works</a> ·
  <a href="#technology-stack">Technology</a> ·
  <a href="#getting-started">Setup</a> ·
  <a href="#security-and-production-readiness">Security</a>
</p>

---

## Overview

**GarageK** is a web-based automotive marketplace that brings car discovery and private vehicle listings into one place. Visitors can explore available vehicles, browse dedicated new-car and used-car sections, search by make or model, and inspect detailed listings before contacting the seller.

Registered users can publish their own vehicles through a guided listing flow. Each listing captures key vehicle information and supports a multi-image gallery, giving potential buyers a closer look at the car's exterior and interior.

The project also includes an administrative control panel for managing user accounts and monitoring or removing vehicle listings.

> **Built around a simple idea:** make it easier for people to find a car, understand its details, and connect directly with its seller.

## Features

### Discover & Search

- **Marketplace home page** with recently published vehicles and featured listing cards.
- **All Cars catalogue** for browsing available listings.
- **New Cars and Used Cars** sections to explore vehicles by condition.
- **Make and model search** to help visitors find relevant listings.
- **Vehicle cards** displaying key information such as price, model, year-related details, mileage, color, transmission, seller, and listing date.

### Vehicle Details

Every listing has a dedicated details page with:

- Vehicle make and model information.
- Asking price and vehicle specifications.
- Condition, transmission, mileage, and color details.
- Image carousel with up to five listing photos: front, rear, side, engine bay, and interior.
- Seller information, including name and phone number.
- Direct phone and WhatsApp contact links.
- Basic buyer-safety reminders for arranging an inspection and meeting the seller.

### Seller Experience

Authenticated users can publish a vehicle through a guided, multi-step workflow:

1. Choose the vehicle make.
2. Select a model associated with that make.
3. Enter vehicle details, including year, color, condition, transmission, mileage, and price.
4. Upload vehicle photos.
5. Submit the listing to the marketplace.

The listing form stores the vehicle information and image paths in the MySQL database while uploaded images are placed in the project’s cars directory.

### Accounts & Administration

- User registration with name, email, phone, password, gender, and location.
- Login and logout using PHP sessions.
- Administrative pages for viewing registered users.
- Separate listing views for all cars, new cars, used cars, and recently added vehicles.
- Administrative actions to remove user accounts and vehicle listings.

### Contact

The contact page provides a form for visitors to submit their name, email, phone number, and message. Submitted messages are stored in the database.

---

## How It Works

The application follows a straightforward marketplace journey:

~~~mermaid
flowchart TD
    A["GarageK Home"] --> B["Browse All Cars"]
    A --> C["Browse New Cars"]
    A --> D["Browse Used Cars"]
    B --> E["Search by Make or Model"]
    C --> E
    D --> E
    E --> F["Open Vehicle Details"]
    F --> G["Review Photos and Specifications"]
    G --> H["Contact Seller by Phone or WhatsApp"]

    I["Create Account / Login"] --> J["Start Vehicle Listing"]
    J --> K["Choose Make and Model"]
    K --> L["Enter Vehicle Details"]
    L --> M["Upload Vehicle Photos"]
    M --> N["Publish Listing"]

    O["Admin Control Panel"] --> P["Manage Users"]
    O --> Q["Review Vehicle Listings"]
    Q --> R["Remove Listings"]
~~~

## Technology Stack

| Layer | Technologies |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Database access | PDO |
| Frontend | HTML5, CSS3, JavaScript |
| UI framework | Bootstrap |
| Carousel / sliders | Owl Carousel 2, Bootstrap Carousel |
| DOM utilities | jQuery |
| Icons | Font Awesome, Boxicons, Flaticon, Ionicons |
| Local environment | Apache, XAMPP |

### Application Architecture

GarageK uses a traditional **server-rendered PHP architecture**:

- **Presentation:** HTML templates, CSS stylesheets, Bootstrap components, and JavaScript interactions.
- **Application logic:** PHP pages handle registration, authentication, vehicle listing workflows, search, contact submissions, and administrative actions.
- **Data access:** PHP Data Objects (PDO) connects the application to MySQL and executes database queries.
- **File storage:** Vehicle photos are uploaded to the local cars directory; the database stores their relative paths.

**API note:** The current repository does not contain a separately implemented REST API or JavaScript-based API client. Browser interactions use PHP pages and regular HTTP form submissions. The project does load third-party frontend libraries and assets from external CDNs.

---

## Project Structure

The main application areas are organized as follows:

~~~text
garagek-automotive-marketplace/
│
├── addcar/
│   ├── addcar.php          # Make selection and listing introduction
│   ├── addcar2.php         # Vehicle details and photo upload
│   └── classes.php         # Brand retrieval helper
│
├── carinfo/
│   ├── Car-info.php        # Vehicle details and seller contact
│   ├── Car-info.css
│   └── Car-infoStyle.css
│
├── cars/                   # Uploaded vehicle photos
├── css/                    # Main application stylesheets
├── image/                  # Logos, vehicle make logos, and visual assets
├── img/                    # Additional interface assets
├── js/                     # Frontend JavaScript
│
├── login/
│   ├── connect.php         # PDO / MySQL connection
│   ├── login.php           # User login
│   ├── reg.php             # User registration
│   ├── logout.php          # Session logout
│   ├── edit.php            # Account editing
│   └── admin.php           # Administrative account page
│
├── pages/
│   ├── AllCars.php         # All vehicle listings
│   ├── AllCarsSearch.php   # Search results
│   ├── NewCars.php         # New vehicle listings
│   ├── UsedCars.php        # Used vehicle listings
│   └── contactus.php       # Contact form
│
├── ztrl/
│   ├── CtrlPanel.php       # Main administration panel
│   ├── AllCarsPanel.php    # Manage all listings
│   ├── newcarspanel.php    # Manage new-car listings
│   ├── usedcarspanel.php   # Manage used-car listings
│   └── recentadd.php       # Recently added listings
│
├── assesst/                # Local frontend libraries and assets
└── home.php                # Marketplace landing page
~~~

---

## Getting Started

### Prerequisites

Before running GarageK locally, make sure you have:

- PHP with the PDO MySQL extension enabled.
- MySQL or MariaDB.
- Apache web server.
- XAMPP, WAMP, or an equivalent local PHP environment.
- A compatible GarageK MySQL database.

### 1. Clone the repository

~~~bash
git clone https://github.com/AbdooMK/garagek-automotive-marketplace.git
~~~

### 2. Move the project into your web root

For XAMPP on Windows, place the project folder inside:

~~~text
C:/xampp/htdocs/
~~~

The resulting path should look like:

~~~text
C:/xampp/htdocs/garagek-automotive-marketplace/
~~~

### 3. Configure the database

The current database connection is defined in:

**login/connect.php**

The repository configures PDO to connect using:

| Setting | Current value |
|---|---|
| Host | localhost |
| Database | cars |
| Username | root |
| Password | Empty by default |
| Character set | UTF-8 |

Update the connection settings to match your local MySQL configuration.

### 4. Prepare the database

Create a MySQL database named **cars**, then import the compatible database schema and required initial records.

The repository does **not** currently include a SQL schema or database export. A fresh installation therefore needs a compatible database containing the tables and records used by the application, including users, brands, models, car listings, and contact messages.

### 5. Check upload storage

The application stores uploaded vehicle images in the project’s **cars/** directory. Make sure the directory exists and that the PHP / web-server process has permission to write to it.

### 6. Run GarageK

Start Apache and MySQL from the XAMPP Control Panel, then open:

~~~text
http://localhost/garagek-automotive-marketplace/home.php
~~~

---

## Security and Production Readiness

GarageK is an academic web application and should be reviewed before public deployment. Important hardening tasks include:

- Replace MD5 password storage with PHP’s password hashing functions: password_hash() and password_verify().
- Use parameterized SQL for every user-controlled search value; do not concatenate raw input into SQL statements.
- Enforce explicit administrator-role checks on every administrative page and action.
- Validate uploaded files on the server by MIME type, extension, size, and generated storage name.
- Escape dynamic output before rendering it in HTML.
- Add CSRF protection to forms that create, update, or delete data.
- Move database credentials into environment-based configuration.
- Provide a versioned database schema and reproducible seed data.

These improvements would make the application safer, easier to maintain, and more suitable for production use.

## Project Information

| Item | Details |
|---|---|
| Project | GarageK – Automotive Marketplace |
| Application type | PHP web application |
| Main entry point | home.php |
| Database | MySQL |
| Repository visibility | Public |

---

<p align="center">
  <strong>GarageK — Your next car starts here.</strong>
  <br>
  <a href="https://github.com/AbdooMK/garagek-automotive-marketplace">Explore the repository on GitHub</a>
</p>
