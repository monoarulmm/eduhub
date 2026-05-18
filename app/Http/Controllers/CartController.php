<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CartService;
use App\Models\Product;
use App\Models\Batch;
use App\Models\Coupon;
use App\Models\Company;

class CartController extends Controller
{
    protected CartService $cart;

    public function __construct(CartService $cartService)
    {
        $this->cart = $cartService;
    }

    /**
     * 🛒 Show cart page
     */
    public function index()
    {
        // Use helper to get numeric arrays
        $products = $this->cart->getByType('product');
        $courses  = $this->cart->getByType('course');
        $others   = $this->cart->getByType('all');

        $total = $this->cart->total();
        $needsShipping = $this->cart->containsPhysical();
        $page = Company::latest()->first();


        return view('content.user.cart.index', compact('products', 'page', 'courses', 'others', 'total', 'needsShipping'));
    }

    /**
     * Add item to cart
     */

    public function add(Request $request)
    {
        // ১. Quantity and Type identify kora
        $quantity = (int) ($request->quantity ?? 1);
        $type = $request->type;
        $cart = session()->get('cart', []);

        // ২. Product logic
        if ($request->product_id && $type === 'product') {
            $product = Product::findOrFail($request->product_id);
            $id = 'product_' . $product->id;

            if (isset($cart[$id])) {
                $cart[$id]['quantity'] += $quantity;
            } else {
                $cart[$id] = [
                    "id" => $product->id,
                    "title" => $product->title,
                    "quantity" => $quantity,
                    "price" => $product->offer_price ?? $product->price,
                    "image" => $product->image,
                    "type" => 'product'
                ];
            }
        }
        // ৩. Course/Batch logic
        elseif ($request->batch_id) {
            $batch = Batch::findOrFail($request->batch_id);
            $id = 'course_' . $batch->id;

            if (isset($cart[$id])) {
                $cart[$id]['quantity'] += $quantity;
            } else {
                $cart[$id] = [
                    "id" => $batch->id,
                    "title" => $batch->name,
                    "quantity" => $quantity,
                    "price" => $batch->offer_price ?? $batch->price,
                    "image" => $batch->image,
                    "type" => 'course'
                ];
            }
        }

        // ৪. Session save kora (Khub-ই guruttopurno)
        session()->put('cart', $cart);

        // ৫. Message shoho redirect (Ei message-ti blade-e dekhabe)
        return redirect()->back()->with('success', 'Item successfully added to cart!');
    }
    // public function add(Request $request)
    // {
    //     $quantity = $request->quantity ?? 1;

    //     if ($request->batch_id) {
    //         $batch = Batch::findOrFail($request->batch_id);
    //         $price = $batch->offer_price ?? $batch->price ?? 0;

    //         $this->cart->add([
    //             'id'       => 'batch'.$batch->id,
    //             'title'    => $batch->name . ' - ' . ($batch->course->name ?? ''),
    //             'price'    => $price,
    //             'image'    => $batch->image,
    //             'type'     => 'course',
    //             'batch_id' => $batch->id,
       
    //         ], $quantity);

    //     } elseif ($request->product_id) {
    //         $product = Product::findOrFail($request->product_id);
    //         $price = $product->offer_price ?? $product->price ?? 0;

    //         $this->cart->add([
    //             'id'    => 'product_'.$product->id,
    //             'title' => $product->title,
    //             'price' => $price,
    //             'image' => $product->image,
    //             'type'  => 'product'
    //         ], $quantity);

    //     } else {
    //         $this->cart->add([
    //             'id'    => uniqid(),
    //             'title' => 'Misc Item',
    //             'price' => 0,
    //             'type'  => 'all'
    //         ], $quantity);
    //     }

    //     return back()->with('success', 'Item added to cart!');
    // }

    /**
     * Update cart quantity
     */
    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $this->cart->update($request->item_id, $request->quantity);

        return back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|string'
        ]);

        $this->cart->remove($request->item_id);

        return back()->with('success', 'Item removed from cart!');
    }

    /**
     * Apply coupon
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
            'item_type'   => 'required|in:product,course',
        ]);

        $itemType = $request->item_type;
        $couponCode = strtoupper($request->coupon_code);

        $coupon = Coupon::where('code', $couponCode)
            ->where('active', true)
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', now());
            })
            ->first();

        if (!$coupon) {
            return back()->with("error.$itemType", 'Invalid or expired coupon code');
        }

        $cartItems = $this->cart->getByType($itemType);
        $discountAmount = 0;
        $applicable = false;

        foreach ($cartItems as $item) {
            if ($coupon->type === 'all' || $coupon->type === $itemType) {
                $applicable = true;
                $discountAmount += ($coupon->discount * ($item['quantity'] ?? 1));
            }
        }

        if (!$applicable) {
            return back()->with("error.$itemType", 'Coupon not applicable for this section');
        }

        session()->put("coupon.$itemType", [
            'code' => $coupon->code,
            'discount' => $coupon->discount,
            'discount_amount' => $discountAmount,
            'type' => $coupon->type
        ]);

        return back()->with("success.$itemType", 'Coupon applied successfully!');
    }

    /**
     * Clear whole cart
     */
    public function clear()
    {
        $this->cart->clear();
        return back()->with('success', 'Cart cleared successfully!');
    }
}
