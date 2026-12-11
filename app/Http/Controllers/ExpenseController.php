<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        return view('expenses.index', [
            'expenses' => Expense::latest('spent_on')->latest('id')->paginate(15),
            'monthTotal' => (int) Expense::whereBetween('spent_on', [today()->startOfMonth()->toDateString(), today()->toDateString()])->sum('amount'),
        ]);
    }

    public function store(ExpenseRequest $request)
    {
        Expense::create($request->validated());

        return redirect()->route('expenses.index')->with('status', 'Pengeluaran dicatat.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Pengeluaran dihapus.');
    }
}
