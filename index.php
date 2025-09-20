<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JFR | Login</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Itim", cursive;
            font-weight: bold;
            font-style: normal;
        }

        main {
            min-height: 100vh;
            width: 100vw;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #e9ecef;
        }

        .titulo {
            text-align: center;
            padding-bottom: 10px;
            background-color: transparent;
            color: black;
            border-bottom: 2px solid #007bff;
        }

        .card {
            display: flex;
            flex-direction: column;
            padding: 25px;
            width: 400px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            margin: 10px 0 10px 0;
        }

        .formulario {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            gap: 10px;
        }

        .card-header {
            margin-bottom: 20px;
            font-size: 1.5em;
            text-align: center;
        }

        .card-input {
            margin-bottom: 20px;
        }

        .card-input label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #495057;
        }

        .card-input input,
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ced4da;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .card-input input:focus {
            border-color: #007bff;
            outline: none;
        }

        .card-submit {
            margin-top: 20px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        .logar {
            display: flex;
        }

        .cadastrar {
            display: none;
        }

        .cadastrar .card-input {
            margin-bottom: 0px;
        }

        .cadastrar .card-submit {
            margin-top: 0px;
            color: #ffffff;
        }

        .cadastrar a {
            margin: 0 0 10px 0;
        }

        @media (max-width: 1200px) {
            main {
                overflow-y: auto;
            }
        }
    </style>
</head>

<body>
    <main>
        <div class="card logar">
            <div class="card-form">
                <h1 class="titulo">Bem-vindo</h1>
                <h2 class="card-header">Login</h2>
                <form class="formulario formLogin" action="login/logar.php" method="POST">
                    <div class="card-input">
                        <label for="campoEmailLogin">Email:</label>
                        <input
                            type="email"
                            name="campoEmailLogin"
                            id="campoEmailLogin"
                            placeholder="exemplo@gmail.com"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoSenhaLogin">Senha:</label>
                        <input
                            type="password"
                            name="campoSenhaLogin"
                            id="campoSenhaLogin"
                            placeholder="ex: abc12345678!@#"
                            required>

                        <a id="linkEsqueceSenha" href="#">Esqueceu a senha?</a>
                    </div>

                    <div class="card-submit">
                        <a id="linkCriarConta" href="#">Não tem uma conta? Crie uma!</a>
                        <input
                            type="submit"
                            value="Logar">
                    </div>
                </form>
            </div>
        </div>

        <div class="card cadastrar">
            <h1 class="titulo">Bem-vindo</h1>
            <h2 class="card-header">Cadastrar</h2>

            <div class="card-form">
                <form class="formulario formCadastro" action="login/cadastrar.php" method="POST">
                    <div class="card-input">
                        <input
                            type="hidden"
                            name="campoIdUsuario">
                    </div>

                    <div class="card-input">
                        <label for="campoNome">*Nome de Usuário:</label>
                        <input
                            type="text"
                            name="campoNome"
                            id="campoNome"
                            placeholder="Nome de usuário"
                            minlength="4"
                            maxlength="20"
                            oninput="validarNome(event);"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoSexo">*Sexo:</label>
                        <select type="sexo" name="campoSexo" id="campoSexo" required>
                            <option value="">-- Selecione uma opção --</option>
                            <option value="M">Masculino</option>
                            <option value="F">Feminina</option>
                            <option value="Não Binário">Prefiro não informar</option>
                        </select>
                    </div>

                    <div class="card-input">
                        <label for="campoEmailCadastro">*Email:</label>
                        <input
                            type="email"
                            name="campoEmailCadastro"
                            id="campoEmailCadastro"
                            minlength="15"
                            placeholder="exemplo@gmail.com"
                            oninput="validarEmail(event);"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoCPF">*CPF:</label>
                        <input
                            type="text"
                            name="campoCPF"
                            id="campoCPF"
                            minlength="11"
                            maxlength="11"
                            placeholder="123.456.789-00"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoCelular">*Celular:</label>
                        <input
                            type="text"
                            name="campoCelular"
                            id="campoCelular"
                            minlength="11"
                            maxlength="12"
                            placeholder="(12) 12345-6789"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoEndereco">*Endereço:</label>
                        <input
                            type="text"
                            name="campoEndereco"
                            id="campoEndereco"
                            minlength="10"
                            maxlength="100"
                            placeholder="(Nome da rua) - (n°) - Bairro"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoComplemento">Complemento:</label>
                        <input
                            type="text"
                            name="campoComplemento"
                            id="campoComplemento"
                            minlength="4"
                            maxlength="100"
                            placeholder="Ex: Casa">
                    </div>

                    <div class="card-input">
                        <label for="campoSenhaCadastro">*Senha:</label>
                        <input
                            type="password"
                            name="campoSenhaCadastro"
                            id="campoSenhaCadastro"
                            minlength="8"
                            maxlength="16"
                            placeholder="ex: abc12345678!@#"
                            oninput="validarSenha(event);"
                            required>
                    </div>

                    <div class="card-input">
                        <label for="campoSenhaCadastroRepita">*Repita a senha:</label>
                        <input
                            type="password"
                            name="campoSenhaCadastroRepita"
                            id="campoSenhaCadastroRepita"
                            placeholder="ex: abc12345678!@#"
                            oninput="validarSenhaRep(event)"
                            required>
                    </div>

                    <div class="card-submit">
                        <a id="linkLogarConta" href="#">Já tem uma conta? Logue nela!</a>
                        <input
                            type="submit"
                            value="Cadastrar">
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script>
        const inputs = document.querySelectorAll('input');
        document.getElementById("linkCriarConta").addEventListener('click', () => {
            inputs.forEach(input => {
                input.value = "";
            });

            document.querySelector(".logar").style.display = "none";
            document.querySelector(".cadastrar").style.display = "flex";
            console.log("mudar funcionando");
        });

        document.getElementById("linkLogarConta").addEventListener('click', () => {
            inputs.forEach(input => {
                input.value = "";
            });

            document.querySelector(".logar").style.display = "flex";
            document.querySelector(".cadastrar").style.display = "none";
            console.log("mudar funcionando 2");
        });

        function validarNome(event) {
            const inputNome = event.target;
            const regexp = /^[a-zA-ZáéíóúãõçÁÉÍÓÚÃÕÇ ]+$/;

            if (!regexp.test(inputNome.value)) {
                inputNome.setCustomValidity("O nome deve conter no minimo 4 caracteres de A a Z.");
            } else {
                inputNome.setCustomValidity("");
            }
        }

        function validarEmail(event) {
            const inputEmail = event.target;
            const regexp = /^\s*[^\s@]+@[^\s@]+\.[^\s@]+\s*$/;

            if (regexp.test(inputEmail.value)) {
                inputEmail.setCustomValidity("");
            } else {
                inputEmail.setCustomValidity("O email não deve conter espaços.");
            }
        }

        function validarSenha(event) {
            const inputSenha = event.target;
            const regexp = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,16}$/;

            if (regexp.test(inputSenha.value)) {
                inputSenha.setCustomValidity("");
            } else {
                inputSenha.setCustomValidity("A senha deve conter pelomenos 1 caractere especial, 1 numero, 1 letra maiuscula e 1 letra minusculas.")
            }
        }

        function validarSenhaRep(event) {
            const inputSenha = event.target;
            const senha1 = document.getElementById("campoSenhaCadastro").value;
            const senha2 = document.getElementById("campoSenhaCadastroRepita").value;

            if (senha1 === senha2) {
                inputSenha.setCustomValidity("");
            } else {
                inputSenha.setCustomValidity("A senha de confirmação não coincide com a senha!")
            }
        }

        function limparMensagemErro() {
            const erroExistente = document.querySelector(".mensagem-erro");
            if (erroExistente) {
                erroExistente.remove();
            }
        }

        document.getElementById("campoEmailLogin").addEventListener("input", limparMensagemErro);
        document.getElementById("campoSenhaLogin").addEventListener("input", limparMensagemErro);

        const params = new URLSearchParams(window.location.search);
        if (params.get('erro') === '1') {
            window.history.replaceState({}, document.title, window.location.pathname);

            const formLogin = document.querySelector(".formLogin");

            if (!document.querySelector(".mensagem-erro")) {
                const erroMsg = document.createElement('div');
                erroMsg.className = "mensagem-erro";
                erroMsg.textContent = "Email ou senha incorretos!";
                erroMsg.style.color = "#721c24";
                erroMsg.style.backgroundColor = "#f8d7da";
                erroMsg.style.padding = "10px";
                erroMsg.style.borderRadius = "4px";
                erroMsg.style.textAlign = "center";
                erroMsg.style.marginTop = "10px";
                erroMsg.style.marginBottom = "15px";

                const cardHeader = document.querySelector(".logar .card-header");
                cardHeader.insertAdjacentElement('afterend', erroMsg);
            }
        }
    </script>
</body>

</html>