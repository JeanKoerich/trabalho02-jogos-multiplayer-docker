<?php
require_once 'conexao.php';
date_default_timezone_set('America/Sao_Paulo');

function formatarDataHora($data)
{
    if (!$data) {
        return "-";
    }

    $dataHora = new DateTime($data, new DateTimeZone('UTC'));
    $dataHora->setTimezone(new DateTimeZone('America/Sao_Paulo'));

    return $dataHora->format('d/m/Y H:i');
}

$mensagem = "";
$tipoMensagem = "sucesso";

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'jogador_cadastrado') {
        $mensagem = "Jogador cadastrado com sucesso.";
        $tipoMensagem = "sucesso";
    }

    if ($_GET['msg'] === 'partida_cadastrada') {
        $mensagem = "Partida cadastrada com sucesso.";
        $tipoMensagem = "sucesso";
    }

    if ($_GET['msg'] === 'erro_jogador') {
        $mensagem = "Preencha pelo menos o nome e o apelido do jogador.";
        $tipoMensagem = "erro";
    }

    if ($_GET['msg'] === 'erro_partida') {
        $mensagem = "Informe os dois jogadores da partida.";
        $tipoMensagem = "erro";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar_jogador') {
        $nome = trim($_POST['nome'] ?? '');
        $apelido = trim($_POST['apelido'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $status = trim($_POST['status'] ?? 'offline');

        if ($nome !== '' && $apelido !== '') {
            $sql = "INSERT INTO jogadores (nome, apelido, email, status)
                    VALUES (:nome, :apelido, :email, :status)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':apelido' => $apelido,
                ':email' => $email,
                ':status' => $status
            ]);

            header("Location: index.php?msg=jogador_cadastrado");
            exit;
        }

        header("Location: index.php?msg=erro_jogador");
        exit;
    }

    if ($acao === 'cadastrar_partida') {
        $jogador1 = trim($_POST['jogador1'] ?? '');
        $jogador2 = trim($_POST['jogador2'] ?? '');
        $pontosJogador1 = intval($_POST['pontos_jogador1'] ?? 0);
        $pontosJogador2 = intval($_POST['pontos_jogador2'] ?? 0);
        $status = trim($_POST['status_partida'] ?? 'finalizada');

        if ($jogador1 !== '' && $jogador2 !== '') {
            $sql = "INSERT INTO partidas 
                    (jogador1, jogador2, pontos_jogador1, pontos_jogador2, status)
                    VALUES 
                    (:jogador1, :jogador2, :pontos_jogador1, :pontos_jogador2, :status)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':jogador1' => $jogador1,
                ':jogador2' => $jogador2,
                ':pontos_jogador1' => $pontosJogador1,
                ':pontos_jogador2' => $pontosJogador2,
                ':status' => $status
            ]);

            header("Location: index.php?msg=partida_cadastrada");
            exit;
        }

        header("Location: index.php?msg=erro_partida");
        exit;
    }
}

