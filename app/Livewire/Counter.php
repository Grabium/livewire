<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public int $count = 0; 
    
    public function increment(): void
    {
        $this->count++;
    }

    public function decrement(): void
    {
        $this->count--;
    }
    
    
    //A view recebe os membros públicos desta classe através do return do render().
    public function render()
    {
        /**
         * antes de chamar de fato a view, 
         * ainda chama .\resources\views\components\layouts\app.blade.php
         * Caso ainda não tenha o gerado faça:
         * $ php artisan livewire:layout
         */
        return view('livewire.counter');
    }
}
