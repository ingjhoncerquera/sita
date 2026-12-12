<?php


$porAutorizacion =
    $porAutorizacion
    ?? false;

$examenes =
    $examenes
    ?? [];

$autorizacionInforme =
    $autorizacionInforme
    ?? '';

$resultados =
    $resultados
    ?? [];

$resultadosPorArea =
    $resultadosPorArea
    ?? [];

$resultadosPorTipo =
    $resultadosPorTipo
    ?? [];

$usarResultadosPorTipo =
    $usarResultadosPorTipo
    ?? false;


/*
 * =========================================================
 * EXAMEN BASE
 * =========================================================
 */

if (
    !isset($examen)
    ||
    !is_array($examen)
) {

    $examen =
        !empty($examenes)
        ? $examenes[0]
        : [];
}


/*
 * =========================================================
 * MAPA DE EXÁMENES POR ID
 * =========================================================
 */

$examenesPorId = [];


foreach ($examenes as $examenItem) {

    $idExamenItem =
        (int)(
            $examenItem['id_examen']
            ?? $examenItem['examenId']
            ?? $examenItem['examen_id']
            ?? $examenItem['idExamen']
            ?? 0
        );


    if ($idExamenItem > 0) {

        $examenesPorId[$idExamenItem] =
            $examenItem;
    }
}


/*
 * =========================================================
 * EXAMEN INDIVIDUAL
 * =========================================================
 */

if (
    !$porAutorizacion
    &&
    !empty($examen)
) {

    $idExamenActual =
        (int)(
            $examen['id_examen']
            ?? $examen['examenId']
            ?? 0
        );


    if ($idExamenActual > 0) {

        $examenesPorId[$idExamenActual] =
            $examen;
    }
}


/*
 * =========================================================
 * AGRUPAR RESULTADOS POR ÁREA
 * =========================================================
 */

function agruparPorAreaPDF($resultados)
{
    $grupos = [];


    foreach ($resultados as $resultado) {

        $area =
            trim(
                (string)(
                    $resultado['area_nombre']
                    ?? $resultado['area']
                    ?? $resultado['nombre_area']
                    ?? ''
                )
            );


        if ($area === '') {

            $area =
                'OTROS RESULTADOS';
        }


        if (!isset($grupos[$area])) {

            $grupos[$area] = [];
        }


        $grupos[$area][] =
            $resultado;
    }


    return $grupos;
}


/*
 * =========================================================
 * AGRUPACIÓN POR ÁREA PARA AUTORIZACIÓN
 * =========================================================
 */

$resultadosPorAreaAutorizacion = [];


if (
    $porAutorizacion
    &&
    !empty($resultados)
) {

    $resultadosPorAreaAutorizacion =
        agruparPorAreaPDF(
            $resultados
        );
}



/*
 * =========================================================
 * MOSTRAR DATOS DE PARÁMETROS EN AUTORIZACIÓN
 * =========================================================
 *
 * Si el resultado está vacío, unidades y referencia también
 * deben quedar visualmente vacías. Si el resultado existe,
 * se conserva el comportamiento normal de la impresión.
 * =========================================================
 */
function mostrarDatoAutorizacionPDF(
    $resultado,
    $campo
) {

    if (
        trim(
            (string)(
                $resultado['resultado']
                ?? ''
            )
        ) === ''
    ) {

        return '';
    }

    return mostrarValorPDF(
        $resultado[$campo]
        ?? ''
    );
}



/*
 * =========================================================
 * AUTORIZACIÓN:
 * COMPLETAR TODOS LOS PARÁMETROS CONFIGURADOS
 * =========================================================
 *
 * Para imprimir una autorización se deben mostrar TODOS los
 * parámetros activos configurados para cada examen, aunque
 * alguno no tenga resultado guardado.
 *
 * Si existe resultado:
 *   se muestran resultado, unidades, referencia y método.
 *
 * Si NO existe resultado:
 *   se muestra el parámetro y las demás celdas quedan vacías.
 *
 * Esto afecta únicamente la impresión por autorización.
 * No modifica ResultadoModel.php ni la lógica de guardado.
 * =========================================================
 */

if (
    $porAutorizacion
    && !empty($examenes)
) {

    try {

        require_once __DIR__ . '/../../config/Database.php';

        $databaseParametrosPDF =
            new Database();

        $conexionParametrosPDF =
            $databaseParametrosPDF->conectar();

        $procedimientosAutorizacionPDF = [];

        foreach (
            $examenes as $examenParametroPDF
        ) {

            $procedimientoParametroPDF =
                (int)(
                    $examenParametroPDF[
                        'procedimientoId'
                    ]
                    ?? $examenParametroPDF[
                        'id_procedimiento'
                    ]
                    ?? 0
                );

            if (
                $procedimientoParametroPDF > 0
            ) {

                $procedimientosAutorizacionPDF[
                    $procedimientoParametroPDF
                ] = true;
            }
        }

        if (
            !empty(
                $procedimientosAutorizacionPDF
            )
        ) {

            $idsProcedimientosPDF =
                array_keys(
                    $procedimientosAutorizacionPDF
                );

            $placeholdersProcedimientosPDF = [];

            $parametrosConsultaPDF = [];

            foreach (
                $idsProcedimientosPDF as $indicePDF =>
                $idProcedimientoPDF
            ) {

                $nombrePlaceholderPDF =
                    ':procedimiento_' . $indicePDF;

                $placeholdersProcedimientosPDF[] =
                    $nombrePlaceholderPDF;

                $parametrosConsultaPDF[
                    $nombrePlaceholderPDF
                ] =
                    (int)$idProcedimientoPDF;
            }

            $sqlParametrosAutorizacionPDF = "
                SELECT
                    pa.id_parametro,
                    pa.procedimientoId,
                    pa.nombre AS parametro_nombre,
                    pa.unidad,
                    pa.valor_referencia,
                    pa.metodo,
                    pa.tipo_parametroId,

                    tp.nombre AS tipo_parametro_nombre,

                    pr.areaId,
                    a.nombre AS area_nombre

                FROM parametros pa

                INNER JOIN procedimientos pr
                    ON pr.id_procedimiento =
                       pa.procedimientoId

                LEFT JOIN tipo_parametros tp
                    ON tp.id_tipo_parametro =
                       pa.tipo_parametroId

                LEFT JOIN areas a
                    ON a.id_area =
                       pr.areaId

                WHERE pa.estado = 'Activo'

                  AND pa.procedimientoId IN (
                    "
                    . implode(
                        ',',
                        $placeholdersProcedimientosPDF
                    )
                    . "
                  )

                ORDER BY
                    pa.procedimientoId ASC,
                    COALESCE(
                        pa.tipo_parametroId,
                        999999
                    ) ASC,
                    pa.id_parametro ASC
            ";

            $stmtParametrosAutorizacionPDF =
                $conexionParametrosPDF->prepare(
                    $sqlParametrosAutorizacionPDF
                );

            $stmtParametrosAutorizacionPDF->execute(
                $parametrosConsultaPDF
            );

            $parametrosPorProcedimientoPDF = [];

            foreach (
                $stmtParametrosAutorizacionPDF
                    ->fetchAll(PDO::FETCH_ASSOC)
                as $parametroPDF
            ) {

                $idProcedimientoPDF =
                    (int)(
                        $parametroPDF[
                            'procedimientoId'
                        ]
                        ?? 0
                    );

                if (
                    $idProcedimientoPDF <= 0
                ) {

                    continue;
                }

                if (
                    !isset(
                        $parametrosPorProcedimientoPDF[
                            $idProcedimientoPDF
                        ]
                    )
                ) {

                    $parametrosPorProcedimientoPDF[
                        $idProcedimientoPDF
                    ] = [];
                }

                $parametrosPorProcedimientoPDF[
                    $idProcedimientoPDF
                ][] =
                    $parametroPDF;
            }

            /*
             * -----------------------------------------------------
             * RESULTADOS QUE SÍ FUERON GUARDADOS
             * -----------------------------------------------------
             */
            $resultadosGuardadosPorExamenParametroPDF = [];

            foreach (
                $resultados as $resultadoGuardadoPDF
            ) {

                $idExamenGuardadoPDF =
                    (int)(
                        $resultadoGuardadoPDF[
                            'id_examen'
                        ]
                        ?? $resultadoGuardadoPDF[
                            'examenId'
                        ]
                        ?? $resultadoGuardadoPDF[
                            'examen_id'
                        ]
                        ?? 0
                    );

                $idParametroGuardadoPDF =
                    (int)(
                        $resultadoGuardadoPDF[
                            'id_parametro'
                        ]
                        ?? $resultadoGuardadoPDF[
                            'parametroId'
                        ]
                        ?? $resultadoGuardadoPDF[
                            'parametro_id'
                        ]
                        ?? 0
                    );

                if (
                    $idExamenGuardadoPDF <= 0
                    || $idParametroGuardadoPDF <= 0
                ) {

                    continue;
                }

                $claveResultadoPDF =
                    $idExamenGuardadoPDF
                    . '_'
                    . $idParametroGuardadoPDF;

                $resultadosGuardadosPorExamenParametroPDF[
                    $claveResultadoPDF
                ] =
                    $resultadoGuardadoPDF;
            }

            /*
             * -----------------------------------------------------
             * RECONSTRUIR LA LISTA COMPLETA PARA IMPRESIÓN
             * -----------------------------------------------------
             */
            $resultadosPorAreaAutorizacion =
                [];

            foreach (
                $examenes as $examenCompletoPDF
            ) {

                $idExamenCompletoPDF =
                    (int)(
                        $examenCompletoPDF[
                            'id_examen'
                        ]
                        ?? $examenCompletoPDF[
                            'examenId'
                        ]
                        ?? 0
                    );

                $idProcedimientoCompletoPDF =
                    (int)(
                        $examenCompletoPDF[
                            'procedimientoId'
                        ]
                        ?? $examenCompletoPDF[
                            'id_procedimiento'
                        ]
                        ?? 0
                    );

                if (
                    $idExamenCompletoPDF <= 0
                    || $idProcedimientoCompletoPDF <= 0
                ) {

                    continue;
                }

                $parametrosExamenPDF =
                    $parametrosPorProcedimientoPDF[
                        $idProcedimientoCompletoPDF
                    ]
                    ?? [];

                foreach (
                    $parametrosExamenPDF
                    as $parametroCompletoPDF
                ) {

                    $idParametroCompletoPDF =
                        (int)(
                            $parametroCompletoPDF[
                                'id_parametro'
                            ]
                            ?? 0
                        );

                    if (
                        $idParametroCompletoPDF <= 0
                    ) {

                        continue;
                    }

                    $claveResultadoPDF =
                        $idExamenCompletoPDF
                        . '_'
                        . $idParametroCompletoPDF;

                    $resultadoGuardadoPDF =
                        $resultadosGuardadosPorExamenParametroPDF[
                            $claveResultadoPDF
                        ]
                        ?? null;

                    $filaImpresionPDF =
                        $parametroCompletoPDF;

                    $filaImpresionPDF[
                        'id_examen'
                    ] =
                        $idExamenCompletoPDF;

                    $filaImpresionPDF[
                        'examenId'
                    ] =
                        $idExamenCompletoPDF;

                    $filaImpresionPDF[
                        'procedimientoId'
                    ] =
                        $idProcedimientoCompletoPDF;

                    if (
                        trim(
                            (string)(
                                $filaImpresionPDF[
                                    'area_nombre'
                                ]
                                ?? ''
                            )
                        ) === ''
                    ) {

                        $filaImpresionPDF[
                            'area_nombre'
                        ] =
                            trim(
                                (string)(
                                    $examenCompletoPDF[
                                        'area_nombre'
                                    ]
                                    ?? ''
                                )
                            );
                    }

                    /*
                     * Solo un resultado realmente diligenciado
                     * se considera resultado guardado.
                     */
                    $resultadoTextoPDF =
                        $resultadoGuardadoPDF !== null
                        ? trim(
                            (string)(
                                $resultadoGuardadoPDF[
                                    'resultado'
                                ]
                                ?? ''
                            )
                        )
                        : '';

                    if (
                        $resultadoTextoPDF !== ''
                    ) {

                        $filaImpresionPDF =
                            array_merge(
                                $filaImpresionPDF,
                                $resultadoGuardadoPDF
                            );

                        /*
                         * Mantener siempre el vínculo con el examen
                         * original para las clasificaciones de
                         * MICROSCOPIA / COPROLÓGICO / ORINA.
                         */
                        $filaImpresionPDF[
                            'id_examen'
                        ] =
                            $idExamenCompletoPDF;

                        $filaImpresionPDF[
                            'examenId'
                        ] =
                            $idExamenCompletoPDF;

                        $filaImpresionPDF[
                            'procedimientoId'
                        ] =
                            $idProcedimientoCompletoPDF;

                    } else {

                        /*
                         * Parámetro sin resultado:
                         * únicamente se conserva su nombre.
                         */
                        $filaImpresionPDF[
                            'resultado'
                        ] = '';

                        $filaImpresionPDF[
                            'unidad'
                        ] = '';

                        $filaImpresionPDF[
                            'valor_referencia'
                        ] = '';

                        $filaImpresionPDF[
                            'metodo'
                        ] = '';
                    }

                    $areaImpresionPDF =
                        trim(
                            (string)(
                                $filaImpresionPDF[
                                    'area_nombre'
                                ]
                                ?? ''
                            )
                        );

                    if (
                        $areaImpresionPDF === ''
                    ) {

                        $areaImpresionPDF =
                            'OTROS RESULTADOS';
                    }

                    if (
                        !isset(
                            $resultadosPorAreaAutorizacion[
                                $areaImpresionPDF
                            ]
                        )
                    ) {

                        $resultadosPorAreaAutorizacion[
                            $areaImpresionPDF
                        ] = [];
                    }

                    $resultadosPorAreaAutorizacion[
                        $areaImpresionPDF
                    ][] =
                        $filaImpresionPDF;
                }
            }
        }

    } catch (Throwable $e) {

        /*
         * Si la consulta de parámetros no está disponible,
         * se conserva el comportamiento anterior para no
         * impedir la generación del informe.
         */
        error_log(
            'Error completando parámetros para impresión por autorización: '
            . $e->getMessage()
        );
    }
}


