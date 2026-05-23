# Mini-CRM

A Laravel-based admin panel to manage companies and their employees.  
This project functions as a **Mini-CRM** with authentication, CRUD operations, API endpoints, and pagination.

---

## ✨ Features
- **Authentication**: Basic Laravel authentication for administrators (registration disabled).
- **Database Seeds**: Creates initial admin user:
  - Email: `admin@admin.com`
  - Password: `password`
- **CRUD Operations**:
  - Companies: Create, Read, Update, Delete
  - Employees: Create, Read, Update, Delete
- **Companies Table**:
  - Name (required), Email, Logo (min 100x100), Website
- **Employees Table**:
  - First Name (required), Last Name (required), Company (foreign key), Email, Phone
- **Logo Storage**: Stored in `storage/app/public` and accessible publicly.
- **Validation**: Request classes for validation.
- **Pagination**: 10 entries per page for Companies and Employees.
- **Resource Controllers**: Default methods (index, create, store, etc.).
- **API Endpoint**:
  - Returns a single company with its employees
  - Includes `employee_count` attribute
- **Testing**: API can be tested via Postman or similar tools.

---

## 🛠️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/Mini-CRM.git
   cd Mini-CRM
2. Install dependencies
   ```bash
   composer install
   npm install && npm run dev
3. Configure Environment
   - Copy .env.example to .env
   - Update database credentials
4. Run migrations and seed
   ```bash
   php artisan migrate seed
5. Link storage for logos
   ```bash
   php artisan storage:link
6. Start the server
   ```bash
   php artisan serve

🔑 Default Admin Login
- `Email: admin@admin.com`
- `Password: password`

---

## API Endpoint
- **GET /api/companies/{id}**
- **Response**
```json
{
  "data": {
    "id": 1,
    "name": "Xperts.my",
    "email": "hello@xperts.my",
    "website": "https://xperts.my/",
    "employee_count": 2,
    "employees": [
      {
        "id": 1,
        "first_name": "Hafizuddin",
        "last_name": "Rifdi",
        "email": "hafizuddinrahdzi@gmail.com",
        "phone": "0176942251"
      },
      {
        "id": 2,
        "first_name": "Ali",
        "last_name": "Abu",
        "email": "ali.abu@gmail.com",
        "phone": "0125564423"
      }
    ]
  }
}
```
- **API Response in Postman**
<img width="1095" height="721" alt="image" src="https://github.com/user-attachments/assets/0b50968c-a27d-482b-8cb6-f639eb548b65" />

---

## 📸 Screenshots
- **Login Page**
<img width="661" height="570" alt="image" src="https://github.com/user-attachments/assets/2d20d45e-9f85-4550-be61-bc5d2243e669" />

- **Company Page**
<img width="1852" height="635" alt="image" src="https://github.com/user-attachments/assets/efe716e5-8ae3-4353-a524-c6fd76370e9c" />

- **Create Company Page**
<img width="716" height="658" alt="image" src="https://github.com/user-attachments/assets/01112e2a-4700-4c93-b176-05854a85ed79" />

- **Read Company Page**
<img width="1273" height="784" alt="image" src="https://github.com/user-attachments/assets/39cb2648-c90f-4a88-a52e-86ac3b7bfe88" />

- **Update Company Page**
<img width="1202" height="843" alt="image" src="https://github.com/user-attachments/assets/710a4b3f-620d-4cdf-9122-1a5cba7d3a39" />

- **Delete Company Page**
<img width="751" height="398" alt="image" src="https://github.com/user-attachments/assets/96c78f03-144f-432a-822e-a5c14c47b27e" />

- **Create Company Success Alert Message**
<img width="1845" height="536" alt="image" src="https://github.com/user-attachments/assets/23409024-a91a-4d90-bf2f-12def48575eb" />

- **Update Company Success Alert Message**
<img width="1850" height="329" alt="image" src="https://github.com/user-attachments/assets/ced4c7a8-9fc9-41f6-a301-20629647d97d" />

- **Delete Success Alert Message**
<img width="1840" height="318" alt="image" src="https://github.com/user-attachments/assets/b6a13e99-f0d4-46c9-81b7-cdf135d124b4" />

- **Pagination Company Page**
<img width="1878" height="255" alt="image" src="https://github.com/user-attachments/assets/774ebed5-41ff-4d43-87a0-39c1803d9bee" />

- **Employee Page**
<img width="1845" height="394" alt="image" src="https://github.com/user-attachments/assets/b7017a1b-0f6f-4c15-9c64-0fab868ef5b9" />

- **Create Employee Page**
<img width="1217" height="824" alt="image" src="https://github.com/user-attachments/assets/22d8be99-7cf1-4989-80bb-b229cc03869e" />

- **Read Employee Page**
<img width="1235" height="690" alt="image" src="https://github.com/user-attachments/assets/0969d756-73d7-4b60-a201-fb132c9f9603" />

- **Update Employee Page**
<img width="1232" height="827" alt="image" src="https://github.com/user-attachments/assets/33071f28-baf8-4afd-8c9a-ad699f3040fa" />

- **Delete Employee Page**
<img width="622" height="223" alt="image" src="https://github.com/user-attachments/assets/39c14156-38bb-4326-b8be-8007fed97646" />

- **Create Employee Success Alert Message**
<img width="1866" height="259" alt="image" src="https://github.com/user-attachments/assets/2b781243-2581-459c-b94b-99797a2ab8f9" />

- **Update Employee Success Alert Message**
<img width="1867" height="259" alt="image" src="https://github.com/user-attachments/assets/433ff63d-c1d6-4a83-9760-a3355dde8a05" />

- **Delete Employee Success Alert Message**
<img width="1871" height="261" alt="image" src="https://github.com/user-attachments/assets/30e64b92-86cc-4045-8b04-142b8a24ed5f" />

- **Pagination Employee Page**
<img width="1871" height="131" alt="image" src="https://github.com/user-attachments/assets/5674811f-e941-4698-beb6-110c9b33152f" />
