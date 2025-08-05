<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public $todos = [];

    public $todo = '';

    public function addTodo() {
        $this -> todos[] = $this -> todo;
        $this -> reset('todo');
    }

    public function deleteTodo($index) {
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos);
    }
    public function render()
    {
        return view('livewire.todo');
    }
}
