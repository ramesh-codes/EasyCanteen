<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food | EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        textarea {
            height: 90px;
        }

        .checkbox {
            width: auto;
        }

        button {
            background: #198754;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .preview {
            width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 12px;
            display: none;
        }

        .hint {
            color: #666;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add New Food Item</h1>

    <form action="{{ url('/admin/food') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <label>Food Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Price (₹)</label>
        <input type="number" name="price" step="0.01"
               min="0" value="{{ old('price') }}" required>
        @error('price')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Food Image</label>
        <input type="file" name="image" id="image"
               accept="image/jpeg,image/png,image/webp">

        <p class="hint">Supported formats: JPG, PNG and WEBP. Maximum size: 2 MB.</p>

        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror

        <img id="imagePreview" class="preview" alt="Food image preview">

        <label>
            <input type="checkbox" name="is_available" value="1"
                   class="checkbox" checked>
            Available for students
        </label>

        <button type="submit">Save Food Item</button>
    </form>

    <a href="{{ url('/admin/food') }}" class="back">
        ← Back to Food Management
    </a>

</div>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const preview = document.getElementById('imagePreview');
        const file = event.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });
</script>

</body>
</html>