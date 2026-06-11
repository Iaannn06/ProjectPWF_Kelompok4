# Class Diagram - Toko App

```mermaid
classDiagram
    class User {
        - id: uint
        - name: string
        - email: string
        - phone: string
        - address: string
        - password: string
        - email_verified_at: datetime
        - remember_token: string
        - created_at: timestamp
        - updated_at: timestamp
        + __construct()
        + getAuthPassword(): string
        + getRememberTokenName(): string
    }
    
    class Kategori {
        - id: uint
        - nama_kategori: string
        - deleted_at: timestamp
        - created_at: timestamp
        - updated_at: timestamp
        + __construct()
        + restore(): bool
        + forceDelete(): bool
    }
    
    class Produk {
        - id: uint
        - id_kategori: uint
        - gambar: string
        - nama_produk: string
        - deskripsi: text
        - harga_jual: decimal
        - deleted_at: timestamp
        - created_at: timestamp
        - updated_at: timestamp
        + __construct()
        + getKategori(): Kategori
        + restore(): bool
        + forceDelete(): bool
    }
    
    class HomeController {
        + index(): View
        + produk(category: string): View
        + kategori(category: string): View
        + search(query: string): View
        + redir_admin(): RedirectResponse
    }
    
    class AdminController {
        + index(): View
        + produk(): View
        + delete_produk(id: uint): RedirectResponse
        + edit_produk(request: Request): View
        + create_produk(request: Request): RedirectResponse
        + update_produk(request: Request): RedirectResponse
        + kategori(): View
        + delete_kategori(id: uint): RedirectResponse
        + create_kategori(request: Request): RedirectResponse
        + update_kategori(request: Request): RedirectResponse
        + profil(): View
        + update_profil(request: Request): RedirectResponse
    }
    
    class Controller {
        <<abstract>>
        # middleware: array
        # baseClass: string
    }
    
    class Model {
        <<abstract>>
        # fillable: array
        # hidden: array
        + save(): bool
        + delete(): bool
        + update(array): bool
        + find(id): Model
        + all(): Collection
    }

    Produk --|> Model
    Kategori --|> Model
    User --|> Model
    
    HomeController --|> Controller
    AdminController --|> Controller
    
    Produk --> Kategori : has foreign key
    
    Model <|-- SoftDeletes : uses
    
    class SoftDeletes {
        <<trait>>
        - deleted_at: timestamp
        + restore(): bool
        + forceDelete(): bool
        + onlyTrashed(): Builder
        + withTrashed(): Builder
    }
```

## Model Details:

### **User Model**
- Extends: `Authenticatable` (Laravel Auth)
- Traits: `HasApiTokens`, `HasFactory`, `Notifiable`
- Attributes:
  - name: Nama lengkap user
  - email: Email unik untuk login
  - phone: Nomor telepon
  - address: Alamat lengkap
  - password: Password ter-hash
  - email_verified_at: Timestamp verifikasi email
  - remember_token: Token untuk "Remember Me"

### **Kategori Model**
- Extends: `Model`
- Traits: `HasFactory`, `SoftDeletes`
- Attributes:
  - nama_kategori: Nama kategori produk
  - deleted_at: Timestamp soft delete
- Relationships:
  - HasMany: Produk (one-to-many)

### **Produk Model**
- Extends: `Model`
- Traits: `HasFactory`, `SoftDeletes`
- Attributes:
  - id_kategori: Foreign key ke Kategori
  - gambar: Path ke file gambar
  - nama_produk: Nama produk
  - deskripsi: Deskripsi lengkap produk
  - harga_jual: Harga jual produk (decimal)
  - deleted_at: Timestamp soft delete
- Relationships:
  - BelongsTo: Kategori (many-to-one)

### **HomeController**
- Menangani akses publik
- Methods:
  - `index()`: Tampilkan homepage
  - `produk()`: Tampilkan produk per kategori
  - `kategori()`: Filter berdasarkan kategori
  - `search()`: Cari produk
  - `redir_admin()`: Redirect ke dashboard admin

### **AdminController**
- Menangani fitur admin (protected by middleware)
- Methods untuk Produk: CRUD operations
- Methods untuk Kategori: CRUD operations
- Methods untuk Profil: View & Update

## Relationships:

```
User (1) ----< (many) Personal Access Tokens
Kategori (1) ----< (many) Produk
Produk (many) ----> (1) Kategori
```

## Traits Used:

1. **SoftDeletes**: Implementasi soft delete (logical delete)
   - `deleted_at` timestamp
   - `restore()`: Restore data yang dihapus
   - `forceDelete()`: Hapus permanen dari database
   - `onlyTrashed()`: Query hanya data yang dihapus
   - `withTrashed()`: Query termasuk data yang dihapus

2. **HasFactory**: Support untuk database factory/seeding

3. **HasApiTokens**: Support untuk API authentication dengan Sanctum

4. **Notifiable**: Support untuk sending notifications
