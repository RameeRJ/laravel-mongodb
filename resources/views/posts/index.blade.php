<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>MongoDB CRUD</title>
</head>

<body class="bg-gray-100 text-gray-800">

  <div class="container mx-auto p-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-4xl font-extrabold text-blue-600">MongoDB CRUD</h1>
      <a href="{{ route('posts.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow-md transition duration-200">
        + Create
      </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
        {{ session('success') }}
      </div>
    @endif

    <!-- Table Section -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
      <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs uppercase bg-blue-50 text-blue-600">
          <tr>
            <th scope="col" class="px-6 py-3">Title</th>
            <th scope="col" class="px-6 py-3">Body</th>
            <th scope="col" class="px-6 py-3 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($posts as $post)
            <tr class="border-b hover:bg-blue-50">
              <td class="px-6 py-4 font-medium text-gray-900">{{ $post->title }}</td>
              <td class="px-6 py-4 text-gray-700">{{ Str::limit($post->body, 50) }}</td>
              <td class="px-6 py-4 text-center space-x-2">
                <!-- Edit Button -->
                <a href="{{ route('posts.edit', $post->id) }}"
                  class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-semibold shadow-sm transition">
                  Edit
                </a>

                <!-- Delete Button -->
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block"
                      onsubmit="return confirm('Are you sure you want to delete this post?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs font-semibold shadow-sm transition">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                No posts found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
