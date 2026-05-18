@extends('layouts.user')

@section('title', 'Checkout')

@section('content')

<!-- Breadcrumbs Start -->
<div class="rs-breadcrumbs bg7 breadcrumbs-overlay">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">Checkout</h1>
                    <ul>
                        <li><a href="{{ url('') }}">Home</a></li>
                        <li>Checkout</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Checkout Page -->
<div class="rs-check-out sec-spacer">
    <div class="container">
        <div class="row">
            <!-- Billing & Shipping -->
            <div class="col-lg-8 col-md-12">
                <h3 class="title-bg">Billing Details</h3>
                <div class="check-out-box">
                    <form method="POST" action="{{ route('checkout.place') }}">
                        @csrf
                        <fieldset>
                            <div class="row">
                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label>First Name*</label>
                                        <input name="fname" class="form-control" type="text" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12">
                                    <div class="form-group">
                                        <label>Last Name*</label>
                                        <input name="lname" class="form-control" type="text" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Company</label>
                                        <input name="company" class="form-control" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email*</label>
                                        <input name="email" class="form-control" type="email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Phone*</label>
                                        <input name="phone" class="form-control" type="text" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Country*</label>
                                        <select name="country" class="form-control" required>
                                            <option value="">Select Your Country</option>
                                            <option>Bangladesh</option>
                                            <option>China</option>
                                            <option>USA</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Address*</label>
                                        <input name="address" class="form-control" type="text" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Street Address</label>
                                        <input name="street" placeholder="Apartment, suite, unit etc. (optional)" class="form-control" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Town / City*</label>
                                        <input name="city" class="form-control" type="text" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>District*</label>
                                        <select name="district" class="form-control" required>
                                            <option value="">Select District</option>
                                            <option>Dhaka</option>
                                            <option>Chattogram</option>
                                            <option>Khulna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Postcode / ZIP*</label>
                                        <input name="zipcode" class="form-control" type="text" required>
                                    </div>
                                </div>
                            </div>

                            <div class="checkbox mb-3">
                                <label><input type="checkbox" name="create_account"> Create an account?</label>
                            </div>
                        </fieldset>
                </div>

                <!-- Shipping -->
                <div class="shipping-box">
                    <h3 class="title">Shipping Details</h3>
                    <div class="checkbox mb-3">
                        <label><input type="checkbox" name="different_address"> Ship to a different address</label>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-0">
                                <label>Order Notes</label>
                                <textarea name="order_notes" class="form-control" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Order Summary & Payment -->
            <div class="col-lg-4 col-md-12">
                <h3 class="title-bg">Your Order</h3>
                <div class="product-list">
                    @php $subtotal = 0; @endphp
                    @foreach(session('cart') ?? [] as $item)
                        @php $total = $item['price'] * $item['quantity']; $subtotal += $total; @endphp
                        <div class="product-demo d-flex justify-content-between mb-2">
                            <div>
                                <h5>{{ $item['title'] }}</h5>
                                <small>Qty: {{ $item['quantity'] }}</small>
                            </div>
                            <div>
                                <h5>${{ number_format($total,2) }}</h5>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="product-price mt-3">
                    <table class="table">
                        <tr>
                            <td>Subtotal</td>
                            <td>${{ number_format($subtotal,2) }}</td>
                        </tr>
                        <tr>
                            <td>Shipping</td>
                            <td>
                                <input type="radio" name="shipping" value="standard" checked> Standard $10 <br>
                                <input type="radio" name="shipping" value="express"> Express $19
                            </td>
                        </tr>
                        <tr>
                            @php
                                $shippingCost = 10; // default
                                // adjust if express selected via JS (optional)
                                $totalWithShipping = $subtotal + $shippingCost;
                            @endphp
                            <td>Total</td>
                            <td>${{ number_format($totalWithShipping,2) }}</td>
                        </tr>
                    </table>
                </div>

                <div class="rs-payment-system mt-3">
                    <div class="payment-radio-btn1 mb-2">
                        <input type="radio" name="payment_method" value="check" checked> Check payments
                        <p>Please send a check to Store Name, Store Street, Store Town, Store State / County, Store Postcode.</p>
                    </div>
                    <div class="payment-radio-btn2 mb-2">
                        <input type="radio" name="payment_method" value="paypal"> Paypal
                    </div>

                    <button type="submit" class="btn btn-success btn-block">Order Now</button>
                </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- Checkout Page End -->

@endsection
