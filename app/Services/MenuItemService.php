<?php

namespace App\Services;

use App\Repositories\MenuItem\MenuItemRepositoryInterface;

class MenuItemService
{
    /**
     * Summary of __construct
     * @param MenuItemRepositoryInterface $menuItemRepo
     */
    public function __construct(
        protected MenuItemRepositoryInterface $menuItemRepo
    ) {}

    /**
     * Summary of getMenuItemByMenuId
     * @param mixed $menuId
     */
    public function getMenuItemByMenuId($menuId)
    {
        return $this->menuItemRepo->findByMenuId($menuId);
    }
}
