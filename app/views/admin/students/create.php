<?php
// app/views/admin/students/create.php - VERSIÓN MÍNIMA

// Incluir solo si existen, sino continuar
@include '../../../../layouts/header.php';
?>

<div class="container mt-4">
    <h1>Registrar Nuevo Estudiante</h1>
    
    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Nombre *</label>
                            <input type="text" name="firstName" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>Apellido *</label>
                            <input type="text" name="lastName" class="form-control" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="javascript:history.back()" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php @include '../../../../layouts/footer.php'; ?>