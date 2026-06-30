<!DOCTYPE html>
<html>
<head>
    <title>AI Chatbot</title>
</head>
<body>

<h2>Chatbot</h2>

<input type="text" id="message" placeholder="Ask something...">
<button onclick="sendMessage()">Send</button>

<p id="response"></p>

<script>
function sendMessage() {
    fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            message: document.getElementById('message').value
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('response').innerText = data.reply;
    });
}
</script>

</body>
</html>
