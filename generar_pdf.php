<?php
// generar_pdf.php - Generador de PDF para tickets usando TCPDF
require_once 'config.php';

// Detectar ubicación de TCPDF (ajustar según tu estructura)
$tcpdf_paths = [
    $_SERVER['DOCUMENT_ROOT'] . '/lib/tcpdf/tcpdf.php',
    __DIR__ . '/../lib/tcpdf/tcpdf.php',
    __DIR__ . '/../../lib/tcpdf/tcpdf.php',
    '/var/www/vendor/tecnickcom/tcpdf/tcpdf.php',
];

$tcpdf_loaded = false;
foreach ($tcpdf_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $tcpdf_loaded = true;
        break;
    }
}

if (!$tcpdf_loaded) {
    die('Error: No se encontró TCPDF. Por favor, ajusta la ruta en generar_pdf.php línea 4-12');
}

class TicketPDF extends TCPDF {
    private $ticketData;
    
    function __construct($data) {
        parent::__construct('P', 'mm', array(80, 297), true, 'UTF-8', false);
        
        $this->ticketData = $data;
        
        // Configuración del documento
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('TiraSuma');
        $this->SetTitle('Ticket #' . $data['id']);
        
        // Configuración de la página
        $this->SetMargins(5, 18, 5);  // Margen superior aumentado a 18mm
        $this->SetHeaderMargin(5);
        $this->SetFooterMargin(10);
        $this->SetAutoPageBreak(true, 15);
        
        // Fuente por defecto
        $this->SetFont('courier', '', 10);
    }
    