$jogadores = $pdo->query("SELECT * FROM jogadores ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$partidas = $pdo->query("SELECT * FROM partidas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$totalJogadores = count($jogadores);
$totalPartidas = count($partidas);

$totalOnline = 0;
foreach ($jogadores as $jogador) {
    if ($jogador['status'] === 'online') {
        $totalOnline++;
    }
}

$partidasFinalizadas = 0;
foreach ($partidas as $partida) {
    if ($partida['status'] === 'finalizada') {
        $partidasFinalizadas++;
    }
}

$ultimaPartida = $partidas[0] ?? null;
$ultimoJogador = $jogadores[0] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Jogos Multiplayer Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="background-glow"></div>

    <div class="layout">

        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">P</div>
                <div>
                    <h1>Jogos Multiplayer Manager</h1>
                    <span>Docker Edition</span>
                </div>
            </div>

            <nav class="menu">
                <a href="#dashboard" class="active">Dashboard</a>
                <a href="#jogadores">Jogadores</a>
                <a href="#partidas">Partidas</a>
                <a href="#banco">Banco de Dados</a>
            </nav>

            <div class="sidebar-card">
                <span>Ambiente</span>
                <strong>Multicontainer</strong>
                <p>PHP + PostgreSQL rodando com Docker Compose.</p>
            </div>
        </aside>

        <main class="content">

            <section id="dashboard" class="hero">
                <div>
                    <p class="tag">Trabalho 02 · Cloud Computing</p>
                    <h2>Servidor de Jogos Multiplayer</h2>
                    <p class="subtitle">
                        Painel para gerenciar jogadores e partidas de Pong Online em uma arquitetura com Docker, Docker Compose e PostgreSQL.
                    </p>
                </div>

                <div class="hero-status">
                    <span class="pulse"></span>
                    Aplicação online
                </div>
            </section>

            <?php if ($mensagem !== ""): ?>
                <div class="alerta <?= htmlspecialchars($tipoMensagem) ?>">
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <section class="metrics">
                <div class="metric-card">
                    <span>Total de jogadores</span>
                    <strong><?= $totalJogadores ?></strong>
                    <p>Jogadores cadastrados no banco</p>
                </div>

                <div class="metric-card">
                    <span>Jogadores online</span>
                    <strong><?= $totalOnline ?></strong>
                    <p>Usuários disponíveis no servidor</p>
                </div>

                <div class="metric-card">
                    <span>Partidas registradas</span>
                    <strong><?= $totalPartidas ?></strong>
                    <p>Histórico salvo no PostgreSQL</p>
                </div>

                <div class="metric-card">
                    <span>Finalizadas</span>
                    <strong><?= $partidasFinalizadas ?></strong>
                    <p>Partidas concluídas no sistema</p>
                </div>
            </section>

            <section class="forms-grid">

                <div id="jogadores" class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Cadastrar jogador</h3>
                            <p>Registre jogadores disponíveis para partidas online.</p>
                        </div>
                        <span class="badge">Player</span>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="acao" value="cadastrar_jogador">

                        <div class="field">
                            <label>Nome completo</label>
                            <input type="text" name="nome" placeholder="Ex: Jean Koerich" required>
                        </div>

                        <div class="field">
                            <label>Apelido no jogo</label>
                            <input type="text" name="apelido" placeholder="Ex: JKPlayer" required>
                        </div>

                        <div class="field">
                            <label>E-mail</label>
                            <input type="email" name="email" placeholder="Ex: jogador@email.com">
                        </div>

                        <div class="field">
                            <label>Status</label>
                            <select name="status">
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                            </select>
                        </div>

                        <button type="submit">Cadastrar jogador</button>
                    </form>
                </div>

                <div id="partidas" class="panel">
                    <div class="panel-header">
                        <div>
                            <h3>Cadastrar partida</h3>
                            <p>Registre confrontos e resultados do Pong Online.</p>
                        </div>
                        <span class="badge purple">Match</span>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="acao" value="cadastrar_partida">

                        <div class="duo">
                            <div class="field">
                                <label>Jogador 1</label>
                                <input type="text" name="jogador1" placeholder="Ex: JKPlayer" required>
                            </div>

                            <div class="field">
                                <label>Jogador 2</label>
                                <input type="text" name="jogador2" placeholder="Ex: LucPong" required>
                            </div>
                        </div>

                        <div class="duo">
                            <div class="field">
                                <label>Pontos jogador 1</label>
                                <input type="number" name="pontos_jogador1" min="0" value="0" required>
                            </div>

                            <div class="field">
                                <label>Pontos jogador 2</label>
                                <input type="number" name="pontos_jogador2" min="0" value="0" required>
                            </div>
                        </div>

                        <div class="field">
                            <label>Status da partida</label>
                            <select name="status_partida">
                                <option value="aguardando">Aguardando</option>
                                <option value="em andamento">Em andamento</option>
                                <option value="finalizada">Finalizada</option>
                            </select>
                        </div>

                        <button type="submit">Cadastrar partida</button>
                    </form>
                </div>

            </section>

            <section class="overview-grid">

                <div class="mini-panel">
                    <span>Último jogador</span>
                    <?php if ($ultimoJogador): ?>
                        <strong><?= htmlspecialchars($ultimoJogador['apelido']) ?></strong>
                        <p><?= htmlspecialchars($ultimoJogador['nome']) ?> · <?= htmlspecialchars($ultimoJogador['status']) ?></p>
                    <?php else: ?>
                        <strong>Nenhum jogador</strong>
                        <p>Ainda não existem jogadores cadastrados.</p>
                    <?php endif; ?>
                </div>

                <div class="mini-panel">
                    <span>Última partida</span>
                    <?php if ($ultimaPartida): ?>
                        <strong>
                            <?= htmlspecialchars($ultimaPartida['pontos_jogador1']) ?>
                            x
                            <?= htmlspecialchars($ultimaPartida['pontos_jogador2']) ?>
                        </strong>
                        <p><?= htmlspecialchars($ultimaPartida['jogador1']) ?> contra <?= htmlspecialchars($ultimaPartida['jogador2']) ?></p>
                    <?php else: ?>
                        <strong>Nenhuma partida</strong>
                        <p>Ainda não existem partidas cadastradas.</p>
                    <?php endif; ?>
                </div>

                <div id="banco" class="mini-panel database">
                    <span>Banco de dados</span>
                    <strong>PostgreSQL</strong>
                    <p>Container separado com volume Docker para persistência.</p>
                </div>

            </section>

            <section class="table-panel">
                <div class="table-header">
                    <div>
                        <h3>Jogadores cadastrados</h3>
                        <p>Consulta em tempo real dos registros salvos no banco.</p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Jogador</th>
                                <th>Apelido</th>
                                <th>E-mail</th>
                                <th>Status</th>
                                <th>Criado em</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($jogadores) > 0): ?>
                                <?php foreach ($jogadores as $jogador): ?>
                                    <tr>
                                        <td>#<?= htmlspecialchars($jogador['id']) ?></td>
                                        <td><?= htmlspecialchars($jogador['nome']) ?></td>
                                        <td><?= htmlspecialchars($jogador['apelido']) ?></td>
                                        <td><?= htmlspecialchars($jogador['email']) ?></td>
                                        <td>
                                            <span class="status <?= htmlspecialchars($jogador['status']) ?>">
                                                <?= htmlspecialchars($jogador['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= formatarDataHora($jogador['criado_em']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty">Nenhum jogador cadastrado.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="table-panel">
                <div class="table-header">
                    <div>
                        <h3>Partidas registradas</h3>
                        <p>Histórico das partidas cadastradas na aplicação.</p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Jogador 1</th>
                                <th>Jogador 2</th>
                                <th>Placar</th>
                                <th>Status</th>
                                <th>Criada em</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($partidas) > 0): ?>
                                <?php foreach ($partidas as $partida): ?>
                                    <tr>
                                        <td>#<?= htmlspecialchars($partida['id']) ?></td>
                                        <td><?= htmlspecialchars($partida['jogador1']) ?></td>
                                        <td><?= htmlspecialchars($partida['jogador2']) ?></td>
                                        <td>
                                            <strong class="score">
                                                <?= htmlspecialchars($partida['pontos_jogador1']) ?>
                                                x
                                                <?= htmlspecialchars($partida['pontos_jogador2']) ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="status match">
                                                <?= htmlspecialchars($partida['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= formatarDataHora($partida['criada_em']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty">Nenhuma partida cadastrada.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <footer>
                <p>Trabalho 02 - Aplicações Multicontainer com Docker e Docker Compose</p>
                <span>PHP · PostgreSQL · Docker · Docker Compose</span>
            </footer>

        </main>
    </div>

</body>

</html>