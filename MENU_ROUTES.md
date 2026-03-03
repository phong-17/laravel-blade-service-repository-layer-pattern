# Menu Routes List

## RESTful Resource Routes (CRUD)

| Method | URI | Action | Route Name |
|--------|-----|--------|------------|
| GET | /menus | index | menus.index |
| GET | /menus/create | create | menus.create |
| POST | /menus | store | menus.store |
| GET | /menus/{id} | show | menus.show |
| GET | /menus/{id}/edit | edit | menus.edit |
| PUT/PATCH | /menus/{id} | update | menus.update |
| DELETE | /menus/{id} | destroy | menus.destroy |

## Custom Routes

| Method | URI | Action | Route Name | Description |
|--------|-----|--------|------------|-------------|
| PATCH | /menus/{id}/toggle-status | toggleStatus | menus.toggle-status | Bật/tắt trạng thái menu |
| GET | /menus/active/list | getActiveMenus | menus.active | Lấy danh sách menu active (API) |
| GET | /menus/with-items/list | getMenusWithItems | menus.with-items | Lấy menu kèm menu items (API) |
| GET | /menus/search/query | search | menus.search | Tìm kiếm menu (API) |
| GET | /menus/statistics/data | statistics | menus.statistics | Thống kê menu (API) |
| POST | /menus/orders/bulk-update | bulkUpdateOrders | menus.bulk-update-orders | Cập nhật hàng loạt thứ tự menu (API) |

## Sử dụng Routes trong code

### Trong Blade Templates

```blade
{{-- Link đến danh sách menus --}}
<a href="{{ route('menus.index') }}">Menus</a>

{{-- Link đến form tạo menu --}}
<a href="{{ route('menus.create') }}">Tạo Menu</a>

{{-- Link đến chi tiết menu --}}
<a href="{{ route('menus.show', $menu->id) }}">Xem Menu</a>

{{-- Link đến form sửa menu --}}
<a href="{{ route('menus.edit', $menu->id) }}">Sửa Menu</a>

{{-- Form xóa menu --}}
<form action="{{ route('menus.destroy', $menu->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Xóa</button>
</form>
```

### Trong Controller

```php
// Redirect đến danh sách menus
return redirect()->route('menus.index');

// Redirect đến chi tiết menu
return redirect()->route('menus.show', $menu->id);
```

### Testing với Artisan

```bash
# Xem tất cả routes
php artisan route:list

# Xem routes của menus
php artisan route:list --name=menus

# Xem thông tin chi tiết
php artisan route:list --name=menus --columns=Method,URI,Name,Action
```

## API Endpoints Usage

### Lấy danh sách menu active
```bash
curl -X GET http://localhost/menus/active/list \
  -H "Accept: application/json"
```

### Tạo menu mới
```bash
curl -X POST http://localhost/menus \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Amazon EC2",
    "icon": "fa-server"
  }'
```

### Cập nhật menu
```bash
curl -X PUT http://localhost/menus/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Amazon EC2 Updated",
    "is_active": false
  }'
```

### Toggle trạng thái menu
```bash
curl -X PATCH http://localhost/menus/1/toggle-status \
  -H "Accept: application/json"
```

### Tìm kiếm menu
```bash
curl -X GET "http://localhost/menus/search/query?search=EC2" \
  -H "Accept: application/json"
```

### Lấy thống kê
```bash
curl -X GET http://localhost/menus/statistics/data \
  -H "Accept: application/json"
```

### Xóa menu
```bash
curl -X DELETE http://localhost/menus/1 \
  -H "Accept: application/json"
```
