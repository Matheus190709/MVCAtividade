<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Meu Site</h1>
        <nav>
            <a href="index.php?pagina=institucional">Institucional</a>
            <a href="index.php?pagina=login">Login</a>
            <a href="index.php?pagina=contato">Contato</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Formulário de Login</h2>

            <form action="index.php?pagina=login" method="post">
                <label for="email">E-mail:</label><br>
                <input type="email" id="email" name="email" required><br><br>

                <label for="senha">Senha:</label><br>
                <input type="password" id="senha" name="senha" required><br><br>

                <button type="submit">Entrar</button>
            </form>
        </section>
    </main>

</body>
</html>