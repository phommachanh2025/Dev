# 🏭 Warehouse Management Module - Complete Plan
## ແຜນການສ້າງໂມດູນ Warehouse ສຳລັບ ERP Khamphay

**Date:** January 12, 2026
**Status:** 📋 Planning & Initial Setup
**Priority:** 🟢 NEW MODULE

---

## 📊 ພາບລວມ (Overview)

ໂມດູນ **Warehouse Management (ການຄຸ້ມຄອງສາງສິນຄ້າ)** ແມ່ນລະບົບຄຸ້ມຄອງສາງ, ສິນຄ້າຄົງຄັງ, ການເຄື່ອນໄຫວສິນຄ້າ, ແລະ ການປັບຍອດ ທີ່ເຊື່ອມຕໍ່ກັບໂມດູນອື່ນໆໃນລະບົບ ERP.

### ຄວາມສາມາດຫຼັກ:
1. ✅ ຄຸ້ມຄອງສາງຫຼາຍແຫ່ງ
2. ✅ ຕິດຕາມສິນຄ້າຄົງຄັງ (Inventory)
3. ✅ ການເຄື່ອນໄຫວສິນຄ້າ (Stock Movement)
4. ✅ ປັບຍອດສິນຄ້າ (Stock Adjustment)
5. ✅ ເຊື່ອມຕໍ່ກັບ Purchase Orders
6. ✅ ເຊື່ອມຕໍ່ກັບ Assets
7. ✅ ລາຍງານສິນຄ້າ

---

## 🗄️ Database Structure

### 1. Warehouses Table (ສາງ)

```sql
warehouses:
- id
- code (unique) - ລະຫັດສາງ (WH0001, WH0002)
- name - ຊື່ສາງ
- name_lo - ຊື່ພາສາລາວ
- description - ລາຍລະອຽດ
- type - ປະເພດ (main, branch, transit, returns)
- address - ທີ່ຢູ່
- province - ແຂວງ
- district - ເມືອງ
- phone - ເບີໂທ
- email - ອີເມລ
- manager_id (FK users) - ຜູ້ຈັດການສາງ
- total_capacity - ພື້ນທີ່ທັງໝົດ (m²)
- used_capacity - ພື້ນທີ່ໃຊ້ໄປແລ້ວ
- status - ສະຖານະ (active, inactive, maintenance)
- is_main - ສາງຫຼັກບໍ່
- operating_hours (JSON) - ເວລາເຮັດວຽກ
- timestamps
- soft_deletes

Indexes: code, status, type
```

### 2. Warehouse Locations Table (ຕຳແໜ່ງພາຍໃນສາງ)

```sql
warehouse_locations:
- id
- warehouse_id (FK warehouses)
- code - ລະຫັດຕຳແໜ່ງ (A-01-01)
- name - ຊື່ຕຳແໜ່ງ
- zone - ເຂດ (A, B, C)
- aisle - ແຖວ (01, 02)
- rack - ຊັ້ນ (01, 02)
- level - ລະດັບ (01, 02)
- capacity - ຄວາມຈຸ
- current_stock - ສິນຄ້າປັດຈຸບັນ
- status - ສະຖານະ (available, full, reserved, maintenance)
- is_pickable - ເອົາສິນຄ້າອອກໄດ້ບໍ່
- timestamps

Indexes: warehouse_id, code, status
```

### 3. Inventories Table (ສິນຄ້າຄົງຄັງ)

```sql
inventories:
- id
- warehouse_id (FK warehouses)
- location_id (FK warehouse_locations) - nullable
- product_code - ລະຫັດສິນຄ້າ/ຊັບສິນ
- product_type - ປະເພດ (asset, material, product)
- product_id - ID ຂອງສິນຄ້າ
- quantity - ຈຳນວນ
- unit - ຫົວໜ່ວຍ
- unit_cost - ລາຄາຕໍ່ຫົວໜ່ວຍ
- total_value - ມູນຄ່າລວມ
- min_stock_level - ລະດັບຕ່ຳສຸດ
- max_stock_level - ລະດັບສູງສຸດ
- reorder_point - ຈຸດສັ່ງຊື້ໃໝ່
- batch_number - ເລກ Batch
- serial_numbers (JSON) - ເລກ Serial (ຖ້າມີ)
- expiry_date - ວັນໝົດອາຍຸ
- status - ສະຖານະ (available, reserved, damaged, expired)
- last_count_date - ວັນນັບຄັ້ງສຸດທ້າຍ
- last_movement_date - ວັນເຄື່ອນໄຫວຄັ້ງສຸດທ້າຍ
- timestamps

Indexes: warehouse_id, product_code, product_type, status, expiry_date
Unique: warehouse_id + product_code + batch_number
```

