<?php

$perfil = $perfil ?? [];

?>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-dark text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-person-circle"></i>

                        Mi perfil

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Identificación
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= e($perfil['identificacion'] ?? '') ?>"
                                readonly
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Nombre
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= e($perfil['nombre'] ?? '') ?>"
                                readonly
                            >

                        </div>


                        <div class="col-md-12">

                            <label class="form-label fw-semibold">
                                Correo electrónico
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= e($perfil['email'] ?? '') ?>"
                                readonly
                            >

                        </div>


                        <?php if (
                            ($perfil['tipo'] ?? '') === 'paciente'
                        ): ?>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Teléfono
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= e($perfil['telefono'] ?? '') ?>"
                                    readonly
                                >

                            </div>

                        <?php endif; ?>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Tipo de perfil
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= e(ucfirst($perfil['tipo'] ?? '')) ?>"
                                readonly
                            >

                        </div>


                    </div>


                    <div class="alert alert-info mt-4 mb-0">

                        <i class="bi bi-info-circle"></i>

                        Para modificar su información utilice
                        <strong>Mi perfil</strong> desde el menú
                        de usuario.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>