<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        return Expense::all();
    }

    public function store(Request $request)
    {
        return Expense::create($request->all());
    }

    public function show($id)
    {
        return Expense::find($id);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);
        $expense->update($request->all());
        return $expense;
    }

    public function destroy($id)
    {
        Expense::destroy($id);
        return ['message' => 'Deleted'];
    }
}