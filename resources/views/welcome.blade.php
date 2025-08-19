<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Counter</title>
</head>
<body>
    
    <h1>Welcome {{$nome}} !</h1>
    <p>Página chamada a partir da rota "/". Também pode chamar o Component do Livewire.</p>
    @livewire('counter')

    
</body>
</html>
