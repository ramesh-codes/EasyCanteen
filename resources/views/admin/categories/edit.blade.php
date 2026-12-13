<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | EasyCanteen</title>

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

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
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

        .error {
            color: red;
            font-size: 14px;
        }

        a {
            color: #0d6efd;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Category</h1>

    <form action="{{ url('/admin/categories/'.$category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Category Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $category->name) }}"
            required
        >

        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Description</label>

        <textarea name="description">{{ old('description', $category->description) }}</textarea>

        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Update Category</button>
    </form>

    <br><br>

    <a href="{{ url('/admin/categories') }}">← Back to Categories</a>

</div>

</body>
</html>