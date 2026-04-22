<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Simple</title>
</head>
<body>
    <h1>Test Simple de Soumission</h1>
    
    <form action="{{ route('clients.store') }}" method="POST">
        @csrf
        <input type="hidden" name="nom" value="Test">
        <input type="hidden" name="prenom" value="User">
        <input type="hidden" name="email" value="test{{ time() }}@example.com">
        <input type="hidden" name="telephone" value="0123456789">
        <input type="hidden" name="type_client" value="nouveau">
        
        <button type="submit">Envoyer le formulaire</button>
    </form>
    
    @if(session('success'))
        <div style="background: green; color: white; padding: 10px; margin: 10px 0;">
            {{ session('success') }}
        </div>
    @endif
    
    @if($errors->any())
        <div style="background: red; color: white; padding: 10px; margin: 10px 0;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</body>
</html>
