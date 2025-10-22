{{-- resources/views/layouts/navigation-items.blade.php --}}
<a href="{{ route('dashboard') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gray-900 text-white' : '' }}">Dashboard</a>
<a href="{{ route('pos.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('pos.*') ? 'bg-gray-900 text-white' : '' }}">Punto de Venta</a>
<a href="{{ route('categories.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-gray-900 text-white' : '' }}">Categorías</a>
<a href="{{ route('products.index') }}" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-gray-900 text-white' : '' }}">Productos</a>
<a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Proveedores</a>
<a href="#" class="text-gray-300 hover:bg-gray-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium">Reportes</a>
