# Dokumentasi REST API CodeIgniter 4

Base URL: `http://localhost:8080/api/v1`

## Format Respons
Semua respons yang berhasil dan gagal mengikuti format JSON yang ketat:
```json
{
  "success": true,
  "message": "string",
  "data": {}
}
```

### Daftar Status Code (HTTP Response Codes)
Berikut adalah daftar kode status HTTP yang mungkin dikembalikan oleh API ini:

| Code | Keterangan | Penjelasan |
|------|------------|------------|
| `200` | Success | Permintaan berhasil diproses (untuk GET, PUT, PATCH, DELETE). |
| `201` | Created | Data baru berhasil dibuat (untuk POST). |
| `400` | Validation Error | Gagal validasi data atau payload input tidak sesuai. |
| `404` | Data Not Found | Data atau ID yang diminta tidak ditemukan. |
| `500` | Internal Server Error | Terjadi kesalahan internal pada server saat memproses permintaan. |

---

## 1. Pengguna (Users)

### Dapatkan Semua Pengguna
- **Metode:** `GET`
- **Endpoint:** `/users`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Users retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "created_at": "2026-06-09 10:00:00",
      "updated_at": "2026-06-09 10:00:00"
    }
  ]
}
```

### Dapatkan Satu Pengguna
- **Metode:** `GET`
- **Endpoint:** `/users/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "User retrieved successfully",
  "data": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "created_at": "2026-06-09 10:00:00",
    "updated_at": "2026-06-09 10:00:00"
  }
}
```

### Buat Pengguna
- **Metode:** `POST`
- **Endpoint:** `/users`
- **Payload:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "secretpassword"
}
```
- **Respons (201 Created):**
```json
{
  "success": true,
  "message": "User created successfully",
  "data": {
    "id": 3,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-06-09 10:05:00",
    "updated_at": "2026-06-09 10:05:00"
  }
}
```

### Perbarui Pengguna
- **Metode:** `PUT` atau `PATCH`
- **Endpoint:** `/users/{id}`
- **Payload:**
```json
{
  "name": "Jane Doe"
}
```
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "User updated successfully",
  "data": {
    "id": 3,
    "name": "Jane Doe",
    "email": "john@example.com",
    "created_at": "2026-06-09 10:05:00",
    "updated_at": "2026-06-09 10:10:00"
  }
}
```

### Hapus Pengguna
- **Metode:** `DELETE`
- **Endpoint:** `/users/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "User deleted successfully",
  "data": {}
}
```

---

## 2. Produk (Products)

### Dapatkan Semua Produk
- **Metode:** `GET`
- **Endpoint:** `/products`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Products retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Laptop Gaming Asus ROG",
      "description": "Laptop gaming dengan performa tinggi dan RTX 4080",
      "price": "25000000.00",
      "stock": 15,
      "created_at": "2026-06-09 10:00:00",
      "updated_at": "2026-06-09 10:00:00"
    }
  ]
}
```

### Dapatkan Satu Produk
- **Metode:** `GET`
- **Endpoint:** `/products/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Product retrieved successfully",
  "data": {
    "id": 1,
    "name": "Laptop Gaming Asus ROG",
    "description": "Laptop gaming dengan performa tinggi dan RTX 4080",
    "price": "25000000.00",
    "stock": 15,
    "created_at": "2026-06-09 10:00:00",
    "updated_at": "2026-06-09 10:00:00"
  }
}
```

### Buat Produk
- **Metode:** `POST`
- **Endpoint:** `/products`
- **Payload:**
```json
{
  "name": "Monitor LG",
  "description": "Monitor 4K",
  "price": "5000000",
  "stock": 20
}
```
- **Respons (201 Created):**
```json
{
  "success": true,
  "message": "Product created successfully",
  "data": {
    "id": 4,
    "name": "Monitor LG",
    "description": "Monitor 4K",
    "price": "5000000.00",
    "stock": 20,
    "created_at": "2026-06-09 10:15:00",
    "updated_at": "2026-06-09 10:15:00"
  }
}
```