/*
 * =========================================================
 * DATOS DEL PACIENTE
 * =========================================================
 */

$pacienteNombre =
    trim(
        (string)(
            $examen['paciente_nombre']
            ?? ''
        )
    );


$identificacion =
    trim(
        (string)(
            $examen['identificacion']
            ?? ''
        )
    );


$tipoIdentificacion =
    trim(
        (string)(
            $examen['tipo_identificacion']
            ?? ''
        )
    );


$fechaNacimiento =
    trim(
        (string)(
            $examen['fecha_nacimiento']
            ?? ''
        )
    );


$sexoPaciente =
    trim(
        (string)(
            $examen['sexo']
            ?? ''
        )
    );


$telefonoPaciente =
    trim(
        (string)(
            $examen['telefono']
            ?? ''
        )
    );


$direccionPaciente =
    trim(
        (string)(
            $examen['direccion']
            ?? ''
        )
    );


$tipoPaciente =
    trim(
        (string)(
            $examen['tipo_paciente']
            ?? ''
        )
    );


$epsPaciente =
    trim(
        (string)(
            $examen['eps_nombre']
            ?? ''
        )
    );


/*
 * =========================================================
 * SEXO
 * =========================================================
 */

switch (strtoupper($sexoPaciente)) {

    case 'H':

        $sexoPacienteTexto =
            'Hombre';

        break;


    case 'M':

        $sexoPacienteTexto =
            'Mujer';

        break;


    case 'I':

        $sexoPacienteTexto =
            'InterSexual';

        break;


    default:

        $sexoPacienteTexto =
            $sexoPaciente;

        break;
}


/*
 * =========================================================
 * TIPO DE PACIENTE
 * =========================================================
 */

$tiposPaciente = [

    '01' =>
        'Particular',

    '02' =>
        'Contributivo Cotizante',

    '03' =>
        'Subsidiado',

    '04' =>
        'Tomador Amparado Planes voluntarios de salud',

    '05' =>
        'Vinculado',

    '06' =>
        'Otro'

];


$tipoPacienteTexto =
    $tiposPaciente[$tipoPaciente]
    ?? $tipoPaciente;


/*
 * =========================================================
 * EDAD
 * =========================================================
 */

$edadPaciente = '';


if ($fechaNacimiento !== '') {

    try {

        $fechaNacimientoObjeto =
            new DateTime(
                $fechaNacimiento
            );


        $fechaActual =
            new DateTime();


        $edadPaciente =
            $fechaNacimientoObjeto
                ->diff(
                    $fechaActual
                )
                ->y;

    } catch (Exception $e) {

        $edadPaciente = '';
    }
}


/*
 * =========================================================
 * INFORMACIÓN DEL EXAMEN
 * =========================================================
 */

$autorizacion =
    trim(
        (string)(
            $porAutorizacion
            ?
            $autorizacionInforme
            :
            (
                $examen['autorizacion']
                ?? ''
            )
        )
    );


$contratoNombre =
    trim(
        (string)(
            $examen['contrato_nombre']
            ?? ''
        )
    );


$nombreCups =
    trim(
        (string)(
            $examen['nombre_cups']
            ?? ''
        )
    );


$codigoCups =
    trim(
        (string)(
            $examen['codigo_cups']
            ?? ''
        )
    );


$fechaMuestra =
    trim(
        (string)(
            $examen['fecha_muestra']
            ?? ''
        )
    );


$fechaResultado =
    trim(
        (string)(
            $examen['fecha_resultado']
            ?? ''
        )
    );


$fechaFactura =
    trim(
        (string)(
            $examen['fecha_factura']
            ?? ''
        )
    );


$profesional =
    trim(
        (string)(
            $examen['profesional']
            ?? ''
        )
    );


$firma =
    trim(
        (string)(
            $examen['firma']
            ?? ''
        )
    );


$sedeNombre =
    trim(
        (string)(
            $examen['sede_nombre']
            ?? ''
        )
    );


$resultadoPdf =
    trim(
        (string)(
            $examen['resultado_pdf']
            ?? ''
        )
    );

/*
 * =========================================================
 * FIRMAS DEL PERSONAL
 * =========================================================
 *
 * Las bacteriólogas NO están definidas manualmente.
 *
 * Se detectan únicamente los profesionales asociados a
 * exámenes que tengan resultados en estado Finalizado.
 *
 * De esta manera:
 *
 * - Si valida Claudia -> aparece Claudia.
 * - Si valida Carmen -> aparece Carmen.
 * - Si validan Carmen y Claudia -> aparecen las dos.
 * - Si valida una nueva bacterióloga -> aparece automáticamente.
 * - Si una bacterióloga no validó ningún resultado -> NO aparece.
 *
 * La gerente se obtiene de usuarios activos con cargo gerente.
 * =========================================================
 */


/*
 * ---------------------------------------------------------
 * DATOS GERENTE
 * ---------------------------------------------------------
 */

$gerenteNombre = '';

$gerenteTipoIdentificacion = '';

$gerenteIdentificacion = '';

$gerenteCargo = '';

