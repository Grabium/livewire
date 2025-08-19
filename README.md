Legenda "$" é o prompt.
Legenda "<" é a saída do prompt.

//criação de projeto laravel:

$ composer create-project laravel/laravel livewire


//instalação do livewire e publicação:

$ composer require livewire/livewire

$ php artisan livewire:publish --config

//Criação do layout. Pq que o Livewire sempre busca este arquivo:

$ php artisan livewire:layout

//criação de Component e view:

$ php artisan make:livewire counter

out:
< COMPONENT CREATED
< CLASS: app/Livewire//Counter.php
< VIEW:  C:\laragon\www\livewire\resources\views/livewire/counter.blade.php
