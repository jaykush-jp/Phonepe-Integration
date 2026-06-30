if ($statusData['state'] === 'COMPLETED') {
            return view('payment-status', [
                'status' => 'Success',
                'data' => $statusData,
                'txn' => $txn
            ]);
        } else {
            return view('payment-status', [
                'status' => 'Failed',
                'data' => $statusData,
                'txn' => $txn
            ]);
        }
