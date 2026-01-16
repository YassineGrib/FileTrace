@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Card 1 -->
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-500 bg-opacity-10 text-blue-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-white">1,245</h4>
                    <p class="text-sm text-gray-400">Total Documents</p>
                </div>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-500 bg-opacity-10 text-green-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-white">12</h4>
                    <p class="text-sm text-gray-400">Active Companies</p>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-500 bg-opacity-10 text-purple-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-white">45</h4>
                    <p class="text-sm text-gray-400">Subsidiaries</p>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-500 bg-opacity-10 text-yellow-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-2xl font-bold text-white">8</h4>
                    <p class="text-sm text-gray-400">Pending Review</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-white">Recent Activity</h3>
            <button class="text-sm text-blue-400 hover:text-blue-300">View All</button>
        </div>
        <div class="p-6">
            <div class="flex flex-col space-y-4">
                <!-- Timeline Item 1 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-300">New document <span class="text-white font-medium">Contract
                                #4021</span> added to <span class="text-white font-medium">Acme Corp</span></p>
                        <span class="text-xs text-gray-500">2 hours ago</span>
                    </div>
                </div>
                <!-- Timeline Item 2 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-green-500"></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-300">Company <span class="text-white font-medium">Globex Inc.</span> was
                            created</p>
                        <span class="text-xs text-gray-500">5 hours ago</span>
                    </div>
                </div>
                <!-- Timeline Item 3 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-purple-500"></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-300">Subsidiary <span class="text-white font-medium">Globex
                                Logistics</span> added</p>
                        <span class="text-xs text-gray-500">1 day ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection