<?php
// --- FUNÇÃO 1: Coleta e Segurança dos Dados (PHP) ---
// $_SERVER['REQUEST_METHOD'] verifica qual método foi usado (POST ou GET).
// Este 'if' é uma verificação de segurança:
// Se o método NÃO FOR 'POST' (ou seja, se alguém tentou acessar o arquivo direto pela URL).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); // header() redireciona o usuário de volta para o formulário.
    exit; // exit; para a execução do script imediatamente.
}

/*
 * Coleta dos dados do formulário (superglobal $_POST).
 * Operador '??' (Null Coalescing):
 * É um atalho para "se o valor da esquerda (ex: $_POST['nome'])
 * não existir ou for nulo, use o valor da direita (ex: 'Nome não informado')".
 */


$nome = htmlspecialchars($_POST['nome'] ?? 'Nome não informado'); // Coleta o nome

$email = htmlspecialchars($_POST['email'] ?? ''); // Coleta o email

$telefone = htmlspecialchars($_POST['telefone'] ?? ''); // Coleta o telefone

$idade = htmlspecialchars($_POST['idade'] ?? ''); // Recebe a idade (calculada pelo JavaScript e enviada pelo formulário)

$data_nascimento = htmlspecialchars($_POST['data_nascimento'] ?? ''); // Recebe a data de nascimento (não será usada no HTML, mas é coletada)

/*
 * nl2br() (New Line to Break):
 * Converte quebras de linha (quando o usuário aperta "Enter"
 * no <textarea>) em tags HTML <br>.
 */
$resumo = nl2br(htmlspecialchars($_POST['resumo'] ?? ''));

// Coleta os dados que vieram como arrays (listas) do formulário
$experiencias = $_POST['experiencia'] ?? []; // Pega o array de experiências
$formacao = $_POST['formacao'] ?? [];       // Pega o array de formações
$referencias = $_POST['referencia'] ?? [];   // Pega o array de referências

// O código PHP termina e o HTML começa. O servidor PHP irá "montar" este HTML antes de enviá-lo ao navegador do usuário.
?>
<!DOCTYPE html> <html lang="pt-br"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Currículo de <?php echo $nome; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 

    <link rel="stylesheet" href="Assets/CSS/style.css">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script> 

