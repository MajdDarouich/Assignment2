<!DOCTYPE html>
<html lang="en" data-theme="forest">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <title>Create Product</title>
</head>
<body>
    <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto mt-10">
        <legend class="fieldset-legend">Page details</legend>
        <form action="{{ route('prodcuts.store') }}" method="POST">
        @csrf
        <label for="name" class="label">Name:</label>
        <input type="text" id="name" name="name" class="input my-2" required>

        <label for="price" class="label">Price:</label>
        <input type="number" id="price" name="price" class="input my-2" required>

        <label for="category" class="label">Category:</label>
        <select id="category" name="category" class="select my-2" required>
            @foreach (\App\ProductCategory::cases() as $category)
                <option value="{{ $category->value }}">
                    {{ $category->label() }}
                </option>
            @endforeach
        </select>

        <label for="description" class="label">Description:</label>
        <textarea id="description" name="description" class="textarea my-2"></textarea>

        <button type="submit" class="btn btn-primary mt-4">Create</button>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
    </form>
        
    </fieldset>
</body>
</html>