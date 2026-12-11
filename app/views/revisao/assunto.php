<?php $hoje = date('Y-m-d'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Revisões</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #f4f6f9; 
            margin: 0; 
            padding: 20px; 
        }

        .layout { 
            max-width: 1150px; 
            margin: auto; 
            display: grid; 
            grid-template-columns: 280px 1fr; 
            gap: 20px; 
        }

        .card { 
            background: #fff; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.08); 
        }

        .topo { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }

        .btn { 
            padding: 8px 12px; 
            text-decoration: none; 
            border-radius: 4px; 
            color: #fff; 
            font-size: 13px; 
            border: none; 
            cursor: pointer; 
            display: inline-block; 
        }

        .btn-primary { 
            background: #007bff; 
        }

        .btn-success { 
            background: #28a745; 
        }

        .btn-danger { 
            background: #dc3545; 
        }
        
        .lista-materias { 
            list-style: none; 
            padding: 0; 
            margin: 15px 0; 
        }

        .lista-materias li { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 8px 10px; 
            border-radius: 5px; 
            margin-bottom: 6px; 
            background: #f8f9fa; 
        }

        .lista-materias li.ativa { 
            background: #e2e6ea; 
            font-weight: bold; 
        }

        .lista-materias a { 
            text-decoration: none; 
            color: #333; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            flex: 1; 
        }

        .bolinha { 
            width: 12px; 
            height: 12px; 
            border-radius: 50%; 
            display: inline-block;
        }

        .form-materia { 
            display: flex; 
            gap: 6px; 
            margin-top: 10px; 
        }

        .form-materia input[type="text"] { 
            flex: 1; 
            padding: 7px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
        }

        .form-materia input[type="color"] { 
            width: 34px; 
            height: 34px; 
            border: none; 
            padding: 0; 
            cursor: pointer; 
        }

        table { 
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td { 
            padding: 12px; 
            border-bottom: 1px solid #eee; 
            text-align: left; 
        }

        .tag-materia { 
            color: #fff; 
            padding: 3px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold; 
        }
        
        .badge { 
            padding: 4px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold; 
        }

        .atrasada { 
            background: #f8d7da; 
            color: #721c24; 
        }

        .hoje { 
            background: #fff3cd; 
            color: #856404; 
        }

        .futura {
             background: #d1ecf1; 
             color: #0c5460; 
        }

        .concluida { 
            background: #d4edda; 
            color: #155724; 
        }

    </style>
</head>
<body>

<div class="layout">
    
    <div class="card">
        <h3>Minhas Matérias</h3>
        
        <form action="index.php?action=materias_salvar" method="POST" class="form-materia">
            <input type="text" name="nome" placeholder="Nova matéria..." required>
            <input type="color" name="cor" value="#007bff" title="Cor da matéria">
            <button type="submit" class="btn btn-primary">+</button>
        </form>

        <ul class="lista-materias">
            <li class="<?= empty($materia_filtro) ? 'ativa' : '' ?>">
                <a href="index.php?action=revisoes">Todas as Matérias</a>
            </li>
            <?php foreach ($materias as $mat): ?>
                <li class="<?= ($materia_filtro == $mat['id']) ? 'ativa' : '' ?>">
                    <a href="index.php?action=revisoes&materia_id=<?= $mat['id'] ?>">
                        <span class="bolinha" style="background: <?= htmlspecialchars($mat['cor']) ?>"></span>
                        <?= htmlspecialchars($mat['nome']) ?>
                    </a>
                    <a href="index.php?action=materias_excluir&id=<?= $mat['id'] ?>" 
                       style="color:#dc3545; flex:0;" 
                       onclick="return confirm('Excluir esta matéria e todos os seus tópicos?')">×</a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card">
        <div class="topo">
            <h2>Tópicos para Revisão</h2>
            <div>
                <a href="index.php?action=topicos_criar" class="btn btn-primary">+ Novo Tópico</a>
                <a href="index.php?action=logout" class="btn btn-danger">Sair</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Matéria</th>
                    <th>Tópico</th>
                    <th>Ciclo</th>
                    <th>Próxima</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($topicos)): ?>
                    <tr><td colspan="6">Nenhum tópico encontrado. Cadastre uma matéria ao lado e adicione um tópico!</td></tr>
                <?php else: ?>
                    <?php foreach ($topicos as $top): ?>
                        <?php
                            $etapas = [1 => '24h', 2 => '7 dias', 3 => '15 dias', 4 => '30 dias', 5 => 'Finalizado'];
                            $cicloTexto = $etapas[$top['ciclo']] ?? 'Concluído';

                            if ($top['status'] === 'concluida') {
                                $classe = 'concluida'; $situacao = 'Concluída';
                            } elseif ($top['proxima_revisao'] < $hoje) {
                                $classe = 'atrasada';  $situacao = 'Atrasada';
                            } elseif ($top['proxima_revisao'] === $hoje) {
                                $classe = 'hoje';      $situacao = 'Hoje';
                            } else {
                                $classe = 'futura';    $situacao = 'Agendada';
                            }
                        ?>
                        <tr>
                            <td>
                                <span class="tag-materia" style="background: <?= htmlspecialchars($top['materia_cor']) ?>">
                                    <?= htmlspecialchars($top['materia_nome']) ?>
                                </span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($top['titulo']) ?></strong>
                                <?php if (!empty($top['anotacoes'])): ?>
                                    <br><small style="color:#666;"><?= htmlspecialchars($top['anotacoes']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= $cicloTexto ?></td>
                            <td><?= date('d/m/Y', strtotime($top['proxima_revisao'])) ?></td>
                            <td><span class="badge <?= $classe ?>"><?= $situacao ?></span></td>
                            <td>
                                <?php if ($top['status'] !== 'concluida'): ?>
                                    <a href="index.php?action=topicos_revisar&id=<?= $top['id'] ?>" class="btn btn-success">Revisar</a>
                                <?php endif; ?>
                                <a href="index.php?action=topicos_excluir&id=<?= $top['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Excluir este tópico?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>