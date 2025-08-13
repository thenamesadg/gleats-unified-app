# ⚡ GLEATS Electrical – Unified Web Application

A Laravel-based web application developed for **GLEATS Electrical** as part of the **7821ICT Work Integrated Learning Project** at Griffith University.  
The system unifies **Risk Assessment**, **Safe Work Method Statements (SWMS)**, **Job Scheduling**, **Materials Tracking**, and **Test Report Certificate (TRC)** modules into one streamlined platform.

---

## 📌 Project Overview
This project involved the **continued development and merging** of two legacy Laravel applications into a single cohesive system for GLEATS Electrical.  
Our team worked closely with the client to refine requirements, align database structures, implement missing functionality, and deliver the final tested version on the client’s development server.

**My Role:**  
**Business Analyst & Client Liaison**  
- Coordinated client meetings to clarify scope and requirements.  
- Managed communication and requirement gathering throughout the project.  
- Reviewed database schema and ERD with the client to resolve compatibility issues.  
- Assisted in UI review and feedback integration for better user experience.  
- Prepared and presented the **final client handover presentation**.  
- Managed deliverable documentation including User Manual, Master Index, and Project Proposal.

---

## ✨ Key Features
- **Risk Assessment Module** – Create and manage workplace risk assessments.
- **Safe Work Method Statements (SWMS)** – Generate, track, and store SWMS documents.
- **Job Scheduling** – Assign and manage jobs with multi-address support.
- **Materials Tracking** – Record materials used for each job.
- **Test Report Certificates (TRC)** – Generate TRCs for all job types.
- **Role-Based Access Control** – User permissions for supervisors, employees, and admins.
- **Dashboard Summaries** – Overview cards for TRCs, jobs, and other KPIs.
- **Responsive UI** – Improved layouts for smooth navigation and compatibility.

---

## 🧠 Tech Stack
- **Backend:** PHP 8.1+, Laravel 10, Laravel Sanctum
- **Frontend:** Blade, Tailwind CSS, Vite
- **Database:** MySQL
- **Other Tools:** dompdf, mPDF, phpoffice/phpword

---

## ⚙️ Installation & Setup

### 1️⃣ Requirements
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL

### 2️⃣ Clone the repository
```bash
git clone https://github.com/your-username/gleats-unified-app.git
cd gleats-unified-app
```

### 3️⃣ Install PHP dependencies
```bash
composer install
```

### 4️⃣ Configure environment
Copy `.env.example` to `.env` and update with your database credentials:
```bash
cp .env.example .env
php artisan key:generate
```

### 5️⃣ Run migrations
```bash
php artisan migrate
# (Optional) php artisan db:seed
```

### 6️⃣ Install frontend dependencies
```bash
npm install
npm run build
```

### 7️⃣ Serve the application
```bash
php artisan serve
```
Visit `http://127.0.0.1:8000` in your browser.

---

## 📂 Folder Structure (High-Level)
```text
app/                # Application logic
bootstrap/          # Laravel bootstrap files
config/             # Configuration files
database/           # Migrations and seeders
public/             # Public assets
resources/          # Blade views, JS, CSS
routes/             # Web and API routes
storage/            # Logs and cached files
docs/               # Project deliverables & documentation
```

---

## 📑 Documentation
Full project documentation is available in the `/docs` folder:
- **User Manual**
- **Project Proposal**
- **System Design & ERD**
- **Final Client Presentation**
- **Project Deliverables Acknowledgement**
- **Test Cases & Logs**

---

## 🤝 Team & Collaboration
Developed as part of a **small Agile team**.  
I contributed as **Business Analyst & Client Liaison**, ensuring client requirements were met and documented while supporting the technical team in delivering features.

---

## 📬 Contact
**Aditya Gujjar (Adi)**  
📧 [gujjaraditya5555@gmail.com](mailto:gujjaraditya5555@gmail.com)  
💼 [LinkedIn](https://www.linkedin.com/in/aditya-gujjar)
