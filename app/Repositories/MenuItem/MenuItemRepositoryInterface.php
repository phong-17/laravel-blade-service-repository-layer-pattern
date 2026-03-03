<?php

namespace App\Repositories\MenuItem;

interface MenuItemRepositoryInterface
{
    /**
     * Summary of findByMenuId
     * @param mixed $menuId
     * @return void
     */
    public function findByMenuId($menuId);
}
