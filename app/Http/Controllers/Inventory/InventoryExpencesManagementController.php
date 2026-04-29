<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\MasterCategory;
use App\Models\DailyExpense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule; 

class InventoryExpencesManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
      // 1. Get Categories (Type parameter is now coming from Request)
    public function getMasterCategories(Request $request, $client)
    {
        changeDBToBaseClient();
        // Request se 'type' fetch karna (e.g., ?type=Asset)
        $type = $request->query('type'); 
        
        $query = MasterCategory::query();
        
        if ($type && $type != 'All') {
            $query->where(function($q) use ($type) {
                // Agar type 'Asset' hai to 'Asset' aur 'Both' dono dikhaye
                $q->where('type', $type)->orWhere('type', 'Both');
            });
        }
    
        $categories = $query->orderBy('name', 'asc')->get();
        changeDB($client);
        return response()->json(['status' => 'success', 'data' => $categories]);
    }
    
    public function storeMasterCategory(Request $request, $client)
    {
        changeDBToBaseClient();
    
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:Asset,Expense,Both',
            'add_by' => 'required' 
        ]);
    
        // --- MANUAL CHECK START ---
        // Pehle check karo ki kya same name aur school_slug ka record exists karta hai
        $exists = MasterCategory::where('name', $request->name)
                    ->where('school_slug', $client)
                    ->exists();
    
        if ($exists) {
            return response()->json([
                'status' => 'error', 
               'message' => 'This category name already exists for your school.'
            ], 422); // 422 status code validation error ke liye hota hai
        }
        // --- MANUAL CHECK END ---
    
        $category = new \App\Models\MasterCategory();
        $category->name = $request->name;
        $category->type = $request->type;
        $category->school_slug = $client;
        $category->add_by = $request->add_by;
        $category->save();
    
        changeDB($client);
    
        return response()->json(['status' => 'success', 'message' => 'Category added successfully']);
    }
    
    public function storeDailyExpense(Request $request, $client)
{
    
    changeDB($client);
    // 1. Validation
    $request->validate([
        'category_id' => 'required',
        'item_name' => 'required|string|max:255',
        'amount' => 'required|numeric',
        'expense_date' => 'required|date',
        'type' => 'required|in:Expense,Income',
        'add_by' => 'required'
    ]);

    try {
        $expense = new DailyExpense();
        $expense->category_id = $request->category_id;
        $expense->item_name = $request->item_name;
        $expense->amount = $request->amount;
        $expense->type = $request->type;
        $expense->remark = $request->remarks;
        $expense->expense_date = $request->expense_date;
        $expense->created_by = $request->add_by;

        // 2. Receipt Image Handle
        if ($request->hasFile('receipt')) {
            // $path = $request->file('receipt')->store('inventory/receipts', 'public');
        
            $file = $request->file('receipt');
            $fileName = now()->format('Ymd_His').'.'.$file->getClientOriginalExtension();
            $picPath = uploadClientFile($client, 'inventory/receipts', $file, $fileName);
            $expense->receipt_image = $picPath;
        }

        $expense->save();

        return response()->json([
            'status' => 'success',
            'message' => $request->type . ' record added successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Server Error: ' . $e->getMessage()
        ], 500);
    }
}

public function getDailyTransactions(Request $request, $client)
{
    changeDB($client);
    
    // 1. Fetch transactions with Category and Staff (via add_by)
    $query = DailyExpense::with([
        'category:id,name', 
        'staff:staff_id,first_name,middle_name,last_name'
    ]);

    // Optional: Search filter
    if ($request->has('search')) {
        $query->where('item_name', 'like', '%' . $request->search . '%');
    }

    $transactions = $query->orderBy('expense_date', 'desc')
                          ->orderBy('id', 'desc')
                          ->get();

    // 2. Calculate Totals
    $totalIncome = $transactions->where('type', 'Income')->sum('amount');
    $totalExpense = $transactions->where('type', 'Expense')->sum('amount');

    // 3. Format Data for Flutter
    $data = $transactions->map(function($item) {
        
        // Logic to combine first, middle, and last name
        $staffFullName = 'System/Unknown';
        
        if ($item->staff) {
            $nameParts = [
                $item->staff->first_name,
                $item->staff->middle_name,
                $item->staff->last_name
            ];
            
            // array_filter removes null/empty middle names so you don't get double spaces
            $staffFullName = implode(' ', array_filter($nameParts));
        }

        return [
            'id' => $item->id,
            'item_name' => $item->item_name,
            'amount' => (double)$item->amount,
            'type' => $item->type,
            'expense_date' => \Carbon\Carbon::parse($item->expense_date)->format('d-m-Y'),
            'category_name' => $item->category ? $item->category->name : 'General',
            'staff_full_name' => $staffFullName, // The combined name
            'remarks' => $item->remarks,
            'receipt_url' => $item->receipt_image,
        ];
    });

    return response()->json([
        'status' => 'success',
        'totalIncome' => $totalIncome,
        'totalExpense' => $totalExpense,
        'data' => $data
    ]);
}
}
