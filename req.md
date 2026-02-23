Build a modular Laravel-based Point of Sale (POS) system for an electronics shop that sells:

- Mobile phones
- Phone accessories
- Airtime (digital product)

System Requirements:

1. Architecture
- Use Laravel 11
- Follow clean modular architecture
- Use service layer pattern
- Use repository pattern
- Implement SOLID principles
- Use MySQL database
- Use RESTful resource controllers

2. Authentication & Authorization
- Use Laravel Breeze or Jetstream
- Implement role-based access control using spatie/laravel-permission
- Roles:
    - Admin
    - Manager
    - Cashier
    - Inventory Clerk
- Permissions must be granular (e.g., create sale, refund sale, manage stock, manage categories)

3. Category System (Dynamic Nested Categories)
- Create a self-referencing categories table:
    - id
    - name
    - parent_id (nullable, foreign key to categories.id)
- Allow infinite nesting (nth-level subcategories)
- Implement Eloquent relationships:
    - parent()
    - children()

4. Product Module
- Products belong to categories
- Products may have:
    - SKU
    - Barcode
    - IMEI (for phones)
    - Cost price
    - Selling price
    - Quantity
    - Brand
- Support product variants (color, storage size)
- Airtime should be treated as a digital product (no stock deduction)

5. Inventory Module
- Stock in
- Stock out
- Supplier management
- Purchase orders
- Low stock alerts

6. Sales Module
- POS interface with cart system
- Multiple payment methods:
    - Cash
    - M-Pesa
    - Card
- Discount handling (percentage & fixed)
- Receipt generation (PDF)
- Sale refunds
- Return handling

7. Reporting
- Daily sales report
- Product performance report
- Profit margin calculation
- Stock valuation report
- Airtime commission report

8. Code Requirements
- Use Form Requests for validation
- Use Policies for authorization
- Use database transactions for sales
- Write migration files
- Write seeders for roles and permissions
- Follow best Laravel practices

Output:
- Migration files
- Models with relationships
- Controllers
- Example routes
- Database schema design
- Folder/module structure