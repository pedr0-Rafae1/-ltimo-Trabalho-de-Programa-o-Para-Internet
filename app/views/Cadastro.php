<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - Sistema de Revisões</title>
    <style>
        body { 
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }

        .card { 
            background: #fff; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
            width: 100%; max-width: 380px; 
        }

        h1 { 
            margin-top: 0; 
            font-size: 22px; 
            text-align: center; 
            color: #333; 
        }

        .form-group { 
            margin-bottom: 15px; 
        }

        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold; 
            font-size: 14px; 
        }

        input { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }

        button { 
            width: 100%; 
            padding: 10px; 
            background: #28a745; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            font-size: 15px; 
            cursor: pointer; 
        }

        button:hover { 
            background: #218838; 
        }

        .erro { 
            background: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            border-radius: 4px; 
            margin-bottom: 15px; 
            font-size: 14px; 
        }

        .link-rodape { 
            text-align: center; 
            margin-top: 15px; 
            font-size: 14px; 
        }

        .link-rodape a { 
            color: #007bff; 
            text-decoration: none; 
        }
        
    </style>
</head>
<body>
<div class="card">
    <h1>Criar Conta</h1>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="index.php?action=cadastro" method="POST">
        <div class="form-group">
            <label>Nome</label>
            <input type="text" name="nome" placeholder="Seu nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" placeholder="Digite seu e-mail" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Senha (mínimo 6 caracteres)</label>
            <input type="password" name="senha" placeholder="Crie uma senha" required>
        </div>
        <div class="form-group">
            <label>Confirmar Senha</label>
            <input type="password" name="confirmar_senha" placeholder="Repita a senha" required>
        </div>
        <button type="submit">Cadastrar</button>
    </form>

    <div class="link-rodape">
        Já tem uma conta? <a href="index.php?action=login">Entrar</a>
    </div>
</div>
</body>
</html>