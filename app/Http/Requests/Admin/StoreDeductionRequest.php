<?php

namespace App\Http\Requests\Admin;

class StoreDeductionRequest extends SalaryComponentRequest
{
    protected function tableName(): string
    {
        return 'deductions';
    }

    protected function routeParam(): string
    {
        return 'deduction';
    }

    protected function componentLabel(): string
    {
        return 'potongan';
    }
}
