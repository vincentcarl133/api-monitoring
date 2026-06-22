<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-6">
    <br>
        <div class="mb-5">
            <h1 class="text-3xl font-bold text-gray-800">
                API Monitoring Dashboard
            </h1>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm text-gray-500">
                    Total APIs
                </div>

                <div class="text-4xl font-bold mt-2">
                    {{ $totalApis }}
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm text-gray-500">
                    Online APIs
                </div>

                <div class="text-4xl font-bold text-green-600 mt-2">
                    {{ $onlineApis }}
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm text-gray-500">
                    Offline APIs
                </div>

                <div class="text-4xl font-bold text-red-600 mt-2">
                    {{ $offlineApis }}
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border p-6">
                <div class="text-sm text-gray-500">
                    Average Response
                </div>

                <div class="text-4xl font-bold text-blue-600 mt-2">
                    {{ $avgResponse }}ms
                </div>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow-sm border">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold">
                    Recent Logs
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-gray-50">

                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">
                                API
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">
                                Status
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">
                                Code
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">
                                Response
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider">
                                Checked
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($recentLogs as $log)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 font-medium">
                                    {{ $log->api->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if($log->status == 'online')

                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                            Online
                                        </span>

                                    @else

                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-medium">
                                            Offline
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    {{ $log->status_code ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $log->response_time ?? '-' }} ms
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $log->checked_at }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-10 text-gray-500">
                                    No logs found
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>