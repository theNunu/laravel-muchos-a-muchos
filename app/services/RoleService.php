<?php


namespace App\Services;

use App\Repositories\RoleRepository;

class RoleService
{
    protected $roleRepository;

    public function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function assignOptionToRole($rol_id, $option_id)
    {
        return $this->roleRepository->assingOptionsToRoles($rol_id, $option_id);
    }
}