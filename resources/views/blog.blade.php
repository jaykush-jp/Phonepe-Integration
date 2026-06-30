<!DOCTYPE html>
<html>
<head>
    <title>AI Blog Generator</title>
</head>
<body>

<h2>Generate Blog</h2>

<input type="text" id="topic" placeholder="Enter topic">
<button onclick="generateBlog()">Generate</button>

<pre id="output"></pre>

<script>
function generateBlog() {
    fetch('/blog/generate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            topic: document.getElementById('topic').value
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('output').innerText = data.blog;
    });
}
</script>

</body>
</html>
