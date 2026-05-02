<!DOCTYPE html>
<html>
<head>
    <title>Upload Debug</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow p-6">
        <h1 class="text-xl font-bold mb-4">File Upload Debug</h1>
        
        <form action="/debug-file-upload" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Test Images</label>
                <input type="file" name="images[]" multiple 
                       class="w-full border rounded p-2">
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Test Upload
            </button>
        </form>

        @if(session('debug_info'))
            <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('debug_info') }}
            </div>
        @endif
    </div>

    <script>
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            console.log('Files selected:', this.files.length);
            for (let file of this.files) {
                console.log('File:', file.name, file.size, 'bytes');
            }
        });
    </script>
</body>
</html>