<?php


namespace App\Services;

use App\Repositories\OptionRepository;

// use OptionRepository;

class OptionService
{
    protected $optionRepository;

    public function __construct(OptionRepository $optionRepository)
    {
        $this->optionRepository = $optionRepository;
    }

    public function getAllOptions()
    {
        return $this->optionRepository->all();
    }

    public function createOption(array $data)
    {
        return $this->optionRepository->create($data);
    }
}
