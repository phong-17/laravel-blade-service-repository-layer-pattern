<?php

namespace App\Repositories\Menu;

use App\Models\Menu;
use App\Repositories\BaseRepository\BaseRepository as BaseRepo;


class MenuRepository extends BaseRepo implements MenuRepositoryInterface
{
    /**
     * MenuRepository constructor.
     * @param Menu $model
     */
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of getAllMenus
     * @return \Illuminate\Database\Eloquent\Collection<int, \Illuminate\Database\Eloquent\Model>
     */
    public function getAllMenus()
    {
        return $this->model->all();
    }

    /**
     * Summary of findBySlug
     * @param mixed $slug
     * @return TModel|\stdClass|null
     */
    public function findBySlug($slug)
    {
        return $this->model->where('slug', $slug)->first();
    }
}
