<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>

    <x-alert type="warning" id="my-alert" class="mt-4 d-flex align-items-center" role="flash">
        
        {{ $component->icon() }}
        <p class="mb-0">data has been removed {{ $component->link('Undo') }} </p>
    </x-alert>
    <x-form action="/images" method="POST">
        <input type="text" name="name" id="">
        <button type="submit">submit</button>
    </x-form>
    </body>
</html>