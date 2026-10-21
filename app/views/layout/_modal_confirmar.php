<!-- Modal de confirmación reutilizable para acciones destructivas (lo llena huellas.js) -->
<div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="tituloConfirmar" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="">
        <?= csrf_campo() ?>
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" value="">
        <div class="modal-header">
          <h2 class="modal-title h5" id="tituloConfirmar"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Confirma la acción</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body"><p class="mb-0 js-texto"></p></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-peligro js-si">Sí, continuar</button>
        </div>
      </form>
    </div>
  </div>
</div>
