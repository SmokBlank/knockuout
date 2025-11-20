<?php include APP . '/views/layouts/header.php'; ?>

<div>
    <div>
        <div>
            <div>
                <div>
                    <h2>Solicitar Acceso como Maestro</h2>
                    
                    <form action="<?php echo BASE_URL; ?>access-request" method="POST">
                        <div>
                            <div>
                                <label for="first_name">Nombre</label>
                                <input type="text" id="first_name" name="first_name" required>
                            </div>
                            <div>
                                <label for="last_name">Apellido</label>
                                <input type="text" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div>
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div>
                            <label for="requested_role">Rol Solicitado</label>
                            <select id="requested_role" name="requested_role" required>
                                <option value="teacher">Maestro/Instructor</option>
                            </select>
                        </div>
                        <div>
                            <label for="message">Experiencia y Motivación</label>
                            <textarea id="message" name="message" rows="4" placeholder="Describe tu experiencia en artes marciales y por qué quieres unirte a nuestra academia..." required></textarea>
                        </div>
                        <button type="submit">Enviar Solicitud</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include APP . '/views/layouts/footer.php'; ?>