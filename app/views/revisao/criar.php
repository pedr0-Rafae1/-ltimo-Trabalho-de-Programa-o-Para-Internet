<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Tópico de Estudo</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f6f9; 
            padding: 20px; 
        }
        
        .container {
             max-width: 500px; 
             margin: auto; 
             background: #fff; 
             padding: 25px; 
             border-radius: 8px; 
             box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }

        .form-group {
             margin-bottom: 15px; 
        }

        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold; 
        }

        input, select, textarea { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }

        button { 
            background: #28a745; 
            color: #fff; 
            border: none; 
            padding: 10px 16px; 
            border-radius: 4px; 
            cursor: pointer; 
        }

        a { 
            margin-left: 10px; 
            color: #555; 
            text-decoration: none; 
        }

        .alerta { 
            background: #fff3cd; 
            color: #856404; 
            padding: 10px; 
            border-radius: 4px; 
            margin-bottom: 15px; 
        }

    </style>
</head>
<body>
<div class="container">
    <h2>Novo Tópico Estudado</h2>

    <?php if (empty($materias)): ?>
        <div class="alerta">
            Você precisa cadastrar pelo menos uma matéria antes de criar um tópico. 
            <a href="index.php?action=revisoes">Voltar e criar matéria</a>
        </div>
    <?php else: ?>
        <form action="index.php?action=topicos_salvar" method="POST">
            <div class="form-group">
                <label>Matéria</label>
                <select name="materia_id" required>
                    <option value="">Selecione a matéria...</option>
                    <?php foreach ($materias as $mat): ?>
                        <option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tópico / Assunto</label>
                <input type="text" name="titulo" placeholder="Ex: Eletrodinâmica, Orações Subordinadas..." required>
            </div>
            <div class="form-group">
                <label>Data do Estudo</label>
                <input type="date" name="data_estudo" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Anotações / Resumo (Opcional)</label>
                <textarea name="anotacoes" rows="3" placeholder="Ex: Revisar fórmulas de potência elétrica..."></textarea>
            </div>
            <button type="submit">Salvar Tópico</button>
            <a href="index.php?action=revisoes">Cancelar</a>
        </form>
    <?php endif; ?>
</div>
</body>
</html>