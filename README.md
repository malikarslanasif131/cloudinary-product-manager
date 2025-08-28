# 🌟 Cloudinary PHP Product Management Project

![GitHub Repo Size](https://img.shields.io/github/repo-size/malikarslanasif131/cloudinary-product-manager)  
![GitHub License](https://img.shields.io/github/license/malikarslanasif131/cloudinary-product-manager)  
![GitHub Stars](https://img.shields.io/github/stars/malikarslanasif131/cloudinary-product-manager?style=social)

A **complete PHP-based product management system** with **Cloudinary integration** for seamless image & video uploads, MySQL database handling, secure storage, and optimized media delivery.

🔗 **GitHub Repository:** [https://github.com/malikarslanasif131](https://github.com/malikarslanasif131)

---

## 🎯 **Project Highlights**
- **3 Main Pages:** Home, Product Details, and Upload  
- **MySQL Database:** Well-structured schema for product storage  
- **Cloudinary Integration:** Optimized image/video uploads with CDN delivery  
- **Responsive UI:** Mobile-friendly design using modern CSS  
- **JavaScript Enhancements:** Better user experience with dynamic updates

---

## 🔥 **Key Features**

### ✅ Cloudinary Integration
- Automatic image optimization & compression  
- Video upload & streaming support  
- Secure CDN-based media delivery  
- AI-powered format conversion for faster performance

### ✅ Database Management
- MySQL schema included  
- Full **CRUD operations** for products  
- Media URLs stored securely in the database  
- Automatic timestamp tracking

### ✅ User Interface
- Fully responsive **grid-based layout**  
- Drag-and-drop **file upload** design  
- Image & video previews before uploading  
- Clean, minimal, and modern UI

### ✅ Security & Validation
- File size & type validation  
- SQL injection prevention  
- XSS protection  
- Proper error handling

---

## 🚀 **Quick Start Guide**

### **1️⃣ Clone the Repository**
```bash
git clone https://github.com/malikarslanasif131/cloudinary-product-manager.git
cd cloudinary-product-manager
```

### **2️⃣ Get Cloudinary Credentials**
- Sign up at [https://cloudinary.com](https://cloudinary.com)  
- Get your **Cloud Name, API Key, and API Secret**  
- Update `config/cloudinary.php` with your credentials.

### **3️⃣ Set Up Database**
```sql
CREATE DATABASE cloudinary_products;
```
- Import the provided SQL schema into your database.  
- Update your credentials in `config/database.php`.

### **4️⃣ Install Dependencies**
```bash
composer install
```

### **5️⃣ Run the Project**
- Upload project files to your local/remote server.  
- Open in browser:  
```
http://localhost/cloudinary-product-manager
```

---

## 📁 **Project Structure**

```
cloudinary-product-manager/
├── config/
│   ├── database.php          # Database configuration
│   └── cloudinary.php        # Cloudinary configuration
├── includes/
│   └── functions.php         # Helper functions
├── assets/
│   ├── css/
│   │   └── style.css         # Main styles
│   └── js/
│       └── main.js           # JavaScript logic
├── uploads/                  # Temporary upload storage
├── index.php                 # Home Page
├── product.php               # Product Details Page
├── upload.php                # Upload Product Page
└── composer.json            # PHP dependencies
```

---

## 💡 **Why This Project is Special**
- **Production-ready code** with robust error handling  
- **Beginner-friendly** with well-documented comments  
- **Scalable architecture** for adding new features  
- **Optimized performance** with Cloudinary’s AI-driven media handling

---

## 🛠️ **Tech Stack**
- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP 8+  
- **Database:** MySQL  
- **Media Management:** Cloudinary API  
- **Dependencies:** Composer

---

## 📜 **License**
This project is licensed under the **MIT License** – feel free to use and modify it.
