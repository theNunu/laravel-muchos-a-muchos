<?php
namespace App\Repositories;
use App\Models\Option;

class OptionRepository
{
    public function all()
    {
        return Option::select('name', 'created_at')->get();
    }
    public function create(array $data)
    {
        return Option::create($data);
    }
}
