<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food | EasyCanteen</title>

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
            background: #0d6efd;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .food-image {
            width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 12px;
        }

        .hint {
            color: #666;
            font-size: 13px;
            margin-top: 6px;
        }

        #imagePreview {
            display: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Food Item</h1>

    <form action="{{ url('/admin/food/'.$foodItem->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Food Name</label>
        <input type="text" name="name"
               value="{{ old('name', $foodItem->name) }}" required>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $foodItem->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Description</label>
        <textarea name="description">{{ old('description', $foodItem->description) }}</textarea>
        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Price (₹)</label>
        <input type="number" name="price" step="0.01"
               min="0" value="{{ old('price', $foodItem->price) }}" required>
        @error('price')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Current Food Image</label>

        @if($foodItem->image)
            <img
                src="{{ asset('storage/'.$foodItem->image) }}"
                class="food-image"
                alt="{{ $foodItem->name }}"
            >
        @else
            <p class="hint">No image uploaded for this food item.</p>
        @endif

        <label>Upload New Image</label>

        <input type="file" name="image" id="image"
               accept="image/jpeg,image/png,image/webp">

        <p class="hint">
            Supported formats: JPG, PNG and WEBP. Maximum size: 2 MB.
            Leave empty to keep the current image.
        </p>

        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror

        <img id="imagePreview" class="food-image"
             alt="New food image preview">

        <label>
            <input type="checkbox" name="is_available" value="1"
                   class="checkbox"
                   {{ old('is_available', $foodItem->is_available) ? 'checked' : '' }}>
            Available for students
        </label>

        <button type="submit">Update Food Item</button>

    </form>

    <br>

    <a href="{{ url('/admin/food') }}">← Back to Food Management</a>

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