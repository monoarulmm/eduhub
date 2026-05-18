<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Company;
use App\Models\UserCourse;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProductPaid;
use App\Mail\CoursePaid;
use App\Models\Offer;
use App\Models\Batch;


use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;


class OrderController extends Controller
{
    /**
     * Show single order details
     */
    public function show($orderId)
    {

        $page = Company::latest()->first();
        $order = Order::with('items')->findOrFail($orderId);

        // Current user email (logged-in or guest)
        $userEmail = Auth::check() ? Auth::user()->email : session('guest_email');

        // Ensure authorization
        if ($userEmail && $order->email !== $userEmail) {
            abort(403, 'Unauthorized');
        }

        $products = $order->items->where('type', 'product');
        $courses  = $order->items->where('type', 'course');

        return view('content.user.orders.show', compact('order', 'page', 'products', 'courses'));
    }

    /**
     * Show all product orders for current user/email
     */

    public function myOrders()
    {

        $page = Company::latest()->first();
        // Use logged-in email OR session email (guest)
        $userEmail = Auth::check() ? Auth::user()->email : session('email');

        // If no email at all, just show empty
        if (!$userEmail) {
            $orders = collect(); // empty collection
        } else {
            $orders = Order::with(['items.product'])
                ->where('email', $userEmail)
                ->latest()
                ->get();

            // Filter only orders with at least one product
            $orders = $orders->filter(
                fn($order) =>
                $order->items->contains(fn($item) => $item->type === 'product')
            );
        }

        // Manual pagination
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $orders->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedOrders = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $orders->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('content.user.orders.my_orders', [
            'orders' => $paginatedOrders,
            'page' => $page
        ]);
    }
    public function submitPayment(Request $request, Order $order)
    {

        $request->validate([
            'payment_number' => 'required|string|max:100',
            'transaction_id' => 'required|string|max:100',
        ]);


        $order->payment_number = $request->payment_number;
        $order->transaction_id = $request->transaction_id;

        $order->save();

        $adminEmail = 'hanif@duet.ac.bd'; // এখানে আসল অ্যাডমিন ইমেইল দিন
        Mail::to($adminEmail)->send(new ProductPaid($order));


        return redirect()->back()->with('success', 'Payment info submitted. Waiting for admin confirmation.');
    }


    // Update payment status
    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:unpaid,paid,cancelled',
        ]);

        $order = Order::findOrFail($orderId);
        $order->status = $request->status;
        $order->save();


        return back()->with('success', 'Payment status updated successfully.');
    }

    // Update shipping status
    public function updateShipping(Request $request, $orderId)
    {
        $request->validate([
            'shipping_status' => 'required|in:pending,delivered',
        ]);

        $order = Order::findOrFail($orderId);
        $order->shipping_status = $request->shipping_status;
        $order->save();

        return back()->with('success', 'Shipping status updated successfully.');
    }
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $order->delete();

        return redirect()->back()->with('success', 'Order deleted successfully.');
    }

    /**
     * Show all course orders for current user/email
     */
    public function myCourses()
    {

        $page = Company::latest()->first();
        // logged-in user বা guest session email
        $userEmail = Auth::check() ? Auth::user()->email : session('email');

        if (!$userEmail) {
            $enrolledCourses = collect(); // empty collection
        } else {
            $enrolledCourses = UserCourse::with('batch')
                ->where('email', $userEmail)
                ->latest()
                ->get();
        }

        return view('content.user.orders.my_courses', compact('enrolledCourses', 'page', 'userEmail'));
    }

    // Submit payment info
    public function submitPaymentCourse(Request $request, $courseId)
    {
        $request->validate([
            'payment_number' => 'required|string|max:20',
            'transaction_id' => 'required|string|max:100',
        ]);

        $course = UserCourse::findOrFail($courseId);

        $course->payment_number = $request->payment_number;
        $course->transaction_id = $request->transaction_id;
        $course->status = 'unpaid'; // Admin will verify later
        $course->save();

        $adminEmail = 'hanif@duet.ac.bd'; // এখানে আসল অ্যাডমিন ইমেইল দিন
        Mail::to($adminEmail)->send(new CoursePaid($course));

        return back()->with('success', 'Payment info submitted! Waiting for admin verification.');
    }


    public function updateStatusCourse(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:unpaid,paid,cancelled',
        ]);

        $usercourse = UserCourse::findOrFail($orderId);
        $usercourse->status = $request->status;
        $usercourse->save();

        return back()->with('success', 'Payment status updated successfully.');
    }
    public function deleteCourse($id)
    {
        $userCourse = UserCourse::find($id);

        if (!$userCourse) {
            return redirect()->back()->with('error', 'User course not found.');
        }

        $userCourse->delete();

        return redirect()->back()->with('success', 'User course deleted successfully.');
    }

    // Access course link (only for paid courses)

    /**
     * Product order success page
     */
    public function productSuccess($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        $userEmail = Auth::check() ? Auth::user()->email : session('guest_email');

        if ($userEmail && $order->email !== $userEmail) {
            abort(403, 'Unauthorized');
        }

        $products = $order->items->where('type', 'product');

        return view('content.user.orders.product-success', compact('orderId', 'products'));
    }

    /**
     * Course order success page
     */
    public function courseSuccess($orderId)
    {
        $order = Order::with('items.batch')->findOrFail($orderId);
        $userEmail = Auth::check() ? Auth::user()->email : session('guest_email');

        if ($userEmail && $order->email !== $userEmail) {
            abort(403, 'Unauthorized');
        }

        $courses = $order->items->where('type', 'course');

        return view('content.user.orders.course-success', compact('orderId', 'courses'));
    }



    public function storeUserCourse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'offer_id' => 'required|exists:offers,id',
            'batch_id' => 'required|exists:batches,id',
        ]);

        // Offer ও Batch রিলেশন আনা
        $offer = \App\Models\Offer::with('batch')->findOrFail($request->offer_id);
        $batch = $offer->batch;

        // 🔹 Email session এ সংরক্ষণ (my.courses এর জন্য দরকার)
        session(['email' => $request->email]);

        // 🧾 সরাসরি user_courses টেবিলে সেভ করা
        \App\Models\UserCourse::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'offer_id'        => $offer->id,
            'batch_id'        => $batch->id,
            'price'           => $batch->price ?? 0,
            'payment_status'  => 'unpaid',  // default unpaid
            'payment_number'  => null,
            'transaction_id'  => null,
            'student_id'      => null,
            'pass'            => null,
        ]);

        return redirect()
            ->route('my.courses')
            ->with('success', 'Course Order successfully! ');
    }
}
