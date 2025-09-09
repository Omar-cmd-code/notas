<div class="background-wrapper"></div>
<div class="background-overlay"></div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $("form").submit(function (e) {
                e.preventDefault(); // Evita que se recargue la página

                $.ajax({
                    type: "POST",
                    url: "registraralu.php",
                    data: $(this).serialize(),
                    success: function (respuesta) {
                        if (respuesta.trim() === "ok") {
                            $("#mensajeModal").text("¡Registrado con éxito!");
                            
                            // 👉 Limpiar el formulario:
                            $("form")[0].reset(); // ← Esta línea limpia el formulario

                        } else {
                            $("#mensajeModal").text("No se registró el alumno.");
                        }
                        $("#resultadoModal").modal("show");
                    },
                    error: function () {
                        $("#mensajeModal").text("Ocurrió un error de red.");
                        $("#resultadoModal").modal("show");
                    }
                });
            });
        });
    </script>


    <div class="modal fade" id="resultadoModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLabel">Resultado</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body" id="mensajeModal">
            </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>

<footer class="text-white text-center mt-5 w-100">
  <div class="container-fluid">
    <p class="mb-0">Desarrollador MCIO-Soft System &copy; 2025. Todos los derechos reservados.</p>
  </div>
</footer>

</body>
</html>