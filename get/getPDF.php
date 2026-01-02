<?php
session_start();

require_once __DIR__ . '/../conectabd/conexao.php';

// Carrega a biblioteca TCPDF
require_once __DIR__ . '/../lib/tcpdf/tcpdf.php';

// Parâmetros recebidos via GET
$curso      = $_GET['curso']    ?? '';
$turma      = $_GET['turma']    ?? '';
$mesAno     = $_GET['mesAno']   ?? '';
$habilitado = $_GET['habilitado'] ?? 0;

list($ano, $mes) = explode('-', $mesAno);

// ==============================
// Consulta ao banco de dados
// ==============================
$sql = "SELECT 
            a.Nome AS Aluno,  
            c.Dia, 
            c.presenca, 
            c.falta, 
            c.faltajust,
            cu.NomeCurso, 
            cu.Duracao,
            cu.Tipo,
            cu.CargaHoraria,
            cu.Termo,
            t.NomeTurma,
            p.NomeProjeto
        FROM tbChamada c
        INNER JOIN tbAluno a    ON c.IdAluno   = a.IdUsuario
        INNER JOIN tbCurso cu   ON c.IdCurso   = cu.IdCurso
        INNER JOIN tbTurma t    ON c.IdTurma   = t.IdTurma
        INNER JOIN tbProjeto p  ON cu.IdProjeto = p.IdProjeto
        WHERE c.IdCurso = ?
          AND c.Mes = ?
          AND c.Ano = ?";

if ($turma !== "todas") {
    $sql .= " AND c.IdTurma = ?";
}
if ($habilitado == 1) {
    $sql .= " AND a.Habilitado = 1";
}

$sql .= "
  AND (c.presenca = 1 OR c.falta = 1 OR c.faltajust = 1)
  ORDER BY a.Nome, c.Dia
";

$stmt = $pdo->prepare($sql);
if ($turma !== "todas") {
    $stmt->execute([$curso, $mes, $ano, $turma]);
} else {
    $stmt->execute([$curso, $mes, $ano]);
}
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($data)) {
    echo '<script>alert("Nenhum dado encontrado para os critérios selecionados."); window.close();</script>';
    exit;
}

// Organiza os dados em arrays
$tabela = [];
$alunos = [];
$dias   = [];

// Guarda informações do primeiro registro
$cursoNome    = $data[0]['NomeCurso']    ?? '';
$cursoDuracao = $data[0]['Duracao']      ?? '';
$cursoTipo    = $data[0]['Tipo']         ?? '';
$cursoCH      = $data[0]['CargaHoraria'] ?? '';
$cursoTermo   = $data[0]['Termo']        ?? '';
$NomeProjeto  = $data[0]['NomeProjeto']  ?? '';
$turmaNome    = ($turma !== "todas") ? ($data[0]['NomeTurma'] ?? '') : 'Todas';

foreach ($data as $row) {
    $aluno  = $row['Aluno'];
    $dia    = $row['Dia'];
    $status = $row['presenca'] ? 'P' : ($row['falta'] ? 'F' : ($row['faltajust'] ? 'FJ' : ''));
    
    if (!isset($tabela[$aluno])) {
        $tabela[$aluno] = [];
        $alunos[] = $aluno;
    }
    if (!in_array($dia, $dias)) {
        $dias[] = $dia;
    }
    $tabela[$aluno][$dia] = $status;
}
sort($dias);

/**
 * ======================================
 * CLASSE TCPDF COM CABEÇALHO E RODAPÉ
 * ======================================
 */
class PDF extends TCPDF
{
    // Variáveis que vão receber as informações para o cabeçalho
    protected $cursoNome;
    protected $NomeProjeto;
    protected $turmaNome;
    protected $cursoTipo;
    protected $cursoDuracao;
    protected $cursoCH;
    protected $cursoTermo;

    // Para a tabela dinâmica, precisamos dos dias
    protected $dias = [];

    // Larguras das colunas
    protected $wNum   = 10;   // col. Nº
    protected $wNome  = 60;   // col. Nome dos Alunos
    protected $wDia   = 10;   // col. para cada dia (ajuste se precisar)
    
    // Recebe os dados do cabeçalho
    public function setCabecalho($cursoNome, $NomeProjeto, $turmaNome, $cursoTipo, $cursoDuracao, $cursoCH, $cursoTermo, $dias)
    {
        $this->cursoNome    = $cursoNome;
        $this->NomeProjeto  = $NomeProjeto;
        $this->turmaNome    = $turmaNome;
        $this->cursoTipo    = $cursoTipo;
        $this->cursoDuracao = $cursoDuracao;
        $this->cursoCH      = $cursoCH;
        $this->cursoTermo   = $cursoTermo;
        $this->dias         = $dias;
    }

