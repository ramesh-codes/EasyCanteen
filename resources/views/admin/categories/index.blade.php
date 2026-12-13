<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management | EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .top-buttons {
            margin: 20px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        a, button {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            background: #0d6efd;
        }

        .edit {
            background: #198754;
        }

        .toggle {
            background: #fd7e14;
        }

        .delete {
            background: #dc3545;
        }

        .message {
            padding: 12px;
            background: #d1e7dd;
            color: #0f5132;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            padding: 12px;
            background: #f8d7da;
            color: #842029;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #212529;
            color: white;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Category Management</h1>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="top-buttons">
        <a href="{{ url('/admin/categories/create') }}">+ Add New Category</a>
        <a href="{{ url('/admin/food') }}">Manage Food Items</a>
        <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description ?? 'N/A' }}</td>

                    <td>
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    <td>
                        <div class="actions">

                            <a class="edit"
                               href="{{ url('/admin/categories/'.$category->id.'/edit') }}">
                                Edit
                            </a>

                            <form action="{{ url('/admin/categories/'.$category->id.'/status') }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button class="toggle" type="submit">
                                    {{ $category->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>

                            <form action="{{ url('/admin/categories/'.$category->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                                @csrf
                                @method('DELETE')

                                <button class="delete" type="submit">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit" class="delete">Logout</button>
    </form>

</div>

</body>
</html>