<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Order;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Batch;
use App\Models\UserCourse;
use App\Models\Company;
use App\Models\Studentadmit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    /**
     * Show checkout page depending on cart type
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        $hasCourse = collect($cart)->contains(fn($item) => $item['type'] === 'course');
        $hasProduct = collect($cart)->contains(fn($item) => $item['type'] === 'product');

        if ($hasCourse && !$hasProduct) {
            return $this->courseCheckoutPage();
        } elseif ($hasProduct && !$hasCourse) {
            return $this->productCheckoutPage();
        } else {
            return redirect()->back()->with('error', 'Cannot mix products and courses in one checkout.');
        }
    }

    /**
     * Product Checkout Page
     */
    public function productCheckoutPage()
    {
        $cart = session()->get('cart', []);
        $page = Company::latest()->first();


        // Filter only products
        $products = collect($cart)->filter(fn($item) => ($item['type'] ?? '') === 'product');

        if ($products->isEmpty()) {
            return redirect()->back()->with('error', 'No products in your cart.');
        }

        $subtotal = $products->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));
        $discount = session('coupon.product.discount_amount') ?? 0;
        $total = max(0, $subtotal - $discount);

        return view('content.user.checkout.product', compact('products', 'page', 'subtotal', 'discount', 'total', 'cart'));
    }

    /**
     * Course Checkout Page
     */
    public function courseCheckoutPage()
    {
        $cart = session()->get('cart', []);
        $page = Company::latest()->first();


        $courses = collect($cart)->filter(fn($item) => ($item['type'] ?? '') === 'course');

        if ($courses->isEmpty()) {
            return redirect()->back()->with('error', 'No courses found in your cart.');
        }

        $subtotal = $courses->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));
        $discount = session('coupon.course.discount_amount') ?? 0;
        $total = max(0, $subtotal - $discount);

        return view('content.user.checkout.course', compact('courses', 'page', 'subtotal', 'discount', 'total', 'cart'));
    }

    /**
     * Checkout for courses
     */
    public function checkoutCourse(Request $request)
    {
        $cart = collect(session()->get('cart', []))->where('type', 'course');

        if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'No courses in cart.');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        session(['email' => $request->email]);

        $order = Order::create([
            'total' => $cart->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1)),
            'status' => 'unpaid', // default unpaid
        ]);

        $userCourseIds = [];

        foreach ($cart as $item) {
            // Save order item
            $order->items()->create([
                'batch_id' => $item['batch_id'] ?? null,
                'course_id' => $item['course_id'] ?? null,
                'price'    => $item['price'] ?? 0,
                'quantity' => $item['quantity'] ?? 1,
                'type'     => 'course',
                'status' => 'unpaid', // default unpaid
            ]);

            // Save enrolled course
            $userCourse = UserCourse::create([
                'name'        => $request->name,
                'email'       => $request->email,
                'phone'       => $request->phone,
                'status' => 'unpaid', // default unpaid
                'batch_id'    => $item['batch_id'] ?? null,


            ]);

            $userCourseIds[] = $userCourse->id;
        }

        session()->forget('cart');
        session(['user_course_ids' => $userCourseIds]);

        // $existingStudent = Studentadmit::where('email', $request->email)->first();

        // if ($existingStudent) {
        //     session(['student_id' => $existingStudent->id]);
        //     return redirect()->route('login')->with('success', 'Welcome back! Your courses are now active.');
        // }

        // return redirect()->route('student.admission')->with('info', 'Please complete your admission form to access courses.');

        return redirect()->route('my.courses')->with('success', 'Course Order  successfully! শীঘ্রই আপনাকে স্টুডেন্ট  ইমেইলে দেওয়া হবেে  আপনি লগইন করে কোর্ষ   এক্সেস পাবেন  ');
    }

    /**
     * Checkout for products
     */
    // public function checkoutProduct(Request $request)
    // {
    //     $cart = collect(session()->get('cart', []))->where('type', 'product');

    //     if ($cart->isEmpty()) {
    //         return redirect()->back()->with('error', 'No products in cart.');
    //     }

    //     $request->validate([
    //         'shipping_name' => 'required|string|max:255',
    //         'email' => 'required|string|max:255',
    //         'shipping_phone' => 'required|string|max:20',
    //         'shipping_address' => 'required|string|max:500',
    //     ]);

    //     $order = Order::create([
    //         'total' => $cart->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1)),
    //         'shipping_name' => $request->shipping_name,
    //         'email' => $request->email,
    //         'shipping_phone' => $request->shipping_phone,
    //         'shipping_address' => $request->shipping_address,
    //         'status' => 'pending',
    //         'shipping_status' => 'pending',
    //     ]);

    //     foreach ($cart as $item) {
    //         $productId = preg_replace('/[^0-9]/', '', $item['id']); // "product_1" → 1

    //         $order->items()->create([
    //             'product_id' => $productId,
    //             'price'      => $item['price'] ?? 0,
    //             'quantity'   => $item['quantity'] ?? 1,
    //             'type'       => 'product',
    //         ]);
    //     }

    //     session()->forget('cart');

    //     return redirect()->route('my.orders')->with('success', 'Product order placed successfully!');
    // }

    public function checkoutProduct(Request $request)
    {
        $cart = collect(session()->get('cart', []))
            ->filter(fn($item) => $item['type'] === 'product')
            ->values();

        if ($cart->isEmpty()) {
            return redirect()->back()->with('error', 'No products in cart.');
        }

        $request->validate([
            'shipping_name'    => 'required|string|max:255',
            'email'            => 'required|string|max:255',
            'shipping_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
        ]);

        // ✅ Save guest email in session
        session(['email' => $request->email]);

        $order = Order::create([
            'total'            => $cart->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1)),
            'shipping_name'    => $request->shipping_name,
            'email'            => $request->email,
            'shipping_phone'   => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'status' => 'unpaid', // default unpaid
            'shipping_status'  => 'pending',
            'user_id'          => Auth::id() ?? null,
        ]);

        foreach ($cart as $item) {
            $productId = preg_replace('/[^0-9]/', '', $item['id']); // "product_1" → 1

            $order->items()->create([
                'product_id' => $productId,
                'price'      => $item['price'] ?? 0,
                'quantity'   => $item['quantity'] ?? 1,
                'type'       => 'product',
            ]);
        }

        session()->forget('cart');

        return redirect()->route('my.orders')->with('success', 'Product order placed successfully!');
    }
}
