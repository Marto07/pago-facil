<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Order Details') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto p-6 space-y-6">
  <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    
    <div class="bg-gray-50 border-b border-gray-200 p-4 flex justify-between items-center">
      <div>
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Orden #{{ $order->id }}</p>
        <h3 class="text-lg font-bold text-gray-800">Cliente: {{ $user->name }}</h3>
      </div>
      <div class="text-right">
        <span x-data="{ status : '{{ $order->status }}' }"
          class="px-3 py-1 text-sm font-medium rounded-full"
          :class="{ 
            'text-green-700 bg-green-100': status == 'approved',
            'text-gray-600 bg-yellow-100': status == 'pending' ,
            'text-white bg-red-300': status == 'denied' || status == 'rejected' 
          }"
        >{{ $order->status }}</span>
        <p class="text-sm text-gray-500 mt-1">{{ $order->updated_at->format('Y/m/d') }}</p>
      </div>
    </div>

    <ul class="divide-y divide-gray-100">

      @forelse ($order->items as $item)
        <li class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
        <div class="flex items-center space-x-4">
          <div class="h-12 w-12 bg-gray-200 rounded-md flex-shrink-0 flex items-center justify-center text-gray-500">
            <img src="{{ $item->product->image_url }}" alt="icon">
          </div>
          <div>
            <p class="text-sm font-medium text-gray-900">{{ $item->product->title }}</p>
            <p class="text-sm text-gray-500">Categoría: {{ $item->product->category->name }}</p>
          </div>
        </div>
        <div class="text-right">
          <p class="text-sm font-semibold text-gray-900">{{ $item->quantity }} x {{ $item->unit_price }}</p>
          <p class="text-xs text-gray-400">Ref: {{ $item->product->id }}</p>
        </div>
      </li>
      @empty
        <div>No hay items en la orden</div>
      @endforelse

    </ul>

    <div class="p-4 bg-gray-50 border-t border-gray-200 flex justify-end items-center space-x-4">
      <span class="text-gray-600 text-sm italic">Total de la Orden:</span>
      <span class="text-xl font-bold text-indigo-600">${{ $order->totalPrice }}</span>
    </div>
  </div>
</div>
</x-app-layout>
