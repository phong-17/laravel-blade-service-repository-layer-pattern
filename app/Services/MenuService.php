<?php

namespace App\Services;

use App\Repositories\Menu\MenuRepositoryInterface;

class MenuService
{
    /**
     * @param MenuRepositoryInterface $menuRepository
     */
    public function __construct(
        protected MenuRepositoryInterface $menuRepository
    ) {}

    /**
     * Summary of getAllMenus
     */
    public function getAllMenus()
    {
        return $this->menuRepository->getAllMenus();
    }

    /**
     * Summary of getMenuIdBySlug
     * @param mixed $slug
     * @return int|null
     */
    public function getMenuIdBySlug($slug)
    {
        $menu = $this->menuRepository->findBySlug($slug);
        return $menu ? $menu->id : null;
    }
}
