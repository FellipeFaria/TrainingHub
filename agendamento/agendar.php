<?php
session_start();
if (!isset($_SESSION["nome"])) {
    header("Location: ../index.php");
    exit();
}

require("../Classes/Curso.php");
require("../Classes/Instrutor.php");
require("../Classes/Agenda.php");

// Inicializa variáveis com valores padrão
$idAgendamento = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$solicitante = $_SESSION["nome"];
$idUsuario = $_SESSION["id"];
$idCurso = "";
$dataInicio = "";
$dataFim = "";
$idTurno = "";
$idInstrutor = "";
$observacao = "";

// Verifica se está editando um agendamento existente
if ($idAgendamento > 0) {
    $agenda = new Agenda();
    if ($agenda->consultarAgendamentos($idAgendamento)) {
        $solicitante = $agenda->getSolicitante();
        $idCurso = $agenda->getCurso();
        $dataInicio = date('Y-m-d', strtotime($agenda->getDataInicio()));
        $dataFim = date('Y-m-d', strtotime($agenda->getDataTermino()));
        $idTurno = $agenda->getTurno();
        $idInstrutor = $agenda->getInstrutor();
        $observacao = $agenda->getObservacao();
    }
}

$instrutorObj = new Instrutor();
$cursoObj = new Curso();
$cursos = $cursoObj->listarCursos();

// Carrega os instrutores para o curso selecionado (se estiver editando)
$instrutoresCurso = [];
if ($idAgendamento > 0 && $idCurso) {
    $instrutoresCurso = $instrutorObj->listarInstrutorPorCurso($idCurso);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JFR | <?php echo ($idAgendamento != 0) ? 'Editar Agendamento' : 'Novo Agendamento'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Itim", cursive;
        }

        body {
            background-color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .form-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.1);
        }

        .page-title {
            color: #007bff;
            margin-bottom: 25px;
            text-align: center;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 1.1rem;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ced4da;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-1px);
        }

        .form-control.invalid {
            border-color: #dc3545;
            background-color: #fff3f3;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        @media (max-width: 768px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                margin: 15px;
                padding: 15px;
            }

            .form-control {
                padding: 10px;
            }

            .btn {
                padding: 10px 20px;
            }
        }
    </style>
</head>

