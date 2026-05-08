<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <x-page-content>

        <div class="bg-white">
            <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Customers also purchased</h2>
    
                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">

                    @forelse($products as $product)
                        <div class="group relative">

                            <img 
                                src="{{ $product->image_url }}" 
                                alt="{{ $product->description }}" 
                                class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80" 
                            />

                            <div class="mt-4 flex justify-between">

                                <div>

                                    <h3 class="text-sm text-gray-700">
                                    
                                        <span aria-hidden="true" class="absolute inset-0 pointer-events-none"></span>
                                        {{ $product->title }}
                                    
                                    </h3>

                                </div>

                                <p class="text-sm font-medium text-gray-900">${{ number_format($product->price, 2) }}</p>


                            </div>

                            <div class="mt-6">


                                @if($product->in_cart)
                                    <form action="{{ route('cart.delete', ["product" => $product->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit"
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 hover:cursor-pointer transition"
                                        >
                                            {{ __('Remove from cart') }}
                                        </button>
                                    </form>
                                @else

                                    <form action="{{ route('cart.add', ["product" => $product->id]) }}" method="POST">
                                        @csrf
                                        <button 
                                            type="submit"
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 bg-gray-600 text-sm font-medium text-white hover:bg-gray-500 hover:cursor-pointer transition"
                                        >
                                            {{ __('Add to cart') }}
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>
                    @empty
                    <p>No products found.</p>
                    @endforelse
                    
                </div>
            </div>
        </div>

    </x-page-content>
    

                    

                    
              

</x-app-layout>
