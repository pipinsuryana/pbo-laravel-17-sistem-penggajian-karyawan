<?php

namespace App\Http\Requests\Admin;

class StoreAllowanceRequest extends SalaryComponentRequest
{
    protected function tableName(): string
    {
        return 'allowances';
    }

    protected function routeParam(): string
    {
        return 'allowance';
    }

    protected function componentLabel(): string
    {
        return 'tunjangan';
    }
}
