# Menu Management System - Layer Architecture

## Cấu trúc dự án

Dự án sử dụng kiến trúc phân lớp (Layer Architecture) với mô hình: **Controller -> Service -> Repository**

```
app/
├── Http/
│   └── Controllers/
│       └── MenuController.php          # Controller layer - xử lý HTTP requests
├── Services/
│   └── MenuService.php                 # Service layer - business logic
├── Repositories/
│   ├── BaseRepository.php              # Base repository với các phương thức chung
│   └── MenuRepository.php              # Menu repository - truy xuất dữ liệu
└── Models/
    ├── Menu.php                        # Menu model
    └── MenuItem.php                    # MenuItem model
```

## Chi tiết các Layer

### 1. Repository Layer (Data Access Layer)

#### BaseRepository
Chứa các phương thức cơ bản thường dùng:

- `all()` - Lấy tất cả records
- `paginate()` - Phân trang
- `find($id)` - Tìm theo ID
- `findOrFail($id)` - Tìm theo ID hoặc throw exception
- `findBy($attribute, $value)` - Tìm theo attribute
- `getBy($attribute, $value)` - Lấy nhiều records theo attribute
- `create($data)` - Tạo mới
- `update($id, $data)` - Cập nhật
- `delete($id)` - Xóa
- `count()` - Đếm số lượng
- `exists($id)` - Kiểm tra tồn tại
- `first()` - Lấy record đầu tiên
- `where($conditions)` - Query với điều kiện
- `whereIn($field, $values)` - Query với whereIn
- `updateOrCreate($attributes, $values)` - Cập nhật hoặc tạo mới
- `insert($data)` - Bulk insert

#### MenuRepository
Kế thừa BaseRepository và cung cấp các phương thức đặc biệt cho Menu:

- `getAllActiveOrdered()` - Lấy tất cả menu active theo thứ tự
- `findBySlug($slug)` - Tìm menu theo slug
- `getActivePaginated($perPage)` - Phân trang menu active
- `toggleActive($id)` - Bật/tắt trạng thái active
- `updateOrder($id, $order)` - Cập nhật thứ tự
- `getAllWithMenuItems()` - Lấy menu kèm menu items
- `getActiveWithActiveMenuItems()` - Lấy menu active kèm items active
- `slugExists($slug, $excludeId)` - Kiểm tra slug tồn tại
- `getNextOrder()` - Lấy số thứ tự tiếp theo
- `searchByTitle($search)` - Tìm kiếm theo title

### 2. Service Layer (Business Logic Layer)

#### MenuService
Xử lý logic nghiệp vụ và validation:

- `getAllMenus()` - Lấy tất cả menus
- `getActiveMenus()` - Lấy menus active
- `getPaginatedMenus($perPage)` - Phân trang menus
- `getActivePaginatedMenus($perPage)` - Phân trang menus active
- `findMenu($id)` - Tìm menu theo ID
- `findMenuBySlug($slug)` - Tìm menu theo slug
- `createMenu($data)` - Tạo menu mới (auto generate slug, validate)
- `updateMenu($id, $data)` - Cập nhật menu (validate slug unique)
- `deleteMenu($id)` - Xóa menu
- `toggleMenuStatus($id)` - Thay đổi trạng thái
- `updateMenuOrder($id, $order)` - Cập nhật thứ tự
- `getMenusWithItems()` - Lấy menus với items
- `getActiveMenusWithItems()` - Lấy active menus với active items
- `searchMenus($search)` - Tìm kiếm menus
- `getMenuStatistics()` - Thống kê menus
- `bulkUpdateOrders($orders)` - Cập nhật hàng loạt thứ tự

### 3. Controller Layer (Presentation Layer)

#### MenuController
Xử lý HTTP requests và responses:

**RESTful Routes:**
- `index()` - Danh sách menus (GET /menus)
- `create()` - Form tạo menu (GET /menus/create)
- `store()` - Lưu menu mới (POST /menus)
- `show($id)` - Chi tiết menu (GET /menus/{id})
- `edit($id)` - Form sửa menu (GET /menus/{id}/edit)
- `update($id)` - Cập nhật menu (PUT/PATCH /menus/{id})
- `destroy($id)` - Xóa menu (DELETE /menus/{id})

