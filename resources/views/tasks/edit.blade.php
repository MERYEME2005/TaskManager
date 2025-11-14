<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center py-10">

    <div class="w-full max-w-lg bg-white shadow-lg rounded-xl p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center"> Update Task</h1>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex flex-col">
                <label for="title" class="mb-1 font-medium text-gray-700">Title</label>
                <input type="text" id="title" name="title" value="{{ $task->title }}" required
                       class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div class="flex flex-col">
                <label for="description" class="mb-1 font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" required
                          class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none" rows="4">{{ $task->description }}</textarea>

            <div class="flex items-center space-x-3">
                <input type="checkbox" id="is_completed" name="is_completed"
                       {{ $task->is_completed ? 'checked' : '' }}
                       class="w-5 h-5 text-orange-500 focus:ring-orange-400 border-gray-300 rounded">
                <label for="is_completed" class="text-gray-700 font-medium">Is Completed</label>
            </div>

            <button type="submit"
                    class="w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600 transition">
                Update Task
            </button>
        </form>

        <a href="{{ route('tasks.index') }}" class="block mt-6 text-center text-orange-500 hover:underline">
            ← Back to Tasks
        </a>
    </div>

</body>
</html>
