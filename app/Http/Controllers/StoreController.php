<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
class StoreController extends Controller
{
    public function newStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);
        Store::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return response()->json(['success' => 'Store created successfully.']);
    }


    public function updateStore(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
           'location' => 'sometimes|string|max:255',
        ]);
    
        $store = store::findOrFail($id);
        $updateData = []; 
        if ($request->filled('name')) 
        { 
            $updateData['name'] = $request->name; 
        }
        if ($request->filled('location')) 
        { 
            $updateData['location'] = $request->location; 
        }
        $store->update($updateData);
        return response()->json(['success' => 'store updated successfully.']);
    }



public function listStores()
{
    $Stores = Store::all();
    return response()->json([
        'success' => true,
        'Stores' => $Stores
    ]);
}


public function deleteStore($id)
{
   
    $Store = Store::find($id);

    if (!$Store) {
        
        return response()->json([
            'success' => false,
            'message' => 'Store not found',
        ], 404);
    }
    
    $Store->delete();

  
    return response()->json([
        'success' => true,
        'message' => 'Store deleted successfully',
    ]);
}
public function searchStores(Request $request)
{
    // Check if the request is JSON or form-data and get input accordingly
    $name = $request->isJson() ? $request->json('name') : $request->input('name');

    // Validate the query input
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    // Perform the search
    $store = Store::where('name', 'LIKE', '%' . $name . '%')->get();

    // Return the results
    return response()->json([
        'success' => true,
        'data' => $store,
    ]);
}

}
