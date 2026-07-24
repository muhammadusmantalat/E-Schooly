<?php

namespace App\Contracts\Services;

use App\Models\Admin;

interface SchoolRegistrationServiceInterface
{
    /**
     * Create school + owner admin + starter data without payment gateway.
     *
     * @param  array{name:string,email:string,password:string,country:string,currency:string,plan_id?:int|null}  $data
     */
    public function register(array $data): Admin;
}
