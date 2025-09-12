<x-app-layout>

    <!-- Main content -->
    <div class="d-flex">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Content Area -->
        <div class="flex-grow-1 p-6">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Registered At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ optional($user->created_at)->format('Y-m-d H:i') }}</td>
                                    <td>
                                        <!-- Action buttons -->
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>

                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            class="d-inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $users->withQueryString()->links() }}
                    </div>

                    <!-- Export Button Below Table -->
                    <div class="mt-3">
                        <a href="{{ route('export.users') }}" class="btn btn-success">
                            Export to Excel
                        </a>
                        <a href="{{ route('users.create') }}" class="btn btn-success">
                            Create New User
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