$gerenteFirma = '';

$gerenteFirmaBase64 = '';


/*
 * ---------------------------------------------------------
 * BACTERIÓLOGAS RESPONSABLES
 * ---------------------------------------------------------
 */

$bacteriologasResponsables = [];


/*
 * ---------------------------------------------------------
 * CONEXIÓN
 * ---------------------------------------------------------
 */

try {

    $databaseFirmas =
        new Database();

    $conexionFirmas =
        $databaseFirmas->conectar();


    if ($conexionFirmas) {


        /*
         * =================================================
         * EXÁMENES QUE REALMENTE TIENEN RESULTADOS
         * FINALIZADOS
         * =================================================
         */

        $idsExamenesFinalizados = [];


        /*
         * Primero utilizamos los resultados que ya fueron
         * cargados para este informe.
         */
        foreach ($resultados as $resultadoFirma) {

            $idResultadoExamen =
                obtenerIdExamenPDF(
                    $resultadoFirma
                );


            if ($idResultadoExamen > 0) {

                /*
                 * Si el resultado trae estado y no está
                 * Finalizado, no se considera.
                 */
                if (
                    isset(
                        $resultadoFirma['estado']
                    )
                    &&
                    trim(
                        (string)$resultadoFirma['estado']
                    ) !== ''
                    &&
                    trim(
                        (string)$resultadoFirma['estado']
                    ) !== 'Finalizado'
                ) {

                    continue;
                }


                $idsExamenesFinalizados[
                    $idResultadoExamen
                ] = true;
            }
        }


        /*
         * Si estamos trabajando por autorización y por
         * alguna razón $resultados no permitió obtener
         * los IDs, consultamos directamente la BD.
         */
        if (
            $porAutorizacion
            &&
            empty($idsExamenesFinalizados)
            &&
            $autorizacion !== ''
        ) {

            $sqlExamenesFinalizados = "

                SELECT DISTINCT

                    e.id_examen

                FROM resultados r

                INNER JOIN examenes e
                    ON e.id_examen = r.examenId

                WHERE TRIM(r.autorizacion)
                    = TRIM(:autorizacion)

                  AND r.estado = 'Finalizado'

            ";


            $stmtExamenesFinalizados =
                $conexionFirmas->prepare(
                    $sqlExamenesFinalizados
                );


            $stmtExamenesFinalizados->execute([

                ':autorizacion' =>
                    $autorizacion

            ]);


            $filasExamenesFinalizados =
                $stmtExamenesFinalizados->fetchAll(
                    PDO::FETCH_ASSOC
                );


            foreach (
                $filasExamenesFinalizados
                as $filaExamenFinalizado
            ) {

                $idExamenFinalizado =
                    (int)(
                        $filaExamenFinalizado[
                            'id_examen'
                        ]
                        ?? 0
                    );


                if (
                    $idExamenFinalizado > 0
                ) {

                    $idsExamenesFinalizados[
                        $idExamenFinalizado
                    ] = true;
                }
            }
        }


        /*
         * -------------------------------------------------
         * OBTENER PROFESIONALES DE ESOS EXÁMENES
         * -------------------------------------------------
         */

        $profesionalesDetectados = [];


        foreach (
            $examenes as $examenFirma
        ) {

            $idExamenFirma =
                (int)(
                    $examenFirma['id_examen']
                    ??
                    $examenFirma['examenId']
                    ??
                    0
                );


            /*
             * Si el examen no tiene resultados Finalizado,
             * NO participa en las firmas.
             */
            if (
                $idExamenFirma <= 0
                ||
                !isset(
                    $idsExamenesFinalizados[
                        $idExamenFirma
                    ]
                )
            ) {

                continue;
            }


            $nombreProfesional =
                trim(
                    (string)(
                        $examenFirma[
                            'profesional'
                        ]
                        ?? ''
                    )
                );


            if (
                $nombreProfesional === ''
            ) {

                continue;
            }


            /*
             * Normalizar nombre para evitar duplicados.
             */
            $claveProfesional =
                function_exists(
                    'mb_strtolower'
                )
                ?
                mb_strtolower(
                    $nombreProfesional,
                    'UTF-8'
                )
                :
                strtolower(
                    $nombreProfesional
                );


            $claveProfesional =
                preg_replace(
                    '/\s+/',
                    ' ',
                    trim(
                        $claveProfesional
                    )
                );


            if (
                $claveProfesional === ''
            ) {

                continue;
            }


            /*
             * Crear profesional solamente una vez.
             */
            if (
                !isset(
                    $profesionalesDetectados[
                        $claveProfesional
                    ]
                )
            ) {

                $profesionalesDetectados[
                    $claveProfesional
                ] = [

                    'nombre' =>
                        $nombreProfesional,

                    'firma' =>
                        trim(
                            (string)(
                                $examenFirma[
                                    'firma'
                                ]
                                ?? ''
                            )
                        ),

                    'areas' => []

                ];
            }


            /*
             * -------------------------------------------------
             * ÁREAS DEL PROFESIONAL
             * -------------------------------------------------
             */

            foreach (
                $resultados as $resultadoAreaFirma
            ) {

                $idResultadoArea =
                    obtenerIdExamenPDF(
                        $resultadoAreaFirma
                    );


                if (
                    $idResultadoArea !==
                    $idExamenFirma
                ) {

                    continue;
                }


                /*
                 * Si existe estado y no está Finalizado,
                 * no usamos ese resultado para el área.
                 */
                if (
                    isset(
                        $resultadoAreaFirma['estado']
                    )
                    &&
                    trim(
                        (string)$resultadoAreaFirma[
                            'estado'
                        ]
                    ) !== ''
                    &&
                    trim(
                        (string)$resultadoAreaFirma[
                            'estado'
                        ]
                    ) !== 'Finalizado'
                ) {

                    continue;
                }


                $areaProfesional =
                    trim(
                        (string)(
                            $resultadoAreaFirma[
                                'area_nombre'
                            ]
                            ??
                            $resultadoAreaFirma[
                                'area'
                            ]
                            ??
                            $resultadoAreaFirma[
                                'nombre_area'
                            ]
                            ??
                            ''
                        )
                    );


                if (
                    $areaProfesional !== ''
                    &&
                    !in_array(
                        $areaProfesional,
                        $profesionalesDetectados[
                            $claveProfesional
                        ]['areas'],
                        true
                    )
                ) {

                    $profesionalesDetectados[
                        $claveProfesional
                    ]['areas'][] =
                        $areaProfesional;
                }
            }
        }


        /*
         * -------------------------------------------------
         * CONSULTAR USUARIOS ACTIVOS
         * QUE SEAN BACTERIÓLOGOS
         * -------------------------------------------------
         */

        if (
            !empty(
                $profesionalesDetectados
            )
        ) {

            $sqlBacteriologas = "

                SELECT

                    id_usuario,

                    tipo_identificacion,

                    identificacion,

                    nombre,

                    cargo,

                    firma

                FROM usuarios

                WHERE estado = 'Activo'

                  AND LOWER(
                        TRIM(cargo)
                      ) LIKE '%bacter%'

                ORDER BY id_usuario ASC

            ";


            $stmtBacteriologas =
                $conexionFirmas->prepare(
                    $sqlBacteriologas
                );


            $stmtBacteriologas->execute();


            $usuariosBacteriologos =
                $stmtBacteriologas->fetchAll(
                    PDO::FETCH_ASSOC
                );


            /*
             * -------------------------------------------------
             * RELACIONAR PROFESIONAL DEL EXAMEN
             * CON USUARIO BACTERIÓLOGO
             * -------------------------------------------------
             */

            foreach (
                $profesionalesDetectados
                as $profesionalDetectado
            ) {

                $nombreDetectado =
                    trim(
                        (string)(
                            $profesionalDetectado[
                                'nombre'
                            ]
                            ?? ''
                        )
                    );


                if (
                    $nombreDetectado === ''
                ) {

                    continue;
                }


                $claveDetectada =
                    function_exists(
                        'mb_strtolower'
                    )
                    ?
                    mb_strtolower(
                        $nombreDetectado,
                        'UTF-8'
                    )
                    :
                    strtolower(
                        $nombreDetectado
                    );


                $claveDetectada =
                    preg_replace(
                        '/\s+/',
                        ' ',
                        trim(
                            $claveDetectada
                        )
                    );


                $profesionalEncontrado = false;

                foreach (
                    $usuariosBacteriologos
                    as $usuarioBacteriologo
                ) {

                    $nombreUsuario =
                        trim(
                            (string)(
                                $usuarioBacteriologo[
                                    'nombre'
                                ]
                                ?? ''
                            )
                        );


                    if (
                        $nombreUsuario === ''
                    ) {

                        continue;
                    }


                    $claveUsuario =
                        function_exists(
                            'mb_strtolower'
                        )
                        ?
                        mb_strtolower(
                            $nombreUsuario,
                            'UTF-8'
                        )
                        :
                        strtolower(
                            $nombreUsuario
                        );


                    $claveUsuario =
                        preg_replace(
                            '/\s+/',
                            ' ',
                            trim(
                                $claveUsuario
                            )
                        );


                    /*
                     * Coincidencia exacta del nombre
                     * normalizado.
                     */
                    if (
                        $claveUsuario !==
                        $claveDetectada
                    ) {

                        continue;
                    }


                    $bacteriologasResponsables[] = [

                        'nombre' =>
                            $nombreUsuario,

                        'tipo_identificacion' =>
                            trim(
                                (string)(
                                    $usuarioBacteriologo[
                                        'tipo_identificacion'
                                    ]
                                    ?? ''
                                )
                            ),

                        'identificacion' =>
                            trim(
                                (string)(
                                    $usuarioBacteriologo[
                                        'identificacion'
                                    ]
                                    ?? ''
                                )
                            ),

                        'cargo' =>
                            trim(
                                (string)(
                                    $usuarioBacteriologo[
                                        'cargo'
                                    ]
                                    ?? ''
                                )
                            ),

                        'firma' =>
                            trim(
                                (string)(
                                    $usuarioBacteriologo[
                                        'firma'
                                    ]
                                    ?? ''
                                )
                            ),

                        'areas' =>
                            $profesionalDetectado[
                                'areas'
                            ]
                            ?? []

                    ];


                    /*
                     * Ya encontramos el usuario.
                     */
                    $profesionalEncontrado = true;

                    break;
                }

                /*
                 * Si quien informó el examen no aparece como usuario
                 * bacteriólogo, igual firma con los datos del examen
                 * (igual que en imprimir.php).
                 */
                if (!$profesionalEncontrado) {

                    $bacteriologasResponsables[] = [
                        'nombre' => $nombreDetectado,
                        'tipo_identificacion' => '',
                        'identificacion' => '',
                        'cargo' => '',
                        'firma' =>
                            trim(
                                (string)(
                                    $profesionalDetectado['firma']
                                    ?? ''
                                )
                            ),
                        'areas' =>
                            $profesionalDetectado['areas']
                            ?? []
                    ];
                }
            }
        }


        /*
         * =================================================
         * GERENTE
         * =================================================
         */

        $sqlGerente = "

            SELECT

                id_usuario,

                tipo_identificacion,

                identificacion,

                nombre,

                cargo,

                firma

            FROM usuarios

            WHERE estado = 'Activo'

              AND LOWER(
                    TRIM(cargo)
                  ) LIKE '%gerente%'

            ORDER BY id_usuario ASC

            LIMIT 1

        ";


        $stmtGerente =
            $conexionFirmas->prepare(
                $sqlGerente
            );


        $stmtGerente->execute();


        $datosGerente =
            $stmtGerente->fetch(
                PDO::FETCH_ASSOC
            );


        if (
            is_array(
                $datosGerente
            )
        ) {

            $gerenteNombre =
                trim(
                    (string)(
                        $datosGerente[
                            'nombre'
                        ]
                        ?? ''
                    )
                );


            $gerenteTipoIdentificacion =
                trim(
                    (string)(
                        $datosGerente[
                            'tipo_identificacion'
                        ]
                        ?? ''
                    )
                );


            $gerenteIdentificacion =
                trim(
                    (string)(
                        $datosGerente[
                            'identificacion'
                        ]
                        ?? ''
                    )
                );


            $gerenteCargo =
                trim(
                    (string)(
                        $datosGerente[
                            'cargo'
                        ]
                        ?? ''
                    )
                );


            $gerenteFirma =
                trim(
                    (string)(
                        $datosGerente[
                            'firma'
                        ]
                        ?? ''
                    )
                );
        }
    }

} catch (Throwable $e) {

    /*
     * Si ocurre algún problema consultando las firmas,
     * no se interrumpe la generación del PDF.
     */

    $bacteriologasResponsables = [];
}


