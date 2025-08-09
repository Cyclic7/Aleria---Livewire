<div>
    <input type="text" class="p-2 rounded-md bg-gray-100 text-teal-150" placeholder="Add a new todo..." wire:model="todo">

    <b class="p-2 bg-teal-700 rounded-md text-white cursor-pointer" wire:click="addTodo">Add Todo</b>


    <ol class="flex flex-col gap-2 mt-2">
        @foreach ($todos as $index => $todo)
            <li class="p-2 text-teal-900 font-medium flex items-center">
                <span class="flex-grow">{{ $todo }}</span>
                <b wire:click="removeTodo({{ $index }})" class="ml-4 text-red-500 cursor-pointer">Remove</b>
                <b wire:click="completeTodo({{ $index }})" class="ml-4 text-green-500 cursor-pointer">Complete</b>
            </li>
        @endforeach
    </ol>

    <h3 class="mt-6 font-semibold text-gray-600">Completed Todos</h3>
    <ol class="flex flex-col gap-2 mt-2">
        @foreach ($completed as $completedTodo)
            <li class="p-2 text-gray-500 font-medium line-through">{{ $completedTodo }}</li>
        @endforeach
    </ol>
</div>