### 4. Stock Movements Table (ການເຄື່ອນໄຫວສິນຄ້າ)

```sql
stock_movements:
- id
- movement_type - ປະເພດ (in, out, transfer, return, adjustment)
- reference_type - ອ້າງອິງຈາກ (purchase_order, asset_assignment, adjustment)
- reference_id - ID ອ້າງອິງ
- from_warehouse_id (FK warehouses) - ສາງຕົ້ນທາງ
- to_warehouse_id (FK warehouses) - ສາງປາຍທາງ
- from_location_id (FK warehouse_locations)
- to_location_id (FK warehouse_locations)
- inventory_id (FK inventories)
- product_code
- product_type
- product_id
- quantity - ຈຳນວນ
- unit
- unit_cost
- total_value
- batch_number
- reason - ເຫດຜົນ
- notes - ໝາຍເຫດ
- requested_by (FK users)
- approved_by (FK users)
- executed_by (FK users)
- status - ສະຖານະ (pending, approved, in_transit, completed, cancelled)
- movement_date - ວັນທີ່ເຄື່ອນໄຫວ
- approved_at
- completed_at
- timestamps

Indexes: movement_type, status, from_warehouse_id, to_warehouse_id,
         reference_type, reference_id, movement_date
```

### 5. Stock Adjustments Table (ການປັບຍອດສິນຄ້າ)

```sql
stock_adjustments:
- id
- adjustment_number - ເລກທີ່ (ADJ-2026-001)
- warehouse_id (FK warehouses)
- location_id (FK warehouse_locations)
- inventory_id (FK inventories)
- product_code
- adjustment_type - ປະເພດ (count, damage, expiry, loss, found, correction)
- quantity_before - ຈຳນວນກ່ອນ
- quantity_adjusted - ຈຳນວນປັບ (+/-)
- quantity_after - ຈຳນວນຫຼັງ
- value_before
- value_adjusted
- value_after
- reason - ເຫດຜົນ
- notes
- supporting_documents (JSON) - ເອກະສານປະກອບ
- adjusted_by (FK users)
- approved_by (FK users)
- status - ສະຖານະ (pending, approved, rejected)
- adjustment_date
- approved_at
- timestamps

Indexes: adjustment_number, warehouse_id, status, adjustment_date
```

---

## 🔗 Relationships (ຄວາມສຳພັນກັບໂມດູນອື່ນ)

### 1. ກັບ Users Module
```php
// Warehouse belongsTo User (manager)
Warehouse::belongsTo(User::class, 'manager_id')

// StockMovement belongsTo User (requested_by, approved_by, executed_by)
StockMovement::belongsTo(User::class, 'requested_by')
```

### 2. ກັບ Assets Module
```php
// Inventory morphTo Asset
Inventory::where('product_type', 'asset')
    ->where('product_id', $asset->id)

// Asset ສາມາດເກັບໃນສາງໄດ້
Asset::hasMany(Inventory::class, 'product_id')
    ->where('product_type', 'asset')
```

### 3. ກັບ Purchase Orders Module
```php
// StockMovement belongsTo PurchaseOrder
StockMovement::where('reference_type', 'purchase_order')
    ->where('reference_id', $purchaseOrder->id)

// PurchaseOrder ສ້າງ Stock Movement ເມື່ອຮັບສິນຄ້າ
PurchaseOrder::hasMany(StockMovement::class, 'reference_id')
    ->where('reference_type', 'purchase_order')
```

### 4. ກັບ Employees Module
```php
// ພະນັກງານສາງ
Warehouse::belongsTo(User::class, 'manager_id')

// ການເຄື່ອນໄຫວໂດຍພະນັກງານ
StockMovement::belongsTo(User::class, 'executed_by')
```

### 5. ກັບ Suppliers Module
```php
// ສິນຄ້າຈາກ Supplier
Inventory::hasManyThrough(Supplier, PurchaseOrder)
```

---

## 🎯 Features & Functionality

### 1. Warehouse Management (ຄຸ້ມຄອງສາງ)

**CRUD Operations:**
- ✅ ສ້າງສາງໃໝ່
- ✅ ແກ້ໄຂຂໍ້ມູນສາງ
- ✅ ລຶບສາງ (Soft Delete)
- ✅ ເບິ່ງລາຍລະອຽດສາງ
- ✅ ກຳນົດຕຳແໜ່ງພາຍໃນສາງ (Locations)