/*
 * =========================================================
 * FUNCIÓN PARA CONVERTIR FIRMA A BASE64
 * =========================================================
 */

function convertirFirmaBase64PDF(
    $firma
) {

    $firma =
        trim(
            (string)$firma
        );


    if (
        $firma === ''
    ) {

        return '';
    }


    $firmaRelativa =
        str_replace(
            '\\',
            '/',
            $firma
        );


    $firmaRelativa =
        ltrim(
            $firmaRelativa,
            '/'
        );


    if (
        strpos(
            $firmaRelativa,
            'public/'
        ) === 0
    ) {

        $firmaRelativa =
            substr(
                $firmaRelativa,
                strlen('public/')
            );
    }


    $firmaPath =
        __DIR__
        . '/../../public/'
        . $firmaRelativa;


    if (
        !file_exists(
            $firmaPath
        )
    ) {

        return '';
    }


    $contenido =
        @file_get_contents(
            $firmaPath
        );


    if (
        $contenido === false
    ) {

        return '';
    }


    $extension =
        strtolower(
            pathinfo(
                $firmaPath,
                PATHINFO_EXTENSION
            )
        );


    $mime =
        'image/png';


    if (
        $extension === 'jpg'
        ||
        $extension === 'jpeg'
    ) {

        $mime =
            'image/jpeg';
    }


    return
        'data:'
        . $mime
        . ';base64,'
        . base64_encode(
            $contenido
        );
}


/*
 * =========================================================
 * CONVERTIR FIRMA DE GERENTE
 * =========================================================
 */

$gerenteFirmaBase64 =
    convertirFirmaBase64PDF(
        $gerenteFirma
    );


/*
 * =========================================================
 * CONVERTIR FIRMAS DE BACTERIÓLOGAS
 * =========================================================
 */

foreach (
    $bacteriologasResponsables
    as &$bacteriologaFirma
) {

    $bacteriologaFirma[
        'firmaBase64'
    ] =
        convertirFirmaBase64PDF(
            $bacteriologaFirma[
                'firma'
            ]
            ?? ''
        );
}


unset(
    $bacteriologaFirma
);
/*
 * =========================================================
 * FIRMAS: BACTERIÓLOGOS QUE INFORMARON + GERENTE
 * =========================================================
 *
 * Mismo diseño que imprimir.php:
 *
 *  - "Validado por:" cada bacteriólogo que informó resultados.
 *  - "Verificado por:" el gerente.
 *  - La identificación se muestra con la etiqueta RP.
 *
 * Esta función se usa en todos los lugares del informe donde
 * van las firmas, para que siempre salgan iguales.
 */
function firmasHtmlPDF(array $bacteriologas, array $gerente)
{
    $html = '';

    /*
     * -----------------------------------------------------
     * BACTERIÓLOGOS (máximo 3 por fila)
     * -----------------------------------------------------
     */
    if (!empty($bacteriologas)) {

        $html .= '<div class="firmas-bacteriologas">';
        $html .= '<table class="firmas-bacteriologas-tabla">';

        foreach (array_chunk($bacteriologas, 3) as $fila) {

            $ancho = round(100 / count($fila), 3);

            $html .= '<tr>';

            foreach ($fila as $profesional) {

                $firma = trim((string)($profesional['firmaBase64'] ?? $profesional['firma_base64'] ?? ''));
                $nombre = trim((string)($profesional['nombre'] ?? ''));
                $identificacion = trim((string)($profesional['identificacion'] ?? ''));
                $cargo = trim((string)($profesional['cargo'] ?? ''));

                $html .= '<td class="firma-bacteriologa" style="width:' . $ancho . '%;">';

                if ($firma !== '') {

                    $html .= '<div class="firma-bacteriologa-imagen">'
                        . '<img src="' . e($firma) . '" alt="Firma profesional"'
                        . ' style="display:block;width:130px;height:40px;'
                        . 'max-width:130px;max-height:40px;margin:0 auto;'
                        . 'object-fit:contain;">'
                        . '</div>';

                } else {

                    $html .= '<div class="firma-bacteriologa-imagen">&nbsp;</div>';
                }

                $html .= '<div class="firma-bacteriologa-linea"></div>';

                $html .= '<div class="firma-bacteriologa-nombre">'
                    . 'Validado por: ' . e($nombre)
                    . '</div>';

                if ($identificacion !== '') {

                    $html .= '<div class="firma-bacteriologa-datos">'
                        . 'RP ' . e($identificacion)
                        . '</div>';
                }

                $html .= '<div class="firma-bacteriologa-cargo">'
                    . e($cargo !== '' ? $cargo : 'Profesional responsable')
                    . '</div>';

                $html .= '</td>';
            }

            $html .= '</tr>';
        }

        $html .= '</table>';
        $html .= '</div>';
    }

    /*
     * -----------------------------------------------------
     * GERENTE
     * -----------------------------------------------------
     */
    $gerenteNombreFirma = trim((string)($gerente['nombre'] ?? ''));

    if ($gerenteNombreFirma !== '') {

        $gerenteFirmaImg = trim((string)($gerente['firmaBase64'] ?? ''));
        $gerenteIdent = trim((string)($gerente['identificacion'] ?? ''));
        $gerenteCargoFirma = trim((string)($gerente['cargo'] ?? ''));

        $html .= '<div class="gerente"><div class="gerente-contenido">';

        if ($gerenteFirmaImg !== '') {

            $html .= '<div class="gerente-firma-imagen">'
                . '<img src="' . e($gerenteFirmaImg) . '" alt="Firma gerente">'
                . '</div>';

        } else {

            $html .= '<div class="gerente-firma-imagen">&nbsp;</div>';
        }

        $html .= '<div class="gerente-linea"></div>';

        $html .= '<div class="gerente-nombre">'
            . 'Verificado por: ' . e($gerenteNombreFirma)
            . '</div>';

        if ($gerenteIdent !== '') {

            $html .= '<div class="gerente-datos">'
                . 'CC ' . e($gerenteIdent)
                . '</div>';
        }

        if ($gerenteCargoFirma !== '') {

            $html .= '<div class="gerente-cargo">'
                . e($gerenteCargoFirma)
                . '</div>';
        }

        $html .= '</div></div>';
    }

    return $html;
}

/*
 * =========================================================
 * FECHA
 * =========================================================
 */

function formatearFechaResultadoPDF(
    $fechaResultado,
    $fechaMuestra = '',
    $fechaFactura = ''
) {

    $fechas = [

        $fechaResultado,

        $fechaMuestra,

        $fechaFactura

    ];


    foreach ($fechas as $fecha) {

        $fecha =
            trim(
                (string)$fecha
            );


        if ($fecha === '') {

            continue;
        }


        $timestamp =
            strtotime(
                $fecha
            );


        if ($timestamp !== false) {

            return date(
                'd-m-Y H:i:s',
                $timestamp
            );
        }


        return $fecha;
    }


    return '';
}


