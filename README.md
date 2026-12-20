# ✈️ TripSphere — Your World, Your Journey

A full-stack travel planning platform designed to make discovering destinations, organizing trips, managing travel budgets, and preserving travel memories easier.

TripSphere brings your entire travel experience together in one place with an interactive dashboard, destination discovery, personalized trip planning, and a beautiful travel map.

## 🌍 Project Overview

TripSphere is a PHP and MySQL-based web application featuring a modern, futuristic interface with interactive maps, destination collections, travel journals, and personalized travel management tools.

It was developed as a full-stack development portfolio project.

## ✨ Features

### 🔐 Authentication & Account Security
- User registration and login.
- Secure password hashing.
- Forgot password functionality.
- Email-based password reset using PHPMailer.
- Session-based authentication.

### 🏝️ Explore Destinations
- Explore 51 destinations across India and the world.
- Destination-specific images and descriptions.
- Search and discover destinations.
- Estimated travel budgets.
- Individual destination detail pages.

### ❤️ Favorites
- Save favorite destinations.
- Manage and remove saved destinations.

### 🧭 Trip Planner
- Create and manage travel plans.
- Select destinations and travel dates.
- Edit and delete trips.
- Add and manage itinerary activities.
- Track planned, ongoing, and completed trips.

### 💰 Budget Tracker
- Manage travel expenses.
- Add, edit, and delete expenses.
- Track travel budgets.
- Support multiple currencies.

### 📖 Travel Journal
- Create personal travel memories.
- Upload travel photographs.
- Link journal entries to trips.
- Edit and delete journal entries.
- Search and organize memories.

### 🗺️ Interactive Travel Map
- Visualize trip destinations on an interactive map.
- View destination markers.
- Filter planned and visited destinations.
- Explore trip locations geographically.

### 📊 Personalized Dashboard
- View travel statistics.
- Monitor trip progress.
- View budget summaries.
- Explore recent trips.
- Interactive charts and a 3D-inspired globe.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Application structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Interactive functionality |
| PHP | Backend development |
| MySQL | Database management |
| PDO | Secure database queries |
| PHPMailer | Email delivery |
| Composer | PHP dependency management |
| Chart.js | Dashboard charts |
| Three.js | 3D globe visualization |
| Leaflet.js | Interactive travel maps |
| OpenStreetMap | Map data |

## 🎨 Design

TripSphere features a futuristic interface built around:

- Deep navy backgrounds.
- Electric cyan and violet gradients.
- Glassmorphism-inspired components.
- Animated visual elements.
- Responsive layouts.
- Interactive cards and navigation.

## 📸 Screenshots

## Screenshots

### 1. Landing Page
![TripSphere Landing Page](screenshots/home.png)

### 2. User Dashboard
![TripSphere Dashboard](screenshots/dashboard.png)

### 3. Explore Destinations
![Explore Destinations](screenshots/explore.png)

### 4. Interactive Travel Map
![Travel Map](screenshots/travel-map.png)

### 5. Trip Planner
![Trip Planner](screenshots/trip-planner.png)

### 6. Budget Tracker
![Budget Tracker](screenshots/budget.png)

### 7. LOGIN 
![Budget Tracker](screenshots/login.png)

Planned screenshots:

- Landing Page
- User Dashboard
- Explore Destinations
- Destination Details
- Trip Planner
- Budget Tracker
- Travel Journal
- Interactive Travel Map
- Forgot Password

## ⚙️ Installation & Setup

Follow these instructions to run TripSphere locally.

### 1. Requirements

- Windows operating system.
- WAMP Server or another PHP/MySQL environment.
- PHP 8.1 or a compatible version.
- MySQL.
- Composer.
- A modern web browser.

### 2. Clone the repository

```bash
git clone https://github.com/RADZERAYoo/TripSphere.git
```

### 3. Move into the project directory

For WAMP, place the project inside:

```text
C:\wamp64\www\Tripsphere
```

### 4. Create the database

Open phpMyAdmin and create a database named:

```text
tripsphere_db
```

Import the following SQL files in order:

```text
database/tripsphere.sql
database/tripsphere_45_additional_destinations.sql
```

### 5. Configure the database connection

Create or configure:

```text
config/database.php
```

Use your own local MySQL credentials and the database name `tripsphere_db`.

The database configuration file is intentionally excluded from this repository.

### 6. Install dependencies

Open a terminal in the project directory and run:

```bash
composer install
```

### 7. Configure email functionality

For password reset emails, configure:

```text
config/mail.php
```

Add your own SMTP credentials. Gmail users can use a Google App Password.

Never publish SMTP credentials or passwords in the repository.

### 8. Run the application

Start Apache and MySQL in WAMP.

Open your browser and visit:

```text
http://localhost/Tripsphere/
```

## 📁 Project Structure

```text
TripSphere/
│
├── api/
├── assets/
│   ├── css/
│   └── js/
│
├── auth/
├── budget/
├── dashboard/
├── database/
├── explore/
├── favorites/
├── includes/
├── journal/
├── map/
├── trips/
│
├── composer.json
├── composer.lock
├── index.php
├── README.md
└── .gitignore
```

## 🔒 Security Notes

- Database and SMTP configuration files are excluded from Git.
- Passwords are stored using secure password hashing.
- Database operations use PDO prepared statements.
- Authentication is session-based.
- Password reset tokens are hashed and time-limited.

## 🚀 Future Improvements

- Live deployment and production configuration.
- Enhanced travel recommendations.
- More advanced travel analytics.
- Additional destinations and travel discovery features.

## 👨‍💻 Developer

**RADZERAYoo**

Full-Stack Developer

GitHub: https://github.com/RADZERAYoo

---

*Built with curiosity, creativity, and a passion for exploring the world. 🌍*
