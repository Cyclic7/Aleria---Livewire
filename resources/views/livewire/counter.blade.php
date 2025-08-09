
<div class="flex items-center justify-center space-x-4">
    <b class="p-4 bg-gray-300 hover:bg-gray-600" wire:click="decrement"> - </b>
    <p class="text-black-300 text-4xl font-bold hover:text-red hover:underline"> {{  $count }} </p>
    <b class="p-4 bg-gray-300 hover:bg-gray-600" wire:click="increment"> + </b>


</div>

{{-- <div class="flex items-center justify-center space-x-6 p-6 bg-gray-900 rounded-xl shadow-lg">
    <!-- Increment Button -->
    <button
        wire:click="increment"
        class="text-white bg-teal-500 hover:bg-teal-600 transition-all duration-200 px-5 py-3 rounded-full text-2xl font-bold shadow-md hover:scale-110 focus:outline-none"
        aria-label="Increment"
    >
        +
    </button>

    <!-- Count Display -->
    <p class="text-white text-5xl font-extrabold tracking-wide hover:text-teal-400 transition-colors duration-300">
        {{ $count }}
    </p>

    <!-- Decrement Button -->
    <button
        wire:click="decrement"
        class="text-white bg-rose-500 hover:bg-rose-600 transition-all duration-200 px-5 py-3 rounded-full text-2xl font-bold shadow-md hover:scale-110 focus:outline-none"
        aria-label="Decrement"
    >
        -
    </button>
</div> --}}


