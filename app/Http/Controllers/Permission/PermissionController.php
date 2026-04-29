<?php

namespace App\Http\Controllers\Permission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\School;
use App\Models\Menu;
use App\Models\UserPermission;
use App\Models\AppStaffPermission;
use App\Models\Staff;
use Illuminate\Support\Facades\Validator;

class PermissionController extends Controller
{

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

   public function createPermission(Request $request, $client)
{
    // Group web menus by main_menu
    $web_menu = Menu::where('plateform', 'web')
        ->get()
        ->groupBy('main_menu');

    // Group app menus by main_menu
    $app_menu = Menu::where('plateform', 'app')
        ->get()
        ->groupBy('main_menu');

    return view('dashboard.permission.create_permission', compact('client', 'web_menu', 'app_menu'));
}


    public function storePermission(Request $request, $client)
    {
        // Validate request
        $request->validate([
            'post' => 'required|string',
            'permissions' => 'nullable|array',
        ]);

        // Get post role from request
        $post = $request->input('post');

        // Fetch all existing permissions for this post
        $existingPermissions = UserPermission::where('post', $post)->get();

        // Loop through submitted permissions and update/create records
        foreach ($request->permissions as $slug => $status) {
            // Find the original menu details from the database
            $menuData = Menu::where('slug', $slug)->first();

            UserPermission::updateOrCreate(
                [
                    'post' => $post,
                    'slug' => $slug,
                ],
                [
                    'main_menu' => $menuData ? $menuData->main_menu : null,
                    'sub_menu' => $menuData ? $menuData->sub_menu : null,
                    'plateform' => $menuData ? $menuData->plateform : null,
                    'status' => $status
                ]
            );
        }

        // Disable permissions that were not checked
        $existingPermissions->each(function ($permission) use ($request) {
            if (!isset($request->permissions[$permission->slug])) {
                $permission->update(['status' => 0]);
            }
        });

        return redirect()->back()->with('success', 'Permissions updated successfully!');
    }

      // Fetch permissions dynamically
      public function fetchPermissions(Request $request, $client, $post)
      {
          changeDB($client);
         // $post = 'ACCOUNTANT';
          $permissions = UserPermission::where('post', $post)->pluck('status', 'slug')->toArray();
          return response()->json($permissions);
      }
      
   public function fetchAPPPermissionMenu(Request $request, $client, $staff_id = null)
{
    changeDB($client);

    // Saare active menus fetch karein
    $permissions = Menu::where('plateform', 'app')
        ->where('status', 'ACTIVE')
        ->get()
        ->map(function ($menu) use ($staff_id) {
            
            $isAllotted = false;
            if ($staff_id) {
                // Check karein ki pivot table mein entry hai ya nahi
                $isAllotted = \DB::table('app_permission_staff')
                    ->where('staff_id', $staff_id)
                    ->where('app_permission_id', $menu->id)
                    ->exists();
            }

            $menu->is_allotted = $isAllotted;
            return $menu;
        });

    return response()->json([
        'status' => 'SUCCESS',
        'data' => $permissions
    ]);
}
    
//  public function storeStaffPermissions(Request $request, $client)
// {
//     changeDB($client);

//     $staff = Staff::find($request->staff_id);
    
//     if (!$staff) {
//         return response()->json(['status' => 'ERROR', 'message' => 'Staff not found'], 404);
//     }

//     // Flutter se aayi hui IDs: [46, 47, 50]
//     $permissionIds = $request->permission_ids ?? []; 
    
//     $syncData = [];
//     foreach ($permissionIds as $id) {
//         // Pivot table mein extra column 'add_by' bharne ke liye
//         $syncData[$id] = ['add_by' => $request->add_by ?? 'Admin'];
//     }

//     // Ab ye Menu model ke saath sync karega
//     $staff->appPermissions()->sync($syncData);

//     return response()->json([
//         'status' => 'SUCCESS', 
//         'message' => 'Permissions updated successfully'
//     ]);
// }

public function storeStaffPermissions(Request $request, $client)
{
    changeDB($client);

    // 1. Check karein ki single ID aayi hai ya Multiple IDs (Bulk)
    // Flutter se hum 'staff_ids' bhej rahe hain array mein
    $staffIds = $request->staff_ids; 

    // Agar 'staff_ids' nahi hai toh purane 'staff_id' ko array bana lein (Backward Compatibility)
    if (!$staffIds && $request->staff_id) {
        $staffIds = [$request->staff_id];
    }

    if (empty($staffIds)) {
        return response()->json(['status' => 'ERROR', 'message' => 'No staff selected'], 400);
    }

    // 2. Permission IDs ko sync format mein taiyaar karein
    $permissionIds = $request->permission_ids ?? []; 
    $syncData = [];
    foreach ($permissionIds as $id) {
        $syncData[$id] = ['add_by' => $request->add_by ?? 'Admin'];
    }

    try {
        // 3. Loop chalayein saari Staff IDs par
        foreach ($staffIds as $id) {
            $staff = Staff::find($id);
            if ($staff) {
                // Har staff ke liye permissions sync karein
                $staff->appPermissions()->sync($syncData);
            }
        }

        return response()->json([
            'status' => 'SUCCESS', 
            'message' => count($staffIds) > 1 
                ? 'Permissions updated for all selected staff' 
                : 'Permissions updated successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR', 
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}


}
