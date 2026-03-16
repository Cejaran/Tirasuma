<?php
// api.php - Manejador de peticiones AJAX
require_once 'config.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'guardar_ticket':
        guardarTicket();
        break;
    
    case 'cargar_ticket':
        cargarTicket();
        break;
    
    case 'listar_tickets':
        listarTickets();
        break;
    
    case 'eliminar_ticket':
        eliminarTicket();
        break;
    
    case 'generar_pdf':
        generarPDF();
        break;
    
    default:
        jsonResponse(false, [], 'Acción no válida');
}

function guardarTicket() {
    $pdo = getDBConnection();
    
    $items = json_decode($_POST['items'] ?? '[]', true);
    $subtotal = floatval($_POST['subtotal'] ?? 0);
    $descuento = floatval($_POST['descuento'] ?? 0);
    $total = floatval($_POST['total'] ?? 0);
    $notas = $_POST['notas'] ?? '';
    $usuario = $_POST['usuario'] ?? '';
    
    try {
        $pdo->beginTransaction();
        
        // Insertar ticket
        $stmt = $pdo->prepare("
            INSERT INTO tickets (subtotal, descuento, total, notas, usuario, estado) 
            VALUES (?, ?, ?, ?, ?, 'guardado')
        ");
        $stmt->execute([$subtotal, $descuento, $total, $notas, $usuario]);
        $ticketId = $pdo->lastInsertId();
        
        // Insertar items
        if (!empty($items)) {
            $stmt = $pdo->prepare("
                INSERT INTO ticket_items (ticket_id, orden, tipo, valor, descripcion) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            foreach ($items as $index => $item) {
                $stmt->execute([
                    $ticketId,
                    $index + 1,
                    $item['tipo'],
                    $item['valor'],
                    $item['descripcion'] ?? ''
                ]);
            }
        }
        
        $pdo->commit();
        jsonResponse(true, ['ticket_id' => $ticketId], 'Ticket guardado exitosamente');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse(false, [], 'Error al guardar: ' . $e->getMessage());
    }
}

function cargarTicket() {
    $pdo = getDBConnection();
    $ticketId = intval($_GET['ticket_id'] ?? 0);
    
    if ($ticketId <= 0) {
        jsonResponse(false, [], 'ID de ticket inválido');
    }
    
    try {
        // Obtener datos del ticket
        $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
        $stmt->execute([$ticketId]);
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            jsonResponse(false, [], 'Ticket no encontrado');
        }
        
        // Obtener items del ticket
        $stmt = $pdo->prepare("
            SELECT * FROM ticket_items 
            WHERE ticket_id = ? 
            ORDER BY orden ASC
        ");
        $stmt->execute([$ticketId]);
        $items = $stmt->fetchAll();
        
        $ticket['items'] = $items;
        
        jsonResponse(true, $ticket, 'Ticket cargado exitosamente');
        
    } catch (Exception $e) {
        jsonResponse(false, [], 'Error al cargar: ' . $e->getMessage());
    }
}

function listarTickets() {
    $pdo = getDBConnection();
    $limite = intval($_GET['limite'] ?? 50);
    $pagina = intval($_GET['pagina'] ?? 1);
    $offset = ($pagina - 1) * $limite;
    
    try {
        // Contar total
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM tickets WHERE estado = 'guardado'");
        $totalRegistros = $stmt->fetch()['total'];
        
        // Obtener tickets
        $stmt = $pdo->prepare("
            SELECT 
                t.id,
                t.fecha_creacion,
                t.total,
                t.notas,
                t.usuario,
                COUNT(ti.id) as num_items
            FROM tickets t
            LEFT JOIN ticket_items ti ON t.id = ti.ticket_id
            WHERE t.estado = 'guardado'
            GROUP BY t.id
            ORDER BY t.fecha_creacion DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limite, $offset]);
        $tickets = $stmt->fetchAll();
        
        jsonResponse(true, [
            'tickets' => $tickets,
            'total' => $totalRegistros,
            'pagina' => $pagina,
            'paginas_total' => ceil($totalRegistros / $limite)
        ]);
        
    } catch (Exception $e) {
        jsonResponse(false, [], 'Error al listar: ' . $e->getMessage());
    }
}

function eliminarTicket() {
    $pdo = getDBConnection();
    $ticketId = intval($_POST['ticket_id'] ?? 0);
    
    if ($ticketId <= 0) {
        jsonResponse(false, [], 'ID de ticket inválido');
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
        $stmt->execute([$ticketId]);
        
        jsonResponse(true, [], 'Ticket eliminado exitosamente');
        
    } catch (Exception $e) {
        jsonResponse(false, [], 'Error al eliminar: ' . $e->getMessage());
    }
}

function generarPDF() {
    // Esta función será manejada por generar_pdf.php
    jsonResponse(false, [], 'Usar generar_pdf.php directamente');
}
?>
