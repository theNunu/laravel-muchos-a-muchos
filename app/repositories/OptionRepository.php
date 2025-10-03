<?php

use App\Models\Option;

class OptionRepository
{

    public function all()
    {
        return Option::all();
    }
    public function create(array $data)
    {
        return Option::create($data);
    }
}