**Additional Features:**
- Dashboard ສາງ (ຈຳນວນສິນຄ້າ, ມູນຄ່າ, ພື້ນທີ່ໃຊ້)
- ກຳນົດຜູ້ຈັດການສາງ
- ສະຖານະສາງ (ເປີດ/ປິດ/ບຳລຸງຮັກສາ)
- ເວລາເຮັດວຽກສາງ

### 2. Inventory Management (ຄຸ້ມຄອງສິນຄ້າຄົງຄັງ)

**Features:**
- ✅ ລາຍການສິນຄ້າຄົງຄັງທຸກສາງ
- ✅ ຄົ້ນຫາສິນຄ້າ
- ✅ ກັ່ນຕອງຕາມສາງ, ປະເພດ, ສະຖານະ
- ✅ ແຈ້ງເຕືອນສິນຄ້າໃກ້ໝົດ (Reorder Point)
- ✅ ແຈ້ງເຕືອນສິນຄ້າໃກ້ໝົດອາຍຸ
- ✅ Batch & Serial Number Tracking
- ✅ Export ລາຍງານ Excel/PDF

**Inventory Actions:**
- Receive Stock (ຮັບສິນຄ້າ)
- Issue Stock (ອອກສິນຄ້າ)
- Transfer Stock (ໂອນຍ້າຍສິນຄ້າ)
- Reserve Stock (ຈອງສິນຄ້າ)
- Count Stock (ນັບສິນຄ້າ)

### 3. Stock Movement (ການເຄື່ອນໄຫວສິນຄ້າ)

**Movement Types:**
1. **IN (ເຂົ້າ):**
   - Purchase Receipt (ຮັບສິນຄ້າຈາກການສັ່ງຊື້)
   - Return from Customer
   - Transfer In
   - Adjustment (Found)

2. **OUT (ອອກ):**
   - Issue to Department
   - Assign to Employee
   - Transfer Out
   - Damage/Loss
   - Expired

3. **TRANSFER (ໂອນຍ້າຍ):**
   - Between Warehouses
   - Between Locations
   - Between Departments

**Workflow:**
1. Request Movement (ຂໍເຄື່ອນໄຫວ)
2. Approve Movement (ອະນຸມັດ)
3. Execute Movement (ປະຕິບັດ)
4. Complete Movement (ສຳເລັດ)

### 4. Stock Adjustment (ປັບຍອດ)

**Adjustment Types:**
- Physical Count (ນັບຈິງ)
- Damage (ເສຍຫາຍ)
- Expiry (ໝົດອາຍຸ)
- Loss/Theft (ສູນຫາຍ)
- Found (ພົບເພີ່ມ)
- Correction (ແກ້ໄຂຂໍ້ມູນ)

**Approval Workflow:**
- Requester ສ້າງການປັບຍອດ
- Manager ອະນຸມັດ
- System ອັບເດດ Inventory

### 5. Reports (ລາຍງານ)

**Available Reports:**
1. **Inventory Reports:**
   - Current Stock by Warehouse
   - Stock Valuation Report
   - Low Stock Report
   - Expiry Alert Report
   - Dead Stock Report

2. **Movement Reports:**
   - Stock Movement History
   - Transfer History
   - Receiving Report
   - Issuing Report

3. **Analysis Reports:**
   - Stock Turnover Rate
   - ABC Analysis
   - Warehouse Capacity Utilization
   - Cost Analysis

---

## 🎨 User Interface (Views)

### Warehouses Views

1. **warehouses/index.blade.php** - ລາຍການສາງທັງໝົດ
2. **warehouses/create.blade.php** - ສ້າງສາງໃໝ່
3. **warehouses/edit.blade.php** - ແກ້ໄຂສາງ
4. **warehouses/show.blade.php** - ລາຍລະອຽດສາງ
5. **warehouses/dashboard.blade.php** - Dashboard ສາງ

### Inventory Views

6. **inventory/index.blade.php** - ລາຍການສິນຄ້າຄົງຄັງ
7. **inventory/show.blade.php** - ລາຍລະອຽດສິນຄ້າ
8. **inventory/receive.blade.php** - ຮັບສິນຄ້າ
9. **inventory/issue.blade.php** - ອອກສິນຄ້າ
10. **inventory/transfer.blade.php** - ໂອນຍ້າຍສິນຄ້າ
11. **inventory/count.blade.php** - ນັບສິນຄ້າ

### Stock Movement Views

