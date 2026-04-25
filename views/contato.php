<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato</title>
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
            <h2>Fale Conosco</h2>

            <form action="index.php?pagina=contato" method="post">
                <label for="nome">Nome:</label><br>
                <input type="text" id="nome" name="nome" required><br><br>

                <label for="email">E-mail:</label><br>
                <input type="email" id="email" name="email" required><br><br>

                <label for="mensagem">Mensagem:</label><br>
                <textarea id="mensagem" name="mensagem" rows="5" required></textarea><br><br>

                <button type="submit">Enviar</button>
            </form>
        </section>
    </main>

</body>
</html>