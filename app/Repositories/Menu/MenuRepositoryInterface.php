<?php

namespace App\Repositories\Menu;


interface MenuRepositoryInterface
{
    /**
     * Summary of getAllMenus
     * @return void
     */
    public function getAllMenus();

    /**
     * Summary of findBySlug
     * @param mixed $slug
     * @return void
     */
    public function findBySlug($slug);
}