12. **stock-movements/index.blade.php** - ລາຍການເຄື່ອນໄຫວ
13. **stock-movements/create.blade.php** - ສ້າງການເຄື່ອນໄຫວ
14. **stock-movements/show.blade.php** - ລາຍລະອຽດ
15. **stock-movements/approve.blade.php** - ອະນຸມັດ

### Reports Views

16. **warehouse-reports/inventory.blade.php** - ລາຍງານສິນຄ້າ
17. **warehouse-reports/movements.blade.php** - ລາຍງານເຄື່ອນໄຫວ
18. **warehouse-reports/valuation.blade.php** - ມູນຄ່າສິນຄ້າ

---

## 🎮 Controllers

### 1. WarehouseController
```php
- index() - ລາຍການສາງ
- create() - ຟອມສ້າງ
- store() - ບັນທຶກ
- show($id) - ລາຍລະອຽດ
- edit($id) - ຟອມແກ້ໄຂ
- update($id) - ອັບເດດ
- destroy($id) - ລຶບ
- dashboard($id) - Dashboard ສາງ
```

### 2. WarehouseLocationController
```php
- index($warehouseId) - ລາຍການຕຳແໜ່ງ
- create($warehouseId) - ສ້າງຕຳແໜ່ງ
- store() - ບັນທຶກ
- update($id) - ອັບເດດ
- destroy($id) - ລຶບ
```

### 3. InventoryController
```php
- index() - ລາຍການສິນຄ້າ
- show($id) - ລາຍລະອຽດ
- receive() - ຮັບສິນຄ້າ
- issue() - ອອກສິນຄ້າ
- transfer() - ໂອນຍ້າຍ
- count() - ນັບສິນຄ້າ
- lowStock() - ສິນຄ້າໃກ້ໝົດ
- expiringSoon() - ໃກ້ໝົດອາຍຸ
- export() - Export
```

### 4. StockMovementController
```php
- index() - ລາຍການ
- create() - ສ້າງ
- store() - ບັນທຶກ
- show($id) - ລາຍລະອຽດ
- approve($id) - ອະນຸມັດ
- execute($id) - ປະຕິບັດ
- complete($id) - ສຳເລັດ
- cancel($id) - ຍົກເລີກ
```

### 5. StockAdjustmentController
```php
- index() - ລາຍການ
- create() - ສ້າງ
- store() - ບັນທຶກ
- show($id) - ລາຍລະອຽດ
- approve($id) - ອະນຸມັດ
- reject($id) - ປະຕິເສດ
```

### 6. WarehouseReportController
```php
- inventory() - ລາຍງານສິນຄ້າ
- movements() - ລາຍງານເຄື່ອນໄຫວ
- valuation() - ມູນຄ່າສິນຄ້າ
- lowStock() - ສິນຄ້າໃກ້ໝົດ
- expiry() - ໃກ້ໝົດອາຍຸ
- turnover() - อัตราหมุนเวียน
```

---

## 🔐 Policies & Permissions

### WarehousePolicy
```php
- viewAny() - view_warehouses
- view() - view_warehouses
- create() - create_warehouses
- update() - edit_warehouses
- delete() - delete_warehouses
- manage() - manage_warehouses
```

### InventoryPolicy
```php
- viewAny() - view_inventory
- view() - view_inventory
- receive() - receive_inventory
- issue() - issue_inventory
- transfer() - transfer_inventory
- adjust() - adjust_inventory
```

### StockMovementPolicy
```php
- viewAny() - view_stock_movements
- create() - create_stock_movements
- approve() - approve_stock_movements
- execute() - execute_stock_movements
```

---

## 📋 Routes

```php
// Warehouses
Route::resource('warehouses', WarehouseController::class);
Route::get('warehouses/{warehouse}/dashboard', [WarehouseController::class, 'dashboard']);

// Warehouse Locations
Route::get('warehouses/{warehouse}/locations', [WarehouseLocationController::class, 'index']);
Route::post('warehouses/{warehouse}/locations', [WarehouseLocationController::class, 'store']);

// Inventory
Route::resource('inventory', InventoryController::class)->only(['index', 'show']);
Route::get('inventory/low-stock', [InventoryController::class, 'lowStock']);
Route::get('inventory/expiring-soon', [InventoryController::class, 'expiringSoon']);
Route::post('inventory/receive', [InventoryController::class, 'receive']);
Route::post('inventory/issue', [InventoryController::class, 'issue']);
Route::post('inventory/transfer', [InventoryController::class, 'transfer']);
Route::post('inventory/count', [InventoryController::class, 'count']);

// Stock Movements
Route::resource('stock-movements', StockMovementController::class);
Route::post('stock-movements/{movement}/approve', [StockMovementController::class, 'approve']);
Route::post('stock-movements/{movement}/execute', [StockMovementController::class, 'execute']);
Route::post('stock-movements/{movement}/complete', [StockMovementController::class, 'complete']);

// Stock Adjustments
Route::resource('stock-adjustments', StockAdjustmentController::class);
Route::post('stock-adjustments/{adjustment}/approve', [StockAdjustmentController::class, 'approve']);

// Reports
Route::get('warehouse-reports/inventory', [WarehouseReportController::class, 'inventory']);
Route::get('warehouse-reports/movements', [WarehouseReportController::class, 'movements']);
Route::get('warehouse-reports/valuation', [WarehouseReportController::class, 'valuation']);
```

