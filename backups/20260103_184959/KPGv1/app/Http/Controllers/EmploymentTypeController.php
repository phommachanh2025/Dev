<?php

namespace App\Http\Controllers;

use App\Models\EmploymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmploymentTypeController extends Controller
{
    public function index()
    {
        $employmentTypes = EmploymentType::orderBy('name')->paginate(15);
        return view('employment-types.index', compact('employmentTypes'));
    }

    public function create()
    {
        return view('employment-types.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:employment_types,name',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        EmploymentType::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('employment-types.index')
            ->with('success', t('Employment Type created successfully'));
    }

    public function show(EmploymentType $employmentType)
    {
        return view('employment-types.show', compact('employmentType'));
    }

    public function edit(EmploymentType $employmentType)
    {
        return view('employment-types.edit', compact('employmentType'));
    }

    public function update(Request $request, EmploymentType $employmentType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:employment_types,name,' . $employmentType->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $employmentType->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('employment-types.index')
            ->with('success', t('Employment Type updated successfully'));
    }

    public function destroy(EmploymentType $employmentType)
    {
        $employmentType->delete();

        return redirect()->route('employment-types.index')
            ->with('success', t('Employment Type deleted successfully'));
    }
}
