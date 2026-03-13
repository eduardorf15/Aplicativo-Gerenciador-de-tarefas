<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Tarefa</title>
</head>
<body>

<h2>Cadastro de Tarefas</h2>

<form action="../controller/processaTarefa.php" method="POST">
    Descrição da tarefa: <br>
    <input type="text" name="descricao" required> <br><br>

    Prioridade:<br>
    <select name="prioridade">
        <option value="baixa">Baixa</option>
        <option value="media">Média</option>
        <option value="alta">Alta</option>
    </select><br><br>

    Prazo:<br>
    <input type="date" name="prazo"><br><br>

    Lembrete:<br>
    <input type="datetime-local" name="lembrete"><br><br>

    <button type="submite">Cadastrar</button>

</form>

<button><a href="index.php">Voltar</a></button>

</body>                                                                    
</html>