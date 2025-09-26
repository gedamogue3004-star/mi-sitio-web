<?php
// Solo HTML del formulario (PHP en send-email.php se encarga del envío)
?>
<div class="modal-header">
    <h5 class="modal-title text-white" id="contactModalLabel">Contáctanos</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<div class="modal-body">
    <form id="contactForm" action="send-email.php" method="POST">
        <div class="row g-3">

            <!-- RUC de la empresa -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="text" class="form-control" id="ruc" name="ruc" placeholder="RUC de la empresa">
                    <label for="ruc">RUC de la empresa</label>
                </div>
            </div>

            <!-- Nombre de la empresa -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="text" class="form-control" id="company" name="company" placeholder="Nombre de la empresa">
                    <label for="company">Nombre de la empresa</label>
                </div>
            </div>

            <!-- Nombre completo -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nombre completo" required>
                    <label for="name">Nombre completo <span class="required">*</span></label>
                </div>
            </div>

            <!-- Teléfono -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Teléfono" required>
                    <label for="phone">Teléfono <span class="required">*</span></label>
                </div>
            </div>

            <!-- Correo -->
            <div class="col-12">
                <div class="form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Correo electrónico" required>
                    <label for="email">Correo Electrónico <span class="required">*</span></label>
                </div>
            </div>

            <!-- Descripción -->
            <div class="col-12">
                <div class="form-floating">
                    <textarea class="form-control" id="service_description" name="service_description" placeholder="Describe el servicio que necesitas" style="height:120px;" required></textarea>
                    <label for="service_description">Describe el servicio que necesitas <span class="required">*</span></label>
                </div>
            </div>

            <!-- Oculto -->
            <input type="hidden" id="source_page" name="source_page" value="contacto-modal">

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary" id="submitButton">
                <span class="submit-text">Enviar</span>
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
        </div>
    </form>
</div>



