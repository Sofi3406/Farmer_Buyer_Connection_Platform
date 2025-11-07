# Farmer_Buyer_Connection_Platform# 🌾 Farmer–Buyer Connection Platform

A community-driven web application that connects **local farmers** directly with **buyers**, eliminating middlemen and promoting fair trade.  
This platform empowers farmers to showcase their products online while helping buyers access fresh, affordable, and local produce with ease.

---

## 🌍 Overview

The **Farmer–Buyer Connection Platform** is built using **HTML, CSS, JavaScript, PHP, and MySQL**.  
It provides a simple and efficient digital marketplace where farmers can upload their products, manage listings, and receive inquiries from buyers — all through an easy-to-use web interface.

This project aims to solve a real-world community problem by bridging the communication gap between **producers** and **consumers**.

---

## 🧩 Features

### 👨‍🌾 For Farmers
- Register and log in securely  
- Add, edit, and delete product listings  
- Set price, quantity, and product details  
- View buyer inquiries and manage responses  

### 🛒 For Buyers
- Browse or search for farm products  
- View product details and farmer information  
- Send inquiries directly to farmers  

### ⚙️ For Admin
- Manage user accounts (farmers/buyers)  
- Approve or remove listings  
- Monitor platform activity  

---

## 🗂️ Project Structure

farmer-buyer-platform/
│
├── index.php # Homepage
├── login.php # User login
├── register.php # Registration page
├── farmer/
│ ├── dashboard.php # Farmer dashboard
│ ├── add_product.php # Add new product
│ ├── edit_product.php # Update product details
│ └── view_inquiries.php # View buyer messages
│
├── buyer/
│ ├── products.php # View all products
│ ├── product_details.php # Single product page
│ └── contact_farmer.php # Inquiry form
│
├── admin/
│ ├── dashboard.php
│ ├── manage_users.php
│ └── manage_products.php
│
├── assets/
│ ├── css/
│ ├── js/
│ └── images/
│
└── includes/
├── db_connect.php # Database connection
├── header.php
└── footer.php


---

## 🧱 Database Design (MySQL)

**Tables:**

1. **users**
   - id (PK)  
   - name  
   - email  
   - password  
   - role (`farmer` / `buyer` / `admin`)  

2. **products**
   - id (PK)  
   - farmer_id (FK → users.id)  
   - name  
   - category  
   - price  
   - quantity  
   - description  
   - image  
   - created_at  

3. **inquiries**
   - id (PK)  
   - product_id (FK → products.id)  
   - buyer_id (FK → users.id)  
   - message  
   - created_at  

---

## 🧰 Tech Stack

| Technology | Purpose |
|-------------|----------|
| **HTML5** | Structure and layout |
| **CSS3** | Styling and responsiveness |
| **JavaScript** | Client-side interactions |
| **PHP** | Backend logic |
| **MySQL** | Database management |

---

## 🚀 How to Run Locally

1. **Clone the Repository**
   ```bash
   git clone https://github.com/Sofi3406/farmer-buyer-platform.git