<body>
    <?php require("../header.php"); ?>

    <main class="main-content">
        <div class="form-container">
            <h1 class="page-title"><?php echo ($idAgendamento != 0) ? 'Editar Agendamento' : 'Novo Agendamento'; ?></h1>

            <form id="formAgendamento" action="salvarAgenda.php" method="POST">
                <input type="hidden" name="idAgendamento" value="<?php echo $idAgendamento; ?>">
                <input type="hidden" name="idUsuario" value="<?php echo $idUsuario; ?>">

                <div class="form-group">
                    <label for="campoSolicitante">Solicitante:</label>
                    <input type="text" class="form-control" id="campoSolicitante"
                        value="<?php echo htmlspecialchars($_SESSION['nome']); ?>" disabled>
                    <input type="hidden" name="campoSolicitante" value="<?php echo $_SESSION['id']; ?>">
                </div>

                <div class="form-group">
                    <label for="campoCurso">*Curso:</label>
                    <select class="form-control" id="campoCurso" name="campoCurso" required
                        onchange="validarCurso(event); carregarInstrutores(); calcularDataFim();">
                        <option value="">-- Selecione um curso --</option>
                        <?php foreach ($cursos as $curso): ?>
                            <option value="<?php echo $curso["IDCURSO"] ?>"
                                data-duracao="<?php echo $curso["DURACAO"] ?>"
                                <?php echo ($curso["IDCURSO"] == $idCurso) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($curso["NOME"] . ": " . $curso["DESCRICAO"]); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-message" id="curso-error"></span>
                </div>

                <div class="form-group">
                    <label for="campoDataInicio">*Data de Início:</label>
                    <input type="date" class="form-control" id="campoDataInicio"
                        name="campoDataInicio" value="<?php echo $dataInicio; ?>"
                        onchange="validarDataInicio(event); calcularDataFim();" required>
                    <span class="error-message" id="dataInicio-error"></span>
                </div>

                <div class="form-group">
                    <label for="campoDataFim">Data de Conclusão:</label>
                    <input type="date" class="form-control" id="campoDataFim"
                        name="campoDataFim" value="<?php echo $dataFim; ?>" readonly>
                    <span class="error-message" id="dataFim-error"></span>
                </div>

                <div class="form-group">
                    <label for="campoTurno">*Turno:</label>
                    <select class="form-control" id="campoTurno" name="campoTurno" required>
                        <option value="">-- Selecione um turno --</option>
                        <option value="1" <?php echo ($idTurno == 1) ? 'selected' : ''; ?>>Turno A: (7:00 até 15:20)</option>
                        <option value="2" <?php echo ($idTurno == 2) ? 'selected' : ''; ?>>Turno B: (15:20 até 23:30)</option>
                        <option value="3" <?php echo ($idTurno == 3) ? 'selected' : ''; ?>>Turno C: (23:30 até 7:00)</option>
                    </select>
                    <span class="error-message" id="turno-error"></span>
                </div>

                <div class="form-group">
                    <label for="campoInstrutor">*Instrutor:</label>
                    <select class="form-control" id="campoInstrutor" name="campoInstrutor" required>
                        <option value="">-- Selecione um instrutor --</option>
                        <?php foreach ($instrutoresCurso as $instrutor): ?>
                            <option value="<?php echo $instrutor["IDINSTRUTOR"] ?>"
                                <?php echo ($instrutor["IDINSTRUTOR"] == $idInstrutor) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($instrutor["NOME"]); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-message" id="instrutor-error"></span>
                </div>

                <div class="form-actions">
                    <a href="<?php echo ($idAgendamento == 0) ? "inicial.php" : "listaAgenda.php" ?>" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <?php echo ($idAgendamento == 0) ? "Agendar" : "Atualizar" ?>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function carregarInstrutores() {
            const idCurso = document.getElementById("campoCurso").value;
            const instrutorSelect = document.getElementById("campoInstrutor");
            const idInstrutorOriginal = "<?php echo $idInstrutor; ?>";

            if (!idCurso) {
                instrutorSelect.innerHTML = "<option value=''>-- Selecione um curso primeiro --</option>";
                return;
            }

            if (idInstrutorOriginal && instrutorSelect.querySelector(`option[value='${idInstrutorOriginal}']`)) {
                instrutorSelect.value = idInstrutorOriginal;
                return;
            }

            instrutorSelect.innerHTML = "<option value=''>-- Carregando instrutores --</option>";

            fetch(`Instrutor/buscarInstrutorPorCurso.php?idCurso=${idCurso}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro na requisição');
                    }
                    return response.text();
                })
                .then(html => {
                    instrutorSelect.innerHTML = "<option value=''>-- Selecione um instrutor --</option>" + html;

                    if (idInstrutorOriginal) {
                        setTimeout(() => {
                            instrutorSelect.value = idInstrutorOriginal;
                        }, 100);
                    }
                })
                .catch(error => {
                    console.error("Erro ao carregar instrutores:", error);
                    instrutorSelect.innerHTML = "<option value=''>-- Erro ao carregar instrutores --</option>";
                });
        }

        function calcularDataFim() {
            const campoCurso = document.getElementById("campoCurso");
            const campoDataInicio = document.getElementById("campoDataInicio");
            const campoDataFim = document.getElementById("campoDataFim");

            const selectedOption = campoCurso.options[campoCurso.selectedIndex];
            const duracao = parseInt(selectedOption.getAttribute("data-duracao"));
            const dataInicio = new Date(campoDataInicio.value);

            if (!isNaN(duracao) && campoDataInicio.value) {
                const diasNecessarios = Math.ceil(duracao / 8);
                let diasAdicionados = 0;
                let dataCalculada = new Date(dataInicio);

                while (diasAdicionados < diasNecessarios) {
                    dataCalculada.setDate(dataCalculada.getDate() + 1);

                    if (dataCalculada.getDay() !== 0 && dataCalculada.getDay() !== 6) {
                        diasAdicionados++;
                    }
                }

                const yyyy = dataCalculada.getFullYear();
                const mm = String(dataCalculada.getMonth() + 1).padStart(2, '0');
                const dd = String(dataCalculada.getDate()).padStart(2, '0');

                campoDataFim.value = `${yyyy}-${mm}-${dd}`;
            }
        }

        function validarCurso(event) {
            const input = event.target;
            const errorElement = document.getElementById('curso-error');

            if (input.value === "") {
                input.classList.add('invalid');
                errorElement.textContent = 'Por favor, selecione um curso';
                errorElement.classList.add('show');
                input.setCustomValidity('Curso inválido');
            } else {
                input.classList.remove('invalid');
                errorElement.classList.remove('show');
                input.setCustomValidity('');
            }
        }

        function validarDataInicio(event) {
            const input = event.target;
            const errorElement = document.getElementById('dataInicio-error');
            const dataSelecionada = new Date(input.value);
            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);

            if (input.value === "") {
                input.classList.add('invalid');
                errorElement.textContent = 'Por favor, selecione uma data';
                errorElement.classList.add('show');
                input.setCustomValidity('Data inválida');
            } else if (dataSelecionada < hoje) {
                input.classList.add('invalid');
                errorElement.textContent = 'A data não pode ser anterior a hoje';
                errorElement.classList.add('show');
                input.setCustomValidity('Data inválida');
            } else {
                input.classList.remove('invalid');
                errorElement.classList.remove('show');
                input.setCustomValidity('');
            }
        }

        document.getElementById('formAgendamento').addEventListener('submit', function(event) {
            let formIsValid = true;

            const requiredFields = ['campoCurso', 'campoDataInicio', 'campoDataFim', 'campoTurno', 'campoInstrutor'];
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field.value === "") {
                    field.classList.add('invalid');
                    const errorElement = document.getElementById(`${fieldId}-error`);
                    errorElement.textContent = 'Este campo é obrigatório';
                    errorElement.classList.add('show');
                    formIsValid = false;
                }
            });

            if (!formIsValid) {
                event.preventDefault();
                const firstError = document.querySelector('.invalid');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const idCurso = "<?php echo $idCurso; ?>";
            const idInstrutor = "<?php echo $idInstrutor; ?>";

            if (idCurso) {
                setTimeout(() => {
                    document.getElementById('campoCurso').dispatchEvent(new Event('change'));

                    if (idInstrutor) {
                        setTimeout(() => {
                            const instrutorSelect = document.getElementById('campoInstrutor');
                            if (instrutorSelect.querySelector(`option[value='${idInstrutor}']`)) {
                                instrutorSelect.value = idInstrutor;
                            }
                        }, 300);
                    }
                }, 100);
            }
        });
    </script>
</body>

</html>