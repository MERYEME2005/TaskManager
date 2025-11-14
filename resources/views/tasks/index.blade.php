<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks Agenda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10 flex flex-col items-center">

    <!-- Header -->
    <div class="w-full max-w-6xl flex justify-between items-center mb-8 px-6">
        <h1 class="text-3xl font-bold text-gray-800">List of Tasks</h1>

        <div class="flex items-center space-x-4">
            <!-- Add Task Button -->
            <a href="{{ route('tasks.create') }}" 
               class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                Add Task
            </a>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="bg-gray-800 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-900 transition">
                    Log Out
                </button>
            </form>
        </div>
    </div>

    <!-- Tasks Table -->
    <div class="w-full max-w-6xl bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="w-full border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    <th class="py-3 px-6 text-left text-gray-700 font-semibold">Title</th>
                    <th class="py-3 px-6 text-left text-gray-700 font-semibold">Description</th>
                    <th class="py-3 px-6 text-left text-gray-700 font-semibold">Completed</th>
                    <th class="py-3 px-6 text-center text-gray-700 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-3 px-6">{{ $task->title }}</td>
                    <td class="py-3 px-6">{{ $task->description }}</td>
                    <td class="py-3 px-6">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            {{ $task->is_completed ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $task->is_completed ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td class="py-3 px-6 text-center space-x-2">
                        <a href="{{ route('tasks.edit', $task->id) }}" 
                           class="bg-blue-500 text-white px-4 py-1 rounded-md hover:bg-blue-600 transition">
                            Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="bg-red-500 text-white px-4 py-1 rounded-md hover:bg-red-600 transition">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
