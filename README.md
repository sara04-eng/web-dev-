# I Burger Admin Dashboard 🍔

## Project Description

I Burger Admin Dashboard is a dynamic web-based administration system developed for the **I Burger – At The Burger Joint** mobile application.

The project was created as part of **Task 24 in Web Development**. It includes both the admin dashboard design and a connected MySQL database, allowing the administrator to manage the main application data through a simple and responsive interface.

The dashboard follows the required project colors:

- Orange: `#F99225`
- Black: `#2D2E2E`

---

## Task Requirements

The project was developed according to the provided PRD and PDD requirements.

### Admin Site Requirements

The Admin Site contains the following sections:

1. Users
2. Snacks
3. Burger
4. Orders
5. Locations

The administrator can manage the application data through the dashboard.

---

## Features

### 🔐 Admin Authentication

- Admin login page
- Secure password verification
- Session-based authentication
- Protected admin pages
- Admin logout functionality

### 👤 Users Management

The administrator can:

- View all registered users
- Add users
- Edit users
- Delete users

User information includes:

- ID
- Full Name
- Email
- Username
- Phone Number
- Date of Birth

---

### 🍟 Snacks Management

The administrator can:

- View all snacks
- Add a snack
- Edit a snack
- Delete a snack

Snack information includes:

- Snack Name
- Meal Price
- Sandwich Price

---

### 🍔 Burger Management

The administrator can:

- View all burgers
- Add a burger
- Edit a burger
- Delete a burger

Burger information includes:

- Burger Name
- Meal Price
- Sandwich Price

---

### 🛒 Orders Management

The administrator can:

- View all orders
- Add orders
- Edit orders
- Delete orders
- View order status

Order information includes:

- User ID
- User Name
- Phone Number
- Location
- Order Name
- Order Type
- Total Price
- QRT
- Order Status
- Order Date

Supported order types include:

- Meal
- Sandwich

---

### 📍 Locations Management

The administrator can:

- View locations
- Add locations
- Edit locations
- Delete locations

Location information includes:

- Image
- Title
- Phone Number
- Location Text

---

## Dashboard

The dashboard provides an overview of the system and displays:

- Total Users
- Total Snacks
- Total Burgers
- Total Orders
- Total Locations

The statistics are retrieved dynamically from the MySQL database.

---

## API

The project also includes API endpoints for the mobile application.

Available API sections include:

- Users API
- Snacks API
- Burgers API
- Orders API
- Locations API

The API files are located inside:

```text
/api
