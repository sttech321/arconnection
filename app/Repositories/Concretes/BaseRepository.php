<?php

namespace App\Repositories\Concretes;


use App\Exceptions\RepoModelNotFoundException;
use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct()
    {
        if (! $this->model)
            throw (new RepoModelNotFoundException())->setRepo(get_called_class());

        $this->model = new $this->model();
    }

    public function new(): Model
    {
        $model = new $this->model();

        $model->save();

        return $model;
    }

    public function query()
    {
        return $this->model->newQuery();
    }

    public function all()
    {
        return $this->model->all();
    }

    public function allPaginated(int $limit, ?string $sort = null)
    {
        $query = $this->query();

        if (! is_null($sort)) {
            [$column, $order] = explode('|', $sort);

            $query->orderBy($column, $order);
        }

        return $query->paginate($limit);
    }

    public function allWith($with)
    {
        return $this->model->with($with)->get();
    }

    public function allOrderedBy($column, $direction = 'asc')
    {
        return $this->model->orderBy($column, $direction)->get();
    }

    public function allWithAndOrderedBy($with, $column, $direction = 'asc')
    {
        return $this->model->with($with)->orderBy($column, $direction)->get();
    }

    public function exists($id)
    {
        return $this->model->where('id', $id)->exists();
    }

    public function store(array $data)
    {
        return $this->model->create($data);
    }

    public function create(array $data = [])
    {
        return $this->store($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);

        $model->update($data);

        return $model;
    }

    public function find($id, $columns = ['*'])
    {
        return $this->model->find($id, $columns);
    }

    public function findOrFail($id, $columns = ['*'])
    {
        return $this->model->findOrFail($id, $columns);
    }

    public function firstOrCreate(array $data = [])
    {
        $model = $this->model->firstOrCreate($data);

        return $model;
    }

    public function firstOrNew(array $data = [])
    {
        return $this->model->firstOrNew($data);
    }

    public function destroy($id)
    {
        return $this->find($id)->delete();
    }

    public function has($col, $value)
    {
        return (boolean) ($this->model->where($col, $value)->count());
    }

    public function pluck($value, $key = null, $orderBy = null)
    {
        return $this->model->orderBy($orderBy ?: $value)->pluck($value, $key);
    }

    public function total()
    {
        return $this->model->count();
    }
}