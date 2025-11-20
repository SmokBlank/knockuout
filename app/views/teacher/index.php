<?php include APP . '/views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestión de Maestros</h1>
        <a href="<?php echo BASE_URL; ?>admin/teachers/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Maestro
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
                            <th>Teléfono</th>
                            <th>Grado</th>
                            <th>Escuela/Club</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($teachers)): ?>
                            <?php foreach ($teachers as $teacher): ?>
                                <tr>
                                    <td><?php echo $teacher['id'] ?? ''; ?></td>
                                    <td>
                                        <?php 
                                        $firstName = $teacher['first_name'] ?? '';
                                        $lastName = $teacher['last_name'] ?? '';
                                        echo htmlspecialchars($firstName . ' ' . $lastName); 
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($teacher['email'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['phone'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['degree'] ?? 'No especificado'); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['club_school'] ?? 'No especificado'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($teacher['status'] ?? '') === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ($teacher['status'] ?? '') === 'active' ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>admin/teachers/view/<?php echo $teacher['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>admin/teachers/edit/<?php echo $teacher['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $teacher['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-chalkboard-teacher fa-3x mb-3"></i><br>
                                    No hay maestros registrados
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(teacherId) {
    if (confirm('¿Estás seguro de que quieres eliminar este maestro?')) {
        window.location.href = '<?php echo BASE_URL; ?>admin/teachers/delete/' + teacherId;
    }
}
</script>

<?php include APP . '/views/layouts/footer.php'; ?>