# Database Entity-Relationship Diagram - Toko App

```mermaid
erDiagram
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : generates
    USERS ||--o{ PASSWORD_RESETS : requests
    KATEGORI ||--o{ PRODUK : contains
    FAILED_JOBS ||--o{ FAILED_JOBS : internal

    USERS {
        int id PK
        string name
        string email UK
        string phone
        string address
        string password
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    KATEGORI {
        int id PK
        string nama_kategori
        timestamp deleted_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PRODUK {
        int id PK
        int id_kategori FK
        string gambar
        string nama_produk
        text deskripsi
        decimal harga_jual
        timestamp deleted_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PERSONAL_ACCESS_TOKENS {
        int id PK
        int tokenable_id FK
        string tokenable_type
        string name
        string token UK
        text abilities
        timestamp last_used_at "nullable"
        timestamp expires_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PASSWORD_RESETS {
        string email PK
        string token
        timestamp created_at
    }

    FAILED_JOBS {
        int id PK
        string uuid UK
        string connection
        string queue
        text payload
        text exception
        timestamp failed_at
    }
```

## Table Descriptions:

### **users**
- **Primary Key**: id
- **Unique Key**: email
- Menyimpan data pengguna (admin)
- Includes: nama, email, phone, address, password
- Timestamps: created_at, updated_at

### **kategori**
- **Primary Key**: id
- Menyimpan kategori produk
- Includes: nama_kategori
- Soft Delete: deleted_at (nullable)
- Timestamps: created_at, updated_at

### **produk**
- **Primary Key**: id
- **Foreign Key**: id_kategori (references kategori.id)
- Menyimpan data produk
- Includes: gambar, nama_produk, deskripsi, harga_jual
- Soft Delete: deleted_at (nullable)
- Timestamps: created_at, updated_at

### **personal_access_tokens**
- **Primary Key**: id
- **Foreign Key**: tokenable_id (references users.id)
- Menyimpan API tokens untuk Laravel Sanctum
- Includes: name, token, abilities, expires_at
- Used for: API authentication

### **password_resets**
- **Primary Key**: email
- Temporary table untuk password reset functionality
- Includes: email, token, created_at

### **failed_jobs**
- **Primary Key**: id
- **Unique Key**: uuid
- Menyimpan log job yang gagal
- Used for: Queue system logging

## Relationships:

1. **Users ↔ Personal Access Tokens** (1:N)
   - One user dapat memiliki banyak API tokens
   - Foreign key: tokenable_id

2. **Users ↔ Password Resets** (1:N)
   - One user dapat meminta multiple password resets
   - Foreign key: email

3. **Kategori ↔ Produk** (1:N)
   - One kategori dapat memiliki banyak produk
   - Foreign key: id_kategori

## Key Features:

- **Soft Delete**: Kategori dan Produk menggunakan soft delete (`deleted_at`)
- **Timestamps**: Semua table mencatat kapan data dibuat/diupdate
- **Unique Constraints**: email (users), token (personal_access_tokens), uuid (failed_jobs)
- **API Authentication**: Menggunakan Laravel Sanctum via personal_access_tokens
- **Password Reset**: Temporary table untuk proses reset password
