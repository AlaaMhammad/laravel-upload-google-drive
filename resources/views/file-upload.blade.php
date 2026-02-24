<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload to Google Drive</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-100vh ">

    <div class="flex items-center justify-center mt-52">

        <div class="max-w-4xl w-full bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6 text-center">Upload File Or Image to Google Drive</h2>


            <div class="space-y-6">
                <form action="{{ route('file-upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label for="file"
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 relative overflow-hidden  @error('file') border-red-500 @enderror">

                            <div id="upload-placeholder" class="flex flex-col items-center justify-center">
                                <p class="mb-2 text-sm text-gray-500">
                                    <span class="font-semibold">Click to upload</span>
                                </p>
                                <p class="text-xs text-gray-500">Any file or image up to 10MB</p>
                            </div>

                            <div id="preview" class="absolute inset-0 hidden flex items-center justify-center"></div>

                            <input id="file" name="file" type="file" class="hidden"
                                onchange="previewFile(event)" />
                        </label>
                    </div>
                    @error('file')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
            </div>

            <div>
                <button type="submit"
                    class="w-full cursor-pointer flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mt-4">
                    Upload File
                </button>
            </div>
            </form>

        </div>
    </div>

    <script>
        function previewFile(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('upload-placeholder');

            preview.innerHTML = "";

            if (!file) return;

            // أخفي النص
            placeholder.classList.add("hidden");
            preview.classList.remove("hidden");

            if (file.type.startsWith("image/")) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.className = "max-h-full max-w-full object-contain";
                    preview.appendChild(img);
                }

                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = `<p class="text-sm text-gray-700">📄 ${file.name}</p>`;
            }
        }
    </script>
</body>

</html>
