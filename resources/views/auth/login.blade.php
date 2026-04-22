<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css"> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Salon de Beauté</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #c746d8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #f1ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .logo h1 {
            color: #FF69B4;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 500;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .input-group input[type="email"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9em;
        }

        .forgot-password {
            color: #666;
            text-decoration: none;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #e65c9e;
        }

        .signup-link {
            margin-top: 25px;
            font-size: 0.9em;
            color: #666;
        }

        .link-secondary {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }

        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="text-center">
           <img src="{{ asset('images/logo-salon.png') }}" alt="Logo Salon de Beauté">
        </div>
        
        <h2>Connexion à votre espace</h2>
        
        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label for="email">Adresse E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="votre.email@example.com" required>
            </div>
            
            <div class="input-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="********" required>
            </div>
            
            <div class="options">
                <label>
                    <input type="checkbox" name="remember"> Se souvenir de moi
                </label>
                <a href="#" class="forgot-password">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-primary">SE CONNECTER</button>
        </form>
        
        <div class="signup-link">
            <p>Pas encore de compte ? 
                <a href="{{ route('register') }}" class="link-secondary">Créer un compte</a>
            </p>
        </div>
    </div>
</body>
</html>
