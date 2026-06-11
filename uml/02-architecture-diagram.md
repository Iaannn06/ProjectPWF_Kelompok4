# Architecture Diagram - Toko App

```mermaid
graph TB
    subgraph Client["🖥️ Client Layer"]
        Browser["Web Browser"]
        CSS["CSS / JavaScript"]
    end
    
    subgraph Web["🌐 Web Server Layer - Laravel"]
        Router["Router<br/>routes/web.php"]
        Middleware["Middleware<br/>Authentication<br/>Revalidate"]
    end
    
    subgraph Controller["🎮 Controller Layer"]
        HomeCtrl["HomeController<br/>- index<br/>- produk<br/>- kategori<br/>- search"]
        AdminCtrl["AdminController<br/>- dashboard<br/>- CRUD Produk<br/>- CRUD Kategori<br/>- CRUD Profil"]
    end
    
    subgraph Business["💼 Business Logic Layer"]
        Model["🗂️ Models<br/>- User<br/>- Produk<br/>- Kategori"]
        Service["🔧 Services<br/>(Future Implementation)"]
    end
    
    subgraph Data["🗄️ Data Access Layer"]
        Eloquent["Eloquent ORM"]
        Migration["Database Migrations"]
    end
    
    subgraph Database["📊 Database Layer"]
        MySQL["MySQL Database<br/>- users<br/>- produk<br/>- kategori<br/>- password_resets<br/>- personal_access_tokens"]
    end
    
    subgraph View["👁️ Presentation Layer"]
        Blade["Blade Templates<br/>- home.blade.php<br/>- welcome.blade.php"]
        Assets["📦 Assets<br/>- CSS<br/>- Images<br/>- JS"]
    end
    
    Client -->|HTTP Request| Router
    Router -->|Route Matching| Middleware
    Middleware -->|Authenticated| Controller
    Controller -->|Business Logic| Business
    Business -->|Query| Data
    Data -->|SQL| Database
    Database -->|Data| Data
    Data -->|Results| Business
    Business -->|Returns| Controller
    Controller -->|Data| View
    View -->|Render| Blade
    Blade -->|HTML + Assets| Assets
    Assets -->|Response| Client
```

## Layer Descriptions:

### 1. **Client Layer**
- Web browser sebagai interface pengguna
- CSS dan JavaScript untuk interaktivitas

### 2. **Web Server Layer (Laravel Framework)**
- Router: Menentukan rute URL ke controller
- Middleware: Validasi autentikasi dan revalidasi request

### 3. **Controller Layer**
- **HomeController**: Menangani request publik (home, browse, search)
- **AdminController**: Menangani request admin (CRUD operations)

### 4. **Business Logic Layer**
- **Models**: Representasi data dengan validasi bisnis
  - User: Data pengguna
  - Produk: Data produk dengan soft delete
  - Kategori: Data kategori dengan soft delete
- **Services**: Untuk future implementation logika bisnis kompleks

### 5. **Data Access Layer**
- **Eloquent ORM**: Abstraksi database queries
- **Migrations**: Versionning database schema

### 6. **Database Layer**
- MySQL sebagai storage utama
- Tabel: users, produk, kategori, password_resets, personal_access_tokens

### 7. **Presentation Layer**
- Blade Templates: Template engine Laravel
- Assets: CSS, images, JavaScript files
