<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Log Aktivitas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">

                <table class="min-w-full border border-gray-200 rounded">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">User</th>
                            <th class="px-4 py-2 border">Aktivitas</th>
                            <th class="px-4 py-2 border">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($logs as $item)
                            <tr>
                                <td class="border px-4 py-2">
                                    {{ $item->user->nama ?? $item->user->username }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ $item->aktivitas }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ $item->tanggal_aktivitas }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $logs->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
