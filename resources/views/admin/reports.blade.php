@extends('layouts.admin')

@section('title', 'System Reports')
@section('header_title', 'Reports')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-normal text-gray-800">Generate Reports</h1>
        <div class="text-sm text-gray-500"><span class="text-blue-500">Home</span> / Reports</div>
    </div>

    <div class="bg-white rounded border-t-2 border-purple-500 shadow-sm p-8 text-center">
        <i class="fa-solid fa-print text-5xl text-gray-300 mb-4"></i>
        <h2 class="text-xl font-bold text-gray-700 mb-2">Printable Reports & Analytics</h2>
        <p class="text-gray-500">Soon you will be able to export PDF and Excel reports for population data, revenue, and blotter history.</p>
    </div>
@endsection