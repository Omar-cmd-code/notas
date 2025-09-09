<?php include("header.php"); ?>
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <center><h3>Registro de Alumno</h3></center>

                <form method="post" action="registraralu.php">
                    <div class="form-group mb-3">
                        <label for="ci" class="form-label">C.I.:</label>
                        <input type="text" id="ci" name="ci" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="nom" class="form-label">Apellidos y Nombres</label>
                        <input type="text" id="nom" name="nom" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="sexo" class="form-label">Sexo</label>
                        <select id="sexo" name="sexo" class="form-control" required>
                            <option value="" selected disabled>-- Seleccione --</option>
                            <option value="MASCULINO">MASCULINO</option>
                            <option value="FEMENINO">FEMENINO</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="curso" class="form-label">Curso</label>
                        <select id="curso" name="curso" class="form-control" required>
                            <option value="" selected disabled>-- Seleccione --</option>
                            <option value="1">PRIMERO</option>
                            <option value="2">SEGUNDO</option>
                            <option value="3">TERCERO</option>
                        </select>
                    </div>

                    <button type="submit" value="inscribir" class="btn btn-primary mt-3 w-100">Registrar</button>
                </form>
                </div>
        </div>

        <div class="mt-4" id="salida"></div>
    </div>
<?php include("footer.php"); ?>