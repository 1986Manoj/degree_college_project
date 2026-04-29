<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Models\InventoryTransaction;
use App\Http\Resources\InventoryTransactionResource;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showInventoryCategory($client)
    {
        // Retrieve the list of all inventory categories
        $categories = InventoryCategory::all();

        return view('dashboard.inventory.create_category', compact(['client', 'categories']));
    }
    public function addInventoryCategory(Request $request, $client)
    {
        $data = $request->all();

        // Check if slug is provided
        if (isset($data['slug'])) {
            // Check if a category with the given slug exists
            $existingCategory = InventoryCategory::where('slug', $data['slug'])->first();

            if ($existingCategory) {
                // If category exists, update the name and description
                $existingCategory->update([
                    'category_name' => $data['category_name'],
                    'description' => $data['description'] ?? null, // Add description if it exists
                    'updated_by' => auth()->user()->staff_id
                ]);

                // Flash a success message for the update
                session()->flash('success', 'Inventory category has been updated successfully.');
            } else {

                // If category doesn't exist, create a new one
                $data['slug'] = createSlug($data['category_name']);
                $data['created_by'] = auth()->user()->staff_id;

                InventoryCategory::create($data);

                // Flash a success message for the creation
                session()->flash('success', 'Inventory category has been created successfully.');
            }
        } else {
            // If no slug, create a new category
            $data['slug'] = createSlug($data['category_name']);
            $data['created_by'] = auth()->user()->staff_id;

            InventoryCategory::create($data);

            // Flash a success message for the creation
            session()->flash('success', 'Inventory category has been created successfully.');
        }

        // Retrieve the list of all inventory categories
        $categories = InventoryCategory::all();
        return redirect()->route('showInventoryCategory', ['client' => $client]);
        // return view('dashboard.inventory.create_category', compact(['client', 'categories']));
    }

    public function editInventoryCategory($client, $id)
    {
        $selectedCategory = InventoryCategory::find($id);
        return redirect()->route('showInventoryCategory', ['client' => $client])->with(['selectedCategory' => $selectedCategory]);
    }


    public function showInventoryItems($client)
    {
        // Retrieve the list of all inventory categories
        $items       = InventoryItem::all();
        $categories  = InventoryCategory::all();

        return view('dashboard.inventory.add_inventory_item', compact(['client', 'items', 'categories']));
    }


    public function addOrUpdateInventoryItem(Request $request, $client)
    {
        $itemId = $request->input('item_id');

        if ($itemId) {
            // Update existing item
            $item = InventoryItem::find($itemId);
            if ($item) {
                $item->update($request->all());
                $message = 'Item updated successfully!';
            } else {
                return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
            }
        } else {
            // Add new item
            $data = $request->all();
            $data['slug'] = generateSlug($data['item_name']);
            $category     = InventoryCategory::find($data['category_id']);
            $data['category_slug'] = $category->slug;
            InventoryItem::create($data);
            $message = 'Item added successfully!';
        }

        return response()->json(['success' => true, 'message' => $message]);
    }


    // Method to retrieve the inventory list
    public function listInventoryItems($client)
    {
        $items = InventoryItem::with('category')->get();
        return view('dashboard.inventory.partials.inventory_table', compact('items'))->render();
    }

    // Method to get item details for editing
    public function getItemDetails($client, $item)
    {
        $item = InventoryItem::find($item);
        return response()->json($item);
    }

    public function showInventoryTransactions($client)
    {
        // Retrieve the list of all inventory categories
        $items                 = InventoryItem::all();
        $categories            = InventoryCategory::all();
        $inventoryTransactions = InventoryTransaction::all();

        return view('dashboard.inventory.item_transaction', compact(['client', 'items', 'categories', 'inventoryTransactions']));
    }

    public function getItemsByCategory($client, $categorySlug)
    {
        // Fetch items related to the selected category and client
        $items = InventoryItem::where('category_slug', $categorySlug)
            ->get();

        return response()->json($items);
    }


    // Controller method to fetch vehicles
    public function getVehicles($client)
    {
        $vehicles = Vehicle::all(); // Modify this query as needed
        return response()->json($vehicles);
    }

    // Method to handle form submission and save or update the transaction
    public function addOrUpdate(Request $request, $client)
    {
        try {
            // Validate request data
            $validatedData = $request->validate([
                'category_slug' => 'required|string',
                'item_id' => 'required|string',
                // 'transaction_type' => 'required|string',
                'quantity' => 'required|integer',
                'bill_no' => 'nullable|string',
                'bill' => 'required|numeric',
                // 'bill_paid_status' => 'required|string',
                'paid_amount' => 'required|numeric',
                'payment_mode_id' => 'nullable|string',
                'vehicle_number' => 'nullable|string',
                'billing_date' => 'required|date',
                'remarks' => 'nullable|string',
                'current_meter_reading' => 'nullable|string',
                'current_quantity' => 'nullable|string',
                'payment_mode' => 'required|string',
                'reference_no' => 'nullable|integer',
            ]);

            $validatedData['created_by'] = auth()->user()->staff_id;
            $category = InventoryCategory::where('slug', $validatedData['category_slug'])->first();
            $validatedData['category_id'] = $category->id;
            $totalPaidAmount = 0;
            $baseInventory   = null;
            if ($validatedData['reference_no']) {
                $baseInventory   = InventoryTransaction::where('id', $validatedData['reference_no'])->first();
                $totalPaidAmount = InventoryTransaction::where('id', $validatedData['reference_no'])
                    ->orWhere('reference_no', $validatedData['reference_no'])
                    ->sum('paid_amount');
                $totalPaidAmount = $totalPaidAmount + $validatedData['paid_amount'];
            }
            if (($validatedData['paid_amount'] && $validatedData['paid_amount'] == $validatedData['bill']) || $totalPaidAmount >= $validatedData['bill']) {
                $validatedData['bill_paid_status'] = 'PAID';
                $validatedData['is_paidable'] = 'FALSE';

                if ($baseInventory) {
                    // Update the 'is_paidable' column
                    $baseInventory->is_paidable = 'FALSE'; // or any other value you want to set
                    $baseInventory->save();
                }
            } else if ($validatedData['paid_amount'] && $validatedData['paid_amount'] < $validatedData['bill']) {
                $validatedData['bill_paid_status'] = 'PARTIALY';
                $validatedData['is_paidable'] = !isset($validatedData['reference_no']) ? 'TRUE' : 'FALSE';
            } else {
                $validatedData['bill_paid_status'] = 'UNPAID';
                $validatedData['is_paidable'] = !isset($validatedData['reference_no']) ? 'TRUE' : 'FALSE';
            }

            $validatedData['session'] = getCurrentSession();
            // Create or update the InventoryTransaction record
            $transaction = InventoryTransaction::create($validatedData);

            $inventoryTransactions = InventoryTransaction::all(); // Or your query logic
            $view = view('dashboard.inventory.partials.transactions_table', compact('inventoryTransactions'))->render();

            // Return success message
            return response()->json([
                'success' => true,
                'message' => 'Inventory transaction saved successfully.',
                'data' => $transaction,
                'html' => $view
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            $errors = $e->errors();

            // Return validation errors as JSON response
            return response()->json([
                'success' => false,
                'errors' => $errors
            ], 422); // 422 Unprocessable Entity
        }
    }


    // Method to handle form submission and save or update the transaction
    public function addInventoryForAReference(Request $request, $client)
    {
        try {
            // Validate request data
            $validatedData = $request->validate([
                'update_paid_amount' => 'required|numeric',
                'update_payment_mode_id' => 'nullable|string',
                'update_paid_date' => 'required|date',
                'update_remarks' => 'nullable|string',
                'update_payment_mode' => 'required|string',
                'update_reference_no' => 'required|integer',
            ]);

            $validatedData['created_by'] = auth()->user()->staff_id;
            $baseInventory               = InventoryTransaction::where('id', $validatedData['update_reference_no'])->first();
            if ($baseInventory) {
                $validatedData['category_id']            =   $baseInventory->category_id;
                $validatedData['item_id']                =   $baseInventory->item_id;
                $validatedData['quantity']               =   $baseInventory->quantity;
                $validatedData['bill_no']                =   $baseInventory->bill_no;
                $validatedData['bill']                   =   $baseInventory->bill;
                $validatedData['paid_amount']            =   $validatedData['update_paid_amount'];
                $validatedData['update_payment_mode_id'] =   $validatedData['update_payment_mode_id'];
                $validatedData['vehicle_number']         =   $baseInventory->vehicle_number;
                $validatedData['billing_date']           =   $validatedData['update_paid_date'];
                $validatedData['remarks']                =   $validatedData['update_remarks'];
                $validatedData['current_meter_reading']  =   $baseInventory->current_meter_reading;
                $validatedData['current_quantity']       =   $baseInventory->current_quantity;
                $validatedData['payment_mode']           =   $validatedData['update_payment_mode'];
                $validatedData['reference_no']           =   $validatedData['update_reference_no'];
            }



            if ($validatedData['reference_no']) {
                $totalPaidAmount = InventoryTransaction::where('id', $validatedData['reference_no'])
                    ->orWhere('reference_no', $validatedData['reference_no'])
                    ->sum('paid_amount');
                $totalPaidAmount = $totalPaidAmount + $validatedData['paid_amount'];
            }
            if (($validatedData['paid_amount'] && $validatedData['paid_amount'] == $validatedData['bill']) || $totalPaidAmount >= $validatedData['bill']) {
                $validatedData['bill_paid_status'] = 'PAID';
                $validatedData['is_paidable'] = 'FALSE';

                if ($baseInventory) {
                    // Update the 'is_paidable' column
                    $baseInventory->is_paidable = 'FALSE'; // or any other value you want to set
                    $baseInventory->save();
                }
            } else if ($validatedData['paid_amount'] && $validatedData['paid_amount'] < $validatedData['bill']) {
                $validatedData['bill_paid_status'] = 'PARTIALY';
                $validatedData['is_paidable'] = !isset($validatedData['reference_no']) ? 'TRUE' : 'FALSE';
            } else {
                $validatedData['bill_paid_status'] = 'UNPAID';
                $validatedData['is_paidable'] = !isset($validatedData['reference_no']) ? 'TRUE' : 'FALSE';
            }


            $validatedData['session'] = getCurrentSession();
            // Create or update the InventoryTransaction record
            $transaction = InventoryTransaction::create($validatedData);

            $inventoryTransactions = InventoryTransaction::all(); // Or your query logic
            $view = view('dashboard.inventory.partials.transactions_table', compact('inventoryTransactions'))->render();

            // Return success message
            return response()->json([
                'success' => true,
                'message' => 'Inventory transaction saved successfully.',
                'data' => $transaction,
                'html' => $view
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            $errors = $e->errors();

            // Return validation errors as JSON response
            return response()->json([
                'success' => false,
                'errors' => $errors
            ], 422); // 422 Unprocessable Entity
        }
    }


    public function getTransactionDetails($client, $id)
    {
        $transaction = InventoryTransaction::where('id', $id)->first();

        if ($transaction) {
            // You can either return JSON or a Blade view as the response, depending on your preference.
            // Assuming you want to return a Blade view:

            return view('dashboard.inventory.partials.transaction-details', compact('transaction'));
        } else {
            return response()->json(['message' => 'Transaction not found'], 404);
        }
    }

    // Method to fetch transactions
    public function getTransactionsTable($client)
    {
        $inventoryTransactions = InventoryTransaction::all();

        return view('dashboard.inventory.partials.transactions_table', compact(['inventoryTransactions', 'client']))->render();
    }

    public function showInventoryReport($client)
    {
        // Retrieve the list of all inventory categories
        $items                 = InventoryItem::all();
        $categories            = InventoryCategory::all();
        $inventoryTransactions = InventoryTransaction::all();

        return view('dashboard.inventory.inventory_report', compact(['client', 'items', 'categories', 'inventoryTransactions']));
    }

    public function search(Request $request, $client)
    {
        // Fetch search parameters from the request
        $fromDate = $request->input('fromDate')
            ? Carbon::parse($request->input('fromDate'))->format('Y-m-d')
            : Carbon::create(2024, 4, 1)->format('Y-m-d');

        $toDate = $request->input('toDate')
            ? Carbon::parse($request->input('toDate'))->format('Y-m-d')
            : Carbon::now()->format('Y-m-d');

        $category_slug = $request->input('category_slug');
        $item_id = $request->input('item_id');
        // Build query
        $query = InventoryTransaction::query();
        $category = InventoryCategory::where('slug','OPERATING_EXPENSES')->first();
        //Exclude Salary Expences
        if( $category )
        {
            $query->where('category_id','<>', $category->id);
        }



        if (!empty($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        if ($category_slug && $category_slug != 'ALL') {
            $query->whereHas('category', function ($q) use ($category_slug) {
                $q->where('slug', $category_slug);
            });
        }

        if ($item_id && $item_id != 'ALL') {
            $query->where('item_id', $item_id);
        }

        // Get the filtered results
        $transactions = $query->get();

        // Preload all reference_no records (ids that appear as reference_no)
        $referencedIds = InventoryTransaction::whereNotNull('reference_no')
            ->pluck('reference_no')
            ->toArray();

        // Preload all records that reference other records (grouped by reference_no)
        $groupedByReference = InventoryTransaction::whereIn('reference_no', $transactions->pluck('id')->toArray())
            ->pluck('reference_no')
            ->toArray();

        // Transform the data directly in the controller
        $totalPaidAmount = 0;
        $transformed = $transactions->map(function ($transaction) use (&$totalPaidAmount, $referencedIds, $groupedByReference) {
            $item      = $transaction->itemBySlug();
            $createdBy = $transaction->addBy();
            $fullName  = $createdBy ? getFullName($createdBy->first_name, $createdBy->middle_name, $createdBy->last_name) : '';

            // Accumulate the total paid amount
            $totalPaidAmount += $transaction->paid_amount;

            // Check if the record can be deleted
            $isDeletable = !in_array($transaction->id, $referencedIds) && !in_array($transaction->reference_no, $groupedByReference);

            return [
                'id'                    => $transaction->id,
                'category_name'         => $transaction->category->category_name,
                'item_name'             => $item ? ($item->item_name . ($item->unit ? ' (' . $item->unit . ')' : '')) : '',
                'bill_no'               => $transaction->bill_no,
                'bill'                  => formatIndianCurrency($transaction->bill),
                'paid_amount'           => formatIndianCurrency($transaction->paid_amount),
                'paid_mode'             => $transaction->payment_mode,
                'paid_mode_id'          => $transaction->payment_mode_id,
                'quantity'              => $transaction->quantity,
                'current_quantity'      => $transaction->current_quantity,
                'vehicle_number'        => $transaction->vehicle_number,
                'current_meter_reading' => $transaction->current_meter_reading,
                'billing_date'          => $transaction->billing_date->format('d-m-Y'),
                'remarks'               => $transaction->remarks,
                'created_at'            => $transaction->created_at->format('d-m-Y h:i:s A'),
                'updated_at'            => $transaction->updated_at->format('d-m-Y h:i:s A'),
                'bill_paid_status'      => $transaction->bill_paid_status,
                'created_by'            => $fullName,
                'reference_no'          => $transaction->reference_no,
                'is_paidable'           => $transaction->is_paidable,
                'is_deletable'          => $isDeletable // Add is_deletable flag here
            ];
        });

        // Format the total paid amount to 2 decimal places

        // Now execute the grouped query for bill, paid_amount, and remaining_amount
        $results = $query->select(
            DB::raw('COALESCE(reference_no, id) AS grouped_reference'),
            DB::raw('MAX(CASE WHEN reference_no IS NULL THEN bill ELSE 0 END) AS bill'),
            DB::raw('SUM(paid_amount) AS total_paid_amount'),
            DB::raw('MAX(CASE WHEN reference_no IS NULL THEN bill ELSE 0 END) - SUM(paid_amount) AS remaining_amount')
        )
            ->groupBy(DB::raw('COALESCE(reference_no, id)'))
            ->get();

        $totalDueAmount = 0;
        $totalExpence   = 0;
        // Transform the result using map()
        $inventorySummary = $results->map(function ($item) use (&$totalDueAmount, &$totalExpence) {
            $totalDueAmount += $item->remaining_amount;
            $totalExpence   += $item->bill;
            return [
                'reference' => $item->grouped_reference,  // The grouped reference (id or reference_no)
                'bill' => $item->bill,  // Format the bill to 2 decimal places
                'total_paid_amount' => $item->total_paid_amount,  // Format total paid amount
                'remaining_amount' => $item->remaining_amount  // Format remaining amount
            ];
        });
           // Check if total expense is greater than zero to avoid division by zero
        if ($totalExpence > 0) {
            $totalPaidPer = ($totalPaidAmount * 100) / $totalExpence;
            $totalDuePer  = ($totalDueAmount * 100) / $totalExpence;
        } else {
            // Handle the case when $totalExpence is zero
            $totalPaidPer = 0; // Or some other default value
            $totalDuePer  = 0; // Or some other default value
        }
        $totalPaidAmount = formatIndianCurrency($totalPaidAmount);

        $response        = [
                                'data'             => $transformed,
                                'totalPaidAmount'  => $totalPaidAmount,
                                'inventorySummary' => $inventorySummary,
                                'totalDueAmount'   => formatIndianCurrency($totalDueAmount),
                                'totalExpence'     => formatIndianCurrency($totalExpence),
                                'totalPaidPer'     => number_format($totalPaidPer,2),
                                'totalDuePer'      => number_format($totalDuePer,2)
                            ];

        // Return transformed data as JSON
        return response()->json($response);
    }

    public function deleteInventory(Request $request, $client)
    {
        // Get the ID of the inventory transaction to be deleted
        $inventoryID = $request->input('inventory_id');

        // Find the inventory transaction by ID
        $inventoryTransaction = InventoryTransaction::find($inventoryID);

        if ($inventoryTransaction) {
            // Update the deleted_by column with the current user's ID
            $inventoryTransaction->deleted_by = auth()->user()->staff_id;
            $inventoryTransaction->save(); // Save the updated record

            // Now delete the record
            $inventoryTransaction->delete();

            return response()->json([
                'success' => true,
                'message' => 'Inventory transaction deleted successfully.',
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Inventory transaction not found.',
            ], 404);
        }
    }

    //Export Inventory
    public function exportInventory(Request $request, $client)
    {
        // Fetch search parameters from the request
        $fromDate = $request->input('fromDate')
            ? Carbon::parse($request->input('fromDate'))->format('Y-m-d')
            : Carbon::create(2024, 4, 1)->format('Y-m-d');

        $toDate = $request->input('toDate')
            ? Carbon::parse($request->input('toDate'))->format('Y-m-d')
            : Carbon::now()->format('Y-m-d');

        $category_slug = $request->input('category_slug');
        $item_id = $request->input('item_id');

        // Build query to filter inventory transactions
        $query = InventoryTransaction::query();
        $category = InventoryCategory::where('slug','OPERATING_EXPENSES')->first();
           //Exclude Salary Expences
           if( $category )
           {
               $query->where('category_id','<>', $category->id);
           }
        // Apply filters based on parameters
        if (!empty($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        if ($category_slug && $category_slug != 'ALL') {
            $query->whereHas('category', function ($q) use ($category_slug) {
                $q->where('slug', $category_slug);
            });
        }

        if ($item_id && $item_id != 'ALL') {
            $query->where('item_id', $item_id);
        }

        // Fetch the filtered transactions
        $inventoryTransactions = $query->get();

        // Generate filename with the current date
        $fileName = generateSortForm(getSchoolName($client)).'-Inventory Transactions-' . Carbon::now()->format('dmY') . '.csv';

        // Define CSV headers
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Define the columns for the CSV
        $columns = [
            'ID',
            'Ref. #',
            'Category',
            'Item Name',
            'Bill No',
            'Bill',
            'Paid Amount',
            'Payment Mode',
            'Payment Mode Id',
            'Quantity',
            'Current Quantity',
            'Vehicle Number',
            'Current Meter Reading',
            'Billing Date',
            'Billing Paid Status',
            'Remarks',
            'Created At',
            'Created By'
        ];

        // Open a callback to write the CSV file
        $callback = function () use ($inventoryTransactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            // Write each inventory transaction to the CSV
            foreach ($inventoryTransactions as $transaction) {
                $item      = $transaction->itemBySlug();
                $createdBy = $transaction->addBy();
                $fullName  = $createdBy ? getFullName($createdBy->first_name, $createdBy->middle_name, $createdBy->last_name) : '';
                fputcsv($file, [
                    $transaction->id,
                    $transaction->reference_no,
                    $transaction->category ? $transaction->category->category_name : '',
                    $item ? $item->item_name : '',
                    $transaction->bill_no,
                    $transaction->bill,
                    $transaction->paid_amount,
                    $transaction->payment_mode,
                    $transaction->payment_mode_id,
                    $transaction->quantity . ($item ? $item->unit : ''),
                    $transaction->current_quantity . ($item ? $item->unit : ''),
                    $transaction->vehicle_number,
                    $transaction->current_meter_reading,
                    $transaction->billing_date ? $transaction->billing_date->format('d-m-Y') : '',
                    $transaction->bill_paid_status,
                    $transaction->remarks,
                    $transaction->created_at ? $transaction->created_at->format('d-m-Y h:i:s A') : '',
                    $transaction->created_by ? $fullName : ''
                ]);
            }

            fclose($file);
        };

        // Return the streamed response
        return Response::stream($callback, 200, $headers);
    }


    public function  addStaffSalaryExpence(Request $request, $client)
    {
        // Retrieve the list of all inventory categories
        $items  = InventoryItem::where('category_slug','OPERATING_EXPENSES')->get();
        $staffs = Staff::all();

        return view('dashboard.inventory.addStaffSalaryExpences', compact(['client', 'items','staffs']));
    }

    public function saveStaffSalaryExpence(Request $request, $client)
    {
        try {
            // Validate request data
            $validatedData = $request->validate([
                'category_slug' => 'required|string',
                'item_id'       => 'required|string',
                'paid_amount'   => 'required|numeric',
                'remarks'       => 'nullable|string',
                'payment_mode'  => 'required|string',
                'payment_mode_id'=>'nullable|string',
                'staff_id'      => 'required|string',
                'for_month'     => 'required|string',
            ]);

            $validatedData['created_by']  = auth()->user()->staff_id;
            $category                     = InventoryCategory::where('slug', $validatedData['category_slug'])->first();
            $validatedData['category_id'] = $category->id;
            $validatedData['bill']        =  $validatedData['paid_amount'];
            $validatedData['quantity']    =  1;
            $validatedData['billing_date']=  now();
            $validatedData['session']     = getCurrentSession();

            // Create or update the InventoryTransaction record
            $transaction = InventoryTransaction::create($validatedData);

            $inventoryTransactions = InventoryTransaction::all(); // Or your query logic
            $view = view('dashboard.inventory.partials.transactions_table', compact('inventoryTransactions'))->render();

            // Return success message
            return response()->json([
                'success' => true,
                'message' => 'Inventory transaction saved successfully.',
                'data' => $transaction
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            $errors = $e->errors();

            // Return validation errors as JSON response
            return response()->json([
                'success' => false,
                'errors' => $errors
            ], 422); // 422 Unprocessable Entity
        }
    }


    public function fetchSalaryExpences(Request $request, $client)
    {
        // Fetch search parameters from the request
        $fromDate = $request->input('fromDate')
            ? Carbon::parse($request->input('fromDate'))->format('Y-m-d')
            : Carbon::create(2024, 4, 1)->format('Y-m-d');

        $toDate = $request->input('toDate')
            ? Carbon::parse($request->input('toDate'))->format('Y-m-d')
            : Carbon::now()->format('Y-m-d');


        $item_id = $request->input('item_id');
        $staff_id = $request->input('staff_id');
        $category = InventoryCategory::where('slug','OPERATING_EXPENSES')->first();
        // Build query
        $query = InventoryTransaction::query();
        $query->where('category_id',$category->id);
        if (!empty($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        if ($item_id && $item_id != 'ALL') {
            $query->where('item_id', $item_id);
        }

        if ($staff_id && $staff_id != 'ALL') {
            $query->where('staff_id', $staff_id);
        }
        // Get the filtered results
        $transactions = $query->get();

        // Transform the data directly in the controller
        $totalPaidAmount = 0;
        $transformed = $transactions->map(function ($transaction) use (&$totalPaidAmount) {
            $item      = $transaction->itemBySlug();
            $createdBy = $transaction->addBy();
            $fullName  = $createdBy ? getFullName($createdBy->first_name, $createdBy->middle_name, $createdBy->last_name) : '';

            // Accumulate the total paid amount
            $totalPaidAmount += $transaction->paid_amount;
            $staff            =  $transaction->staff_id ? $transaction->staff() : null;
            return [
                'id'                    => $transaction->id,
                'category_name'         => $transaction->category->category_name,
                'item_name'             => $item ? ($item->item_name . ($item->unit ? ' (' . $item->unit . ')' : '')) : '',
                'bill_no'               => $transaction->bill_no,
                'bill'                  => formatIndianCurrency($transaction->bill),
                'paid_amount'           => formatIndianCurrency($transaction->paid_amount),
                'paid_mode'             => $transaction->payment_mode,
                'paid_mode_id'          => $transaction->payment_mode_id,
                'quantity'              => $transaction->quantity,
                'current_quantity'      => $transaction->current_quantity,
                'vehicle_number'        => $transaction->vehicle_number,
                'current_meter_reading' => $transaction->current_meter_reading,
                'billing_date'          => $transaction->billing_date->format('d-m-Y'),
                'remarks'               => $transaction->remarks,
                'created_at'            => $transaction->created_at->format('d-m-Y h:i:s A'),
                'updated_at'            => $transaction->updated_at->format('d-m-Y h:i:s A'),
                'bill_paid_status'      => $transaction->bill_paid_status,
                'created_by'            => $fullName,
                'reference_no'          => $transaction->reference_no,
                'is_paidable'           => $transaction->is_paidable,
                'for_month'             => $transaction->for_month,
                'staff_name'            => $staff ?  getFullName($staff->first_name, $staff->middle_name, $staff->last_name) : '',
                'staff_id'              => $staff ? $staff->staff_id : ''
            ];
        });



        $response        = [
                                'data'             => $transformed,
                                'totalPaidAmount'  => formatIndianCurrency($totalPaidAmount)
                            ];

        // Return transformed data as JSON
        return response()->json($response);
    }

       //Export Inventory
       public function exportSalaryInventory(Request $request, $client)
       {
                // Fetch search parameters from the request
            $fromDate = $request->input('fromDate')
            ? Carbon::parse($request->input('fromDate'))->format('Y-m-d')
            : Carbon::create(2024, 4, 1)->format('Y-m-d');

            $toDate = $request->input('toDate')
                ? Carbon::parse($request->input('toDate'))->format('Y-m-d')
                : Carbon::now()->format('Y-m-d');


            $item_id = $request->input('item_id');
            $staff_id = $request->input('staff_id');
            $category = InventoryCategory::where('slug','OPERATING_EXPENSES')->first();
            // Build query
            $query = InventoryTransaction::query();
            $query->where('category_id',$category->id);
            if (!empty($fromDate)) {
                $query->whereDate('created_at', '>=', $fromDate);
            }

            if (!empty($toDate)) {
                $query->whereDate('created_at', '<=', $toDate);
            }

            if ($item_id && $item_id != 'ALL') {
                $query->where('item_id', $item_id);
            }

            if ($staff_id && $staff_id != 'ALL') {
                $query->where('staff_id', $staff_id);
            }
            // Get the filtered results
            $transactions = $query->get();
           // Generate filename with the current date
           $fileName = generateSortForm(getSchoolName($client)).'-Salary Expences-' . Carbon::now()->format('dmY') . '.csv';

           // Define CSV headers
           $headers = [
               "Content-type" => "text/csv",
               "Content-Disposition" => "attachment; filename={$fileName}",
               "Pragma" => "no-cache",
               "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
               "Expires" => "0"
           ];

           // Define the columns for the CSV
           $columns = [
            'ID',
            'Staff ID',
            'Staff Name',
            'Type',
            'Amount',
            'For Month',
            'Payment Mode',
            'Payment Id',
            'Date',
            'Add By',
           ];

           // Open a callback to write the CSV file
           $callback = function () use ($transactions, $columns) {
               $file = fopen('php://output', 'w');
               fputcsv($file, $columns);

               // Write each inventory transaction to the CSV
               foreach ($transactions as $transaction) {
                   $item      = $transaction->itemBySlug();
                   $createdBy = $transaction->addBy();
                   $fullName  = $createdBy ? getFullName($createdBy->first_name, $createdBy->middle_name, $createdBy->last_name) : '';
                   $staff     =  $transaction->staff_id ? $transaction->staff() : null;
                   fputcsv($file, [
                       $transaction->id,
                       $staff ? $staff->staff_id : '',
                       $staff ?  getFullName($staff->first_name, $staff->middle_name, $staff->last_name) : '',
                       $item ? $item->item_name : '',
                       $transaction->paid_amount,
                       $transaction->for_month,
                       $transaction->payment_mode,
                       $transaction->payment_mode_id,
                       $transaction->created_at ? $transaction->created_at->format('d-m-Y h:i:s A') : '',
                       $transaction->created_by ? $fullName : ''
                   ]);
               }

               fclose($file);
           };

           // Return the streamed response
           return Response::stream($callback, 200, $headers);
       }

}