    public function Header() {
        $nombreNegocio = getConfig('nombre_negocio', 'MI NEGOCIO');
        
        $this->SetFont('courier', 'B', 12);
        $this->Cell(0, 5, $nombreNegocio, 0, 1, 'C', 0, '', 0);
        
        if (getConfig('mostrar_fecha', '1') == '1') {
            $this->SetFont('courier', '', 8);
            $fecha = date('d/m/Y H:i', strtotime($this->ticketData['fecha_creacion']));
            $this->Cell(0, 4, $fecha, 0, 1, 'C', 0, '', 0);
        }
        
        $this->SetFont('courier', '', 8);
        $this->Cell(0, 2, str_repeat('-', 40), 0, 1, 'C', 0, '', 0);
        $this->Ln(8);  // Aumentado a 8mm para más espacio
    }
    
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('courier', 'I', 7);
        $this->Cell(0, 3, 'Ticket #' . $this->ticketData['id'], 0, 1, 'C', 0, '', 0);
        $this->Cell(0, 3, 'Gracias por su preferencia', 0, 0, 'C', 0, '', 0);
    }
    
    public function GenerarTicket() {
        $this->SetFont('courier', '', 10);
        $simbolo = getConfig('moneda_simbolo', '$');
        
        // CONFIGURACIÓN DE LÍNEAS (ajusta aquí el grosor y estilo)
        $lineaGrosor = 0.2;        // Grosor de línea en mm (0.1 = delgada, 0.5 = gruesa)
        $lineaEstilo = 'dashed';   // Opciones: 'solid', 'dashed', 'dotted'
        $lineaColor = [0, 0, 0];   // RGB: [0,0,0] = negro, [128,128,128] = gris
        
        // Items del ticket
        foreach ($this->ticketData['items'] as $item) {
            $signo = '';
            if ($item['tipo'] == 'suma') {
                $signo = '+';
            } elseif ($item['tipo'] == 'resta') {
                $signo = '-';
            } elseif ($item['tipo'] == 'subtotal') {
                // Línea antes del subtotal (punteada delgada)
                $this->SetFont('courier', 'B', 10);
                $this->SetLineStyle([
                    'width' => 0.2,
                    'dash' => '2,2',  // Patrón: 2mm línea, 2mm espacio
                    'color' => $lineaColor
                ]);
                $y = $this->GetY();
                $this->Line(10, $y, 70, $y);  // Línea horizontal punteada
                $this->Ln(3);
            }
            
            if ($item['tipo'] != 'subtotal') {
                $valor = number_format(abs($item['valor']), 2, '.', ',');
                $linea = $signo . ' ' . $simbolo . $valor;
                
                if (!empty($item['descripcion'])) {
                    $this->SetFont('courier', 'I', 8);
                    $this->Cell(0, 4, '  ' . $item['descripcion'], 0, 1, 'L', 0, '', 0);
                    $this->SetFont('courier', '', 10);
                }
                
                $this->Cell(0, 5, $linea, 0, 1, 'R', 0, '', 0);
            } else {
                // SUBTOTAL
                $valor = number_format($item['valor'], 2, '.', ',');
                $this->Cell(40, 5, 'SUBTOTAL:', 0, 0, 'L', 0, '', 0);
                $this->Cell(0, 5, $simbolo . $valor, 0, 1, 'R', 0, '', 0);
                
                // Línea después del subtotal (doble línea)
                $this->SetLineStyle([
                    'width' => 0.3,
                    'dash' => 0,  // 0 = línea sólida
                    'color' => $lineaColor
                ]);
                $y = $this->GetY();
                $this->Line(10, $y, 70, $y);
                $this->Ln(3);
                
                $this->SetFont('courier', '', 10);
            }
        }
        
        // Total final (GRAN TOTAL)
        $this->Ln(2);
        $this->SetFont('courier', 'B', 12);
        
        // Línea doble superior del gran total
        $this->SetLineStyle([
            'width' => 0.5,
            'dash' => 0,
            'color' => [0, 0, 0]
        ]);
        $y = $this->GetY();
        $this->Line(10, $y, 70, $y);
        $this->Line(10, $y + 1, 70, $y + 1);
        $this->Ln(4);
        
        $this->Cell(30, 7, 'GRAN TOTAL:', 0, 0, 'L', 0, '', 0);
        $total = number_format($this->ticketData['total'], 2, '.', ',');
        $this->Cell(0, 7, $simbolo . $total, 0, 1, 'R', 0, '', 0);
        
        // Línea doble inferior del gran total
        $y = $this->GetY();
        $this->Line(10, $y, 70, $y);
        $this->Line(10, $y + 1, 70, $y + 1);
        $this->Ln(4);
        
        // Notas
        if (!empty($this->ticketData['notas'])) {
            $this->Ln(3);
            $this->SetFont('courier', 'I', 8);
            $this->MultiCell(0, 3, $this->ticketData['notas'], 0, 'L', 0, 1, '', '', true, 0, false, true, 0, 'T', false);
        }
    }
}

