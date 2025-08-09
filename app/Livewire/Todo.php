<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public $todo = '';
    public $todos = [];
    public $completed = [];

    public function addTodo()
    {
        if (trim($this->todo) !== '') {
            $this->todos[] = $this->todo;
            $this->reset('todo');
        }
    }

    public function removeTodo($index)
    {
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos);
    }

    public function completeTodo($index)
    {
        $this->completed[] = $this->todos[$index];
        $this->removeTodo($index);
    }

    public function render()
    {
        return view('livewire.todo');
    }
}
