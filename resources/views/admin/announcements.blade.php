@extends('layouts.admin')

@section('title', 'Manage Announcements')
@section('header_title', 'Announcements')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Manage Announcements</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Announcements</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded border-t-2 border-indigo-600 shadow-sm p-5">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fa-solid fa-bullhorn text-indigo-600 mr-2"></i> CREATE ANNOUNCEMENT
                </h3>

                <form action="{{ route('admin.announcements.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Category</label>
                        <select name="category" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                            <option value="General">General</option>
                            <option value="Advisory">Advisory / Warning</option>
                            <option value="Event">Event / Program</option>
                            <option value="Health">Health & Safety</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Message Content</label>
                        <textarea name="content" rows="4" required class="w-full border border-gray-300 p-2 rounded text-sm focus:ring-1 focus:ring-indigo-500 outline-none" placeholder="Write the details here..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700 transition duration-150">
                        <i class="fa-solid fa-paper-plane mr-1"></i> Post Announcement
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded border-t-2 border-blue-500 shadow-sm p-5 h-full overflow-y-auto">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                    <i class="fa-solid fa-list text-blue-500 mr-2"></i> POSTED ANNOUNCEMENTS
                </h3>

                <div class="space-y-4">
                    @forelse($announcements as $announcement)
                        <div class="border rounded p-4 bg-gray-50 flex justify-between items-start hover:shadow-sm transition-shadow">
                            <div>
                                <div class="flex items-center space-x-2 mb-1">
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-indigo-100 text-indigo-800 uppercase">
                                        {{ $announcement->category }}
                                    </span>
                                    <span class="text-xs text-gray-400">Posted on {{ $announcement->created_at->format('M d, Y') }}</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-base">{{ $announcement->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $announcement->content }}</p>
                            </div>

                            <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 bg-white p-2 rounded border border-gray-200 hover:bg-gray-100 shadow-sm transition">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 italic">
                            <i class="fa-solid fa-bullhorn text-4xl mb-2 text-gray-300 block"></i>
                            No announcements posted yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection