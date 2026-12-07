<?php

namespace App\Contracts;

use App\Models\Customer;

interface CustomerRepositoryInterface extends RepositoryInterface
{
    public function findOrFail(int $id): Customer;
}
