@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    <h1 class="text-4xl font-bold mb-10 text-center text-[#4a3e36]">Admin Dashboard</h1>

    {{-- PRODUCTS --}}
    <div class="mb-12">
        <h2 class="text-2xl font-semibold mb-4 text-[#4a3e36]">DataProducts</h2>
        <div class="overflow-x-auto bg-white rounded-lg shadow-lg mb-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-[#cbb799] text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase">Price</th>
                        <th class="px-6 py-3 text-center text-sm font-medium uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $p)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $p->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center flex justify-center space-x-2">
                            <a href="{{ route('admin.product.edit', $p->id) }}" class="bg-yellow-500 text-white px-4 py-1 rounded hover:bg-yellow-600 transition">Edit</a>
                            <form method="POST" action="{{ route('admin.product.delete', $p->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-4 py-1 rounded hover:bg-red-600 transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
