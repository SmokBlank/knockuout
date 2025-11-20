<?php include APP . '/views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestión de Estudiantes</h1>
        <a href="<?php echo BASE_URL; ?>admin/students/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Estudiante
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Cédula</th>
                            <th>Teléfono</th>
                            <th>Fecha Matrícula</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo $student['id'] ?? ''; ?></td>
                                    <td>
                                        <?php 
                                        $firstName = $student['first_name'] ?? '';
                                        $lastName = $student['last_name'] ?? '';
                                        echo htmlspecialchars($firstName . ' ' . $lastName); 
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($student['email'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($student['ci'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone'] ?? ''); ?></td>
                                    <td><?php echo $student['enrollment_date'] ?? ''; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($student['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ($student['status'] ?? '') === 'active' ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>admin/students/edit/<?php echo $student['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $student['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No hay estudiantes registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(studentId) {
    if (confirm('¿Estás seguro de que quieres eliminar este estudiante?')) {
        window.location.href = '<?php echo BASE_URL; ?>admin/students/delete/' + studentId;
    }
}
</script>

<?php include APP . '/views/layouts/footer.php'; ?>