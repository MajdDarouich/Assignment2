<!DOCTYPE html>
<html lang="en" data-theme="forest">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <title>Listing</title>
</head>
<body>
  <form method="GET" action="{{ route('prodcuts.index') }}" class="mx-auto my-6 flex w-3/4 gap-3">
    <input
      type="text"
      name="search"
      value="{{ request('search') }}"
      placeholder="Search by product name"
      class="input input-bordered w-full"
    >
    <button type="submit" class="btn btn-primary">Search</button>
    @if (request('search'))
      <a href="{{ route('prodcuts.index') }}" class="btn btn-ghost">Clear</a>
    @endif
  </form>

    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 mx-auto my-auto w-3/4">
  <table class="table">
    <!-- head -->
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Category</th>
        <th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <!-- row 1 -->
      @foreach ($prodcuts as $prodcut)
        <tr>
            <td>{{ $prodcut->id }}</td>
            <td>{{ $prodcut->name }}</td>
            <td>{{ $prodcut->price }}</td>
          <td>{{ $prodcut->category->label() }}</td>
            <td>{{ $prodcut->created_at }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="mt-4 flex justify-center">
  <a class="btn btn-primary" href="{{ route('prodcuts.create') }}">Create New Product</a>
</div>
</body>
</html>