$fechaMostrar =
    formatearFechaResultadoPDF(
        $fechaResultado,
        $fechaMuestra,
        $fechaFactura
    );


/*
 * =========================================================
 * FECHA PARA AUTORIZACIÓN
 * =========================================================
 */

if (
    $porAutorizacion
    &&
    !empty($examenes)
) {

    foreach (
        $examenes as $examenFecha
    ) {

        $fechaTemporal =
            formatearFechaResultadoPDF(
                $examenFecha[
                    'fecha_resultado'
                ]
                ?? '',
                $examenFecha[
                    'fecha_muestra'
                ]
                ?? '',
                $examenFecha[
                    'fecha_factura'
                ]
                ?? ''
            );


        if ($fechaTemporal !== '') {

            $fechaMostrar =
                $fechaTemporal;

            break;
        }
    }
}


/*
 * =========================================================
 * INFORMACIÓN DEL LABORATORIO
 * =========================================================
 */

$nombreLaboratorio =
    'LABORATORIO CLÍNICO ESPECIALIZADO DEL SUR IPS S.A.S.';


$nitLaboratorio =
    'N.I.T. 901832735-3';


/*
 * =========================================================
 * LOGO LOCAL
 * =========================================================
 */

$logoBase64 = '';


$logoPath =
    __DIR__
    . '/../../public/img/logo.jpg';


if (file_exists($logoPath)) {

    $logoContenido =
        @file_get_contents(
            $logoPath
        );


    if ($logoContenido !== false) {

        $logoBase64 =
            'data:image/jpeg;base64,' .
            base64_encode(
                $logoContenido
            );
    }
}


/*
 * =========================================================
 * FUNCIONES AUXILIARES
 * =========================================================
 */

function obtenerAreaPDF($resultado)
{
    return trim(
        (string)(
            $resultado['area_nombre']
            ?? $resultado['area']
            ?? $resultado['nombre_area']
            ?? ''
        )
    );
}


function obtenerParametroNombrePDF($resultado)
{
    return trim(
        (string)(
            $resultado['parametro_nombre']
            ?? $resultado['nombre_parametro']
            ?? $resultado['parametro']
            ?? ''
        )
    );
}


function obtenerTipoNombrePDF($resultado)
{
    $posibles = [

        $resultado[
            'tipo_parametro_nombre'
        ]
        ?? null,

        $resultado[
            'tipo_nombre'
        ]
        ?? null,

        $resultado[
            'nombre_tipo_parametro'
        ]
        ?? null,

        $resultado[
            'tipo_parametro'
        ]
        ?? null,

        $resultado[
            'nombre_tipo'
        ]
        ?? null,

        $resultado[
            'tipo'
        ]
        ?? null

    ];


    foreach ($posibles as $valor) {

        $valor =
            trim(
                (string)$valor
            );


        if (
            $valor !== ''
            &&
            !is_numeric($valor)
        ) {

            return $valor;
        }
    }


    return '';
}


function obtenerIdExamenPDF($resultado)
{
    $posibles = [

        $resultado[
            'id_examen'
        ]
        ?? null,

        $resultado[
            'examenId'
        ]
        ?? null,

        $resultado[
            'examen_id'
        ]
        ?? null,

        $resultado[
            'idExamen'
        ]
        ?? null

    ];


    foreach ($posibles as $valor) {

        if (
            $valor !== null
            &&
            $valor !== ''
            &&
            is_numeric($valor)
        ) {

            $id =
                (int)$valor;


            if ($id > 0) {

                return $id;
            }
        }
    }


    return 0;
}


function normalizarTextoPDF($texto)
{
    $texto =
        strtoupper(
            trim(
                (string)$texto
            )
        );


    return str_replace(

        [
            'Á',
            'É',
            'Í',
            'Ó',
            'Ú',
            'Ü',
            'Ñ'
        ],

        [
            'A',
            'E',
            'I',
            'O',
            'U',
            'U',
            'N'
        ],

        $texto
    );
}


function obtenerTextoExamenPDF($examen)
{
    if (!is_array($examen)) {

        return '';
    }







    $campos = [

        'nombre_cups',

        'cups_nombre',

        'nombre_procedimiento',

        'procedimiento_nombre',

        'nombre_examen',

        'examen_nombre',

        'procedimiento',

        'descripcion_procedimiento',

        'descripcion_cups',

        'nombre',

        'descripcion'

    ];


    $textos = [];


    foreach ($campos as $campo) {

        if (isset($examen[$campo])) {

            $valor =
                trim(
                    (string)$examen[$campo]
                );


            if ($valor !== '') {

                $textos[] =
                    $valor;
            }
        }
    }


    return implode(
        ' ',
        $textos
    );
}


