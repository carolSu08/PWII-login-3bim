<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tela de login</title>
    <link rel="stylesheet" href="css/cadastro.css">
</head>
<body>

    <h1>Login</h1>
    <form method = "post">

        <div>
            <label for= "username"> Nome: </label>
            <input type="text" id="username" name="username" required>

            
        </div>    
        
        <div>
            <label for= "Email"> Email: </label>
            <input type="text" id="Email" name="Email" required>
        
        </div>

        <div>
            <label for= "password"> Senha: </label>
            <input type="password" id="password" name="password" required>
        </div>

        <div>
            <button type="submit">Entrar</button>
        </div>    
    </form>    
    
</body>
</html>