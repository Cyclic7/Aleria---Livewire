<div>
    <input type="text" class="p-2 rounded-md bg-gray-100 text-teal-150" placeholder="Add a new todo..." wire:model="todo">
    <b class="p-2 bg-teal-700 rounded-md text-white" wire:click="addTodo"> Add Todo </b>
    <ol class="flex flex-col gap-2">
        @foreach ($todos as $todo)
            <li class="p-2 text-teal-900 font-medium"> {{ $todo }} </li>
        @endforeach
    </ol>

</div>

