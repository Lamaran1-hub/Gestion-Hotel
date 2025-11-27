<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hôtel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #2a303b;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .form-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .form-container h1 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #444;
        }

        .form-container .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-container .input-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #666;
        }

        .form-container .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-container .input-group input:focus {
            outline: none;
            border-color: #6E8EF8;
            box-shadow: 0 0 5px rgba(110, 142, 248, 0.5);
        }

        .form-container button {
            background-color: #1cc3b2;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-container button:hover {
            background-color: #139e8f;
        }

        .form-container .link {
            margin-top: 15px;
            font-size: 14px;
        }

        .form-container .link a {
            display: inline-block;
            background-color: #1cc3b2;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .form-container .link a:hover {
            background-color: #fff;
            color: red;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Connexion</h1>
        <form action="" method="post">
            <div class="input-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="Entrez votre e-mail" required>
            </div>
            <div class="input-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="motdepasse" placeholder="Entrez votre mot de passe" required>
            </div>
            <button type="submit">Se connecter</button>
        </form>
        <div class="link">
            <p>Pas encore inscrit ? <a href="inscription">Créer un compte</a></p>
        </div>
    </div>
</body>
</html>
