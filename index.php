<?php
//index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmacia Digital - Buxó</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <!-- CABECERA -->
    <header class="header">
        <div class="header__content">
            <div class="header__title">
                <span class="header__logo">💊</span>
                <div>
                    <h1>Farmàcia Buxó Manresa</h1>
                    <p class="header__subtitle">Tu salud, más cerca</p>
                </div>
            </div>
            <div class="header__contact">
                <p>📞 938 77 30 80</p>
                <p>Passeig de Pere III, 55 · Manresa</p>
            </div>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main">
        <section class="intro">
            <h2>¿Qué necesitas hoy?</h2>
            <p>Elige una de las opciones para reservar una cita presencial 
                o pedir tu medicación habitual.</p>
        </section>

        <section class="options">
            <!-- Card Cita Presencial -->
                <article class="card">
                    <div class="card__icon">🩺</div>
                    <h3>Cita presencial</h3>
                    <p>Nutrición, consulta personalizada o pedido presencial. Te reservamos un tiempo solo para ti.</p>
                    <button class="btn btn__primary" id="btnCita">Reservar cita</button>
                </article>

                <!-- Card Medicación Receta -->
                <article class="card">
                    <div class="card__icon">💊</div>
                    <h3>Medicación receta electrónica</h3>
                    <p>Introduce tu TSI para que preparemos tu medicación habitual y solo tengas que venir a recogerla</p>
                    <button class="btn btn__secondary" id="btnMedicacion">Pedir medicación</button>
                </article>
        </section>
    </main>


        <!-- MODAL CITA PRESENCIAL -->
    <div class="modal" id="modalCita">
        <div class="modal__backdrop" id="closeCitaBackdrop"></div>

            <div class="modal__dialog">
                <div class="modal__header">
                    <h3>Reservar cita presencial</h3>
                    <button class="modal__close" id="closeCitaBtn">&times;</button>
                </div>

                <div class="modal__body">
                    <p class="modal__text">
                    Rellena tus datos para solicitar una cita. Te confirmaremos día y hora desde la farmacia.</p>

                <form id="formCita">
                    <div class="form__group">
                        <label for="nombreCita">Nombre y apellidos *</label>
                        <input type="text" id="nombreCita" name="nombre" required maxlength="100">
                    </div>

                    <div class="form__group">
                        <label for="telefonoCita">Teléfono de contacto *</label>
                        <input type="tel" id="telefonoCita" name="telefono" required maxlength="15">
                    </div>

                    <div class="form__group">
                        <label for="motivoCita">Motivo de la cita *</label>
                        <select id="motivoCita" name="motivo" required>
                            <option value="">Selecciona una opción</option>
                            <option value="Nutrición">Consulta de nutrición</option>
                            <option value="Dermocosmética">Consulta de dermocosmética</option>
                            <option value="Consulta general">Consulta general</option>
                            <option value="Pedido presencial">Pedido presencial</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>

                    <div class="form__group form__group--inline">
                        <div>
                            <label for="fechaCita">Fecha *</label>
                            <input type="date" id="fechaCita" name="fecha" required>
                        </div>
                        <div>
                            <label for="horaCita">Hora *</label>
                            <input type="time" id="horaCita" name="hora" required>
                        </div>
                    </div>

                    <div class="form__group">
                        <label for="comentariosCita">Comentarios (opcional)</label>
                        <textarea id="comentariosCita" name="comentarios" rows="3"
                            placeholder="Por ejemplo: prefiero por la tarde, llevo lista de medicación…"></textarea>
                    </div>

                    <p class="form__note">* Campos obligatorios</p>

                    <p class="form__error" id="errorCita"></p>

                    <div class="modal__actions">
                        <button type="button" class="btn btn__secondary" id="cancelCitaBtn">
                                Cancelar
                        </button>
                        <button type="submit" class="btn btn__primary">
                                Enviar solicitud
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- MODAL MEDICACIÓN -->
<div class="modal" id="modalMedicacion">
    <div class="modal__backdrop" id="closeMedicacionBackdrop"></div>

    <div class="modal__dialog">
        <div class="modal__header">
            <h3>Pedir medicación habitual</h3>
            <button class="modal__close" id="closeMedicacionBtn">&times;</button>
        </div>

        <div class="modal__body">
            <p class="modal__text">
                Introduce tu TSI para consultar tus tratamientos activos y solicitar la preparación de tu medicación.
            </p>

            <form id="formMedicacion">
                <div class="form__group">
                    <label for="tsiMedicacion">TSI *</label>
                    <input type="text" id="tsiMedicacion" name="tsi" minlength="20" maxlength="30" placeholder="Introduce tu TSI">
                </div>

                <p class="form__note">El TSI puede tener entre 20 y 30 caracteres.</p>
                <p class="form__error" id="errorMedicacion"></p>

                <div class="modal__actions">
                    <button type="button" class="btn btn__secondary" id="cancelMedicacionBtn">
                        Cancelar
                    </button>
                    <button type="button" class="btn btn__primary" id="buscarMedicacionBtn">
                        Ver mi medicación
                    </button>
                </div>
            </form>

            <div id="resultadoMedicacion" class="resultado-medicacion" style="display: none;">
                <!-- Aquí se mostrarán los tratamientos tras consultar el TSI -->
            </div>

        </div>
    </div>
</div>

<!-- PIE DE PÁGINA -->
        <footer class="footer">
            <p>© <?php echo date('Y'); ?> Farmàcia Buxó Manresa · Proyecto TFG DAW</p>
            <p class="footer__note">Esta web es una simulación académica. No está conectada al sistema sanitario real.</p>
        </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <script src="js/main.js"></script>
</body>
</html>