</head>
<body class="bg-light">

    <div class="actions-bar py-3 bg-dark text-center shadow-sm"> 
        
        <button onclick="window.history.back()" class="btn btn-secondary mx-1">Voltar e Editar</button> 
        
        <button onclick="window.print()" class="btn btn-primary mx-1">Imprimir (via Navegador)</button> 
        
        <button id="btn-download-pdf" class="btn btn-download-direct mx-1">Baixar PDF Direto</button> 
    </div>

    <div class="container my-5"> 
        <div class="row"> <div class="col-md-10 mx-auto"> <div class="card shadow-sm border-0" id="cv-para-baixar">
                    <div class="card-body p-5"> <header class="text-center border-bottom pb-4 mb-4">
                            <h1 class="display-5 mb-1"><?php echo $nome; ?></h1> 
                            
                            <p class="text-muted fs-5 mb-2">
                                <?php echo $idade; ?> anos 
                            </p>
                            <p class="fs-5">
                                <?php echo $email; ?> | <?php echo $telefone; ?>
                            </p>
                        </header>

                        <section class="mb-4">
                            <h2 class="h4 mb-3 text-primary">Resumo Profissional</h2>
                            <p class="text-secondary"><?php echo $resumo; ?></p>
                        </section>

                        <section class="mb-4">
                            <h2 class="h4 mb-3 text-primary">Formação Acadêmica</h2>
                            <?php 
                            // 'if (!empty(...))': Verifica se o array 'curso' não está vazio.
                            if (!empty($formacao['curso'])) {
                                // 'foreach (... as $key => $curso)':
                                // Inicia um loop que passa por cada item do array 'formacao[curso]'.
                                // $key é o índice (0, 1, 2...) e $curso é o valor .
                                foreach ($formacao['curso'] as $key => $curso) {
                                    // Pega os dados da instituição e período usando a mesma $key (índice).
                                    $instituicao = htmlspecialchars($formacao['instituicao'][$key] ?? '');
                                    $periodo = htmlspecialchars($formacao['periodo'][$key] ?? '');
                                    
                                    // Só exibe o item se o nome do curso não estiver vazio
                                    if (!empty($curso)) { 
                                        // 'echo': Comando do PHP para gerar o HTML
                                        echo '<div class="cv-item mb-3">';
                                        echo '<h3 class="h5 mb-0">' . $curso . '</h3>'; // Exibe o curso
                                        echo '<strong class="text-dark">' . $instituicao . '</strong>'; // Exibe a instituição
                                        echo '<p class="text-muted fst-italic">' . $periodo . '</p>'; // Exibe o período
                                        echo '</div>';
                                    } // Fecha o if (!empty($curso))
                                } // Fecha o foreach
                            } else {
                                // 'else': Se o 'if' for falso (array vazio), exibe esta mensagem.
                                echo '<p class="text-muted">Nenhuma formação acadêmica informada.</p>';
                            } // Fecha o if/else
                            ?>
                        </section>

                        <section class="mb-4">
                            <h2 class="h4 mb-3 text-primary">Experiências Profissionais</h2>
                            <?php
                            // Verifica se o array 'cargo' não está vazio
                            if (!empty($experiencias['cargo'])) {
                                // Inicia o loop por cada 'cargo'
                                foreach ($experiencias['cargo'] as $key => $cargo) { 
                                    // Pega os dados correspondentes de 'empresa' e 'periodo'
                                    $empresa = htmlspecialchars($experiencias['empresa'][$key] ?? '');
                                    $periodo = htmlspecialchars($experiencias['periodo'][$key] ?? '');
                                    
                                    // Só exibe se o cargo foi preenchido
                                    if (!empty($cargo)) {
                                        echo '<div class="cv-item mb-3">'; 
                                        echo '<h3 class="h5 mb-0">' . $cargo . '</h3>'; // Exibe o cargo
                                        echo '<strong class="text-dark">' . $empresa . '</strong>'; // Exibe a empresa
                                        echo '<p class="text-muted fst-italic">' . $periodo . '</p>'; // Exibe o período
                                        echo '</div>';
                                    } // Fecha o if (!empty($cargo))
                                } // Fecha o foreach
                            } else {
                                // Mensagem exibida se não houver experiências
                                echo '<p class="text-muted">Nenhuma experiência profissional informada.</p>';
                            } // Fecha o if/else
                            ?>
                        </section>

                        <section>
                            <h2 class="h4 mb-3 text-primary">Referências Pessoais</h2>
                            <?php
                            // Verifica se o array 'nome' de referências não está vazio
                            if (!empty($referencias['nome'])) {
                                // Inicia o loop por cada 'ref_nome'
                                foreach ($referencias['nome'] as $key => $ref_nome) {
                                    // Pega o contato correspondente
                                    $ref_contato = htmlspecialchars($referencias['contato'][$key] ?? '');
                                    
                                    // Só exibe se o nome da referência foi preenchido
                                    if (!empty($ref_nome)) {
                                        echo '<div class="cv-item mb-3">';
                                        echo '<h3 class="h5 mb-0">' . $ref_nome . '</h3>'; // Exibe o nome
                                        echo '<p class="text-muted">' . $ref_contato . '</p>'; // Exibe o contato
                                        echo '</div>';
                                    } // Fecha o if (!empty($ref_nome))
                                } // Fecha o foreach
                            } else {
                                // Mensagem exibida se não houver referências
                                echo '<p class="text-muted">Nenhuma referência informada.</p>';
                            } // Fecha o if/else
                            ?>
                        </section>
                    </div> </div> </div> </div> </div> <script>
        // 'DOMContentLoaded': Evento que dispara quando o HTML foi totalmente carregado e analisado.
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- Preparação ---
            // Seleciona o botão de download usando o ID
            const downloadButton = document.getElementById('btn-download-pdf');
            // Seleciona a div do currículo que será "fotografada"
            const cvParaBaixar = document.getElementById('cv-para-baixar'); 
            
            // Cria um nome de arquivo dinâmico.
            // Usa PHP para injetar o nome no script antes de ser enviado ao navegador.
            // str_replace(...) troca espaços por hífens.
            // strtolower(...) converte para minúsculas.
            const nomeArquivo = 'curriculo-<?php echo str_replace(' ', '-', strtolower($nome)); ?>.pdf';

            // --- Execução ---
            // Adiciona um "escutador" de evento 'click' ao botão
            downloadButton.addEventListener('click', function() {
                // Dá feedback ao usuário que o processo iniciou
                downloadButton.textContent = 'Gerando...';
                downloadButton.disabled = true;
                
                // --- Passo 1: "Fotografar" o HTML ---
                // Chama a biblioteca html2canvas na div 'cv-para-baixar'
                html2canvas(cvParaBaixar, { 
                    scale: 2, // Aumenta a escala para uma imagem de melhor qualidade (2x)
                    useCORS: true // Habilita o uso de CORS para carregar imagens externas, se houver
                }).then(function(canvas) { // .then() é uma "promessa" que executa quando a "foto" (canvas) está pronta
                    
                    // --- Passo 2: Preparar o PDF ---
                    const imgData = canvas.toDataURL('image/png'); // Converte a "foto" (canvas) para dados de imagem PNG
                    const imgWidth = canvas.width;   // Largura da foto em pixels
                    const imgHeight = canvas.height; // Altura da foto em pixels
                    
                    const pdfWidth = 210; // Largura padrão de uma folha A4 em milímetros
                    // Calcula a altura do PDF mantendo a proporção da imagem/foto
                    const pdfHeight = (imgHeight * pdfWidth) / imgWidth;
                    
                    // Cria um novo documento PDF (usando a biblioteca jsPDF)
                    const doc = new window.jspdf.jsPDF({
                        orientation: 'p', // 'p' = portrait (retrato)
                        unit: 'mm',       // unidade de medida = milímetros
                        format: 'a4'      // formato da folha
                    });

                    // --- Passo 3: Adicionar a "Foto" ao PDF ---
                    // Adiciona a imagem (imgData) no PDF na posição (0, 0)
                    // com a largura (pdfWidth) e altura (pdfHeight) calculadas.
                    doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                    
                    // --- Passo 4: Fazer o Download ---
                    // 'doc.save()' força o navegador a baixar o arquivo
                    // com o nome que definimos.
                    doc.save(nomeArquivo);

                    // Restaura o botão ao estado original
                    downloadButton.textContent = 'Baixar PDF Direto';
                    downloadButton.disabled = false;
                });
            });
        });
    </script>

</body>
</html>