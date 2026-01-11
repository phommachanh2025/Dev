<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BankController extends Controller
{
    public function index()
    {
        $banks = Bank::orderBy('name')->paginate(15);
        return view('banks.index', compact('banks'));
    }

    public function create()
    {
        return view('banks.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:banks,name',
            'name_en' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50|unique:banks,code',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Bank::create([
            'name' => $request->name,
            'name_en' => $request->name_en,
            'code' => $request->code,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('banks.index')
            ->with('success', t('Bank created successfully'));
    }

    public function show(Bank $bank)
    {
        return view('banks.show', compact('bank'));
    }

    public function edit(Bank $bank)
    {
        return view('banks.edit', compact('bank'));
    }

    public function update(Request $request, Bank $bank)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:banks,name,' . $bank->id,
            'name_en' => 'nullable|string|max:255',
            'code' => 'nullable|string|max:50|unique:banks,code,' . $bank->id,
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $bank->update([
            'name' => $request->name,
            'name_en' => $request->name_en,
            'code' => $request->code,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('banks.index')
            ->with('success', t('Bank updated successfully'));
    }

    public function destroy(Bank $bank)
    {
        $bank->delete();

        return redirect()->route('banks.index')
            ->with('success', t('Bank deleted successfully'));
    }
}
