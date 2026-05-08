
<x-app-layout>

    <x-page-content>
        <section class="bg-white py-8 md:py-8">

            <div class="mx-auto max-w-screen-xl px-4">
                <h2 class="text-xl font-semibold text-gray-900 sm:text-2xl">
                    {{ __('Shopping Cart') }}
                </h2>

                @if ($cart->isEmpty())

                    <x-cart-empty />

                @else
                    <x-cart-items :cart="$cart" />
                @endif
            </div>
        </section>

    </x-page-content>
    
    </x-app-layout>