---

## 🔄 Integration Points

### 1. Purchase Order Integration
```php
// ເມື່ອ Purchase Order ຖືກອະນຸມັດ
PurchaseOrder::approved() -> Create Pending Stock Movement

// ເມື່ອຮັບສິນຄ້າ
receive() -> Create Stock Movement (IN)
         -> Update Inventory
         -> Update Purchase Order Status
```

### 2. Asset Integration
```php
// ເມື່ອ Asset ເຂົ້າສາງ
Asset::created() -> Create Inventory Entry
                 -> Set Location

// ເມື່ອມອບໝາຍ Asset ໃຫ້ພະນັກງານ
Asset::assigned() -> Create Stock Movement (OUT)
                  -> Update Inventory
                  -> Update Asset Location
```

### 3. Supplier Integration
```php
// ຕິດຕາມສິນຄ້າຈາກ Supplier
Inventory::fromSupplier($supplierId)
```

---

## 📊 Sample Data

### Warehouses
```
WH0001 - Main Warehouse - Vientiane Capital
WH0002 - Branch Warehouse - Luang Prabang
WH0003 - Transit Warehouse - Savannakhet
WH0004 - Returns Warehouse - Vientiane
```

### Inventory Example
```
Product: Computer Dell Latitude 5520
Warehouse: WH0001 (Main)
Location: A-01-01
Quantity: 50 units
Unit Cost: 15,000,000 LAK
Total Value: 750,000,000 LAK
Min Stock: 10 units
Reorder Point: 20 units
Status: Available
```

---

## ⏱️ Development Timeline

### Phase 1 (Week 1): Database & Models
- ✅ Create migrations (ສຳເລັດແລ້ວ)
- ⏳ Create models with relationships
- ⏳ Create seeders
- ⏳ Run migrations

### Phase 2 (Week 2): Controllers & Policies
- ⏳ Create all controllers
- ⏳ Create policies
- ⏳ Setup routes
- ⏳ Add authorization checks

### Phase 3 (Week 3): Views & UI
- ⏳ Create all Blade views
- ⏳ Add Lao translations
- ⏳ Create forms
- ⏳ Add JavaScript interactions

### Phase 4 (Week 4): Integration & Testing
- ⏳ Integrate with Purchase Orders
- ⏳ Integrate with Assets
- ⏳ Test all workflows
- ⏳ Create reports

---

## 🎯 Success Metrics

- ✅ ສາມາດຄຸ້ມຄອງສາງຫຼາຍແຫ່ງໄດ້
- ✅ ຕິດຕາມສິນຄ້າແບບ Real-time
- ✅ ການເຄື່ອນໄຫວມີ Approval Workflow
- ✅ ເຊື່ອມຕໍ່ກັບໂມດູນອື່ນສຳເລັດ
- ✅ ລາຍງານຄົບຖ້ວນ

---

## 📝 Next Steps

**ຕ້ອງການສືບຕໍ່ສ້າງບໍ່?**

ຖ້າຕ້ອງການສືບຕໍ່, ຂ້ອຍຈະສ້າງ:
1. ✅ Migrations ທັງໝົດ (ບາງສ່ວນສຳເລັດແລ້ວ)
2. ⏳ Models ພ້ອມ Relationships
3. ⏳ Controllers ທັງໝົດ
4. ⏳ Policies ທັງໝົດ
5. ⏳ Views ທັງໝົດ (18 views)
6. ⏳ Routes ແລະ Translations

**ເວລາປະມານ:** 3-4 ອາທິດ (ເຮັດຄົບ 100%)

---

**Document Version:** 1.0
**Status:** Planning Phase
**Created:** January 12, 2026

🤖 *Generated with [Claude Code](https://claude.com/claude-code)*
