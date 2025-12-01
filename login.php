

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Cadastro</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /*==========================================================*/
        /* 1. VARIÁVEIS CSS (CORES & FONTES)                        */
        /*==========================================================*/
        :root {
            /* Cores */
            --primary-pink: #FADADD;       /* Rosa Claro Principal */
            --text-color: #6B4F4F;         /* Cor do Texto Principal (Marrom/Rosado) */
            --heading-color: #583e3e;      /* Cor dos Títulos (Marrom Escuro) */
            --background-color: #FFFBFB;   /* Fundo da Seção do Formulário */
            --white: #ffffff;
            --light-grey: #f5f5f5;         /* Fundo do Form Switch */
            --hover-color: #6B4F4F;        /* Cor do Hover do Botão */

            /* Fontes */
            --font-headings: 'Cormorant Garamond', serif;
            --font-body: 'Poppins', sans-serif;

            /* Sombras e Transições */
            --shadow-light: 0 10px 30px rgba(0,0,0,0.08);
            --transition-speed: 0.3s;
        }

        /*==========================================================*/
        /* 2. BASE (ELEMENTOS HTML BÁSICOS)                         */
        /*==========================================================*/
        *,
        *::before,
        *::after {
            box-sizing: border-box; 
        }

        body {
            font-family: var(--font-body);
            color: var(--text-color);
            background-color: var(--background-color);
            margin: 0;
            line-height: 1.6;
            
            /* Layout de Centralização */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow-x: hidden; 
        }

        h2 {
            font-family: var(--font-headings);
            color: var(--heading-color);
            font-weight: 700;
            font-size: 2rem;
            margin-top: 0; 
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            transition: color var(--transition-speed);
        }

        /*==========================================================*/
        /* 3. LAYOUT (ESTRUTURA PRINCIPAL)                          */
        /*==========================================================*/
        .login-page {
            display: flex;
            width: 100vw; 
            height: 100vh; 
            max-width: none; 
        }

        /* --- Seção da Imagem (Lado Esquerdo) --- */
        .login-image-section {
            flex: 1; 
            /* ATENÇÃO: Certifique-se que o caminho da imagem está correto */
            background-image: url('images/3 slide.png'); 
            /* Coloquei um placeholder caso a imagem não carregue, para teste: */
            background-color: var(--primary-pink); 
            
            background-size: cover; 
            background-position: center;
            background-repeat: no-repeat;
        }

        /* --- Seção do Formulário (Lado Direito) --- */
        .login-form-section {
            flex: 1; 
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            background-color: var(--background-color);
            padding: 20px; 
            overflow-y: auto; 
        }

        .form-container {
            width: 100%;
            max-width: 450px; 
            padding: 40px;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            text-align: center;
            z-index: 2; 
            position: relative;
        }

        /*==========================================================*/
        /* 4. COMPONENTES                                           */
        /*==========================================================*/

        /* --- Logo --- */
        .logo-link {
            display: block;
            margin-bottom: 20px;
        }

        .logo-img {
            max-height: 50px; /* Ajustei levemente */
        }

        /* --- Botões de Troca de Formulário (Login/Cadastro) --- */
        .form-switch {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            border-radius: 50px;
            background-color: var(--light-grey);
            padding: 5px;
        }

        .form-switch button {
            background-color: transparent;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-family: inherit; 
            font-weight: 500;
            color: var(--text-color);
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            flex: 1; 
        }

        .form-switch button.active {
            background-color: var(--heading-color);
            color: var(--white);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* --- Grupos de Input --- */
        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--heading-color);
            font-weight: 600; 
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0; /* Ajuste suave */
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            color: var(--text-color);
            transition: border-color var(--transition-speed), box-shadow var(--transition-speed);
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--heading-color);
            box-shadow: 0 0 0 3px rgba(88, 62, 62, 0.1);
        }

        /* --- Botão Primário --- */
        .btn-primary { 
            background-color: var(--heading-color);
            color: var(--white);
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            font-family: var(--font-body);
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color var(--transition-speed), transform var(--transition-speed);
            margin-top: 10px;
            width: 100%; 
            display: inline-block; 
            text-align: center;
        }

        .btn-primary:hover {
            background-color: var(--hover-color);
            transform: translateY(-2px);
        }

        /* --- Link de Esqueci a Senha --- */
        .forgot-password {
            display: block;
            margin-top: 15px;
            color: var(--text-color);
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .forgot-password:hover {
            color: var(--heading-color);
            opacity: 1;
        }

        /*==========================================================*/
        /* 5. UTILIDADES                                            */
        /*==========================================================*/
        .hidden {
            display: none !important;
        }
        
        /* Animação suave ao trocar de form */
        .fade-in {
            animation: fadeIn 0.4s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /*==========================================================*/
        /* 6. MEDIA QUERIES (RESPONSIVIDADE)                        */
        /*==========================================================*/
        @media (max-width: 992px) {
            .login-page {
                flex-direction: column; 
                height: auto; 
                overflow-y: auto; 
                min-height: 100vh; 
            }

            .login-image-section {
                height: 30vh; 
                min-height: 200px; 
                flex: none; 
            }

            .login-form-section {
                height: auto; 
                padding: 40px 20px;
                flex: none;
                flex-grow: 1; /* Ocupa o resto da tela */
            }
            
            .form-container {
                padding: 30px;
                margin: 0 auto; 
                box-shadow: none; 
                background: transparent; /* Fundo transparente no mobile para integrar melhor */
            }
            .input-group input {
                background: #fff; /* Garante fundo branco nos inputs mobile */
            }
        }
    </style>
</head>
<body>

    <div class="login-page">
        
        <div class="login-image-section">
            </div>

        <div class="login-form-section">
            <div class="form-container">
                
                <a href="index.php" class="logo-link">
                   <h2 style="font-family: var(--font-headings); margin:0;">Sua Marca</h2>
                </a>

                <div class="form-switch">
                    <button id="btn-login" class="active" onclick="showForm('login')">Entrar</button>
                    <button id="btn-register" onclick="showForm('register')">Cadastrar</button>
                </div>

                <form id="login-form" action="login_validacao.php" method="POST" class="fade-in">
                    <div class="input-group">
                        <label for="login-email">E-mail</label>
                        <input type="email" id="login-email" name="email" placeholder="seu@email.com" required>
                    </div>

                    <div class="input-group">
                        <label for="login-password">Senha</label>
                        <input type="password" id="login-password" name="senha" placeholder="********" required>
                    </div>

                    <button type="submit" class="btn-primary">Acessar Conta</button>

                    <a href="recuperar_senha.php" class="forgot-password">Esqueceu sua senha?</a>
                </form>

                <form id="register-form" action="cadastro_salvar.php" method="POST" class="hidden fade-in">
                    <div class="input-group">
                        <label for="reg-nome">Nome Completo</label>
                        <input type="text" id="reg-nome" name="nome" placeholder="Seu nome" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="reg-email">E-mail</label>
                        <input type="email" id="reg-email" name="email" placeholder="seu@email.com" required>
                    </div>

                    <div class="input-group">
                        <label for="reg-password">Criar Senha</label>
                        <input type="password" id="reg-password" name="senha" placeholder="Mínimo 6 caracteres" required>
                    </div>

                    <button type="submit" class="btn-primary">Criar Conta</button>
                </form>

            </div>
        </div>
    </div>

    <script>
        function showForm(type) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const btnLogin = document.getElementById('btn-login');
            const btnRegister = document.getElementById('btn-register');

            if (type === 'login') {
                loginForm.classList.remove('hidden');
                registerForm.classList.add('hidden');
                
                btnLogin.classList.add('active');
                btnRegister.classList.remove('active');
            } else {
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
                
                btnLogin.classList.remove('active');
                btnRegister.classList.add('active');
            }
        }
    </script>
</body>
</html>