    // Cabeçalho que será repetido em todas as páginas
    public function Header()
    {
        // Logo
        $logoPath = 'https://iteva.com.br/conectaosc/assets/img/sistema/logo-bgbranco.png';
        $this->Image($logoPath, 10, 10, 25, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

        // =============== PRIMEIRA LINHA DO CABEÇALHO ===============
        // Posição para a direita do logo
        $this->SetXY(40, 10);
        
        // "titulo-1" = 12px, bold
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 5, 'INSTITUTO TECNOLÓGICO E VOCACIONAL AVANÇADO', 0, 2, 'L', false, '', 0, false, 'T', 'M');

        // "titulo-2" = 10px, normal
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 5, 'COORDENADORIA TÉCNICA', 0, 2, 'L', false, '', 0, false, 'T', 'M');

        // Pequeno espaço
        $this->Ln(2);

        // "titulo-3" = 12px, bold
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(0, 5, 'Relatório de Frequência', 0, 2, 'L', false, '', 0, false, 'T', 'M');

        // Quebra
        $this->Ln(10);

        // =============== TABELA DE INFORMAÇÕES DO CABEÇALHO ===============
        
        // Linha 1: (CURSO | PROJETO | TURMA)
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'CURSO:', 1, 0, 'L', false, '', 0, false, 'T', 'M');
        
        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->cursoNome, 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'PROJETO:', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->NomeProjeto, 1, 1, 'L', false, '', 0, false, 'T', 'M');

        // Linha 2: (TURMA | TEMPO EM)
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'TURMA:', 1, 0, 'L', false, '', 0, false, 'T', 'M');
        
        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->turmaNome, 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'TEMPO EM:', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->cursoTipo, 1, 1, 'L', false, '', 0, false, 'T', 'M');

        // Linha 3: (DURAÇÃO | CARGA HORÁRIA)
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'DURAÇÃO:', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->cursoDuracao, 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'CARGA HORÁRIA:', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->cursoCH, 1, 1, 'L', false, '', 0, false, 'T', 'M');

        // Linha 4: (TERMO DE FOMENTO)
        $this->SetFont('helvetica', 'B', 8);
        $this->Cell(30, 6, 'TERMO DE FOMENTO:', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        $this->SetFont('helvetica', '', 9);
        $this->Cell(60, 6, $this->cursoTermo, 1, 0, 'L', false, '', 0, false, 'T', 'M');

        // Preencher espaço restante da linha
        $this->Cell(100, 6, '', 1, 1, 'L', false, '', 0, false, 'T', 'M');

        // Espaço antes de começar a tabela
        $this->Ln(5);

        // =============== CABEÇALHO DA TABELA DE PRESENÇA ===============
        $this->SetFont('helvetica', 'B', 9);

        // "Nº"
        $this->Cell($this->wNum, 6, 'Nº', 1, 0, 'C', false, '', 0, false, 'T', 'M');
        // "Nome dos Alunos"
        $this->Cell($this->wNome, 6, 'Nome dos Alunos', 1, 0, 'L', false, '', 0, false, 'T', 'M');

        // Cria colunas para cada dia
        foreach ($this->dias as $dia) {
            $this->Cell($this->wDia, 6, $dia, 1, 0, 'C', false, '', 0, false, 'T', 'M');
        }
        $this->Ln();
    }

    // Rodapé
    public function Footer()
    {
        // Posição a 1,5 cm do fim
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        // Número da página
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

    // Função para imprimir as linhas da tabela
    public function imprimirLinhas($alunos, $tabela)
    {
        $this->SetFont('helvetica', '', 9);

        $indice = 1;
        foreach ($alunos as $aluno) {
            // Largura usada para a célula "Nº"
            $this->Cell($this->wNum, 6, $indice, 1, 0, 'C', false, '', 0, false, 'T', 'M');

            // Largura para "Nome dos Alunos"
            $this->Cell($this->wNome, 6, $aluno, 1, 0, 'L', false, '', 0, false, 'T', 'M');

            // Para cada dia
            foreach ($this->dias as $dia) {
                $status = $tabela[$aluno][$dia] ?? 'NA';
                $this->Cell($this->wDia, 6, $status, 1, 0, 'C', false, '', 0, false, 'T', 'M');
            }
            $this->Ln();
            $indice++;
        }
    }
}

// ==================================
// Criação e uso da classe PDF
// ==================================
$pdf = new PDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Habilita header e footer customizados
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// Habilita imagens remotas (necessário para carregar logo via URL)
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Configurações do documento
$pdf->SetCreator('Sistema ConectaOSC');
$pdf->SetAuthor('ITeva');
$pdf->SetTitle('Relatório de Frequência');
$pdf->SetSubject('Relatório de Frequência');

// Configurações de margem
$pdf->SetMargins(10, 30, 10);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(10);

// Quebra automática de página
$pdf->SetAutoPageBreak(TRUE, 15);

// Configura fonte padrão
$pdf->SetFont('helvetica', '', 9);

// Configura o cabeçalho ANTES de adicionar a página
$pdf->setCabecalho($cursoNome, $NomeProjeto, $turmaNome, $cursoTipo, $cursoDuracao, $cursoCH, $cursoTermo, $dias);

// Adiciona página (o Header() será chamado automaticamente aqui)
$pdf->AddPage();

// Imprime as linhas da tabela
$pdf->imprimirLinhas($alunos, $tabela);

// Visualiza no navegador sem forçar download
$pdf->Output('relatorio_frequencia.pdf', 'I');
