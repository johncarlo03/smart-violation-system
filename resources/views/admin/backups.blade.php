<x-app-layout>

    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-2">
            Database Backup
        </h1>

        <p class="text-gray-600 mb-6">
            Download a backup of the system database.
        </p>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-lg font-semibold mb-2">
                Create Database Backup
            </h2>

            <p class="text-gray-600 mb-4">
                Generate and download a backup of the system database.
            </p>

            <a href="{{ route('admin.backups.download') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg">
                Download Database Backup
            </a>

        </div>

    </div>

</x-app-layout>