<?php

namespace App\Repositories\Contracts;


use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function new(): Model;

    public function query();

    public function all();

    public function allPaginated(int $limit, ?string $sort = null);

    public function allWith($with);

    public function allOrderedBy($column, $direction = 'asc');

    public function allWithAndOrderedBy($with, $column, $direction = 'asc');

    public function exists($id);

    public function store(array $data);

    public function update($id, array $data);

    public function find($id, $columns = ['*']);

    public function findOrFail($id, $columns = ['*']);

    public function firstOrCreate(array $data = []);

    public function firstOrNew(array $data = []);

    public function destroy($id);

    public function has($col, $value);

    public function pluck($value, $key = null, $orderBy = null);

    public function total();
}