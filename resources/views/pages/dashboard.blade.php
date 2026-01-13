@extends("layout.app")

@section("title", "Dashboard Overview")

@section("content")
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all duration-300">
            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-full -mr-6 -mt-6 transition-transform group-hover:scale-110"></div>
            <div class="relative z-10">
                <p class="text-slate-500 text-sm font-medium mb-1">Total Services</p>
                <h3 class="text-4xl font-bold text-slate-800">{{ $stats["total_services"] }}</h3>
                <p class="text-xs text-blue-500 font-medium mt-2 flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    +2 New services this week
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all duration-300">
            <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 rounded-full -mr-6 -mt-6 transition-transform group-hover:scale-110"></div>
            <div class="relative z-10">
                <p class="text-slate-500 text-sm font-medium mb-1">Today's Deployment</p>
                <h3 class="text-4xl font-bold text-slate-800">{{ $stats["deploy_today"] }}</h3>
                <p class="text-xs text-purple-500 font-medium mt-2">Active pipelines running</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-emerald-600 p-6 rounded-2xl shadow-lg shadow-green-500/20 text-white relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-green-100 text-sm font-medium mb-1">Server Status</p>
                <h3 class="text-4xl font-bold">{{ $stats["server_status"] }}</h3>
                <p class="text-xs text-green-100 mt-2 opacity-80">All nodes operational</p>
            </div>
            <svg class="absolute right-4 bottom-4 w-16 h-16 text-white opacity-10" fill="currentColor" viewBox="0 0 20 20">
                <path clip-rule="evenodd" d="M2 5a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm14 1a1 1 0 11-2 0 1 1 0 012 0zM2 13a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2zm14 1a1 1 0 11-2 0 1 1 0 012 0z" fill-rule="evenodd"></path>
            </svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-800 text-lg">Recent Activities</h3>
            <button class="text-sm text-blue-600 font-medium hover:underline">View All</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 text-slate-500 text-xs uppercase font-semibold tracking-wider">
                    <tr>
                        <th class="px-8 py-4">Service Name</th>
                        <th class="px-8 py-4">Time Execution</th>
                        <th class="px-8 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($stats["recent_activities"] as $activity)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xs">
                                        {{ substr($activity["service"], 0, 1) }}
                                    </div>
                                    <span class="font-medium text-slate-700">{{ $activity["service"] }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-slate-500 text-sm">
                                {{ $activity["time"] }}
                            </td>
                            <td class="px-8 py-4">
                                @if ($activity["status"] == "Success")
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-600 text-xs rounded-full font-semibold border border-green-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Success
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 text-red-600 text-xs rounded-full font-semibold border border-red-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Failed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
