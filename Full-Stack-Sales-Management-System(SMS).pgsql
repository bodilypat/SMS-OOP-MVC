sales-management-system/
│
├── frontend/
│   │
│   ├── index.html
│   ├── login.html
│   ├── register.html
│   │
│   ├── dashboard.html
│   ├── customers.html
│   ├── products.html
│   ├── categories.html
│   ├── suppliers.html
│   ├── sales.html
│   ├── sales-details.html
│   ├── invoices.html
│   ├── payments.html
│   ├── purchases.html
│   ├── inventory.html
│   ├── employees.html
│   ├── users.html
│   ├── reports.html
│   └── settings.html
│
│   ├── assets/
│   │   ├── images/
│   │   ├── icons/
│   │   └── fonts/
│   │
│   ├── css/
│   │   ├── style.css
│   │   ├── reset.css
│   │   ├── dashboard.css
│   │   ├── forms.css
│   │   ├── tables.css
│   │   ├── components.css
│   │   └── responsive.css
│   │
│   └── js/
│       ├── app.js
│       ├── config.js
│       ├── api.js
│       ├── auth.js
│       ├── dashboard.js
│       ├── customers.js
│       ├── products.js
│       ├── categories.js
│       ├── suppliers.js
│       ├── sales.js
│       ├── invoices.js
│       ├── payments.js
│       ├── purchases.js
│       ├── inventory.js
│       ├── employees.js
│       ├── reports.js
│       ├── users.js
│       └── validation.js
│
├── backend/
│   │
│   ├── config/
│   │   ├── database.php
│   │   ├── config.php
│   │   └── constants.php
│   │
│   ├── api/
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   ├── logout.php
│   │   │   └── me.php
│   │   │
│   │   ├── customers/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   └── delete.php
│   │   │
│   │   ├── products/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   └── delete.php
│   │   │
│   │   ├── categories/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   └── delete.php
│   │   │
│   │   ├── suppliers/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   └── delete.php
│   │   │
│   │   ├── sales/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   ├── delete.php
│   │   │   └── cancel.php
│   │   │
│   │   ├── invoices/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   ├── delete.php
│   │   │   └── download.php
│   │   │
│   │   ├── payments/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   ├── delete.php
│   │   │   ├── refund.php
│   │   │   └── summary.php
│   │   │
│   │   ├── purchases/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   ├── delete.php 
│   │   │   ├── receive.php 
│   │   │   ├── cancel.php
│   │   │   └── summary.php
│   │   │
│   │   ├── inventory/
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── summary.php
│   │   │   ├── movements.php
│   │   │   ├── adjust.php
│   │   │   ├── low-stock.php 
│   │   │   ├── stock-in.php 
│   │   │   ├── stock-out.php 
│   │   │   └── history.php 
│   │   │
│   │   ├── employees/
│   │   │   ├── create.php
│   │   │   ├── list.php
│   │   │   ├── get.php
│   │   │   ├── update.php
│   │   │   ├── delete.php 
│   │   │   ├── activate.php
│   │   │   ├── deactivate.php
│   │   │   ├── search.php
│   │   │   └── summary.php
│   │   │
│   │   └── reports/
│   │       ├── create.php
│   │       ├── list.php
│   │       ├── get.php
│   │       ├── update.php
│   │       └── delete.php
│   │
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── CustomerController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── SupplierController.php
│   │   ├── SalesController.php
│   │   ├── InvoiceController.php
│   │   ├── PaymentController.php
│   │   ├── PurchaseController.php
│   │   ├── InventoryController.php
│   │   ├── EmployeesController.php
│   │   ├── UserController.php
│   │   └── ReportController.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Customer.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Supplier.php
│   │   ├── Sale.php
│   │   ├── SaleItem.php
│   │   ├── Invoice.php
│   │   ├── Payment.php
│   │   ├── Purchase.php
│   │   ├── PurchaseItem.php
│   │   ├── Inventory.php
│   │   └── Employee.php
│   │
│   ├── services/
│   │   ├── AuthService.php
│   │   ├── CustomerService.php
│   │   ├── ProductService.php
│   │   ├── SalesService.php
│   │   ├── InvoiceService.php
│   │   ├── PaymentService.php
│   │   ├── PurchaseService.php
│   │   ├── InventoryService.php
│   │   └── ReportService.php
│   │
│   ├── middleware/
│   │   ├── auth.php
│   │   ├── role.php
│   │   ├── csrf.php
│   │   └── rate-limit.php
│   │
│   ├── helpers/
│   │   ├── response.php
│   │   ├── validator.php
│   │   ├── sanitization.php
│   │   ├── logger.php
│   │   └── pagination.php
│   │
│   ├── validators/
│   │   ├── CustomerValidator.php
│   │   ├── ProductValidator.php
│   │   ├── SalesValidator.php
│   │   └── PaymentValidator.php
│   │
│   └── routes/
│       └── api.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── storage/
│   ├── logs/
│   └── invoices/
│
├── tests/
│   ├── Unit/
│   └── Integration/
│
├── .gitignore
├── README.md
└── composer.json
