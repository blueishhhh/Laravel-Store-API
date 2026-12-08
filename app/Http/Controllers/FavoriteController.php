<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Auth;

class FavoriteController extends Controller
{
    public function addToFavorites($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $user = Auth::user();
        $user->favorites()->attach($id);

        return response()->json([
            'success' => true,
            'message' => 'Product added to favorites',
        ]);
    }

    public function removeFromFavorites($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $user = Auth::user();
        $user->favorites()->detach($id);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from favorites',
        ]);
    }

    public function listFavorites()
    {
        $user = Auth::user();
        $favorites = $user->favorites;

        return response()->json([
            'success' => true,
            'favorites' => $favorites,
        ]);
    }
}