// Procesar la solicitud
if (isset($_GET['ticket_id'])) {
    // Caso 1: Ticket guardado (por ID)
    $pdo = getDBConnection();
    $ticketId = intval($_GET['ticket_id']);
    
    try {
        // Obtener ticket
        $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
        $stmt->execute([$ticketId]);
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            die('Ticket no encontrado');
        }
        
        // Obtener items
        $stmt = $pdo->prepare("
            SELECT * FROM ticket_items 
            WHERE ticket_id = ? 
            ORDER BY orden ASC
        ");
        $stmt->execute([$ticketId]);
        $ticket['items'] = $stmt->fetchAll();
        
        // Generar PDF
        $pdf = new TicketPDF($ticket);
        $pdf->AddPage();
        $pdf->GenerarTicket();
        
        // Actualizar estado
        $stmt = $pdo->prepare("UPDATE tickets SET estado = 'impreso' WHERE id = ?");
        $stmt->execute([$ticketId]);
        
        $pdf->Output('ticket_' . $ticketId . '.pdf', 'I');
        
    } catch (Exception $e) {
        die('Error al generar PDF: ' . $e->getMessage());
    }
    
} elseif (isset($_POST['json_data'])) {
    // Caso 2: Ticket actual con JSON unificado (NUEVO - COMPATIBLE MÓVILES)
    try {
        $data = json_decode($_POST['json_data'], true);
        
        if (!$data || !isset($data['items']) || !is_array($data['items'])) {
            die('Error: Datos JSON inválidos');
        }
        
        if (empty($data['items'])) {
            die('Error: No hay items en el ticket');
        }
        
        $ticketData = [
            'id' => 'ACTUAL',
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'total' => floatval($data['total'] ?? 0),
            'items' => $data['items'],
            'notas' => $data['notas'] ?? ''
        ];
        
        $pdf = new TicketPDF($ticketData);
        $pdf->AddPage();
        $pdf->GenerarTicket();
        
        $pdf->Output('ticket_' . date('YmdHis') . '.pdf', 'I');
        
    } catch (Exception $e) {
        die('Error al generar PDF: ' . $e->getMessage() . "\n\nDatos recibidos: " . substr($_POST['json_data'], 0, 200));
    }
    
} elseif (isset($_GET['data'])) {
    // Caso 3: Ticket actual con datos por GET en base64
    try {
        $base64Data = $_GET['data'];
        $jsonData = urldecode(base64_decode($base64Data));
        $data = json_decode($jsonData, true);
        
        if (!$data || !isset($data['items']) || !is_array($data['items'])) {
            die('Error: Datos inválidos');
        }
        
        $ticketData = [
            'id' => 'ACTUAL',
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'total' => floatval($data['total'] ?? 0),
            'items' => $data['items'],
            'notas' => $data['notas'] ?? ''
        ];
        
        $pdf = new TicketPDF($ticketData);
        $pdf->AddPage();
        $pdf->GenerarTicket();
        
        $pdf->Output('ticket_' . date('YmdHis') . '.pdf', 'I');
        
    } catch (Exception $e) {
        die('Error al generar PDF: ' . $e->getMessage());
    }
    
} elseif (isset($_POST['items'])) {
    // Caso 4: Ticket actual con items separados (MÉTODO ANTIGUO)
    $items = json_decode($_POST['items'], true);
    $total = floatval($_POST['total'] ?? 0);
    
    if (!is_array($items) || empty($items)) {
        die('Error: No hay items válidos para generar el PDF');
    }
    
    $ticketData = [
        'id' => 'ACTUAL',
        'fecha_creacion' => date('Y-m-d H:i:s'),
        'total' => $total,
        'items' => $items,
        'notas' => $_POST['notas'] ?? ''
    ];
    
    try {
        $pdf = new TicketPDF($ticketData);
        $pdf->AddPage();
        $pdf->GenerarTicket();
        
        $pdf->Output('ticket_' . date('YmdHis') . '.pdf', 'I');
    } catch (Exception $e) {
        die('Error al generar PDF: ' . $e->getMessage());
    }
    
} else {
    // Debug: mostrar qué datos llegaron
    $debug = "No se recibieron datos válidos.\n\n";
    $debug .= "POST keys: " . implode(', ', array_keys($_POST)) . "\n";
    $debug .= "GET keys: " . implode(', ', array_keys($_GET)) . "\n\n";
    
    // Mostrar primeros caracteres de los datos POST
    if (!empty($_POST)) {
        $debug .= "Datos POST:\n";
        foreach ($_POST as $key => $value) {
            $debug .= "  $key: " . substr($value, 0, 100) . "...\n";
        }
    }
    
    $debug .= "\nMétodos soportados:\n";
    $debug .= "1. GET con ticket_id para tickets guardados\n";
    $debug .= "2. POST con json_data para tickets actuales (RECOMENDADO)\n";
    $debug .= "3. GET con data (base64) para tickets actuales\n";
    $debug .= "4. POST con items para tickets actuales (antiguo)\n";
    
    die($debug);
}
?>
