<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobTitle;
use App\Models\EmploymentType;
use App\Models\Department;
use App\Models\Province;
use App\Models\District;
use Illuminate\Support\Facades\Validator;

class QuickCreateController extends Controller
{
    /**
     * Create a new job title
     */
    public function createJobTitle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:job_titles,title',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first()
            ], 422);
        }

        $jobTitle = JobTitle::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return response()->json($jobTitle, 201);
    }

    /**
     * Create a new employment type
     */
    public function createEmploymentType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:employment_types,name',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first()
            ], 422);
        }

        $employmentType = EmploymentType::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return response()->json($employmentType, 201);
    }

    /**
     * Create a new department
     */
    public function createDepartment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first()
            ], 422);
        }

        $department = Department::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'active',
        ]);

        return response()->json($department, 201);
    }

    /**
     * Get provinces by country
     */
    public function getProvinces(Request $request)
    {
        $countryId = $request->query('country_id');

        if (!$countryId) {
            return response()->json(['message' => 'Country ID is required'], 400);
        }

        $provinces = Province::where('country_id', $countryId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json($provinces);
    }

    /**
     * Get districts by province
     */
    public function getDistricts(Request $request)
    {
        $provinceId = $request->query('province_id');

        if (!$provinceId) {
            return response()->json(['message' => 'Province ID is required'], 400);
        }

        $districts = District::where('province_id', $provinceId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json($districts);
    }
}
