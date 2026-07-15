# 🚀 Laravel CRUD with MongoDB

A beginner-friendly **Book CRUD (Create • Read • Update • Delete)** web application built using **Laravel 12**, **MongoDB Atlas**, **Blade**, and **Bootstrap 5**.

This project demonstrates how to integrate **MongoDB with Laravel** and implement complete CRUD functionality using **Laravel Resource Controllers**, **Resource Routes**, and the **MVC (Model-View-Controller)** architecture.

> 💡 Perfect for beginners who want to learn Laravel CRUD operations with MongoDB.

⭐ If you found this project helpful, don't forget to **Star ⭐ this repository.**

---

## 📌 Overview

This project is a simple **Book Management System** developed using **Laravel 12** and **MongoDB Atlas**.

It allows users to manage books by performing all basic CRUD operations through a clean and responsive interface. The application follows Laravel's MVC architecture and demonstrates how to use MongoDB as the database instead of MySQL.

---

## ✨ Features

- 📖 View all books
- ➕ Add a new book
- ✏️ Edit existing book details
- 🗑️ Delete books
- ✅ Session Flash Messages
- 🎨 Responsive UI using Bootstrap 5
- 🍃 MongoDB Atlas Integration
- ⚡ Clean and Beginner-Friendly Code Structure

---

## 🛠️ Tech Stack

| Technology | Version |
|------------|----------|
| 🚀 Laravel | 12 |
| 🐘 PHP | 8.2 |
| 🍃 MongoDB Atlas | Latest |
| 🎨 Bootstrap | 5.3 |
| 📄 Blade Template Engine | Laravel |
| 📦 Composer | Latest |

---

## 📂 Project Structure

```text
mongo-crud/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
│       └── books/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── composer.lock
├── README.md
└── .env
```

---

## ⚙️ Installation

## 1️⃣ Clone the Repository

```bash
git clone https://github.com/komalgurav06/mongo-crud.git
```

---

## 2️⃣ Navigate to the Project Folder

```bash
cd mongo-crud
```

---

## 3️⃣ Install Dependencies

```bash
composer install
```

---

## 4️⃣ Create Environment File

Windows

```bash
copy .env.example .env
```

Linux / macOS

```bash
cp .env.example .env
```

---

## 5️⃣ Generate Application Key

```bash
php artisan key:generate
```

---

## 6️⃣ Configure MongoDB Atlas

Open the `.env` file and update your MongoDB connection string.

```env
DB_CONNECTION=mongodb

MONGODB_URI=mongodb+srv://<username>:<password>@cluster.mongodb.net/mongo_crud
```

Replace the following values with your own MongoDB Atlas credentials:

- `<username>`
- `<password>`
- `cluster`

---

## 7️⃣ Run the Development Server

```bash
php artisan serve
```

Open your browser and visit:

```
http://127.0.0.1:8000/books
```

---

## 📸 Project Screenshots

## 🏠 Home Page


![Home Page](images/home.png)

---

## ➕ Add Book



![Add Book](images/create.png)

---

## ✏️ Edit Book



![Edit Book](images/update.png)

---


## 📋 CRUD Operations

| Operation | Description |
|-----------|-------------|
| ➕ Create | Add a new book |
| 📖 Read | Display all books |
| ✏️ Update | Edit book details |
| 🗑️ Delete | Remove a book |

---

## 📖 Learning Outcomes

Through this project, I learned:

- ✅ Laravel MVC Architecture
- ✅ Resource Controllers
- ✅ Resource Routing
- ✅ Blade Templating
- ✅ MongoDB Integration
- ✅ CRUD Operations
- ✅ Session Flash Messages
- ✅ Bootstrap UI Development

---

## 🔮 Future Improvements

- 🔍 Search Functionality
- 📑 Pagination
- ✔️ Form Validation
- 🖼️ Book Cover Upload
- 🔐 User Authentication
- 📱 Enhanced Responsive Design

---


---

## 📜 License

This project is created for **learning and educational purposes**.

---

## 👩‍💻 Author

**Komal Gurav**

🔗 GitHub: https://github.com/komalgurav06

---


## ⭐ Support

If you found this project useful,

**Please consider giving this repository a ⭐ Star.**

Your support motivates me to build more useful open-source projects.

---

## 🙏 Thank You

Thank you for visiting this repository.

**Happy Coding! 🚀**