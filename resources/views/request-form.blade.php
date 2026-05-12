@extends('layouts.resident')

@section('title', 'Barangay Information')
@section('header_title', 'Information')

@section('content')

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-3xl shadow-xl overflow-hidden">
            
            <div class="bg-blue-900 p-6 text-white text-center">
                <i class="fa-solid fa-file-invoice text-4xl mb-3 text-yellow-400"></i>
                <h2 class="text-2xl font-bold">Document Request</h2>
                <p class="text-blue-200 text-sm">Select the certificate you need</p>
            </div>

            <div class="p-8">
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm border border-red-200">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="/request-document" method="POST">
                    @csrf
                    
                    <div class="space-y-3">
                        <label class="flex items-center justify-between p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all group">
                            <div class="flex items-center">
                                <input type="radio" name="document_type" value="Barangay Clearance" class="w-5 h-5 text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-3 font-semibold text-gray-700">Barangay Clearance</span>
                            </div>
                            <span class="text-blue-600 font-bold">₱50.00</span>
                        </label>

                        <label class="flex items-center justify-between p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all group">
                            <div class="flex items-center">
                                <input type="radio" name="document_type" value="Certificate of Residency" class="w-5 h-5 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 font-semibold text-gray-700 text-sm md:text-base">Cert. of Residency</span>
                            </div>
                            <span class="text-blue-600 font-bold">₱75.00</span>
                        </label>

                        <label class="flex items-center justify-between p-4 border-2 border-gray-100 rounded-2xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition-all group">
                            <div class="flex items-center">
                                <input type="radio" name="document_type" value="Certificate of Indigency" class="w-5 h-5 text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 font-semibold text-gray-700">Cert. of Indigency</span>
                            </div>
                            <span class="text-green-600 font-bold uppercase text-xs">₱50.00</span>
                        </label>
                    </div>

                    <div class="mb-6">
    <label class="block text-sm font-bold text-gray-700 mb-2">Payment Method</label>
    <select name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white" required>
        <option value="paypal">💳 Pay Online (PayPal)</option>
        <option value="cash">💵 Cash on Pick Up</option>
    </select>
</div>
                    <button type="submit" class="w-full mt-8 bg-blue-900 hover:bg-blue-800 text-white font-bold py-4 rounded-2xl shadow-lg transition-transform active:scale-95 flex items-center justify-center space-x-2">
                        <span>Proceed </span>
                        <i class="fa-brands fa-paypal text-xl"></i>
                    </button>

                    <a href="/dashboard" class="block text-center mt-4 text-gray-500 hover:text-gray-800 text-sm font-medium">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Back to Dashboard
                    </a>
                </form>
            </div>

            <div class="bg-gray-50 p-4 text-center border-t border-gray-100">
                <p class="text-xs text-gray-400">Secure payment powered by PayPal Sandbox</p>
            </div>
        </div>
    </div>

</body>
</html>
@endsection