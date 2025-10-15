<div>
    <!-- resources/views/livewire/sidebar.blade.php -->
<div class="h-screen bg-gray-800 text-white w-64">
    <div class="flex items-center justify-center py-8">
        <h2 class="text-2xl font-bold text-white">Dashboard</h2>
    </div>
    <div class="px-4 py-6">
        <ul>
            <li><a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-700">Dashboard</a></li>
            <li><a href="{{ route('profile') }}" class="block px-4 py-2 hover:bg-gray-700">Profile</a></li>
            <li><a href="{{ route('settings') }}" class="block px-4 py-2 hover:bg-gray-700">Settings</a></li>
        </ul>
    </div>
</div>

</div>