function esExamenOrinaPDF($examen)
{
    $texto =
        normalizarTextoPDF(
            obtenerTextoExamenPDF(
                $examen
            )
        );


    if ($texto === '') {

        return false;
    }


    $indicadores = [

        'PARCIAL DE ORINA',

        'PARCIAL ORINA',

        'UROANALISIS',

        'EXAMEN DE ORINA',

        'EXAMEN ORINA',

        'ANALISIS DE ORINA',

        'ORINA COMPLETA',

        'ORINA SIMPLE',

        'SEDIMENTO URINARIO'

    ];


    foreach ($indicadores as $indicador) {

        if (
            strpos(
                $texto,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


function esExamenCoprologicoPDF($examen)
{
    $texto =
        normalizarTextoPDF(
            obtenerTextoExamenPDF(
                $examen
            )
        );


    if ($texto === '') {

        return false;
    }


    $indicadores = [

        'COPROLOGICO',

        'COPROPARASITARIO',

        'COPRO PARASITARIO',

        'MATERIA FECAL',

        'EXAMEN DE HECES',

        'EXAMEN HECES',

        'HECES',

        'FECAL',

        'COPRO'

    ];


    foreach ($indicadores as $indicador) {

        if (
            strpos(
                $texto,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


function esResultadoOrinaPDF(
    $resultado,
    $examenesPorId
) {

    $idExamen =
        obtenerIdExamenPDF(
            $resultado
        );


    if (
        $idExamen > 0
        &&
        isset(
            $examenesPorId[
                $idExamen
            ]
        )
    ) {

        return esExamenOrinaPDF(
            $examenesPorId[
                $idExamen
            ]
        );
    }


    $texto =
        normalizarTextoPDF(

            obtenerTipoNombrePDF(
                $resultado
            )
            . ' '
            . obtenerAreaPDF(
                $resultado
            )
            . ' '
            . obtenerParametroNombrePDF(
                $resultado
            )
        );


    $indicadores = [

        'PARCIAL DE ORINA',

        'PARCIAL ORINA',

        'UROANALISIS',

        'EXAMEN DE ORINA',

        'ANALISIS DE ORINA',

        'ORINA COMPLETA',

        'SEDIMENTO URINARIO',

        'TIRA REACTIVA'

    ];


    foreach ($indicadores as $indicador) {

        if (
            strpos(
                $texto,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


function esResultadoCoprologicoPDF(
    $resultado,
    $examenesPorId
) {

    $idExamen =
        obtenerIdExamenPDF(
            $resultado
        );


    if (
        $idExamen > 0
        &&
        isset(
            $examenesPorId[
                $idExamen
            ]
        )
    ) {

        $examenAsociado =
            $examenesPorId[
                $idExamen
            ];


        if (
            esExamenCoprologicoPDF(
                $examenAsociado
            )
        ) {

            return true;
        }


        if (
            obtenerTextoExamenPDF(
                $examenAsociado
            ) !== ''
        ) {

            return false;
        }
    }


    $texto =
        normalizarTextoPDF(

            obtenerTipoNombrePDF(
                $resultado
            )
            . ' '
            . obtenerAreaPDF(
                $resultado
            )
            . ' '
            . obtenerParametroNombrePDF(
                $resultado
            )
        );


    $indicadores = [

        'COPROLOGICO',

        'COPROPARASITARIO',

        'COPRO PARASITARIO',

        'MATERIA FECAL',

        'EXAMEN DE HECES',

        'EXAMEN HECES',

        'HECES',

        'FECAL'

    ];


    foreach ($indicadores as $indicador) {

        if (
            strpos(
                $texto,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


function mostrarValorPDF($valor)
{
    $valor =
        trim(
            (string)$valor
        );


    return $valor !== ''
        ? $valor
        : '—';
}


/*
 * =========================================================
 * RESULTADOS POR TIPO
 * =========================================================
 */

$gruposPDF = [];


if (
    !$porAutorizacion
    &&
    !empty($resultadosPorTipo)
    &&
    $usarResultadosPorTipo
) {

    foreach (
        $resultadosPorTipo as $tipo
    ) {

        $nombreTipo =
            trim(
                (string)(
                    $tipo['nombre']
                    ?? $tipo['tipo_nombre']
                    ?? ''
                )
            );


        $items =
            $tipo['resultados']
            ?? [];


        if ($nombreTipo === '') {

            $nombreTipo =
                'RESULTADOS';
        }


        if (!empty($items)) {

            $gruposPDF[
                $nombreTipo
            ] =
                $items;
        }
    }
}


if (
    !$porAutorizacion
    &&
    empty($gruposPDF)
    &&
    !empty($resultados)
) {

    $gruposPDF =
        agruparPorAreaPDF(
            $resultados
        );
}


/*
 * =========================================================
 * PROFESIONAL PARA AUTORIZACIÓN
 * =========================================================
 */

$profesionalAutorizacion = '';

$firmaAutorizacion = '';


if ($porAutorizacion) {

    foreach (
        $examenes as $examenProfesional
    ) {

        $profesionalTemporal =
            trim(
                (string)(
                    $examenProfesional[
                        'profesional'
                    ]
                    ?? ''
                )
            );


        $firmaTemporal =
            trim(
                (string)(
                    $examenProfesional[
                        'firma'
                    ]
                    ?? ''
                )
            );


        if (
            $profesionalTemporal !== ''
        ) {

            $profesionalAutorizacion =
                $profesionalTemporal;


            $firmaAutorizacion =
                $firmaTemporal;


            break;
        }
    }
}

/*
 * =========================================================
 * TODO EL TEXTO VISIBLE EN MAYÚSCULAS (CON TILDES)
 * =========================================================
 *
 * Se aplica sobre el HTML ya generado, justo antes de enviarlo.
 * Solo cambia el texto visible:
 *
 *  - No toca etiquetas, atributos, <style> ni <script>.
 *  - No toca la columna de unidades (mg/dL, g/dL, mmol/L...).
 *  - Los datos guardados en la base de datos NO se modifican.
 *
 * Para corregir una palabra que venga sin tilde desde la base
 * de datos, agréguela a $mapaTildes (en mayúsculas).
 */
if (!function_exists('mayusculasHtmlSalida')) {

    function mayusculasHtmlSalida($html)
    {
        $original = $html;

        $mapaTildes = [
            'MICROSCOPIA'   => 'MICROSCOPÍA',
            'MICROSCOPICO'  => 'MICROSCÓPICO',
            'MICROBIOLOGIA' => 'MICROBIOLOGÍA',
            'HEMATOLOGIA'   => 'HEMATOLOGÍA',
            'HEMATOLOGICO'  => 'HEMATOLÓGICO',
            'SEROLOGIA'     => 'SEROLOGÍA',
            'INMUNOLOGIA'   => 'INMUNOLOGÍA',
            'PARASITOLOGIA' => 'PARASITOLOGÍA',
            'BACTERIOLOGIA' => 'BACTERIOLOGÍA',
            'COPROLOGIA'    => 'COPROLOGÍA',
            'COPROLOGICO'   => 'COPROLÓGICO',
            'UROANALISIS'   => 'UROANÁLISIS',
            'ANALISIS'      => 'ANÁLISIS',
            'QUIMICA'       => 'QUÍMICA',
            'QUIMICO'       => 'QUÍMICO',
            'CITOQUIMICO'   => 'CITOQUÍMICO',
            'SANGUINEA'     => 'SANGUÍNEA',
            'REACCION'      => 'REACCIÓN',
            'COAGULACION'   => 'COAGULACIÓN',
            'PARAMETRO'     => 'PARÁMETRO',
            'METODO'        => 'MÉTODO',
            'FISICO'        => 'FÍSICO',
            'FISICA'        => 'FÍSICA',
        ];

        $patronTildes =
            '/(?<!\p{L})('
            . implode('|', array_keys($mapaTildes))
            . ')(?!\p{L})/u';

        $aMayusculas = function ($texto) use ($mapaTildes, $patronTildes) {

            if (function_exists('mb_strtoupper')) {

                $texto = mb_strtoupper($texto, 'UTF-8');

            } else {

                $texto = strtr(
                    strtoupper($texto),
                    [
                        'á' => 'Á', 'é' => 'É', 'í' => 'Í',
                        'ó' => 'Ó', 'ú' => 'Ú', 'ü' => 'Ü',
                        'ñ' => 'Ñ',
                    ]
                );
            }

            $resultado = preg_replace_callback(
                $patronTildes,
                function ($m) use ($mapaTildes) {
                    return $mapaTildes[$m[1]];
                },
                $texto
            );

            return $resultado !== null ? $resultado : $texto;
        };

        /*
         * Se separan <style> y <script> para no tocarlos.
         */
        $bloques = [];

        $html = preg_replace_callback(
            '#<(script|style)\b.*?</\1\s*>#is',
            function ($m) use (&$bloques) {
                $marca = '<!--BLOQUE_' . count($bloques) . '-->';
                $bloques[$marca] = $m[0];
                return $marca;
            },
            $html
        );

        if ($html === null) {
            return $original;
        }

        /*
         * Se separa HTML (etiquetas y comentarios) de texto visible.
         */
        $partes = preg_split(
            '/(<!--.*?-->|<[^>]+>)/s',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($partes === false) {
            return $original;
        }

        $enUnidad = false;
        $salida   = '';

        foreach ($partes as $i => $parte) {

            // Etiquetas y comentarios: se dejan igual.
            if ($i % 2 === 1) {

                if (
                    preg_match(
                        '/^<(td|th)\b[^>]*\bclass\s*=\s*["\'][^"\']*\bcol-unidad\b/i',
                        $parte
                    )
                ) {
                    $enUnidad = true;

                } elseif (preg_match('/^<\/(td|th)\s*>/i', $parte)) {

                    $enUnidad = false;
                }

                $salida .= $parte;
                continue;
            }

            if ($enUnidad || trim($parte) === '') {
                $salida .= $parte;
                continue;
            }

            // Texto visible: las entidades (&amp; &nbsp; ...) no se alteran.
            $trozos = preg_split(
                '/(&[a-zA-Z][a-zA-Z0-9]*;|&#[0-9]+;|&#[xX][0-9a-fA-F]+;)/',
                $parte,
                -1,
                PREG_SPLIT_DELIM_CAPTURE
            );

            foreach ($trozos as $k => $trozo) {

                if ($k % 2 === 1) {

                    // &aacute; &ntilde; ... -> &Aacute; &Ntilde; ...
                    $salida .= preg_replace_callback(
                        '/^&([a-z])(acute|grave|uml|tilde|circ);$/',
                        function ($m) {
                            return '&' . strtoupper($m[1]) . $m[2] . ';';
                        },
                        $trozo
                    );

                } else {

                    $salida .= $aMayusculas($trozo);
                }
            }
        }

        return strtr($salida, $bloques);
    }
}

ob_start('mayusculasHtmlSalida');

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>
    Resultados de laboratorio
</title>


<style>

@page {

    margin-top: 42mm;

    margin-right: 12mm;

    margin-bottom: 22mm;

    margin-left: 12mm;

}


body {

    font-family:
        DejaVu Sans,
        Arial,
        sans-serif;

    font-size: 8px;

    color: #222;

    margin: 0;

    padding: 0;

}


table {

    border-collapse:
        collapse;

}


/*
 * =========================================================
 * ENCABEZADO REPETIDO
 * =========================================================
 */

.encabezado {
    position: fixed;
    top: -31mm;
    left: 0;
    right: 0;
    width: 100%;
    height: 23mm;
    border-bottom: 1px solid #333;
    padding-bottom: 1px;
}

.contenedor {
    position: relative;
    top: -12mm;
}


.encabezado-tabla {

    width: 100%;

    table-layout:
        fixed;

}


.encabezado-tabla td {

    vertical-align:
        middle;

}


.logo-celda {

    width: 85px;

    text-align:
        left;

}


.logo {

    width: 70px;

    max-height: 24mm;

}


.titulo-celda {

    width: auto;

    text-align:
        center;

    vertical-align:
        middle;

}


.espacio-derecho {

    width: 85px;

    text-align:
        right;

}


.laboratorio {

    font-size: 14px;

    font-weight:
        bold;

    text-align:
        center;

    white-space:
        nowrap;

}


.nit {

    font-size: 9px;

    margin-top: 2px;

    text-align:
        center;

    white-space:
        nowrap;

}


.titulo-cabecera {

    font-size: 11px;

    font-weight:
        bold;

    margin-top: 5px;

    text-align:
        center;

    white-space:
        nowrap;

}


.titulo {

    width: 100%;

    text-align: center;

    border:
        1px solid #555;

    padding: 5px;

    margin-bottom: 8px;

    font-size: 11px;

    font-weight: bold;

}


.datos-paciente {

    width: 100%;

    border:
        1px solid #999;

    margin-bottom: 8px;

}


.datos-titulo {

    background:
        #eeeeee;

    border-bottom:
        1px solid #999;

    padding: 4px;

    font-weight: bold;

}


.datos-tabla {

    width: 100%;

    table-layout:
        fixed;

    border-collapse:
        collapse;

}


.datos-tabla tr {

    width: 100%;

}


.datos-tabla td {

    width: 50%;

    padding:
        4px 6px;

    vertical-align:
        top;

}


.datos-tabla td:first-child {

    border-right:
        1px solid #dddddd;

}


.dato-paciente {

    padding:
        3px 0;

    border-bottom:
        1px solid #eeeeee;
		 font-size: 9px;

}


.dato-paciente strong {

    font-weight:
        bold;
    white-space: nowrap;

}


.informacion-examen {

    width: 100%;

    margin-bottom: 8px;

}


.informacion-examen td {

    width: 50%;

    border:
        1px solid #aaa;

    padding: 4px;

    vertical-align:
        top;

}


.informacion-examen strong {

    display: block;

    font-size: 10px;

    margin-bottom: 2px;

}


.area {

    margin-top: 8px;

}


.area-titulo {

    background:
        #e8e8e8;

    border:
        1px solid #777;

    padding: 4px;

    font-weight: bold;

    margin-bottom: 3px;

}


.microscopia-subtitulo {

    background:
        #f3f3f3;

    border-left:
        2px solid #555;

    padding:
        3px 5px;

    font-weight:
        bold;

    margin-bottom:
        3px;

}


.tabla-resultados {

    width: 100%;

    table-layout:
        fixed;

    margin-bottom: 6px;
	font-size: 9px;

}





.tabla-resultados th {

    background:
        #eeeeee;

    border:
        1px solid #777;

    padding: 3px;

    font-size: 7px;

    text-align: left;

}


.tabla-resultados td {

    border:
        1px solid #aaa;

    padding: 3px;

    font-size: 7px;

    vertical-align:
        top;

    word-wrap:
        break-word;

}


.col-parametro {

    width: 24%;

}


.col-resultado {

    width: 18%;

}


.col-unidad {

    width: 12%;

}


.col-referencia {

    width: 28%;

}


.col-metodo {

    width: 18%;

}


.cups {

    border-top:
        1px solid #999;

    margin-top: 6px;

    padding-top: 4px;

}


/*
 * =========================================================
 * FIRMAS BACTERIÓLOGOS Y GERENTE
 * (mismo diseño que imprimir.php)
 * =========================================================
 */
.firmas-bacteriologas {
    width: 100%;
    margin-top: 30px;
    page-break-inside: avoid;
    break-inside: avoid;
    text-align: center;
}

.firmas-bacteriologas-tabla {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.firma-bacteriologa {
    padding: 0 8px;
    text-align: center;
    vertical-align: top;
    page-break-inside: avoid;
    break-inside: avoid;
}

.firma-bacteriologa-imagen {
    height: 42px;
    margin-bottom: 2px;
    text-align: center;
}

.firma-bacteriologa-linea {
    width: 175px;
    margin: 0 auto 3px auto;
    border-top: 1px solid #555;
}

.firma-bacteriologa-nombre {
    font-size: 8px;
    font-weight: 600;
    color: #222;
    line-height: 1.2;
}

.firma-bacteriologa-datos {
    font-size: 6.5px;
    color: #555;
    line-height: 1.2;
    margin-top: 1px;
}

.firma-bacteriologa-cargo {
    font-size: 6.5px;
    color: #555;
    line-height: 1.2;
    margin-top: 1px;
}

.gerente {
    width: 100%;
    margin-top: 20px;
    text-align: center;
    page-break-inside: avoid;
    break-inside: avoid;
}

.gerente-contenido {
    width: 230px;
    margin: 0 auto;
    text-align: center;
}

.gerente-firma-imagen {
    height: 42px;
    margin-bottom: 2px;
    text-align: center;
}

.gerente-firma-imagen img {
    display: block;
    max-width: 150px;
    max-height: 40px;
    margin: 0 auto;
}

.gerente-linea {
    width: 230px;
    margin: 0 auto 3px auto;
    border-top: 1px solid #555;
}

.gerente-nombre {
    font-size: 8px;
    font-weight: 600;
    color: #222;
    line-height: 1.2;
}

.gerente-datos {
    font-size: 6.5px;
    color: #555;
    line-height: 1.2;
    margin-top: 1px;
}

.gerente-cargo {
    font-size: 6.5px;
    color: #555;
    line-height: 1.2;
    margin-top: 1px;
}

.alerta {

    border:
        1px solid #999;

    padding: 8px;

    margin-top: 8px;

    text-align:
        center;

}


/*
 * =========================================================
 * PIE DE PÁGINA REPETIDO
 * =========================================================
 */


.pie {
    position: fixed;
    left: 0;
    right: 0;
    bottom: -21mm;
    width: 100%;
    height: 11mm;
    border-top: 1px solid #999;
    padding-top: 3px;
    text-align: center;
    font-size: 6px;
    color: #555;
}



.numero-pagina {

    margin-top: 2px;

    font-size: 6px;

}



/* =========================================================
   AJUSTE VISUAL: TABLAS SIN BORDES Y TITULOS AZUL CLARO
   Solo estilos; no modifica la lógica PHP ni los datos.
   ========================================================= */
.datos-paciente,
.datos-contenido,
.dato,
.dato-paciente,
.datos-tabla,
.datos-tabla tr,
.datos-tabla td,
.informacion-examen,
.informacion-examen tr,
.informacion-examen td {
    border: none !important;
    box-shadow: none !important;
}

.datos-paciente {
    border-radius: 0 !important;
    overflow: visible !important;
}

.datos-titulo,
.area-titulo,
.tabla-resultados thead th,
.tabla-resultados th {
    background: #DCEEFF !important;
    color: #174A7E !important;
    border: none !important;
    border-bottom: none !important;
    box-shadow: none !important;
}

.tabla-resultados {
    width: 100% !important;
    max-width: 100% !important;
    border: none !important;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    table-layout: fixed !important;
    box-shadow: none !important;
}

.tabla-resultados thead,
.tabla-resultados tbody,
.tabla-resultados tr,
.tabla-resultados th,
.tabla-resultados td,
.tabla-resultados tbody td {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}

.tabla-resultados thead th,
.tabla-resultados th {
    padding: 4px 3px !important;
    font-weight: 700 !important;
    vertical-align: middle;
}

.tabla-resultados tbody td {
    padding: 4px 3px !important;
    vertical-align: middle;
}

.microscopia-subtitulo {
    background: #EEF6FB !important;
    color: #174A7E !important;
    border: none !important;
    border-left: none !important;
    box-shadow: none !important;
}



/* =========================================================
   TODO EL TEXTO EN MAYÚSCULAS
   Solo visual (CSS): no modifica los datos guardados.
   La columna de unidades se deja tal cual (mg/dL, g/dL, etc.).
   ========================================================= */
body {
    text-transform: uppercase;
}

.col-unidad {
    text-transform: none;
}
</style>

</head>


<body>


<!-- =====================================================
     ENCABEZADO REPETIDO
===================================================== -->

<div class="encabezado">

    <table class="encabezado-tabla">

        <tr>

            <td class="logo-celda">

                <?php if ($logoBase64 !== ''): ?>

                    <img
                        src="<?= $logoBase64 ?>"
                        class="logo"
                        alt="Logo laboratorio"
                    >

                <?php endif; ?>

            </td>


            <td class="titulo-celda">

                <div class="laboratorio">

                    <?= e(
                        $nombreLaboratorio
                    ) ?>

                </div>


                <div class="nit">

                    <?= e(
                        $nitLaboratorio
                    ) ?>

                </div>


                <div class="titulo-cabecera">

                    RESULTADOS DE LABORATORIO

                </div>

            </td>


            <td class="espacio-derecho">

                &nbsp;

            </td>

        </tr>

    </table>

</div>


<div class="contenedor">


    <!-- =================================================
         INFORMACIÓN DEL PACIENTE
    ================================================= -->

    <div class="datos-paciente">

        <div class="datos-titulo">

            INFORMACIÓN DEL PACIENTE

        </div>


        <table class="datos-tabla">

            <tr>

                <td class="columna-paciente">


                    <div class="dato-paciente">

                        <strong>
                            Identificación:
                        </strong>

                        <?= e(
                            trim(
                                $tipoIdentificacion
                                . ' '
                                . $identificacion
                            )
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Nombres y Apellidos:
                        </strong>

                        <?= e(
                            $pacienteNombre !== ''
                                ? $pacienteNombre
                                : 'No registrado'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Sexo:
                        </strong>

                        <?= e(
                            $sexoPacienteTexto !== ''
                                ? $sexoPacienteTexto
                                : 'No registrado'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Dirección:
                        </strong>

                        <?= e(
                            $direccionPaciente !== ''
                                ? $direccionPaciente
                                : 'No registrada'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Tipo paciente:
                        </strong>

                        <?= e(
                            $tipoPacienteTexto !== ''
                                ? $tipoPacienteTexto
                                : 'No registrado'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Contrato:
                        </strong>

                        <?= e(
                            $contratoNombre !== ''
                                ? $contratoNombre
                                : 'No registrado'
                        ) ?>

                    </div>


                </td>


                <td class="columna-paciente">


                    <div class="dato-paciente">

                        <strong>
                            Autorización:
                        </strong>

                        <?= e(
                            $autorizacion !== ''
                                ? $autorizacion
                                : 'No registrada'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Edad:
                        </strong>

                        <?= e(
                            $edadPaciente !== ''
                                ? $edadPaciente . ' años'
                                : 'No registrada'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Teléfono:
                        </strong>

                        <?= e(
                            $telefonoPaciente !== ''
                                ? $telefonoPaciente
                                : 'No registrado'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            EPS:
                        </strong>

                        <?= e(
                            $epsPaciente !== ''
                                ? $epsPaciente
                                : 'No registrada'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Fecha resultado:
                        </strong>

                        <?= e(
                            $fechaMostrar !== ''
                                ? $fechaMostrar
                                : 'No registrada'
                        ) ?>

                    </div>


                    <div class="dato-paciente">

                        <strong>
                            Sede:
                        </strong>

                        <?= e(
                            $sedeNombre !== ''
                                ? $sedeNombre
                                : 'No registrada'
                        ) ?>

                    </div>


                </td>

            </tr>

        </table>

    </div>


    <?php if (!$porAutorizacion): ?>


        <table class="informacion-examen">

            <tr>

                <td>

                    <strong>
                        PROCEDIMIENTO
                    </strong>

                    <?= e(
                        $nombreCups !== ''
                            ? $nombreCups
                            : 'No registrado'
                    ) ?>

                </td>


                <td>

                    <strong>
                        CUPS
                    </strong>

                    <?= e(
                        $codigoCups !== ''
                            ? $codigoCups
                            : 'No registrado'
                    ) ?>

                </td>

            </tr>


            <tr>

                <td>

                    <?php if (
                        $fechaMuestra !== ''
                    ): ?>

                        <strong>
                            FECHA DE MUESTRA
                        </strong>

                        <?= e(
                            $fechaMuestra
                        ) ?>

                    <?php endif; ?>

                </td>


                <td>

                    <?php if (
                        $profesional !== ''
                    ): ?>

                        <strong>
                            PROFESIONAL
                        </strong>

                        <?= e(
                            $profesional
                        ) ?>

                    <?php endif; ?>

                </td>

            </tr>

        </table>


        <?php if (
            !empty($gruposPDF)
        ): ?>


            <?php foreach (
                $gruposPDF
                as $nombreGrupo =>
                $itemsPDF
            ): ?>


                <section class="area">


                    <div class="area-titulo">

                        <?= e(
                            $nombreGrupo
                        ) ?>

                    </div>


                    <table class="tabla-resultados">

                        <thead>

                            <tr>

                                <th class="col-parametro">

                                    PARÁMETRO

                                </th>


                                <th class="col-resultado">

                                    RESULTADO

                                </th>


                                <th class="col-unidad">

                                    UNIDADES

                                </th>


                                <th class="col-referencia">

                                    VALOR DE REFERENCIA

                                </th>


                                <th class="col-metodo">

                                    MÉTODO

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach (
                                $itemsPDF
                                as $resultado
                            ): ?>


                                <tr>

                                    <td>

                                        <?= e(
                                            obtenerParametroNombrePDF(
                                                $resultado
                                            )
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= e(
                                            $resultado[
                                                'resultado'
                                            ]
                                            ?? ''
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= e(
                                            mostrarValorPDF(
                                                $resultado[
                                                    'unidad'
                                                ]
                                                ?? ''
                                            )
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= e(
                                            mostrarValorPDF(
                                                $resultado[
                                                    'valor_referencia'
                                                ]
                                                ?? ''
                                            )
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= e(
                                            $resultado[
                                                'metodo'
                                            ]
                                            ?? ''
                                        ) ?>

                                    </td>

                                </tr>


                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </section>


            <?php endforeach; ?>


        <?php elseif (
            $resultadoPdf !== ''
        ): ?>


            <div class="alerta">

                Resultado disponible en archivo PDF.

            </div>


        <?php else: ?>


            <div class="alerta">

                No existen resultados registrados
                para este examen.

            </div>


        <?php endif; ?>


        <?php if (
            $codigoCups !== ''
            ||
            $nombreCups !== ''
        ): ?>


            <div class="cups">

                <strong>
                    CUPS:
                </strong>

                <?= e(
                    $codigoCups
                ) ?>


                <?php if (
                    $codigoCups !== ''
                    &&
                    $nombreCups !== ''
                ): ?>

                    -

                <?php endif; ?>


                <?= e(
                    $nombreCups
                ) ?>

            </div>


        <?php endif; ?>


        <?= firmasHtmlPDF(
    $bacteriologasResponsables,
    [
        'nombre'         => $gerenteNombre,
        'identificacion' => $gerenteIdentificacion,
        'cargo'          => $gerenteCargo,
        'firmaBase64'    => $gerenteFirmaBase64,
    ]
) ?>



    <?php else: ?>


        <?php if (
            !empty($examenes)
        ): ?>


            <?php if (
                !empty(
                    $resultadosPorAreaAutorizacion
                )
            ): ?>


                <?php foreach (
                    $resultadosPorAreaAutorizacion
                    as $areaAutorizacion =>
                    $resultadosAreaAutorizacion
                ): ?>


                    <?php

                    $resultadosNormales =
                        [];

                    $resultadosOrina =
                        [];

                    $resultadosCoprologico =
                        [];


                    foreach (
                        $resultadosAreaAutorizacion
                        as $resultadoAutorizacion
                    ) {


                        if (
                            esResultadoOrinaPDF(
                                $resultadoAutorizacion,
                                $examenesPorId
                            )
                        ) {

                            $resultadosOrina[] =
                                $resultadoAutorizacion;

                            continue;
                        }


                        if (
                            esResultadoCoprologicoPDF(
                                $resultadoAutorizacion,
                                $examenesPorId
                            )
                        ) {

                            $resultadosCoprologico[] =
                                $resultadoAutorizacion;

                            continue;
                        }


                        $resultadosNormales[] =
                            $resultadoAutorizacion;
                    }

                    ?>


                    <?php if (
                        !empty(
                            $resultadosNormales
                        )
                    ): ?>


                        <section class="area">


                            <div class="area-titulo">

                                <?= e(
                                    $areaAutorizacion
                                ) ?>

                            </div>


                            <table class="tabla-resultados">

                                <thead>

                                    <tr>

                                        <th class="col-parametro">

                                            PARÁMETRO

                                        </th>


                                        <th class="col-resultado">

                                            RESULTADO

                                        </th>


                                        <th class="col-unidad">

                                            UNIDADES

                                        </th>


                                        <th class="col-referencia">

                                            VALOR DE REFERENCIA

                                        </th>


                                        <th class="col-metodo">

                                            MÉTODO

                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach (
                                        $resultadosNormales
                                        as $resultadoAutorizacion
                                    ): ?>


                                        <tr>

                                            <td>

                                                <?= e(
                                                    obtenerParametroNombrePDF(
                                                        $resultadoAutorizacion
                                                    )
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'resultado'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'unidad')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'valor_referencia')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'metodo'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>

                                        </tr>


                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </section>


                    <?php endif; ?>


                    <?php if (
                        !empty(
                            $resultadosCoprologico
                        )
                    ): ?>


                        <section class="area">


                            <div class="area-titulo">

                                MICROSCOPÍA

                            </div>


                            <div class="microscopia-subtitulo">

                                COPROLÓGICO

                            </div>


                            <table class="tabla-resultados">

                                <thead>

                                    <tr>

                                        <th class="col-parametro">

                                            PARÁMETRO

                                        </th>


                                        <th class="col-resultado">

                                            RESULTADO

                                        </th>


                                        <th class="col-unidad">

                                            UNIDADES

                                        </th>


                                        <th class="col-referencia">

                                            VALOR DE REFERENCIA

                                        </th>


                                        <th class="col-metodo">

                                            MÉTODO

                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach (
                                        $resultadosCoprologico
                                        as $resultadoAutorizacion
                                    ): ?>


                                        <tr>

                                            <td>

                                                <?= e(
                                                    obtenerParametroNombrePDF(
                                                        $resultadoAutorizacion
                                                    )
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'resultado'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'unidad')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'valor_referencia')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'metodo'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>

                                        </tr>


                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </section>


                    <?php endif; ?>


                    <?php if (
                        !empty(
                            $resultadosOrina
                        )
                    ): ?>


                        <section class="area">


                            <div class="area-titulo">

                                MICROSCOPÍA

                            </div>


                            <div class="microscopia-subtitulo">

                                PARCIAL DE ORINA
                                (UROANÁLISIS)

                            </div>


                            <table class="tabla-resultados">

                                <thead>

                                    <tr>

                                        <th class="col-parametro">

                                            PARÁMETRO

                                        </th>


                                        <th class="col-resultado">

                                            RESULTADO

                                        </th>


                                        <th class="col-unidad">

                                            UNIDADES

                                        </th>


                                        <th class="col-referencia">

                                            VALOR DE REFERENCIA

                                        </th>


                                        <th class="col-metodo">

                                            MÉTODO

                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <?php foreach (
                                        $resultadosOrina
                                        as $resultadoAutorizacion
                                    ): ?>


                                        <tr>

                                            <td>

                                                <?= e(
                                                    obtenerParametroNombrePDF(
                                                        $resultadoAutorizacion
                                                    )
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'resultado'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'unidad')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    mostrarDatoAutorizacionPDF($resultadoAutorizacion, 'valor_referencia')
                                                ) ?>

                                            </td>


                                            <td>

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'metodo'
                                                    ]
                                                    ??
                                                    ''
                                                ) ?>

                                            </td>

                                        </tr>


                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </section>


                    <?php endif; ?>


                <?php endforeach; ?>


            <?php else: ?>


                <div class="alerta">

                    No existen resultados registrados
                    para esta autorización.

                </div>


            <?php endif; ?>


            <?= firmasHtmlPDF(
    $bacteriologasResponsables,
    [
        'nombre'         => $gerenteNombre,
        'identificacion' => $gerenteIdentificacion,
        'cargo'          => $gerenteCargo,
        'firmaBase64'    => $gerenteFirmaBase64,
    ]
) ?>



        <?php else: ?>


            <div class="alerta">

                No existen exámenes completos
                para esta autorización.

            </div>


        <?php endif; ?>


    <?php endif; ?>


</div>


<!-- =====================================================
     PIE DE PÁGINA REPETIDO
===================================================== -->

<div class="pie">

    Documento generado por el sistema de laboratorio...

    <br>

    <?= e(
        $nombreLaboratorio
    ) ?>

    &nbsp; | &nbsp;

    <?= e(
        $nitLaboratorio
    ) ?>


    <div class="numero-pagina">

        Página
        <span class="page-number"></span>

    </div>

</div>


<script type="text/php">

if (isset($pdf)) {

    $font = $fontMetrics->getFont(
        "DejaVu Sans",
        "normal"
    );

    $size = 6;

    $text = "Página {PAGE_NUM} de {PAGE_COUNT}";

    $width = $pdf->get_width();

    $textWidth =
        $fontMetrics->getTextWidth(
            $text,
            $font,
            $size
        );

    $x =
        ($width - $textWidth) / 2;

    $y =
        $pdf->get_height() - 22;

    $pdf->page_text(
        $x,
        $y,
        $text,
        $font,
        $size,
        array(85, 85, 85)
    );
}

</script>


</body>

</html>
<?php
if (ob_get_level() > 0) {
    ob_end_flush();
}