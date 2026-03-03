<?php

namespace App\Repositories\MenuItem;

use App\Models\MenuItem;
use App\Repositories\BaseRepository\BaseRepository;

class MenuItemRepository extends BaseRepository implements MenuItemRepositoryInterface
{
    /**
     * MenuRepository constructor.
     * @param MenuItem $model
     */
    public function __construct(MenuItem $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of findByMenuId
     * @param mixed $menuId
     * @return TModel|\stdClass|null
     */
    public function findByMenuId($menuId)
    {
        return $this->model->where('menu_id', $menuId)->first();
    }
}
