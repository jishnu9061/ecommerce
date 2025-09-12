<x-app-layout>
    <!-- Header Slot -->
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User
        </h2>
    </x-slot> --}}

    <!-- Main content -->
    <div class="d-flex">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Content Area -->
        <div class="flex-grow-1 p-6">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user->id) }}" method="POST"
                    class="space-y-4 bg-white p-6 rounded shadow">
                    @csrf
                    @method('PUT')
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight text-center">
                        Edit User
                    </h2>
                    <br>
                    <div>
                        <label class="block font-medium">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                    </div>

                    <div>
                        <label class="block font-medium">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                    </div>

                    <div>
                        <label class="block font-medium">Password (leave blank to keep current)</label>
                        <input type="password" name="password"
                            class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                    </div>

                    <div>
                        <label class="block font-medium">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
