# 💊 Pharmacy Management System

A basic **Pharmacy Management System** built using **HTML, CSS, PHP, and MySQL**.  
This project provides a simple interface to **manage medical items**, allowing users to perform CRUD operations (Create, Read, Update, Delete) on the database.  

---

## 🚀 Features
- ➕ **Add Medicines** – Insert new medicine records into the system  
- 📝 **Update Medicines** – Edit existing medicine details  
- ❌ **Delete Medicines** – Remove medicines from the database  
- 📋 **View Medicines** – Display all stored records in a clean table format  
- 🎨 **Simple UI** – Easy-to-use interface with HTML & CSS styling  

---

## 🛠️ Tech Stack
- **Frontend:** HTML, CSS  
- **Backend:** PHP  
- **Database:** MySQL  

---

## ⚙️ Installation & Setup

  &nbsp; Follow these steps to run the project on your local system:

1. **Clone this repository**
   
&nbsp;- git clone https://github.com/your-username/pharmacy-management.git

2. **Move project to server root directory**

  &nbsp; - For XAMPP → move to htdocs/

  &nbsp; - For WAMP → move to www/

3. **Create Database in MySQL**

  &nbsp; - Open phpMyAdmin

  &nbsp; - Create a new database named:

  &nbsp; - CREATE DATABASE pharmacy_db;


4. **Create Table**

  &nbsp;  - USE pharmacy_db;

  &nbsp; CREATE TABLE medicines ( <br>
      &nbsp; &nbsp; id INT AUTO_INCREMENT PRIMARY KEY,<br>
      &nbsp; &nbsp; name VARCHAR(100) NOT NULL,<br>
      &nbsp; &nbsp; category VARCHAR(100),<br>
      &nbsp; &nbsp; quantity INT,<br>
      &nbsp; &nbsp; price DECIMAL(10,2)<br>
 &nbsp; );<br>


5 **Configure Database Connection**

  &nbsp; - Open db.php and set your MySQL credentials:

  &nbsp; - $conn = mysqli_connect("localhost", "root", "", "pharmacy_db");


6. **Run the Project**

  &nbsp; - Start Apache and MySQL in XAMPP/WAMP

  &nbsp; - Open your browser and go to: http://localhost/pharmacy-management/

📂 **Project Structure**
<br>
  pharmacy-management/
  <br>
  |── conn.php    
  
  │── dashboard.php    
  
  │── delete_medicine.php   
  
  │── display_medicines.php    
  
  │── index.php    
  
  │── index1.php    
  
  │── insert_medicine.php    
  
  │── assets/    
  
  │── README.md         


📌 **Future Enhancements:**

  🔑 User Authentication (Login/Signup)

  📦 Stock alerts for low or expired medicines

  🧾 Automated Billing System

  📊 Admin Dashboard with reports


👩‍💻 **Author**: Ashwini Narendra Petare


📧 **Email**: apetare97@gmail.com


🌐 **LinkedIn**: https://www.linkedin.com/in/ashwini-petare/


📜 **License**:

  This project is open-source and free to use for learning purposes.
