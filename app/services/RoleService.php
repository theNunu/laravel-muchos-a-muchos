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

    public function getAllRoles(){
        return $this->roleRepository->all();
    }

        public function getRoleById($id)
    {
        return $this->roleRepository->findById($id);
    }


    public function getRolesWithOptions(){
        return $this->roleRepository->allRolesWithOptions();
    }

    public function createRole(array $data){

        return $this->roleRepository->create($data);

    }

    public function assignOptionToRole($rol_id, array $options_id)
    {
        // dd('asignar opciones a roles');
        return $this->roleRepository->assingOptionsToRoles($rol_id, $options_id);
        
    }
}