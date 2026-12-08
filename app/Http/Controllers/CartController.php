<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
{
    $product = Product::find($id);
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found',
        ], 404);
    }

    $user = Auth::user();

    // Check if the quantity requested exceeds the available quantity
    $quantityToAdd = $request->input('quantity');
    if ($quantityToAdd > $product->quantity) {
        return response()->json([
            'success' => false,
            'message' => 'Requested quantity exceeds available stock',
        ], 400);
    }

    // Calculate the total price for the quantity
    $totalPrice = $quantityToAdd * $product->price;

    // Check if the product is already in the cart
    $cartItem = $user->cartItems()->where('product_id', $id)->first();
    if ($cartItem) {
        // Update the quantity and total price in the cart item
        $newQuantity = $cartItem->pivot->quantity + $quantityToAdd;
        if ($newQuantity > $product->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity exceeds available stock',
            ], 400);
        }
        $newTotalPrice = $newQuantity * $product->price;
        $user->cartItems()->updateExistingPivot($id, ['quantity' => $newQuantity, 'total_price' => $newTotalPrice]);
    } else {
        // Add the product to the cart with the total price
        $user->cartItems()->attach($id, ['quantity' => $quantityToAdd, 'total_price' => $totalPrice]);
    }

    $product->update([ 'quantity' => $product->quantity - $quantityToAdd, ]);

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart',
    ]);
}

    
    public function listCartItems()
    {
        $user = Auth::user();
        $cart = $user->cartItems;

        return response()->json([
            'success' => true,
            'cart' => $cart,
        ]);
    }

    // public function deleteItem($id)
    // {
    //     $product = Product::find($id);
    //     if (!$product) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Product not found',
    //         ], 404);
    //     }

    //     $user = Auth::user();
    //     $cartItem = $user->cartItems()->where('product_id', $id)->first();
    //     if ($cartItem) { 
    //         $quantityInCart = $cartItem->pivot->quantity;
             
    //          $user->cartItems()->detach($id); 
    //          $product->update([ 'quantity' => $product->quantity + $quantityInCart, ]); 
    //          return response()->json([ 
    //             'success' => true, 
    //             'message' => 'Product removed from cart and quantity updated',
    //          ]); 
    //         } 
    //         else {
    //              return response()->json([ 
    //                 'success' => false, 
    //                 'message' => 'Product not found in cart', 
    //             ], 404); 
    //         }
    // }}
    public function deleteItem(Request $request, $id)
{
    $product = Product::find($id);
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found',
        ], 404);
    }

    $user = Auth::user();
    $cartItem = $user->cartItems()->where('product_id', $id)->first();

    if ($cartItem) {
        $quantityInCart = $cartItem->pivot->quantity;

        // Log the current product quantity and the quantity in the cart
        \Log::info('Current product quantity: ' . $product->quantity);
        \Log::info('Quantity in cart: ' . $quantityInCart);

        // Remove the product from the cart
        $user->cartItems()->detach($id);

        // Log the product quantity before update
        \Log::info('Product quantity before update: ' . $product->quantity);

        // Update the product's quantity in the products table
        $newQuantity = $product->quantity + $quantityInCart;
        $product->update(['quantity' => $newQuantity]);

        // Log the new product quantity after update
        \Log::info('New product quantity after update: ' . $product->quantity);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart and quantity updated',
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart',
        ], 404);
    }
}


}