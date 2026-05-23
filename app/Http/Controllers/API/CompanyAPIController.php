<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Http\Resources\CompanyResource;

class CompanyAPIController extends Controller
{
    public function show($id)
    {
        $company = Company::with('employees')
            ->withCount('employees')
            ->findOrFail($id);

        return new CompanyResource($company);
    }
}
