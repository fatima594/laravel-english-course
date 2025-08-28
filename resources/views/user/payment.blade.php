{{-- @section('header')
    @include('user.header')
@show
<br>
<br>
<br>
<div class="container">
    <h1 style="text-align: center">Checkout</h1>
    <br>
    <br>
    <form action="{{ route('payment.process') }}" method="POST">
        @csrf
        <input type="hidden" name="total" value="{{ $total }}">

        <!-- زر Stripe للانتقال إلى صفحة الدفع باستخدام Stripe Checkout -->
        <button type="submit" class="btn btn-warning">Pay with Stripe</button>
    </form>
</div>

@section('footer')
    @include('user.footer')
@show --}}
