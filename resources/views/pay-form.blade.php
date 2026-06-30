<!DOCTYPE html>
<html>

<head>
    <title>PhonePe Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card p-4 shadow mx-auto" style="max-width:400px;">
            <h3 class="text-center">💜 PhonePe Payment</h3>

            <form method="POST" action="{{ route('phonepe.pay') }}">
                @csrf
                <input type="number" name="amount" class="form-control mb-3" placeholder="Enter Amount (INR)" required>
                <button type="submit" class="btn btn-primary w-100">Pay Now</button>
            </form>
        </div>
    </div>

</body>

</html>
