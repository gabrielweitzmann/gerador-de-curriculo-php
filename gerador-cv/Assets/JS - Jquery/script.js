/*
 * FUNÇÃO PRINCIPAL: $(document).ready()
 * Esta função garante que o código só será executado
 * após o carregamento completo do HTML.
 */
$(document).ready(function() {

    /*
     * FUNÇÃO 1: Cálculo de Idade Automático
     */
    
    // '$('#data_nascimento')': Seleciona o elemento HTML que tem o id="data_nascimento".
    // '.on('change', function() { ... })': Anexa um "escutador" de evento.
    // A função será disparada sempre que o valor do campo MUDAR ('change').
    $('#data_nascimento').on('change', function() {
        
        // 'var dataNasc = $(this).val();'
        // $(this) se refere ao elemento que disparou o evento (o campo de data).
        // .val() pega o valor atual dele (ex: "2003-10-31").
        var dataNasc = $(this).val();
        
        // 'if (dataNasc)': Verifica se a variável 'dataNasc' não está vazia.
        if (dataNasc) {
            // 'new Date(dataNasc)': Cria um objeto de Data do JavaScript
            // com base na data que o usuário inseriu.
            var nascimento = new Date(dataNasc);
            // 'new Date()': Cria um objeto de Data com a data e hora de HOJE.
            var hoje = new Date();
            
            // '.getFullYear()': Pega o ano (ex: 2025) do objeto de data.
            // Calcula a diferença de anos.
            var idade = hoje.getFullYear() - nascimento.getFullYear();
            
            // '--- Ajuste de Aniversário ---'
            // '.getMonth()': Pega o mês (0=Janeiro, 11=Dezembro).
            var mes = hoje.getMonth() - nascimento.getMonth();
            
            // 'if (mes < 0 || ...)':
            // Se o mês atual for MENOR que o mês de aniversário,
            // OU se for o MESMO mês, mas o dia de HOJE for MENOR
            // que o dia do aniversário...
            if (mes < 0 || (mes === 0 && hoje.getDate() < nascimento.getDate())) {
                // ...significa que a pessoa ainda não fez aniversário este ano.
                idade--; // Subtrai 1 da idade.
            }
            
            // '$('#idade')': Seleciona o campo de input com id="idade".
            // '.val(idade)': Define o valor (value) desse campo
            // com o resultado do cálculo.
            $('#idade').val(idade);
        }
    }); // Fim da função 1

    /*
     * FUNÇÃO 2: Adicionar Campos de Formação Acadêmica
     */
    
    // '$('#add-formacao')': Seleciona o botão com id="add-formacao".
    // '.on('click', function(e) { ... })': Dispara a função ao clicar.
    // 'e' (o evento) é passado para a função.
    $('#add-formacao').on('click', function(e) {
        // 'e.preventDefault();': Previne o comportamento padrão do botão
        // (que seria tentar enviar o formulário, por ser um <button>).
        e.preventDefault(); 

        // 'var novoCampo = `...`;': Cria uma variável (string de texto)
        // contendo todo o HTML que será injetado.
        // As '`' (crases) permitem uma string de múltiplas linhas.
        var novoCampo = `
        <div class="formacao-item row gx-2 mb-2">
            <div class="col-md-4">
                <label class="form-label-sm">Curso:</label>
                <input type="text" name="formacao[curso][]" class="form-control" placeholder="Ex: Sistemas de Informação">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">Instituição:</label>
                <input type="text" name="formacao[instituicao][]" class="form-control" placeholder="Ex: Unipar">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">Período:</label>
                <input type="text" name="formacao[periodo][]" class="form-control" placeholder="Ex: 2025 - 2029">
            </div>
        </div>`;
        
        // '$('#formacao-container')': Seleciona a div que serve de "caixa".
        // '.append(novoCampo)': Adiciona o HTML da variável 'novoCampo'
        // no FINAL da div 'formacao-container'.
        $('#formacao-container').append(novoCampo);
    }); // Fim da função 2

    /*
     * FUNÇÃO 3: Adicionar Campos de Experiência
     */
    
    // '$('#add-exp')': Seleciona o botão de adicionar experiência.
    // '.on('click', ...)': Dispara a função ao clicar.
    $('#add-exp').on('click', function(e) {
        // Previne o comportamento padrão.
        e.preventDefault(); 

        // Variável com o HTML dos campos de experiência.
        var novoCampo = `
        <div class="experiencia-item row gx-2 mb-2">
            <div class="col-md-4">
                <label class="form-label-sm">Cargo:</label>
                <input type="text" name="experiencia[cargo][]" class="form-control" placeholder="Ex: Analista de Sistemas">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">Empresa:</label>
                <input type="text" name="experiencia[empresa][]" class="form-control" placeholder="Ex: Unipar">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">Período:</label>
                <input type="text" name="experiencia[periodo][]" class="form-control" placeholder="Ex: 2015 - 2024">
            </div>
        </div>`;
        
        // '$('#experiencias-container')': Seleciona a div "caixa" de experiências.
        // '.append(novoCampo)': Adiciona o HTML no final da div.
        $('#experiencias-container').append(novoCampo);
    }); // Fim da função 3

    /*
     * FUNÇÃO 4: Adicionar Campos de Referência
     */
    
    // '$('#add-ref')': Seleciona o botão de adicionar referência.
    // '.on('click', ...)': Dispara a função ao clicar.
    $('#add-ref').on('click', function(e) {
        // Previne o comportamento padrão.
        e.preventDefault();
        
        // Variável com o HTML dos campos de referência.
        // Note que o campo 'contato' já inclui a
        // classe 'phone-mask' e os atributos de validação.
        var novoCampo = `
        <div class="referencia-item row gx-2 mb-2">
            <div class="col-md-6">
                <label class="form-label-sm">Nome:</label>
                <input type="text" name="referencia[nome][]" class="form-control" placeholder="Ex: Bruce Wayne">
            </div>
            <div class="col-md-6">
                <label class="form-label-sm">Contato:</label>
                <input type="text" name="referencia[contato][]" class="form-control phone-mask"
                       placeholder="Ex: (44) 99999-8888" maxlength="15" pattern="\\(\\d{2}\\) \\d{4,5}-\\d{4}">
            </div>
        </div>`;
        
        // '$('#referencias-container')': Seleciona a div "caixa" de referências.
        // '.append(novoCampo)': Adiciona o HTML no final da div.
        $('#referencias-container').append(novoCampo);
    }); // Fim da função 4

    /*
     * FUNÇÃO 5: Máscara de Telefone (para todos os campos)
     */
    $(document).on('input', '.phone-mask', function() {
        
        // 'let valor = $(this).val()...': Pega o valor do campo ATUAL
        // que está sendo digitado.
        // '.replace(/\D/g, '')': É um Regex (Expressão Regular).
        // \D significa "qualquer coisa que NÃO é um dígito".
        // 'g' significa "global" (remove todos, não só o primeiro).
        // Resultado: "a(11)b9c" vira "119".
        let valor = $(this).val().replace(/\D/g, '');

        // '.substring(0, 11)': Limita o total de dígitos a 11.
        valor = valor.substring(0, 11);

        // A máscara é aplicada com base na quantidade de dígitos.
        
        // Se tem 11 dígitos (Celular: (44) 99000-0000)
        if (valor.length > 10) {
            // Regex que captura 3 grupos: (2 dígitos) (5 dígitos) (4 dígitos)
            // e os formata como (Grupo1) Grupo2-Grupo3
            valor = valor.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
        } 
        // Se tem 7-10 dígitos (Fixo: (00) 0000-0000)
        else if (valor.length > 6) {
            valor = valor.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
        } 
        // Se tem 3-6 dígitos ( (00) 000... )
        else if (valor.length > 2) {
            valor = valor.replace(/^(\d{2})(\d*)$/, '($1) $2');
        } 
        // Se tem 1-2 dígitos ( (00... )
        else if (valor.length > 0) {
            valor = valor.replace(/^(\d*)$/, '($1');
        }
        
        // '$(this).val(valor)': Atualiza o valor do campo
        // com o texto já formatado.
        $(this).val(valor);
    }); // Fim da função 5

    /*
     * FUNÇÃO 6: Contador de Caracteres do Resumo
     */
    
    // '$('#resumo')': Seleciona o <textarea> com id="resumo".
    // '.on('input', ...): Dispara a cada tecla digitada ('input').
    $('#resumo').on('input', function() {
        
        // 'let contagem = $(this).val().length;': Pega o valor
        // atual do textarea e verifica seu comprimento (length).
        let contagem = $(this).val().length;
        
        // '$('#resumo-contador')': Seleciona a <div> do contador.
        // '.text(...)': Define o texto interno da div
        // com a contagem atual (ex: "123/600").
        $('#resumo-contador').text(contagem + '/600');
    }); // Fim da função 6

}); // Fim do $(document).ready()