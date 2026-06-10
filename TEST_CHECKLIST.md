# Postman Test Checklist

Base URL
```http
http://localhost:8080/api/v1
```

---

## USERS

### 1. Create User
**Method:** `POST /users`
**Body:**
```json
{
  "name": "Udin Dwi Wahyudi",
  "email": "udin@example.com",
  "password": "password123"
}
```
**Expected:** `201 Created`

---

### 2. Get All Users
**Method:** `GET /users`
**Expected:** `200 OK`

---

### 3. Get User By ID
**Method:** `GET /users/1`
**Expected:** `200 OK`

---

### 4. Update User
**Method:** `PUT /users/1`
**Body:**
```json
{
  "name": "Udin Updated",
  "email": "udinupdated@example.com"
}
```
**Expected:** `200 OK`

---

### 5. Partial Update User
**Method:** `PATCH /users/1`
**Body:**
```json
{
  "name": "Udin Patch"
}
```
**Expected:** `200 OK`

---

### 6. Delete User
**Method:** `DELETE /users/1`
**Expected:** `200 OK`

---

## PRODUCTS

### 7. Create Product
**Method:** `POST /products`
**Body:**
```json
{
  "name": "Laptop ASUS ROG",
  "description": "Laptop Gaming",
  "price": 15000000,
  "stock": 10
}
```
**Expected:** `201 Created`

---

### 8. Create Product 2
**Method:** `POST /products`
**Body:**
```json
{
  "name": "Mechanical Keyboard",
  "description": "Keyboard RGB",
  "price": 1200000,
  "stock": 20
}
```
**Expected:** `201 Created`

---

### 9. Get All Products
**Method:** `GET /products`
**Expected:** `200 OK`

---

### 10. Get Product By ID
**Method:** `GET /products/1`
**Expected:** `200 OK`

---

### 11. Update Product
**Method:** `PUT /products/1`
**Body:**
```json
{
  "name": "Laptop ASUS ROG G16",
  "price": 16000000,
  "stock": 15
}
```
**Expected:** `200 OK`

---

### 12. Patch Product
**Method:** `PATCH /products/1`
**Body:**
```json
{
  "stock": 8
}
```
**Expected:** `200 OK`

---

### 13. Delete Product
**Method:** `DELETE /products/2`
**Expected:** `200 OK`

---

## ORDERS

Pastikan:
```text
User ID = 1
Product ID = 1
```
sudah ada.

---

### 14. Create Order
**Method:** `POST /orders`
**Body:**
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
**Expected:** `201 Created`

---

### 15. Create Order Multiple Items
**Method:** `POST /orders`
**Body:**
```json
{
  "user_id": 1,
  "items": [
    {
      "product_id": 1,
      "quantity": 1
    },
    {
      "product_id": 2,
      "quantity": 3
    }
  ]
}
```
**Expected:** `201 Created`

---

### 16. Get All Orders
**Method:** `GET /orders`
**Expected:** `200 OK`

---

### 17. Get Order By ID
**Method:** `GET /orders/1`
**Expected:** `200 OK`

---

### 18. Update Order Status
**Method:** `PUT /orders/1`
**Body:**
```json
{
  "status": "completed"
}
```
**Expected:** `200 OK`

---

### 19. Patch Order Status
**Method:** `PATCH /orders/1`
**Body:**
```json
{
  "status": "cancelled"
}
```
**Expected:** `200 OK`

---

### 20. Delete Order
**Method:** `DELETE /orders/1`
**Expected:** `200 OK`

---

## NEGATIVE TEST

### 21. User Tidak Ditemukan
**Method:** `GET /users/999`
**Expected:** `404 Not Found`

---

### 22. Product Tidak Ditemukan
**Method:** `GET /products/999`
**Expected:** `404 Not Found`

---

### 23. Order Tidak Ditemukan
**Method:** `GET /orders/999`
**Expected:** `404 Not Found`

---

### 24. Create User Tanpa Email
**Method:** `POST /users`
**Body:**
```json
{
  "name": "Test User"
}
```
**Expected:** `400 Bad Request`

---

### 25. Order Melebihi Stok
**Method:** `POST /orders`
**Body:**
```json
{
  "user_id": 1,
  "items": [
    {
      "product_id": 1,
      "quantity": 999
    }
  ]
}
```
**Expected:** `400 Bad Request`
