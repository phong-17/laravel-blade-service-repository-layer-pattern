<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\MenuItemService;
use App\Services\MenuService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Summary of __construct
     * @param MenuService $menuService
     * @param MenuItemService $menuItemService
     */
    public function __construct(
        protected MenuService $menuService,
        protected MenuItemService $menuItemService
    ) {}

    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $menus = $this->menuService->getAllMenus();

        return view('home', [
            'menus' => $menus
        ]);
    }

    /**
     * Summary of blog
     * @param string $slug
     * @return \Illuminate\Contracts\View\View
     */
    public function blog($slug)
    {
        $menus = $this->menuService->getAllMenus();
        $menuId = $this->menuService->getMenuIdBySlug($slug);
        $menuItem = $this->menuItemService->getMenuItemByMenuId($menuId);

        return view('slug', [
            'menus' => $menus,
            'menuItem' => $menuItem,
        ]);
    }
}
