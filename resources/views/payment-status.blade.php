<h1>Payment {{ $status }}</h1>
<pre>{{ print_r($data, true) }}</pre>
<a href="/payment">Try Again</a>

<div style="text-align: center; margin-top: 50px;">
    @if($status == 'Success')
        <h1 style="color: green;">✔ Payment Successful!</h1>
    @else
        <h1 style="color: red;">✘ Payment Failed</h1>
    @endif

    <p>Order ID: {{ $txn->merchant_order_id }}</p>
    <p>Amount: ₹{{ $txn->amount }}</p>
    <a href="/pay">Back to Home</a>
</div>
