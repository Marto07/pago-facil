@props(['cart'])
<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->

    <section class="bg-white py-8 md:py-16">
        <div 
            class="mx-auto max-w-screen-xl" 
            x-data='cartComponent(@json($cart))'
        >

            <div class=" grid grid-cols-1 lg:grid-cols-2 gap-8">
    

                <div class="lg:col-span-1 overflow-y-auto h-[400px]">

                    <form method="POST" name="cart-form" id="cart-form">
                        @csrf

                        <template x-for="(item, index) in items" :key="item.id">

                            <div class="w-full">
                            <!-- First we initialize the hidden inputs for  checkout -->
                                <input type="hidden" :name="'items[' + index + '][id]'" :value="item.id">
                                <input type="hidden" :name="'items[' + index + '][quantity]'" :value="item.quantity">
                                <input type="hidden" :name="'items[' + index + '][product_id]'" :value="item.product.id">


                                <div class="rounded-lg border border-gray-200 bg-white p-6 mb-4 shadow-sm">

                                    <div class="flex items-center gap-6">

                                        <!-- Imagen -->
                                        <img
                                            class="h-20 w-20"
                                            :src="item.product.image_url"
                                            alt="Product image"
                                        />

                                        <!-- Info producto -->
                                        <div class="flex-1">

                                            <a href="#"
                                            class="text-base font-medium text-gray-900 hover:underline"
                                            x-text="item.product.title">
                                            </a>

                                            {{-- remove button --}}
                                            <div class="flex items-center gap-4">
                                                
                                                    {{-- este boton tendra ruta propia para el form  --}}
                                                    <button 
                                                        type="submit" 
                                                        class="inline-flex items-center text-sm font-medium text-red-600 hover:underline dark:text-red-500"
                                                        :formaction="'/cart/delete/' + item.product.id"
                                                        formmethod="POST"
                                                        name="_method"
                                                        value="DELETE"
                                                    >
                                                        <svg class="me-1.5 h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        {{ __('Remove') }}
                                                    </button>
                                                
                                            </div>

                                            <div class="mt-4 flex items-center justify-between">

                                                <!-- Contador -->
                                                <div class="flex items-center border rounded-md">

                                                    <button
                                                        type="button"
                                                        class="px-2 py-1 text-gray-600 hover:bg-gray-100"
                                                        @click="decrease(index)">
                                                        -
                                                    </button>

                                                    <input
                                                        type="text"
                                                        x-model="item.quantity"
                                                        class="w-10 text-center border-0 focus:ring-0"
                                                    />

                                                    <button
                                                        type="button"
                                                        class="px-2 py-1 text-gray-600 hover:bg-gray-100"
                                                        @click="increase(index)">
                                                        +
                                                    </button>

                                                </div>

                                                <!-- Precio -->
                                                <p class="text-base font-bold text-gray-900"
                                                x-text="'$' + (item.quantity * item.product.price).toFixed(2)">
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </template>
                    </form>
                </div>
                <!-- ========================= -->
                <!-- RESUMEN (50%) -->
                <!-- ========================= -->
    
                <div class="w-full">
    
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
    
                        <p class="text-xl font-semibold text-gray-900">
                            {{ __('Order summary') }}
                        </p>
    
                        <div class="mt-6 space-y-4">
    
                            <dl class="flex justify-between">
                                <dt class="text-gray-500">
                                    {{ __('Original price') }}
                                </dt>
                                <dd 
                                    class="font-medium text-gray-900" 
                                    x-text="'$' + total.toFixed(2)"></dd>
                            </dl>
    
                            <dl class="flex justify-between">
                                <dt class="text-gray-500">
                                    {{ __('Tax') }}
                                </dt>
                                <dd class="font-medium text-gray-900"
                                x-text="'$' + (total * tax).toFixed(2)"></dd>
                                </dd>
                            </dl>
    
                            <dl class="flex justify-between border-t pt-4">
                                <dt class="font-bold text-gray-900">
                                    {{ __('Total') }}
                                </dt>
                                <dd class="font-bold text-gray-900" 
                                x-text="'$' + (total * (1 + tax)).toFixed(2)"></dd>
                                </dd>
                            </dl>
    
                        </div>
    
                        <!-- Botón checkout -->
                        <button 
                            type="submit" 
                            form="cart-form"
                            class="mt-6 flex w-full items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                            formaction="/checkout"
                            formmethod="POST"
                        >
    
                            {{ __('Proceed to Checkout') }}
    
                        </button>
    
                    </div>
    
                </div>
    
            </div>
    
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cartComponent', (cart = {}) => ({
        items: cart.items_latest || [],

        tax: 0.15,

        increase(index) {
            if (this.items[index]) {
                this.items[index].quantity++;
            }
        },

        decrease(index) {
            if (this.items[index] && this.items[index].quantity > 1) {
                this.items[index].quantity--;
            }
        },

        get total() {
            return this.items.reduce((sum, item) => {
                const price = parseFloat(item.product?.price || 0);
                return sum + (item.quantity * price);
            }, 0);
        }
    }));
});
</script>
@endpush