**Custom Routes:**
- `toggleStatus($id)` - Bật/tắt trạng thái (PATCH /menus/{id}/toggle-status)
- `getActiveMenus()` - API lấy menus active (GET /menus/active/list)
- `getMenusWithItems()` - API lấy menus với items (GET /menus/with-items/list)
- `search()` - API tìm kiếm (GET /menus/search/query)
- `statistics()` - API thống kê (GET /menus/statistics/data)
- `bulkUpdateOrders()` - API cập nhật hàng loạt (POST /menus/orders/bulk-update)

## Routes

### Cấu trúc Routes trong `routes/web.php`

```php
// RESTful Resource Routes (CRUD cơ bản)
Route::resource('menus', MenuController::class);
/*
  GET    /menus              -> index()
  GET    /menus/create       -> create()
  POST   /menus              -> store()
  GET    /menus/{id}         -> show()
  GET    /menus/{id}/edit    -> edit()
  PUT    /menus/{id}         -> update()
  DELETE /menus/{id}         -> destroy()
*/

// Custom Routes
Route::prefix('menus')->name('menus.')->group(function () {
    Route::patch('{id}/toggle-status', [MenuController::class, 'toggleStatus'])
        ->name('toggle-status');
    
    Route::get('active/list', [MenuController::class, 'getActiveMenus'])
        ->name('active');
    
    Route::get('with-items/list', [MenuController::class, 'getMenusWithItems'])
        ->name('with-items');
    
    Route::get('search/query', [MenuController::class, 'search'])
        ->name('search');
    
    Route::get('statistics/data', [MenuController::class, 'statistics'])
        ->name('statistics');
    
    Route::post('orders/bulk-update', [MenuController::class, 'bulkUpdateOrders'])
        ->name('bulk-update-orders');
});
```

## Dependency Injection & Service Provider

Các Repository và Service được đăng ký trong `AppServiceProvider`:

```php
public function register(): void
{
    // Register Repository Layer
    $this->app->singleton(MenuRepository::class, function ($app) {
        return new MenuRepository(new Menu());
    });

    // Register Service Layer
    $this->app->singleton(MenuService::class, function ($app) {
        return new MenuService($app->make(MenuRepository::class));
    });
}
```

## Ví dụ sử dụng

### Tạo Menu mới

**Request:**
```bash
POST /menus
Content-Type: application/json

{
    "title": "Amazon EC2",
    "icon": "fa-server",
    "is_active": true
}
```

**Response:**
```json
{
    "success": true,
    "message": "Menu đã được tạo thành công.",
    "data": {
        "id": 1,
        "title": "Amazon EC2",
        "slug": "amazon-ec2",
        "icon": "fa-server",
        "order": 1,
        "is_active": true
    }
}
```

### Lấy danh sách menu active

**Request:**
```bash
GET /menus/active/list
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Amazon EC2",
            "slug": "amazon-ec2",
            "icon": "fa-server",
            "order": 1,
            "is_active": true
        }
    ]
}
```

### Tìm kiếm menu

**Request:**
```bash
GET /menus/search/query?search=EC2
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Amazon EC2",
            "slug": "amazon-ec2",
            "icon": "fa-server",
            "order": 1,
            "is_active": true
        }
    ]
}
```

## Ưu điểm của kiến trúc này

1. **Separation of Concerns**: Mỗi layer có trách nhiệm riêng biệt
2. **Reusability**: BaseRepository có thể tái sử dụng cho các entity khác
3. **Testability**: Dễ dàng test từng layer độc lập
4. **Maintainability**: Code dễ bảo trì và mở rộng
5. **Scalability**: Dễ dàng thêm tính năng mới
6. **Clean Code**: Code sạch, có cấu trúc rõ ràng

## Mở rộng

Để tạo các entity khác (VD: MenuItem), bạn chỉ cần:

1. Tạo `MenuItemRepository extends BaseRepository`
2. Tạo `MenuItemService` inject `MenuItemRepository`
3. Tạo `MenuItemController` inject `MenuItemService`
4. Đăng ký trong `AppServiceProvider`
5. Định nghĩa routes

## Testing

Có thể test từng layer:

```php
// Test Repository
$menuRepo = new MenuRepository(new Menu());
$menu = $menuRepo->create(['title' => 'Test']);

// Test Service
$menuService = new MenuService($menuRepo);
$menu = $menuService->createMenu(['title' => 'Test']);

// Test Controller (Feature Test)
$response = $this->post('/menus', ['title' => 'Test']);
$response->assertStatus(201);
```
