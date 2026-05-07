@extends('layouts.app')
@section('title', 'User | Create')
@section('Main-Content')
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6">Create New User</h2>
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4 flex items-center">
                <label for="name" class="w-32 text-gray-700 font-medium mb-2">Name</label>
                <div class="flex-1">
                    <input type="text" name="name" id="name"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required placeholder="Your Name">
                </div>
            </div>
            @error('name')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <div class="mb-4 flex items-center">
                <label for="username" class="w-32 text-gray-700 font-medium mb-2">Username</label>
                <div class="flex-1">
                    <input type="text" name="username" id="username"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required placeholder="Your Username">
                </div>
            </div>
            @error('username')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror

        
            <div class="mb-4 flex items-center">
                <label for="image" class="w-32 text-gray-700 font-medium mb-2">Image</label>
                <div class="flex-1">
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="previewImage(this)" required>
                    @error('image')
                        <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
                    @enderror
                    <div id="imagePreviewContainer" class="mt-3 hidden">
                        <img id="imagePreview" src="#" alt="Preview"
                            class="max-w-full h-auto max-h-48 rounded-md border border-gray-300">
                        <button type="button" onclick="removeImage()"
                            class="mt-2 text-sm text-red-600 hover:text-red-800">Remove</button>
                    </div>
                </div>
            </div>

            <div class="mb-4 flex items-center">
                <label for="dob" class="w-32 text-gray-700 font-medium mb-2">Date of Birth</label>
                <div class="flex-1">
                    <input type="date" name="dob" id="dob"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
            </div>
            @error('dob')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <div class="mb-4 flex items-center">
                <label for="role" class="w-32 text-gray-700 font-medium mb-2">Role</label>
                <div class="flex-1">
                    <select name="role" id="role"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Select a role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
            </div>
            @error('role')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <div class="mb-4 flex items-center">
                <label for="position" class="w-32 text-gray-700 font-medium mb-2">Position</label>
                <div class="flex-1">
                    <select name="position" id="position"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Select a position</option>
                        <option value="manager">Manager</option>
                        <option value="IT Technical">IT Technical</option>
                        <option value="Stock Controll">Stock Controller</option>
                        <option value="Call Center Scam">Call Center Scam</option>
                    </select>
                </div>
            </div>
            @error('position')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <div class="mb-4 flex items-center">
                <label for="status" class="w-32 text-gray-700 font-medium mb-2">Status</label>
                <div class="flex-1">
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        <option value="">Select a status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            @error('status')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror
            <div class="mb-4 flex items-center">
                <label for="password" class="w-32 text-gray-700 font-medium mb-2">Password</label>
                <div class="flex-1">
                    <input type="password" name="password" id="password"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required placeholder="Enter Password">
                </div>
            </div>
            @error('password')
                <div class="text-red-500 text-sm mb-4">{{ $message }}</div>
            @enderror

            <div class="mb-4 flex justify-end">
                <button type="submit"
                    class="bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 transition-colors">
                    Create User <i class="fa fa-user"></i>
                </button>
            </div>
        </form>
    </div>
    <script>
        function previewImage(input) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imagePreview = document.getElementById('imagePreview');
                    imagePreview.src = e.target.result;
                    document.getElementById('imagePreviewContainer').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
