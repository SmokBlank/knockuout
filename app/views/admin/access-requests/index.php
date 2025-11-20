<?php include APP . '/views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Solicitudes de Acceso Pendientes</h3>
                    <span class="badge bg-warning"><?= count($requests) ?> pendientes</span>
                </div>
                <div class="card-body">
                    <!-- Mensajes -->
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $_SESSION['success']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <?php if (!empty($requests)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Cédula</th>
                                        <th>Rol Solicitado</th>
                                        <th>Rol a Asignar</th>
                                        <th>Fecha de Solicitud</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($requests as $request): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?></strong>
                                            </td>
                                            <td><?= htmlspecialchars($request['email']) ?></td>
                                            <td><?= htmlspecialchars($request['phone'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($request['ci']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $request['role'] === 'teacher' ? 'success' : 'primary' ?>">
                                                    <?= $request['role'] === 'teacher' ? 'Maestro' : 'Estudiante' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm role-select" data-user-id="<?= $request['id'] ?>">
                                                    <option value="student" <?= $request['role'] === 'student' ? 'selected' : '' ?>>Estudiante</option>
                                                    <option value="teacher" <?= $request['role'] === 'teacher' ? 'selected' : '' ?>>Maestro</option>
                                                </select>
                                            </td>
                                            <td>
                                                <?= date('d/m/Y H:i', strtotime($request['created_at'] ?? 'now')) ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-success approve-btn" 
                                                            data-user-id="<?= $request['id'] ?>"
                                                            data-user-name="<?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?>">
                                                        <i class="fas fa-check"></i> Aprobar
                                                    </button>
                                                    <button class="btn btn-sm btn-danger reject-btn" 
                                                            data-user-id="<?= $request['id'] ?>"
                                                            data-user-name="<?= htmlspecialchars($request['first_name'] . ' ' . $request['last_name']) ?>">
                                                        <i class="fas fa-times"></i> Rechazar
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <h5>No hay solicitudes pendientes</h5>
                            <p>Todas las solicitudes han sido procesadas.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Confirmar Acción</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- El contenido se llena con JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmAction">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentUserId = null;
    let currentAction = null;
    let currentRole = 'student';

    // Actualizar rol cuando se cambie el select
    document.querySelectorAll('.role-select').forEach(select => {
        select.addEventListener('change', function() {
            currentRole = this.value;
        });
    });

    // Botón Aprobar
    document.querySelectorAll('.approve-btn').forEach(button => {
        button.addEventListener('click', function() {
            currentUserId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            currentAction = 'approve';
            
            // Obtener el rol seleccionado para este usuario
            const roleSelect = document.querySelector(`.role-select[data-user-id="${currentUserId}"]`);
            currentRole = roleSelect ? roleSelect.value : 'student';
            
            document.getElementById('modalTitle').textContent = 'Aprobar Solicitud';
            document.getElementById('modalBody').innerHTML = `
                <p>¿Estás seguro de que deseas aprobar la solicitud de <strong>${userName}</strong>?</p>
                <p><strong>Rol asignado:</strong> <span class="badge bg-${currentRole === 'teacher' ? 'success' : 'primary'}">${currentRole === 'teacher' ? 'Maestro' : 'Estudiante'}</span></p>
                <p class="text-muted">El usuario podrá acceder al sistema con el rol seleccionado.</p>
            `;
            
            document.getElementById('confirmAction').className = 'btn btn-success';
            document.getElementById('confirmAction').innerHTML = '<i class="fas fa-check"></i> Aprobar';
            
            new bootstrap.Modal(document.getElementById('confirmModal')).show();
        });
    });

    // Botón Rechazar
    document.querySelectorAll('.reject-btn').forEach(button => {
        button.addEventListener('click', function() {
            currentUserId = this.getAttribute('data-user-id');
            const userName = this.getAttribute('data-user-name');
            currentAction = 'reject';
            
            document.getElementById('modalTitle').textContent = 'Rechazar Solicitud';
            document.getElementById('modalBody').innerHTML = `
                <p>¿Estás seguro de que deseas rechazar la solicitud de <strong>${userName}</strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            `;
            
            document.getElementById('confirmAction').className = 'btn btn-danger';
            document.getElementById('confirmAction').innerHTML = '<i class="fas fa-times"></i> Rechazar';
            
            new bootstrap.Modal(document.getElementById('confirmModal')).show();
        });
    });

    // Confirmar acción
    document.getElementById('confirmAction').addEventListener('click', function() {
        if (currentAction && currentUserId) {
            let url = '';
            
            if (currentAction === 'approve') {
                url = `<?= BASE_URL ?>admin/approve-request/${currentUserId}?role=${currentRole}`;
            } else if (currentAction === 'reject') {
                url = `<?= BASE_URL ?>admin/reject-request/${currentUserId}`;
            }
            
            window.location.href = url;
        }
    });
});
</script>

<?php include APP . '/views/layouts/footer.php'; ?>