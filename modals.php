<div class="modal fade" id="citaModal" tabindex="-1" aria-labelledby="citaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="citaForm" action="submit_cita.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="citaModalLabel"><i class="fas fa-calendar-plus me-2"></i> Agendar Nueva Cita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cita-tipo-servicio" class="form-label">Tipo de Servicio (*)</label>
                        <select class="form-select" id="cita-tipo-servicio" name="tipo_servicio" required>
                            <option value="">Seleccione un servicio...</option>
                            <option value="Consulta General">Consulta General</option>
                            <option value="Revisión de Documentos">Revisión de Documentos</option>
                            <option value="Asesoría Legal">Asesoría Legal</option>
                            <option value="Servicio de Apoyo">Servicio de Apoyo</option>
                        </select>
                        <div class="invalid-feedback">Por favor, seleccione un tipo de servicio.</div>
                    </div>
                    <div class="mb-3">
                        <label for="cita-ubicacion" class="form-label">Ubicación (*)</label>
                        <input type="text" class="form-control" id="cita-ubicacion" name="ubicacion" maxlength="100" required>
                        <div class="invalid-feedback">Especifique la ubicación de la cita.</div>
                    </div>
                    <div class="mb-3">
                        <label for="cita-datetime" class="form-label">Fecha y Hora (*)</label>
                        <input type="text" class="form-control" id="cita-datetime" name="fecha_hora" placeholder="Seleccione fecha y hora" required>
                        <div class="invalid-feedback">Por favor, seleccione una fecha y hora válida.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Agendar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="pqrsModal" tabindex="-1" aria-labelledby="pqrsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="pqrsForm" action="submit_pqrs.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="pqrsModalLabel"><i class="fas fa-file-invoice me-2"></i> Crear Nueva PQRS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="pqrs-tipo" class="form-label">Tipo de Solicitud (*)</label>
                        <select class="form-select" id="pqrs-tipo" name="tipo" required>
                            <option value="">Seleccione el tipo...</option>
                            <option value="Petición">Petición</option>
                            <option value="Queja">Queja</option>
                            <option value="Reclamo">Reclamo</option>
                            <option value="Sugerencia">Sugerencia</option>
                        </select>
                        <div class="invalid-feedback">Por favor, seleccione el tipo de solicitud.</div>
                    </div>
                    <div class="mb-3">
                        <label for="pqrs-descripcion" class="form-label">Descripción Detallada (*)</label>
                        <textarea class="form-control" id="pqrs-descripcion" name="descripcion" rows="5" required></textarea>
                        <div class="invalid-feedback">La descripción es obligatoria.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i> Enviar PQRS</button>
                </div>
            </form>
        </div>
    </div>
</div>