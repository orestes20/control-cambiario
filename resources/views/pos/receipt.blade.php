{{-- resources/views/pos/receipt.blade.php --}}
@extends('layouts.app')

@section('title', 'Recibo de Venta')
@section('header', 'Recibo de Venta')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="bg-gray-50 px-6 py-4 border-b">
        <h2 class="text-2xl font-bold text-gray-900">Recibo de Venta</h2>
        <p class="text-sm text-gray-600">ID de Venta: #{{ $sale->id }}</p>
        <p class="text-sm text-gray-600">Fecha: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p class="text-sm text-gray-600">Usuario: {{ $sale->user->name }}</p>
    </div>

    <div class="px-6 py-4">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio Unitario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($sale->items as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $item->productPresentation->product->name }}
                        <br>
                        <span class="text-xs text-gray-500">{{ $item->productPresentation->presentation_name }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->quantity }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Bs {{ number_format($item->unit_price_bs, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Bs {{ number_format($item->total_price_bs, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 border-t pt-4">
            <div class="flex justify-end">
                <div class="text-right">
                    <p class="text-lg font-bold text-gray-900">Total: Bs {{ number_format($sale->total_amount_bs, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 px-6 py-4 border-t">
        <div class="flex justify-between">
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Imprimir Recibo
            </button>
            <a href="{{ route('pos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Nueva Venta
            </a>
        </div>
    </div>
</div>

<style>
@media print {
    .bg-gray-50, .bg-white, .shadow-lg, .rounded-lg, .border-b, .border-t {
        background: white !important;
        box-shadow: none !important;
        border: 1px solid #000 !important;
    }
    button, a {
        display: none !important;
    }
}
</style>
@endsection
