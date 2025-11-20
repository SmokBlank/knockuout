<?php include APP . '/views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestión de Pagos</h1>
        <a href="<?php echo BASE_URL; ?>admin/payments/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Registrar Pago
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Estudiante</th>
                            <th>Disciplina</th>
                            <th>Monto</th>
                            <th>Fecha Pago</th>
                            <th>Fecha Vencimiento</th>
                            <th>Estado</th>
                            <th>Mes</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($payments)): ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?php echo $payment['id']; ?></td>
                                    <td><?php echo htmlspecialchars($payment['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($payment['discipline_name']); ?></td>
                                    <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                                    <td><?php echo $payment['payment_date'] ?: 'Pendiente'; ?></td>
                                    <td><?php echo $payment['due_date']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $payment['status'] === 'paid' ? 'success' : 
                                                 ($payment['status'] === 'pending' ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo $payment['status'] === 'paid' ? 'Pagado' : 
                                                  ($payment['status'] === 'pending' ? 'Pendiente' : 'Vencido'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $payment['month']; ?></td>
                                    <td>
                                        <?php if ($payment['status'] === 'pending'): ?>
                                            <button onclick="markAsPaid(<?php echo $payment['id']; ?>)" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i> Pagar
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $payment['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No hay pagos registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function markAsPaid(paymentId) {
    if (confirm('¿Marcar este pago como pagado?')) {
        window.location.href = '<?php echo BASE_URL; ?>admin/payments/mark-paid/' + paymentId;
    }
}

function confirmDelete(paymentId) {
    if (confirm('¿Estás seguro de que quieres eliminar este pago?')) {
        window.location.href = '<?php echo BASE_URL; ?>admin/payments/delete/' + paymentId;
    }
}
</script>

<?php include APP . '/views/layouts/footer.php'; ?>