### Perbarui Produk
- **Metode:** `PUT` atau `PATCH`
- **Endpoint:** `/products/{id}`
- **Payload:**
```json
{
  "price": "4500000"
}
```
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Product updated successfully",
  "data": {
    "id": 4,
    "name": "Monitor LG",
    "description": "Monitor 4K",
    "price": "4500000.00",
    "stock": 20,
    "created_at": "2026-06-09 10:15:00",
    "updated_at": "2026-06-09 10:20:00"
  }
}
```

### Hapus Produk
- **Metode:** `DELETE`
- **Endpoint:** `/products/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Product deleted successfully",
  "data": {}
}
```

---

## 3. Pesanan (Orders)

### Dapatkan Semua Pesanan
- **Metode:** `GET`
- **Endpoint:** `/orders`
- **Catatan:** Mengembalikan pesanan beserta item terkaitnya.
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Orders retrieved successfully",
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "status": "pending",
      "total_amount": "26500000.00",
      "created_at": "2026-06-09 10:00:00",
      "updated_at": "2026-06-09 10:00:00",
      "items": [
        {
          "id": 1,
          "order_id": 1,
          "product_id": 1,
          "quantity": 1,
          "price": "25000000.00",
          "created_at": "2026-06-09 10:00:00",
          "updated_at": "2026-06-09 10:00:00"
        }
      ]
    }
  ]
}
```

### Dapatkan Satu Pesanan
- **Metode:** `GET`
- **Endpoint:** `/orders/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Order retrieved successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "status": "pending",
    "total_amount": "26500000.00",
    "created_at": "2026-06-09 10:00:00",
    "updated_at": "2026-06-09 10:00:00",
    "items": [
      {
        "id": 1,
        "order_id": 1,
        "product_id": 1,
        "quantity": 1,
        "price": "25000000.00",
        "created_at": "2026-06-09 10:00:00",
        "updated_at": "2026-06-09 10:00:00"
      }
    ]
  }
}
```

### Buat Pesanan
- **Metode:** `POST`
- **Endpoint:** `/orders`
- **Payload:**
```json
{
  "user_id": 1,
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    }
  ]
}
```
- **Catatan:** Membuat pesanan akan secara otomatis menghitung jumlah total berdasarkan harga produk saat ini dan mengurangi jumlah pesanan dari stok produk. Proses akan gagal jika stok tidak mencukupi.
- **Respons (201 Created):**
```json
{
  "success": true,
  "message": "Order created successfully",
  "data": {
    "id": 2,
    "user_id": 1,
    "status": "pending",
    "total_amount": "50000000.00",
    "created_at": "2026-06-09 10:30:00",
    "updated_at": "2026-06-09 10:30:00",
    "items": [
      {
        "id": 3,
        "order_id": 2,
        "product_id": 1,
        "quantity": 2,
        "price": "25000000.00",
        "created_at": "2026-06-09 10:30:00",
        "updated_at": "2026-06-09 10:30:00"
      }
    ]
  }
}
```

### Perbarui Status Pesanan
- **Metode:** `PUT` atau `PATCH`
- **Endpoint:** `/orders/{id}`
- **Payload:**
```json
{
  "status": "completed"
}
```
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Order updated successfully",
  "data": {
    "id": 2,
    "user_id": 1,
    "status": "completed",
    "total_amount": "50000000.00",
    "created_at": "2026-06-09 10:30:00",
    "updated_at": "2026-06-09 10:35:00"
  }
}
```

### Hapus Pesanan
- **Metode:** `DELETE`
- **Endpoint:** `/orders/{id}`
- **Respons (200 OK):**
```json
{
  "success": true,
  "message": "Order deleted successfully",
  "data": {}
}
```

## Relasi Database

- Satu User dapat memiliki banyak Order.
- Satu Order dapat memiliki banyak Order Item.
- Satu Product dapat muncul di banyak Order Item.
- Total Order dihitung otomatis dari harga Product saat Order dibuat.
- Stock Product akan berkurang otomatis ketika Order berhasil dibuat.