<div>

    <div>
        
        <!-- EMPTY STATE -->

        <div class="mt-12 flex flex-col items-center justify-center text-center">
            
            <!-- Icono carrito vacío -->
            <svg 
                class="w-24 h-24 text-gray-300"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 6h14M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
            </svg>

            <!-- Texto principal -->
            <h3 class="mt-6 text-xl font-semibold text-gray-900">
                Your cart is empty
            </h3>

            <!-- Texto secundario -->
            <p class="mt-2 text-gray-500 max-w-md">
                You don't have any products in your cart yet. 
                Browse the product catalog and add items to start your order.
            </p>

            <!-- Botón -->
            <a href="{{ route('shop.index') }}"
                class="mt-6 inline-flex items-center justify-center rounded-lg 
                bg-blue-600 px-6 py-2.5 text-sm font-medium text-white 
                hover:bg-blue-700"
            >
            
                Go to Products
            
            </a>

        </div>

    </div>
</div>