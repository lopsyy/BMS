@extends('layouts.admin')

@section('title', 'Document Requests')
@section('header_title', 'Certificates')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Certificate Requests</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Certificates</div>
    </div>

    <div class="bg-white rounded border-t-2 border-amber-400 shadow-sm">
        <div class="border-b px-4 py-3 bg-gray-50 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fa-solid fa-folder-open text-gray-500 mr-2"></i>
                <h3 class="font-semibold text-gray-700">PENDING & COMPLETED REQUESTS</h3>
            </div>
            <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">Total: {{ $documentRequests->count() }}</span>
        </div>
        
        <div class="p-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Resident</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Document Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Status / Payment</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider border-b">Date Requested</th>
                    </tr>
                </thead>
               <tbody class="bg-white divide-y divide-gray-200">
    @forelse($documentRequests as $request)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $request->user->name ?? 'Unknown User' }}</td>
            <td class="px-4 py-3 text-sm text-gray-700">{{ $request->document_type }}</td>
            
            <td class="px-4 py-3 text-sm flex items-center space-x-3">
                @php
                    $status = strtolower($request->status);
                    if (str_contains($status, 'pending') || str_contains($status, 'awaiting')) {
                        $badgeColor = 'bg-amber-100 text-amber-800 border border-amber-300';
                    } elseif (str_contains($status, 'ready') || str_contains($status, 'released') || str_contains($status, 'paid')) {
                        $badgeColor = 'bg-emerald-100 text-emerald-800 border border-emerald-300';
                    } else {
                        $badgeColor = 'bg-gray-100 text-gray-800 border border-gray-300';
                    }
                @endphp
                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $badgeColor }}">
                    {{ $request->status }}
                </span>

                <form action="{{ route('admin.certificates.update-status', $request->id) }}" method="POST" class="flex items-center space-x-2">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 p-1.5 rounded bg-white shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="" disabled selected>Update Status...</option>
                        <option value="Pending">Pending</option>
                        <option value="Ready to Pick Up">Ready to Pick Up</option>
                    </select>
                </form>
            </td>

            <td class="px-4 py-3 text-sm text-gray-500">{{ $request->created_at->format('M d, Y - h:i A') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="px-4 py-8 text-center text-gray-500">No document requests found.</td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
@endsection