<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ticket Details: {{ $ticket->ticket_no }}
            </h2>
            <a href="{{ route('tickets.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Back to List</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Main Ticket Info -->
                <div class="md:col-span-2">
                    <div class="bg-white shadow-sm sm:rounded-lg px-6 py-6 border border-gray-100">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $ticket->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">{{ $ticket->category->name }} • Submitted on {{ $ticket->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div>
                                @php
                                    $statusClasses = [
                                        'open' => 'bg-blue-100 text-blue-800',
                                        'on_progress' => 'bg-yellow-100 text-yellow-800',
                                        'resolved' => 'bg-green-100 text-green-800',
                                        'closed' => 'bg-gray-100 text-gray-800',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusClasses[$ticket->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </div>
                        </div>

                        <div class="prose prose-indigo max-w-none text-gray-700 whitespace-pre-wrap truncate-desc">
                            {{ $ticket->description }}
                        </div>
                    </div>
                </div>

                <!-- History Timeline -->
                <div class="md:col-span-1">
                    <div class="bg-white shadow-sm sm:rounded-lg px-6 py-6 border border-gray-100">
                        <h3 class="text-md font-semibold text-gray-900 mb-6">Activity Log</h3>
                        
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @foreach($ticket->logs as $log)
                                    <li>
                                        <div class="relative pb-8">
                                            @if(!$loop->last)
                                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-3">
                                                <div>
                                                    <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white {{ $log->new_status ? 'bg-indigo-500' : 'bg-gray-400' }}">
                                                        @if($log->new_status == 'resolved')
                                                            <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                            </svg>
                                                        @else
                                                            <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                                            </svg>
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                    <div>
                                                        <p class="text-sm font-bold text-gray-900 leading-tight">{{ $log->action }}</p>
                                                        @if($log->note)
                                                            <p class="text-xs text-gray-600 mt-1 italic">"{{ $log->note }}"</p>
                                                        @endif
                                                        <p class="text-xs text-gray-500 mt-1">By {{ $log->user->name }}</p>
                                                    </div>
                                                    <div class="text-right text-xs whitespace-nowrap text-gray-500">
                                                        <time datetime="{{ $log->created_at }}">{{ $log->created_at->format('d M, H:i') }}</time>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
