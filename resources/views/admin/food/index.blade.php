<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Food | EasyCanteen</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        h1 {
            color: #222;
        }

        .add-btn {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #222;
            color: white;
        }

        .food-image {
            width: 75px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        .image-placeholder {
            width: 75px;
            height: 65px;
            background: #e9ecef;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        button {
            padding: 7px 10px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
        }

        .edit {
            background: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 7px 10px;
            border-radius: 4px;
        }

        .delete {
            background: #dc3545;
            color: white;
        }

        .toggle {
            background: #ffc107;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Manage Food Items</h1>

    <a href="{{ url('/admin/dashboard') }}">← Back to Dashboard</a>

    <br><br>

    <a href="{{ url('/admin/food/create') }}" class="add-btn">
        + Add New Food
    </a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Food Image</th>
                <th>Food Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Availability</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($foodItems as $item)
                <tr>
                    <td>{{ $item->id }}</td>

                    <td>
                        @if($item->image)
                            <img
                                src="{{ asset('storage/'.$item->image) }}"
                                alt="{{ $item->name }}"
                                class="food-image"
                            >
                        @else
                            <div class="image-placeholder">🍽️</div>
                        @endif
                    </td>

                    <td>{{ $item->name }}</td>

                    <td>{{ $item->category->name }}</td>

                    <td>₹{{ number_format($item->price, 2) }}</td>

                    <td>
                        {{ $item->is_available ? 'Available' : 'Sold Out' }}
                    </td>

                    <td>
                        <a href="{{ url('/admin/food/'.$item->id.'/edit') }}" class="edit">
                            Edit
                        </a>

                        <form action="{{ url('/admin/food/'.$item->id.'/availability') }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="toggle">
                                Toggle
                            </button>
                        </form>

                        <form action="{{ url('/admin/food/'.$item->id) }}"
                              method="POST" style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this food item?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No food items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>