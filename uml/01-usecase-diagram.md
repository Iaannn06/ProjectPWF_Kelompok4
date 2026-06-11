# Usecase Diagram - Toko App

```mermaid
graph TB
    Customer["👤 Customer/Guest"]
    Admin["👤 Admin"]
    
    System["Toko App System"]
    
    UC1["View Homepage"]
    UC2["Browse Products by Category"]
    UC3["Search Products"]
    UC4["View Product Details"]
    UC5["Login"]
    UC6["Manage Products"]
    UC7["Create Product"]
    UC8["Edit Product"]
    UC9["Delete Product"]
    UC10["Manage Categories"]
    UC11["Create Category"]
    UC12["Edit Category"]
    UC13["Delete Category"]
    UC14["Manage Profile"]
    UC15["Update Profile"]
    UC16["View Dashboard"]
    
    Customer -->|uses| UC1
    Customer -->|uses| UC2
    Customer -->|uses| UC3
    Customer -->|uses| UC4
    Customer -->|uses| UC5
    
    Admin -->|uses| UC5
    Admin -->|uses| UC16
    Admin -->|uses| UC6
    Admin -->|uses| UC10
    Admin -->|uses| UC14
    
    UC6 -.includes.-> UC7
    UC6 -.includes.-> UC8
    UC6 -.includes.-> UC9
    
    UC10 -.includes.-> UC11
    UC10 -.includes.-> UC12
    UC10 -.includes.-> UC13
    
    UC14 -.includes.-> UC15
```

## Aktor:
- **Customer/Guest**: User publik yang dapat melihat dan mencari produk
- **Admin**: User terautentikasi yang dapat mengelola produk, kategori, dan profil

## Use Cases:

### Customer Use Cases:
1. **View Homepage** - Melihat halaman utama dengan daftar produk
2. **Browse Products by Category** - Menelusuri produk berdasarkan kategori
3. **Search Products** - Mencari produk menggunakan fitur pencarian
4. **View Product Details** - Melihat detail lengkap produk
5. **Login** - Masuk ke sistem sebagai admin

### Admin Use Cases:
1. **View Dashboard** - Melihat dashboard admin
2. **Manage Products** - Kelola produk (termasuk CRUD)
   - Create Product
   - Edit Product
   - Delete Product
3. **Manage Categories** - Kelola kategori (termasuk CRUD)
   - Create Category
   - Edit Category
   - Delete Category
4. **Manage Profile** - Kelola profil
   - Update Profile
