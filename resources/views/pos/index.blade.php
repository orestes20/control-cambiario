{{-- resources/views/pos/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Punto de Venta')
@section('header', 'Punto de Venta')

@section('content')
<div x-data="posApp()" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Panel de Búsqueda y Productos -->
        <div class="lg:col-span-2">
            <!-- Buscador -->
            <div class="mb-4">
                <div class="relative">
                    <input 
                        x-ref="searchInput"
                        x-model="searchQuery"
                        @input.debounce="searchProducts"
                        type="text" 
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Buscar productos por nombre o categoría...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Resultados de Búsqueda -->
            <div x-show="searchResults.length > 0" class="mb-4">
                <div class="bg-white shadow overflow-hidden sm:rounded-md">
                    <ul class="divide-y divide-gray-200">
                        <template x-for="product in searchResults" :key="product.id">
                            <li @click="addToCart(product)" class="px-6 py-4 hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900" x-text="product.product.name"></p>
                                        <p class="text-sm text-gray-500" x-text="product.presentation_name"></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">
                                            Bs <span x-text="Number(product.current_price?.sale_price_bs || 0).toFixed(2)"></span>
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Stock: <span x-text="product.stock_quantity"></span>
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <!-- Productos por Categoría -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Productos Disponibles</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <template x-for="product in products" :key="product.id">
                            <div @click="addToCart(product)" class="border rounded-lg p-4 hover:shadow-md cursor-pointer transition-shadow">
                                <h4 class="font-medium text-gray-900" x-text="product.product.name"></h4>
                                <p class="text-sm text-gray-500" x-text="product.presentation_name"></p>
                                <div class="mt-2 flex justify-between items-center">
                                    <span class="text-lg font-semibold text-gray-900">
                                        Bs <span x-text="Number(product.current_price?.sale_price_bs || 0).toFixed(2)"></span>
                                    </span>
                                    <span class="text-sm text-gray-500">Stock: <span x-text="product.stock_quantity"></span></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel del Carrito -->
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Carrito de Compras</h3>
                    
                    <!-- Items del Carrito -->
                    <div x-show="cart.length === 0" class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">El carrito está vacío</p>
                    </div>

                    <div x-show="cart.length > 0">
                        <ul class="divide-y divide-gray-200">
                            <template x-for="(item, index) in cart" :key="index">
                                <li class="py-3">
                                    <div class="flex justify-between items-center">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900" x-text="item.product.name"></p>
                                            <p class="text-sm text-gray-500" x-text="item.presentation_name"></p>
                                            <div class="mt-1 flex items-center space-x-2">
                                                <button @click="decreaseQuantity(index)" class="text-gray-500 hover:text-gray-700">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="text-sm font-medium" x-text="item.quantity"></span>
                                                <button @click="increaseQuantity(index)" class="text-gray-500 hover:text-gray-700">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-900">
                                                Bs <span x-text="(item.quantity * Number(item.current_price?.sale_price_bs || 0)).toFixed(2)"></span>
                                            </p>
                                            <button @click="removeFromCart(index)" class="text-red-500 hover:text-red-700 text-sm">
                                                Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>

                        <!-- Total y Botón de Pago -->
                        <div class="mt-6 border-t pt-4">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-lg font-medium text-gray-900">Total:</span>
                                <span class="text-2xl font-bold text-gray-900">Bs <span x-text="cartTotal.toFixed(2)"></span></span>
                            </div>
                            <button @click="processSale" :disabled="cart.length === 0" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                                Procesar Venta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function posApp() {
    return {
        searchQuery: '',
        searchResults: [],
        products: [],
        cart: [],
        
        init() {
            this.loadProducts();
        },
        
        async loadProducts() {
            try {
                const response = await fetch('/api/products/available');
                const data = await response.json();
                this.products = data;
            } catch (error) {
                console.error('Error loading products:', error);
            }
        },
        
        async searchProducts() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            
            try {
                const response = await fetch(`/api/products/search?q=${encodeURIComponent(this.searchQuery)}`);
                const data = await response.json();
                this.searchResults = data;
            } catch (error) {
                console.error('Error searching products:', error);
            }
        },
        
        addToCart(product) {
            const existingItem = this.cart.find(item => 
                item.id === product.id
            );
            
            if (existingItem) {
                if (existingItem.quantity < product.stock_quantity) {
                    existingItem.quantity++;
                } else {
                    alert('No hay suficiente stock');
                }
            } else {
                if (product.stock_quantity > 0) {
                    this.cart.push({
                        ...product,
                        quantity: 1
                    });
                } else {
                    alert('Producto sin stock');
                }
            }
            
            this.searchResults = [];
            this.searchQuery = '';
        },
        
        removeFromCart(index) {
            this.cart.splice(index, 1);
        },
        
        increaseQuantity(index) {
            const item = this.cart[index];
            if (item.quantity < item.stock_quantity) {
                item.quantity++;
            } else {
                alert('No hay suficiente stock');
            }
        },
        
        decreaseQuantity(index) {
            const item = this.cart[index];
            if (item.quantity > 1) {
                item.quantity--;
            } else {
                this.removeFromCart(index);
            }
        },
        
        get cartTotal() {
            return this.cart.reduce((total, item) => {
                return total + (item.quantity * Number(item.current_price?.sale_price_bs || 0));
            }, 0);
        },
        
        async processSale() {
            if (this.cart.length === 0) return;
            
            const items = this.cart.map(item => ({
                presentation_id: item.id,
                quantity: item.quantity
            }));
            
            try {
                const response = await fetch('/api/pos/sale', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ items })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Venta procesada exitosamente');
                    window.open(`/pos/receipt/${data.sale_id}`, '_blank');
                    this.cart = [];
                    this.loadProducts();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error processing sale:', error);
                alert('Error al procesar la venta');
            }
        }
    };
}
</script>
@endsection