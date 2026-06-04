<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Processing Ticket: {{ $ticket->ticket_no }}
            </h2>
            <a href="{{ route('admin.tickets.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Back to Management</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 text-sm font-medium text-green-600 bg-green-100 p-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left: Ticket Info & Status Update -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Ticket Details -->
                    <div class="bg-white shadow-sm sm:rounded-lg px-6 py-6 border border-gray-100">
                        <div class="flex justify-between mb-4">
                            <span class="text-xs font-bold uppercase tracking-widest text-gray-400">{{ $ticket->category->name }}</span>
                            <span class="text-xs text-gray-400">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $ticket->title }}</h3>
                        <div class="prose prose-indigo max-w-none text-gray-700 whitespace-pre-wrap mb-6">
                            {{ $ticket->description }}
                        </div>
                        <hr class="my-6 border-gray-100">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                {{ substr($ticket->user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-bold text-gray-900 leading-tight">{{ $ticket->user->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $ticket->user->email }} (Employee)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Update Status Form -->
                    <div class="bg-white shadow-sm sm:rounded-lg px-6 py-6 border border-indigo-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Update Status & Add Note</h3>
                        <form method="POST" action="{{ route('admin.tickets.update-status', $ticket) }}">
                            @csrf
                            @method('PATCH')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <x-input-label for="status" :value="__('Change Status to:')" />
                                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="on_progress" {{ $ticket->status == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                                        <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <x-input-label for="note" :value="__('Internal / Support Note')" />
                                <textarea id="note" name="note" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Describe what you've done or why the status changed..."></textarea>
                                <p class="mt-1 text-xs text-gray-500">This note will be visible in the activity log.</p>
                                <x-input-error :messages="$errors->get('note')" class="mt-2" />
                            </div>

                            <div class="flex justify-end">
                                <x-primary-button>
                                    Update Ticket Status
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: History Timeline -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 shadow-sm sm:rounded-lg px-6 py-6 border border-gray-200">
                        <h3 class="text-md font-bold text-gray-900 mb-6">History & Audit Log</h3>
                        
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
                                                        <p class="text-[10px] text-gray-500 mt-1">Processed by: {{ $log->user->name }}</p>
                                                    </div>
                                                    <div class="text-right text-[10px] whitespace-nowrap text-gray-500">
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
