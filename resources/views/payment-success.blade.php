<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 text-center">

        <h2 class="text-success">✅ Payment Successful</h2>

        <pre>{{ print_r($data, true) }}</pre>

        <a href="/" class="btn btn-primary mt-3">Go Back</a>
    </div>
</div>

</body>
</html>
