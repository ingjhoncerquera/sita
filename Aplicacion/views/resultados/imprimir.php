<?php

/*
 * =========================================================
 * VALORES SEGUROS DEL MODO DE IMPRESIÓN
 * =========================================================
 *
 * En impresión individual el controlador no siempre envía
 * $porAutorizacion. Por eso el modo individual es el valor
 * predeterminado. En impresión por autorización, si el
 * controlador sí lo envía como true, se conserva.
 *
 * Además, la consulta básica de algunos flujos no trae todos
 * los datos necesarios para el informe. Si falta información
 * ampliada y tenemos id_examen, se obtiene la versión completa
 * desde ResultadoModel::obtenerResultadoParaImprimir().
 *
 * =========================================================
 */

$porAutorizacion =
    isset($porAutorizacion)
        ? (bool)$porAutorizacion
        : false;

$examen =
    is_array($examen ?? null)
        ? $examen
        : [];

$resultados =
    is_array($resultados ?? null)
        ? $resultados
        : [];

$examenes =
    is_array($examenes ?? null)
        ? $examenes
        : [];


/*
 * =========================================================
 * COMPLETAR DATOS DEL EXAMEN PARA IMPRESIÓN INDIVIDUAL
 * =========================================================
 */

if (!$porAutorizacion && !empty($examen)) {

    $idExamenImpresion =
        (int)(
            $examen['id_examen']
            ?? $examen['examenId']
            ?? 0
        );


    $camposCompletosRequeridos = [
        'identificacion',
        'fecha_nacimiento',
        'sexo',
        'telefono',
        'direccion',
        'tipo_paciente',
        'eps_nombre',
        'contrato_nombre',
        'nombre_cups',
        'codigo_cups',
        'sede_nombre'
    ];


    $faltanDatosCompletos = false;


    foreach ($camposCompletosRequeridos as $campoCompleto) {

        if (
            !array_key_exists($campoCompleto, $examen)
            ||
            trim((string)($examen[$campoCompleto] ?? '')) === ''
        ) {

            $faltanDatosCompletos = true;

            break;
        }
    }


    if ($idExamenImpresion > 0 && $faltanDatosCompletos) {

        try {

            require_once __DIR__ . '/../../models/ResultadoModel.php';

            $modeloResultadoImpresion =
                new ResultadoModel();

            $examenCompletoImpresion =
                $modeloResultadoImpresion
                    ->obtenerResultadoParaImprimir(
                        $idExamenImpresion
                    );


            if (
                is_array($examenCompletoImpresion)
                &&
                !empty($examenCompletoImpresion)
            ) {

                $examen =
                    array_merge(
                        $examen,
                        $examenCompletoImpresion
                    );
            }

        } catch (Throwable $e) {

            /*
             * La impresión no debe detenerse si la consulta
             * ampliada no está disponible. Se conserva la
             * información que ya haya entregado el controlador.
             */
        }
    }
}


$resultadosPorExamen = [];


if (
    $porAutorizacion
    &&
    !empty($resultados)
) {

    foreach (
        $resultados as $resultado
    ) {

        $idExamenResultado =
            (int)(
                $resultado['id_examen']
                ?? $resultado['examenId']
                ?? 0
            );


        if (
            $idExamenResultado <= 0
        ) {

            continue;
        }


        if (
            !isset(
                $resultadosPorExamen[
                    $idExamenResultado
                ]
            )
        ) {

            $resultadosPorExamen[
                $idExamenResultado
            ] = [];
        }


        $resultadosPorExamen[
            $idExamenResultado
        ][] =
            $resultado;
    }
}


/*
 * =========================================================
 * MAPA DE EXÁMENES POR ID
 * =========================================================
 *
 * IMPORTANTE:
 *
 * En impresión por autorización los resultados vienen
 * consolidados. Por eso debemos saber a qué examen pertenece
 * cada resultado.
 *
 * Esto evita clasificar como MICROSCOPIA resultados de:
 *
 * - GLICEMIA
 * - TIEMPO PARCIAL DE TROMBOPLASTINA
 * - TIEMPO DE PROTROMBINA
 * - INR
 * - PRUEBA DE EMBARAZO
 * - Otros exámenes
 *
 * aunque tengan un tipo_parametroId entre 1 y 7.
 *
 * =========================================================
 */

$examenesPorId = [];


if (
    !empty($examenes)
) {

    foreach (
        $examenes as $examenItem
    ) {

        $idExamenItem =
            (int)(
                $examenItem['id_examen']
                ?? $examenItem['examenId']
                ?? $examenItem['examen_id']
                ?? $examenItem['idExamen']
                ?? 0
            );


        if (
            $idExamenItem > 0
        ) {

            $examenesPorId[
                $idExamenItem
            ] =
                $examenItem;
        }
    }
}


/*
 * =========================================================
 * SI ES IMPRESIÓN INDIVIDUAL
 * CREAR MAPA DEL EXAMEN ACTUAL
 * =========================================================
 *
 * Esto permite utilizar exactamente la misma lógica de
 * clasificación para:
 *
 * - Impresión individual
 * - Impresión por autorización
 *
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


    if (
        $idExamenActual > 0
    ) {

        $examenesPorId[
            $idExamenActual
        ] =
            $examen;
    }
}


/*
 * =========================================================
 * AGRUPACIÓN GLOBAL POR ÁREA PARA AUTORIZACIÓN
 * =========================================================
 */

$resultadosPorAreaAutorizacion = [];


if (
    $porAutorizacion
    &&
    !empty($resultados)
) {

    foreach (
        $resultados as $resultado
    ) {

        $area =
            trim(
                (string)(
                    $resultado[
                        'area_nombre'
                    ] ?? ''
                )
            );


        if (
            $area === ''
        ) {

            $area =
                'OTROS RESULTADOS';
        }


        if (
            !isset(
                $resultadosPorAreaAutorizacion[
                    $area
                ]
            )
        ) {

            $resultadosPorAreaAutorizacion[
                $area
            ] = [];
        }


        $resultadosPorAreaAutorizacion[
            $area
        ][] =
            $resultado;
    }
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
function mostrarDatoAutorizacionVista(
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

    return mostrarValorResultadoVista(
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
 * VALORES DEL EXAMEN
 * =========================================================
 */

$pacienteNombre = trim(
    (string)($examen['paciente_nombre'] ?? '')
);

$identificacion = trim(
    (string)($examen['identificacion'] ?? '')
);

$tipoIdentificacion = trim(
    (string)($examen['tipo_identificacion'] ?? '')
);


/*
 * =========================================================
 * DATOS ADICIONALES DEL PACIENTE
 * =========================================================
 */

$fechaNacimiento = trim(
    (string)($examen['fecha_nacimiento'] ?? '')
);

$sexoPaciente = trim(
    (string)($examen['sexo'] ?? '')
);

$telefonoPaciente = trim(
    (string)($examen['telefono'] ?? '')
);

$direccionPaciente = trim(
    (string)($examen['direccion'] ?? '')
);

$tipoPaciente = trim(
    (string)($examen['tipo_paciente'] ?? '')
);

$epsPaciente = trim(
    (string)($examen['eps_nombre'] ?? '')
);


/*
 * =========================================================
 * CONVERTIR SEXO A TEXTO
 * =========================================================
 */

$sexoPacienteTexto = '';


switch (
    strtoupper(
        $sexoPaciente
    )
) {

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
 * CONVERTIR TIPO DE PACIENTE A TEXTO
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
    $tiposPaciente[
        $tipoPaciente
    ]
    ?? $tipoPaciente;


/*
 * =========================================================
 * CALCULAR EDAD DEL PACIENTE
 * =========================================================
 */

$edadPaciente = '';


if (
    $fechaNacimiento !== ''
) {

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


$autorizacion = trim(
    (string)(
        $porAutorizacion
            ? $autorizacionInforme
            : ($examen['autorizacion'] ?? '')
    )
);

$contratoNombre = trim(
    (string)($examen['contrato_nombre'] ?? '')
);

$nombreCups = trim(
    (string)($examen['nombre_cups'] ?? '')
);

$codigoCups = trim(
    (string)($examen['codigo_cups'] ?? '')
);

$fechaMuestra = trim(
    (string)($examen['fecha_muestra'] ?? '')
);

$fechaResultado = trim(
    (string)($examen['fecha_resultado'] ?? '')
);

$fechaFactura = trim(
    (string)($examen['fecha_factura'] ?? '')
);

$profesional = trim(
    (string)($examen['profesional'] ?? '')
);

$firma = trim(
    (string)($examen['firma'] ?? '')
);

$sedeNombre = trim(
    (string)($examen['sede_nombre'] ?? '')
);

$resultadoPdf = trim(
    (string)($examen['resultado_pdf'] ?? '')
);


/*
 * =========================================================
 * FECHA PARA MOSTRAR
 * =========================================================
 */

$fechaMostrar = '';

if ($fechaResultado !== '') {

    $timestamp = strtotime($fechaResultado);

    if ($timestamp !== false) {

        $fechaMostrar = date(
            'd-m-Y H:i:s',
            $timestamp
        );

    } else {

        $fechaMostrar = $fechaResultado;
    }

} elseif ($fechaMuestra !== '') {

    $timestamp = strtotime($fechaMuestra);

    if ($timestamp !== false) {

        $fechaMostrar = date(
            'd-m-Y H:i:s',
            $timestamp
        );

    } else {

        $fechaMostrar = $fechaMuestra;
    }

} elseif ($fechaFactura !== '') {

    $timestamp = strtotime($fechaFactura);

    if ($timestamp !== false) {

        $fechaMostrar = date(
            'd-m-Y H:i:s',
            $timestamp
        );

    } else {

        $fechaMostrar = $fechaFactura;
    }
}


/*
 * =========================================================
 * FUNCIÓN PARA FORMATEAR FECHAS
 * =========================================================
 */

function formatearFechaResultado(
    $fechaResultado,
    $fechaMuestra = '',
    $fechaFactura = ''
) {

    $fechaMostrar = '';


    if (
        trim((string)$fechaResultado) !== ''
    ) {

        $timestamp =
            strtotime(
                $fechaResultado
            );


        if (
            $timestamp !== false
        ) {

            $fechaMostrar =
                date(
                    'd-m-Y H:i:s',
                    $timestamp
                );

        } else {

            $fechaMostrar =
                $fechaResultado;
        }


    } elseif (
        trim((string)$fechaMuestra) !== ''
    ) {

        $timestamp =
            strtotime(
                $fechaMuestra
            );


        if (
            $timestamp !== false
        ) {

            $fechaMostrar =
                date(
                    'd-m-Y H:i:s',
                    $timestamp
                );

        } else {

            $fechaMostrar =
                $fechaMuestra;
        }


    } elseif (
        trim((string)$fechaFactura) !== ''
    ) {

        $timestamp =
            strtotime(
                $fechaFactura
            );


        if (
            $timestamp !== false
        ) {

            $fechaMostrar =
                date(
                    'd-m-Y H:i:s',
                    $timestamp
                );

        } else {

            $fechaMostrar =
                $fechaFactura;
        }
    }


    return $fechaMostrar;
}


/*
 * =========================================================
 * PARA AUTORIZACIÓN:
 * OBTENER LA FECHA MÁS REPRESENTATIVA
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

        $fechaResultadoAutorizacion =
            trim(
                (string)(
                    $examenFecha[
                        'fecha_resultado'
                    ] ?? ''
                )
            );


        $fechaMuestraAutorizacion =
            trim(
                (string)(
                    $examenFecha[
                        'fecha_muestra'
                    ] ?? ''
                )
            );


        $fechaFacturaAutorizacion =
            trim(
                (string)(
                    $examenFecha[
                        'fecha_factura'
                    ] ?? ''
                )
            );


        $fechaTemporal =
            formatearFechaResultado(
                $fechaResultadoAutorizacion,
                $fechaMuestraAutorizacion,
                $fechaFacturaAutorizacion
            );


        if (
            $fechaTemporal !== ''
        ) {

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
 * FIRMAS DE BACTERIÓLOGAS Y GERENTE
 * =========================================================
 */

$gerenteNombre = '';
$gerenteTipoIdentificacion = '';
$gerenteIdentificacion = '';
$gerenteCargo = '';
$gerenteFirma = '';

$bacteriologa1Nombre = 'Carmen Everlides Mejía Pinedo';
$bacteriologa1TipoIdentificacion = '';
$bacteriologa1Identificacion = '40847919';
$bacteriologa1Cargo = 'Bacteriólogo(a)';
$bacteriologa1Area = 'Área: Microscopía-Hematología-Microbiología';
$bacteriologa1Firma = '';

$bacteriologa2Nombre = 'Claudia Lorena Ballesteros';
$bacteriologa2TipoIdentificacion = '';
$bacteriologa2Identificacion = '1117496664';
$bacteriologa2Cargo = 'Bacteriólogo(a)';
$bacteriologa2Area = 'Área: Química-Inmunología-Pruebas Especiales';
$bacteriologa2Firma = '';


/*
 * =========================================================
 * CONSULTAR FIRMAS EN USUARIOS
 * =========================================================
 */

try {

    $databaseFirmas =
        new Database();

    $conexionFirmas =
        $databaseFirmas->conectar();


    /*
     * -----------------------------------------------------
     * GERENTE
     * -----------------------------------------------------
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
          AND LOWER(TRIM(cargo)) LIKE '%gerente%'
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
        $datosGerente
    ) {

        $gerenteNombre =
            trim(
                (string)(
                    $datosGerente['nombre']
                    ?? ''
                )
            );

        $gerenteTipoIdentificacion =
            trim(
                (string)(
                    $datosGerente['tipo_identificacion']
                    ?? ''
                )
            );

        $gerenteIdentificacion =
            trim(
                (string)(
                    $datosGerente['identificacion']
                    ?? ''
                )
            );

        $gerenteCargo =
            trim(
                (string)(
                    $datosGerente['cargo']
                    ?? ''
                )
            );

        $gerenteFirma =
            trim(
                (string)(
                    $datosGerente['firma']
                    ?? ''
                )
            );
    }


    /*
     * -----------------------------------------------------
     * BACTERIÓLOGA CARMEN
     * -----------------------------------------------------
     */

    $sqlBacteriologa1 = "
        SELECT
            id_usuario,
            tipo_identificacion,
            identificacion,
            nombre,
            cargo,
            firma
        FROM usuarios
        WHERE estado = 'Activo'
          AND identificacion = '40847919'
        LIMIT 1
    ";


    $stmtBacteriologa1 =
        $conexionFirmas->prepare(
            $sqlBacteriologa1
        );

    $stmtBacteriologa1->execute();


    $datosBacteriologa1 =
        $stmtBacteriologa1->fetch(
            PDO::FETCH_ASSOC
        );


    if (
        $datosBacteriologa1
    ) {

        $bacteriologa1Nombre =
            trim(
                (string)(
                    $datosBacteriologa1['nombre']
                    ?? $bacteriologa1Nombre
                )
            );

        $bacteriologa1TipoIdentificacion =
            trim(
                (string)(
                    $datosBacteriologa1[
                        'tipo_identificacion'
                    ]
                    ?? ''
                )
            );

        $bacteriologa1Identificacion =
            trim(
                (string)(
                    $datosBacteriologa1[
                        'identificacion'
                    ]
                    ?? $bacteriologa1Identificacion
                )
            );

        $bacteriologa1Cargo =
            trim(
                (string)(
                    $datosBacteriologa1['cargo']
                    ?? $bacteriologa1Cargo
                )
            );

        $bacteriologa1Firma =
            trim(
                (string)(
                    $datosBacteriologa1['firma']
                    ?? ''
                )
            );
    }


    /*
     * -----------------------------------------------------
     * BACTERIÓLOGA CLAUDIA
     * -----------------------------------------------------
     */

    $sqlBacteriologa2 = "
        SELECT
            id_usuario,
            tipo_identificacion,
            identificacion,
            nombre,
            cargo,
            firma
        FROM usuarios
        WHERE estado = 'Activo'
          AND identificacion = '1117496664'
        LIMIT 1
    ";


    $stmtBacteriologa2 =
        $conexionFirmas->prepare(
            $sqlBacteriologa2
        );

    $stmtBacteriologa2->execute();


    $datosBacteriologa2 =
        $stmtBacteriologa2->fetch(
            PDO::FETCH_ASSOC
        );


    if (
        $datosBacteriologa2
    ) {

        $bacteriologa2Nombre =
            trim(
                (string)(
                    $datosBacteriologa2['nombre']
                    ?? $bacteriologa2Nombre
                )
            );

        $bacteriologa2TipoIdentificacion =
            trim(
                (string)(
                    $datosBacteriologa2[
                        'tipo_identificacion'
                    ]
                    ?? ''
                )
            );

        $bacteriologa2Identificacion =
            trim(
                (string)(
                    $datosBacteriologa2[
                        'identificacion'
                    ]
                    ?? $bacteriologa2Identificacion
                )
            );

        $bacteriologa2Cargo =
            trim(
                (string)(
                    $datosBacteriologa2['cargo']
                    ?? $bacteriologa2Cargo
                )
            );

        $bacteriologa2Firma =
            trim(
                (string)(
                    $datosBacteriologa2['firma']
                    ?? ''
                )
            );
    }


} catch (
    Throwable $e
) {

    /*
     * Las firmas no deben impedir
     * la impresión del resultado.
     */
}


/*
 * =========================================================
 * CONVERTIR FIRMA A BASE64
 * =========================================================
 */

function convertirFirmaBase64Imprimir(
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


$gerenteFirmaBase64 =
    convertirFirmaBase64Imprimir(
        $gerenteFirma
    );


$bacteriologa1FirmaBase64 =
    convertirFirmaBase64Imprimir(
        $bacteriologa1Firma
    );


$bacteriologa2FirmaBase64 =
    convertirFirmaBase64Imprimir(
        $bacteriologa2Firma
    );
/*
 * =========================================================
 * LOGO
 * =========================================================
 */

$logo = url(
    'public/img/logo.jpg'
);


/*
 * =========================================================
 * SEGURIDAD PARA AGRUPACIÓN POR TIPO
 * =========================================================
 */

$resultadosPorTipo =
    $resultadosPorTipo
    ?? [];

$usarResultadosPorTipo =
    $usarResultadosPorTipo
    ?? false;


/*
 * =========================================================
 * OBTENER ID DEL TIPO
 * =========================================================
 */

function obtenerTipoIdVista(
    $dato
) {

    if (
        !is_array($dato)
    ) {

        return 0;
    }


    $posiblesIds = [

        $dato[
            'tipo_parametroId'
        ] ?? null,

        $dato[
            'tipo_parametro_id'
        ] ?? null,

        $dato[
            'id_tipo_parametro'
        ] ?? null,

        $dato[
            'tipoId'
        ] ?? null,

        $dato[
            'tipo_id'
        ] ?? null,

        $dato[
            'id_tipo'
        ] ?? null,

        $dato[
            'tipo_parametro'
        ] ?? null
    ];


    foreach (
        $posiblesIds as $valor
    ) {

        if (
            $valor !== null
            &&
            $valor !== ''
            &&
            is_numeric($valor)
            &&
            (int)$valor > 0
        ) {

            return (int)$valor;
        }
    }


    return 0;
}


/*
 * =========================================================
 * OBTENER NOMBRE DEL TIPO
 * =========================================================
 */

function obtenerTipoNombreVista(
    $dato
) {

    if (
        !is_array($dato)
    ) {

        return '';
    }


    $posiblesNombres = [

        $dato[
            'tipo_parametro_nombre'
        ] ?? null,

        $dato[
            'tipo_nombre'
        ] ?? null,

        $dato[
            'nombre_tipo_parametro'
        ] ?? null,

        $dato[
            'tipo_parametro'
        ] ?? null,

        $dato[
            'nombre_tipo'
        ] ?? null,

        $dato[
            'tipo'
        ] ?? null
    ];


    foreach (
        $posiblesNombres as $valor
    ) {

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


/*
 * =========================================================
 * OBTENER NOMBRE DEL GRUPO
 * =========================================================
 */

function obtenerNombreGrupoTipoVista(
    $tipo
) {

    if (
        !is_array($tipo)
    ) {

        return '';
    }


    $nombre =
        trim(
            (string)(
                $tipo[
                    'nombre'
                ]
                ??
                $tipo[
                    'tipo_nombre'
                ]
                ??
                $tipo[
                    'tipo_parametro_nombre'
                ]
                ??
                ''
            )
        );


    return $nombre;
}


/*
 * =========================================================
 * NORMALIZAR TEXTO
 * =========================================================
 */

function normalizarTextoVista(
    $texto
) {

    $texto =
        strtoupper(
            trim(
                (string)$texto
            )
        );


    $texto =
        str_replace(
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


    return $texto;
}


/*
 * =========================================================
 * OBTENER ÁREA
 * =========================================================
 */

function obtenerAreaVista(
    $resultado
) {

    if (
        !is_array($resultado)
    ) {

        return '';
    }


    return trim(
        (string)(
            $resultado[
                'area_nombre'
            ]
            ??
            $resultado[
                'area'
            ]
            ??
            $resultado[
                'nombre_area'
            ]
            ??
            ''
        )
    );
}


/*
 * =========================================================
 * OBTENER NOMBRE DEL PARÁMETRO
 * =========================================================
 */

function obtenerParametroNombreVista(
    $resultado
) {

    if (
        !is_array($resultado)
    ) {

        return '';
    }


    return trim(
        (string)(
            $resultado[
                'parametro_nombre'
            ]
            ??
            $resultado[
                'nombre_parametro'
            ]
            ??
            $resultado[
                'parametro'
            ]
            ??
            ''
        )
    );
}


/*
 * =========================================================
 * OBTENER ID DEL EXAMEN DE UN RESULTADO
 * =========================================================
 */

function obtenerIdExamenResultadoVista(
    $resultado
) {

    if (
        !is_array($resultado)
    ) {

        return 0;
    }


    $posiblesIds = [

        $resultado[
            'id_examen'
        ] ?? null,

        $resultado[
            'examenId'
        ] ?? null,

        $resultado[
            'examen_id'
        ] ?? null,

        $resultado[
            'idExamen'
        ] ?? null
    ];


    foreach (
        $posiblesIds as $valor
    ) {

        if (
            $valor !== null
            &&
            $valor !== ''
            &&
            is_numeric($valor)
            &&
            (int)$valor > 0
        ) {

            return (int)$valor;
        }
    }


    return 0;
}


/*
 * =========================================================
 * OBTENER TEXTO DEL EXAMEN
 * =========================================================
 */

function obtenerTextoExamenVista(
    $examen
) {

    if (
        !is_array($examen)
    ) {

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


    foreach (
        $campos as $campo
    ) {

        if (
            isset(
                $examen[$campo]
            )
        ) {

            $valor =
                trim(
                    (string)$examen[$campo]
                );


            if (
                $valor !== ''
            ) {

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


/*
 * =========================================================
 * DETERMINAR SI EL EXAMEN ES PARCIAL DE ORINA
 * =========================================================
 */

function esExamenParcialOrinaVista(
    $examen
) {

    if (
        !is_array($examen)
    ) {

        return false;
    }


    $textoExamen =
        normalizarTextoVista(
            obtenerTextoExamenVista(
                $examen
            )
        );


    if (
        $textoExamen === ''
    ) {

        return false;
    }


    $indicadoresOrina = [

        'PARCIAL DE ORINA',

        'PARCIAL ORINA',

        'UROANALISIS',

        'UROANALISIS',

        'EXAMEN DE ORINA',

        'EXAMEN ORINA',

        'ANALISIS DE ORINA',

        'ANALISIS ORINA',

        'ORINA COMPLETA',

        'ORINA SIMPLE',

        'URINARIO'
    ];


    foreach (
        $indicadoresOrina as $indicador
    ) {

        if (
            strpos(
                $textoExamen,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


/*
 * =========================================================
 * DETERMINAR SI EL EXAMEN ES COPROLÓGICO
 * =========================================================
 */

function esExamenCoprologicoVista(
    $examen
) {

    if (
        !is_array($examen)
    ) {

        return false;
    }


    $textoExamen =
        normalizarTextoVista(
            obtenerTextoExamenVista(
                $examen
            )
        );


    if (
        $textoExamen === ''
    ) {

        return false;
    }


    $indicadoresCoprologico = [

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


    foreach (
        $indicadoresCoprologico as $indicador
    ) {

        if (
            strpos(
                $textoExamen,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


/*
 * =========================================================
 * DETERMINAR SI UN RESULTADO PERTENECE A PARCIAL DE ORINA
 * =========================================================
 */

function esResultadoParcialOrinaVista(
    $resultado,
    $examenesPorId = []
) {

    if (
        !is_array($resultado)
    ) {

        return false;
    }


    $idExamen =
        obtenerIdExamenResultadoVista(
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
            esExamenParcialOrinaVista(
                $examenAsociado
            )
        ) {

            return true;
        }


        return false;
    }


    $tipoNombre =
        obtenerTipoNombreVista(
            $resultado
        );


    $parametro =
        obtenerParametroNombreVista(
            $resultado
        );


    $texto =
        normalizarTextoVista(
            $tipoNombre
            . ' '
            . $parametro
        );


    $indicadoresFuertes = [

        'PARCIAL DE ORINA',

        'PARCIAL ORINA',

        'UROANALISIS',

        'EXAMEN DE ORINA',

        'ANALISIS DE ORINA',

        'ORINA COMPLETA',

        'SEDIMENTO URINARIO',

        'TIRA REACTIVA'
    ];


    foreach (
        $indicadoresFuertes as $indicador
    ) {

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


/*
 * =========================================================
 * DETERMINAR SI UN RESULTADO PERTENECE A COPROLÓGICO
 * =========================================================
 */

function esResultadoCoprologicoVista(
    $resultado,
    $examenesPorId = []
) {

    if (
        !is_array($resultado)
    ) {

        return false;
    }


    $idExamen =
        obtenerIdExamenResultadoVista(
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
            esExamenCoprologicoVista(
                $examenAsociado
            )
        ) {

            return true;
        }


        if (
            esExamenParcialOrinaVista(
                $examenAsociado
            )
        ) {

            return false;
        }


        $textoExamenAsociado =
            normalizarTextoVista(
                obtenerTextoExamenVista(
                    $examenAsociado
                )
            );


        if (
            $textoExamenAsociado !== ''
        ) {

            return false;
        }
    }


    $tipoNombre =
        obtenerTipoNombreVista(
            $resultado
        );


    $parametro =
        obtenerParametroNombreVista(
            $resultado
        );


    $area =
        obtenerAreaVista(
            $resultado
        );


    $texto =
        normalizarTextoVista(
            $tipoNombre
            . ' '
            . $area
            . ' '
            . $parametro
        );


    $indicadoresFuertes = [

        'COPROLOGICO',

        'COPROPARASITARIO',

        'COPRO PARASITARIO',

        'MATERIA FECAL',

        'EXAMEN DE HECES',

        'EXAMEN HECES',

        'HECES',

        'FECAL'
    ];


    foreach (
        $indicadoresFuertes as $indicador
    ) {

        if (
            strpos(
                $texto,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    $parametroNormalizado =
        normalizarTextoVista(
            $parametro
        );


    $indicadoresParametroCoprologico = [

        'CONSISTENCIA',

        'QUISTE',

        'TROFOZOITO',

        'TROFOZOITOS',

        'ALMIDONES',

        'GRASAS',

        'AZUCARES REDUCTORES',

        'AZUCARES RESUCTORES',

        'FLORA BACTERIANA'
    ];


    foreach (
        $indicadoresParametroCoprologico
        as $indicador
    ) {

        if (
            strpos(
                $parametroNormalizado,
                $indicador
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


/*
 * =========================================================
 * RESPALDO DE AGRUPACIÓN POR TIPO
 * =========================================================
 */

if (
    !$porAutorizacion
    &&
    empty($resultadosPorTipo)
    &&
    !empty($resultados)
) {

    $resultadosPorTipo = [];


    foreach (
        $resultados as $resultado
    ) {

        $tipoId =
            obtenerTipoIdVista(
                $resultado
            );


        $tipoNombre =
            obtenerTipoNombreVista(
                $resultado
            );


        if (
            $tipoId <= 0
            &&
            $tipoNombre === ''
        ) {

            $areaResultado =
                obtenerAreaVista(
                    $resultado
                );


            if (
                $areaResultado !== ''
            ) {

                $tipoNombre =
                    $areaResultado;
            }
        }


        if (
            $tipoId <= 0
            &&
            $tipoNombre === ''
        ) {

            $tipoNombre =
                'OTROS RESULTADOS';
        }


        $claveTipo =
            $tipoId > 0
                ? $tipoId
                : md5(
                    normalizarTextoVista(
                        $tipoNombre
                    )
                );


        if (
            !isset(
                $resultadosPorTipo[
                    $claveTipo
                ]
            )
        ) {

            $resultadosPorTipo[
                $claveTipo
            ] = [

                'nombre' =>
                    $tipoNombre,

                'resultados' =>
                    []
            ];
        }


        if (
            $resultadosPorTipo[
                $claveTipo
            ]['nombre'] === ''
            &&
            $tipoNombre !== ''
        ) {

            $resultadosPorTipo[
                $claveTipo
            ]['nombre'] =
                $tipoNombre;
        }


        $resultadosPorTipo[
            $claveTipo
        ][
            'resultados'
        ][] =
            $resultado;
    }
}


/*
 * =========================================================
 * VERIFICAR AGRUPACIÓN COMPLETA
 * =========================================================
 */

$totalResultadosAgrupados = 0;


foreach (
    $resultadosPorTipo as $tipo
) {

    $totalResultadosAgrupados +=
        count(
            $tipo['resultados']
            ?? []
        );
}


if (
    !$porAutorizacion
) {

    $usarResultadosPorTipo =
        !empty($resultadosPorTipo)
        &&
        !empty($resultados)
        &&
        $totalResultadosAgrupados ===
        count($resultados);
}


/*
 * =========================================================
 * FUNCIÓN PARA AGRUPAR RESULTADOS POR TIPO
 * =========================================================
 */

function agruparResultadosPorTipoVista(
    $resultadosExamen
) {

    $grupos = [];


    foreach (
        $resultadosExamen as $resultado
    ) {

        $tipoId =
            obtenerTipoIdVista(
                $resultado
            );


        $tipoNombre =
            obtenerTipoNombreVista(
                $resultado
            );


        if (
            $tipoNombre === ''
            &&
            $tipoId === 1
        ) {

            $tipoNombre =
                'Aspecto Fisico';
        }


        if (
            $tipoNombre === ''
        ) {

            $areaResultado =
                obtenerAreaVista(
                    $resultado
                );


            if (
                $areaResultado !== ''
            ) {

                $tipoNombre =
                    $areaResultado;
            }
        }


        if (
            $tipoNombre === ''
        ) {

            $tipoNombre =
                'OTROS RESULTADOS';
        }


        $clave =
            $tipoId > 0
                ? $tipoId
                : md5(
                    normalizarTextoVista(
                        $tipoNombre
                    )
                );


        if (
            !isset(
                $grupos[$clave]
            )
        ) {

            $grupos[$clave] =
                [

                    'nombre' =>
                        $tipoNombre,

                    'resultados' =>
                        []
                ];
        }


        if (
            $grupos[
                $clave
            ]['nombre'] === ''
            &&
            $tipoNombre !== ''
        ) {

            $grupos[
                $clave
            ]['nombre'] =
                $tipoNombre;
        }


        $grupos[
            $clave
        ]['resultados'][] =
            $resultado;
    }


    return $grupos;
}


/*
 * =========================================================
 * FUNCIÓN PARA AGRUPAR RESULTADOS POR ÁREA
 * =========================================================
 */

function agruparResultadosPorAreaVista(
    $resultadosExamen
) {

    $grupos = [];


    foreach (
        $resultadosExamen as $resultado
    ) {

        $area =
            obtenerAreaVista(
                $resultado
            );


        if (
            $area === ''
        ) {

            $area =
                'OTROS RESULTADOS';
        }


        if (
            !isset(
                $grupos[$area]
            )
        ) {

            $grupos[$area] =
                [];
        }


        $grupos[$area][] =
            $resultado;
    }


    return $grupos;
}


/*
 * =========================================================
 * DETERMINAR SI UN TEXTO ES DE MICROSCOPIA
 * =========================================================
 */

function textoIndicaMicroscopiaVista(
    $texto
) {

    $textoNormalizado =
        normalizarTextoVista(
            $texto
        );


    if (
        $textoNormalizado === ''
    ) {

        return false;
    }


    $palabrasMicroscopia = [

        'MICROSC',

        'ASPECTO',

        'FISICO',

        'FISICA',

        'PARCIAL DE ORINA',

        'UROANALISIS',

        'QUIM',

        'SEDIMENTO',

        'MORFOLOG',

        'CELULAR',

        'ELEMENTOS FORMES',

        'EXAMEN MICROSCOPICO',

        'TIRA REACTIVA',

        'ORINA',

        'COPROLOGICO',

        'COPROPARASITARIO',

        'MATERIA FECAL',

        'EXAMEN DE HECES',

        'HECES'
    ];


    foreach (
        $palabrasMicroscopia as $palabra
    ) {

        if (
            strpos(
                $textoNormalizado,
                $palabra
            ) !== false
        ) {

            return true;
        }
    }


    return false;
}


/*
 * =========================================================
 * OBTENER SUBTÍTULO DE MICROSCOPIA
 * =========================================================
 */

function obtenerSubtituloMicroscopiaVista(
    $resultado,
    $examenesPorId = []
) {

    /*
     * =====================================================
     * COPROLÓGICO
     * =====================================================
     */

    if (
        esResultadoCoprologicoVista(
            $resultado,
            $examenesPorId
        )
    ) {

        return
            'COPROLÓGICO';
    }


    /*
     * =====================================================
     * PARCIAL DE ORINA
     * =====================================================
     */

    if (
        esResultadoParcialOrinaVista(
            $resultado,
            $examenesPorId
        )
    ) {

        $tipoId =
            obtenerTipoIdVista(
                $resultado
            );


        $tipoNombre =
            obtenerTipoNombreVista(
                $resultado
            );


        $area =
            obtenerAreaVista(
                $resultado
            );


        $parametro =
            obtenerParametroNombreVista(
                $resultado
            );


        $textoCompleto =
            normalizarTextoVista(
                $tipoNombre
                . ' '
                . $area
                . ' '
                . $parametro
            );


        if (
            $tipoId === 1
            ||
            $tipoId === 4
            ||
            strpos(
                $textoCompleto,
                'ASPECTO'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'FISICO'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'FISICA'
            ) !== false
        ) {

            return
                'PARCIAL DE ORINA (UROANÁLISIS)';
        }


        if (
            $tipoId === 2
            ||
            strpos(
                $textoCompleto,
                'QUIM'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'TIRA REACTIVA'
            ) !== false
        ) {

            return
                'ANÁLISIS QUÍMICO';
        }


        if (
            $tipoId === 3
            ||
            $tipoId === 5
            ||
            $tipoId === 6
            ||
            $tipoId === 7
            ||
            strpos(
                $textoCompleto,
                'SEDIMENTO'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'MICROSC'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'MORFOLOG'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'CELULAR'
            ) !== false
            ||
            strpos(
                $textoCompleto,
                'ELEMENTOS FORMES'
            ) !== false
        ) {

            return
                'SEDIMENTO URINARIO';
        }


        return
            'SEDIMENTO URINARIO';
    }


    /*
     * =====================================================
     * RESPALDO PARA IMPRESIÓN INDIVIDUAL
     * =====================================================
     */

    $tipoId =
        obtenerTipoIdVista(
            $resultado
        );


    $tipoNombre =
        obtenerTipoNombreVista(
            $resultado
        );


    $area =
        obtenerAreaVista(
            $resultado
        );


    $parametro =
        obtenerParametroNombreVista(
            $resultado
        );


    $textoCompleto =
        normalizarTextoVista(
            $tipoNombre
            . ' '
            . $area
            . ' '
            . $parametro
        );


    if (
        strpos(
            $textoCompleto,
            'ASPECTO'
        ) !== false
        ||
        strpos(
            $textoCompleto,
            'PARCIAL DE ORINA'
        ) !== false
        ||
        strpos(
            $textoCompleto,
            'UROANALISIS'
        ) !== false
    ) {

        return
            'PARCIAL DE ORINA (UROANÁLISIS)';
    }


    if (
        $tipoId === 2
        ||
        strpos(
            $textoCompleto,
            'QUIM'
        ) !== false
        ||
        strpos(
            $textoCompleto,
            'TIRA REACTIVA'
        ) !== false
    ) {

        return
            'ANÁLISIS QUÍMICO';
    }


    return
        'SEDIMENTO URINARIO';
}


/*
 * =========================================================
 * SABER SI UN TIPO PERTENECE A MICROSCOPIA
 * =========================================================
 */

function esTipoMicroscopiaVista(
    $tipo
) {

    if (
        !is_array($tipo)
    ) {

        return false;
    }


    $nombreGrupo =
        obtenerNombreGrupoTipoVista(
            $tipo
        );


    if (
        textoIndicaMicroscopiaVista(
            $nombreGrupo
        )
    ) {

        return true;
    }


    $tipoIdGrupo =
        obtenerTipoIdVista(
            $tipo
        );


    if (
        in_array(
            $tipoIdGrupo,
            [
                1,
                2,
                3,
                4,
                5,
                6,
                7
            ],
            true
        )
    ) {

        return true;
    }


    $resultadosTipo =
        $tipo[
            'resultados'
        ]
        ?? [];


    foreach (
        $resultadosTipo as $resultado
    ) {

        $tipoId =
            obtenerTipoIdVista(
                $resultado
            );


        $tipoNombre =
            obtenerTipoNombreVista(
                $resultado
            );


        $area =
            obtenerAreaVista(
                $resultado
            );


        $parametro =
            obtenerParametroNombreVista(
                $resultado
            );


        if (
            in_array(
                $tipoId,
                [
                    1,
                    2,
                    3,
                    4,
                    5,
                    6,
                    7
                ],
                true
            )
        ) {

            return true;
        }


        if (
            textoIndicaMicroscopiaVista(
                $tipoNombre
            )
        ) {

            return true;
        }


        if (
            textoIndicaMicroscopiaVista(
                $area
            )
        ) {

            return true;
        }


        if (
            textoIndicaMicroscopiaVista(
                $parametro
            )
        ) {

            return true;
        }
    }


    return false;
}


/*
 * =========================================================
 * DETERMINAR SI UN RESULTADO INDIVIDUAL ES MICROSCOPIA
 * =========================================================
 */

function esResultadoMicroscopiaVista(
    $resultado,
    $examenesPorId = []
) {

    if (
        !is_array($resultado)
    ) {

        return false;
    }


    if (
        !empty($examenesPorId)
    ) {

        if (
            esResultadoParcialOrinaVista(
                $resultado,
                $examenesPorId
            )
        ) {

            return true;
        }


        if (
            esResultadoCoprologicoVista(
                $resultado,
                $examenesPorId
            )
        ) {

            return true;
        }


        return false;
    }


    $tipoId =
        obtenerTipoIdVista(
            $resultado
        );


    if (
        in_array(
            $tipoId,
            [
                1,
                2,
                3,
                4,
                5,
                6,
                7
            ],
            true
        )
    ) {

        return true;
    }


    $tipoNombre =
        obtenerTipoNombreVista(
            $resultado
        );


    if (
        textoIndicaMicroscopiaVista(
            $tipoNombre
        )
    ) {

        return true;
    }


    $area =
        obtenerAreaVista(
            $resultado
        );


    if (
        textoIndicaMicroscopiaVista(
            $area
        )
    ) {

        return true;
    }


    $parametro =
        obtenerParametroNombreVista(
            $resultado
        );


    if (
        textoIndicaMicroscopiaVista(
            $parametro
        )
    ) {

        return true;
    }


    return false;
}


/*
 * =========================================================
 * AGRUPAR RESULTADOS DE MICROSCOPIA
 * =========================================================
 */

function agruparMicroscopiaVista(
    $tipos,
    $examenesPorId = []
) {

    $grupos = [

        'COPROLÓGICO' =>
            [],

        'PARCIAL DE ORINA (UROANÁLISIS)' =>
            [],

        'ANÁLISIS QUÍMICO' =>
            [],

        'SEDIMENTO URINARIO' =>
            []
    ];


    foreach (
        $tipos as $tipo
    ) {

        $resultadosTipo =
            $tipo[
                'resultados'
            ]
            ?? [];


        foreach (
            $resultadosTipo as $resultado
        ) {

            $subtitulo =
                obtenerSubtituloMicroscopiaVista(
                    $resultado,
                    $examenesPorId
                );


            if (
                !isset(
                    $grupos[
                        $subtitulo
                    ]
                )
            ) {

                $subtitulo =
                    'SEDIMENTO URINARIO';
            }


            $grupos[
                $subtitulo
            ][] =
                $resultado;
        }
    }


    return $grupos;
}


/*
 * =========================================================
 * FUNCIÓN PARA MOSTRAR VALORES VACÍOS
 * =========================================================
 */

function mostrarValorResultadoVista(
    $valor
) {

    $valor =
        trim(
            (string)$valor
        );


    if (
        $valor === ''
    ) {

        return '—';
    }


    return $valor;
}


?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Resultados de laboratorio
</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet"
>

<style>

    *,
    *::before {

        box-sizing: border-box;
    }


    html {

        width: 100%;
        margin: 0;
        padding: 0;
    }


    body {

        width: 100%;
        margin: 0;
        padding: 12px;
        background: #f2f4f7;
        color: #222;

        font-family:
            'Poppins',
            Arial,
            sans-serif;

        font-size: 10.5px;
    }


    .resultado-container {

        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        background: #fff;
        padding: 18px 8px 18px 35px;

        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    }


    .encabezado {

    width: 100%;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    gap: 13px;
    padding-bottom: 10px;

    border-bottom:
        2px solid #1d5f91;

    margin-bottom: 10px;
}


    


    .encabezado {
    width: 100%;
    margin: 0;
    padding: 0 0 10px 0;
    border-bottom: 2px solid #1d5f91;
}

.encabezado-tabla {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.logo-celda {
    width: 78px;
    text-align: left;
    vertical-align: middle;
}

.logo {
    width: 78px;
    height: 56px;
    object-fit: contain;
    display: block;
}

.titulo-celda {
    width: auto;
    text-align: center;
    vertical-align: middle;
}

.espacio-derecho {
    width: 78px;
    text-align: right;
    vertical-align: middle;
}

.laboratorio {
    width: 100%;
    text-align: center;
    font-size: 17px;
    font-weight: 700;
    color: #173f5f;
    line-height: 1.2;
}

.nit {
    width: 100%;
    margin-top: 3px;
    text-align: center;
    font-size: 10.5px;
    font-weight: 600;
    color: #444;
}

.titulo-cabecera {
    width: 100%;
    margin-top: 6px;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    color: #173f5f;
    text-transform: uppercase;
}


    .laboratorio h1 {

        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #173f5f;
        line-height: 1.2;
    }


    .laboratorio .nit {

        margin-top: 3px;
        font-size: 10.5px;
        font-weight: 600;
        color: #444;
    }


    .titulo {

        width: 100%;
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        color: #173f5f;
        margin: 9px 0 12px 0;
        text-transform: uppercase;
    }


    .datos-paciente {

        width: 100%;
        border: 1px solid #d7dfe7;
        margin-bottom: 12px;
        border-radius: 3px;
        overflow: hidden;
		font-size: 12px;
    }


    .datos-titulo {

        background: #dceeff;
        color: #174a7e;
        font-weight: 700;
        padding: 5px 7px;
        font-size: 10.5px;
        border-bottom: 1px solid #c5dcec;
    }


    .datos-contenido {

        display: grid;

        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 1fr);

        gap: 0;
        padding: 0;
    }


    .dato {

        display: flex;
        align-items: flex-start;
        min-width: 0;
        min-height: 25px;
        padding: 5px 7px;

        border-bottom:
            1px solid #edf0f2;
    }


    .dato:nth-child(odd) {

        border-right:
            1px solid #edf0f2;
    }


    .dato strong {

        flex: 0 0 105px;
        color: #444;
        font-weight: 600;
        line-height: 1.25;
    }


    .dato span {

        flex: 1;
        min-width: 0;
        color: #222;
        word-break: break-word;
        line-height: 1.25;
    }


    .dato.fecha-completa {

        grid-column: auto;
    }


    .informacion-examen {

        width: 100%;

        display: grid;

        grid-template-columns:
            1fr 1fr;

        gap: 6px;

        margin-bottom: 12px;
    }


    .informacion-box {

        border:
            1px solid #d7dfe7;

        padding: 5px 7px;

        background: #fafcfd;

        border-radius: 3px;
    }


    .informacion-box strong {

        display: block;
        color: #174a7e;
        font-size: 9.5px;
        margin-bottom: 2px;
    }


    .informacion-box span {

        font-size: 10px;
        color: #222;
        word-break: break-word;
    }


    .procedimiento-titulo {

        width: 100%;
        margin-top: 10px;
        margin-bottom: 5px;
        padding: 6px 8px;
        background: #eef6fb;

        border:
            1px solid #c7dce9;

        color: #174a7e;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
    }


    .examen-autorizacion {

        width: 100%;
        margin-top: 16px;
        padding-top: 5px;

        page-break-inside: avoid;
    }


    .examen-autorizacion:not(:first-child) {

        border-top:
            2px solid #1d5f91;

        padding-top: 12px;
    }


    .numero-examen {

        display: inline-block;
        margin-bottom: 5px;
        padding: 3px 7px;
        background: #eaf3f9;

        border:
            1px solid #c7dce9;

        color: #174a7e;
        border-radius: 3px;
        font-size: 9px;
        font-weight: 700;
    }


    .area {

        width: 100%;
        margin-top: 10px;
    }


    .area-titulo {

        width: 100%;
        background: #dceeff;
        color: #174a7e;

        border:
            1px solid #bdd6ea;

        padding: 5px 7px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1px;
        margin-bottom: 0;
    }


    .microscopia-subtitulo {

        width: 100%;
        margin-top: 8px;
        margin-bottom: 0;
        padding: 5px 7px;
        background: #eef6fb;
        color: #174a7e;

        border:
            1px solid #c7dce9;

        border-bottom: none;

        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
    }


    .tabla-resultados {

        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse;
        border-spacing: 0;
        margin: 0;
        table-layout: fixed;
    }


    .tabla-resultados thead th {

        background: #f0f5f8;
        color: #333;

       

        padding: 4px 3px;
        font-size: 8.5px;
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
        line-height: 1.15;
    }


    .tabla-resultados tbody td {

       

        padding: 4px 3px;
        font-size: 9px;
        vertical-align: middle;
        line-height: 1.2;
        word-break: break-word;
    }


    


    .col-parametro {
    width: 29%;
    font-weight: 600;
    text-align: left;
}

.tabla-resultados thead th.col-parametro {
    text-align: left !important;
}


    .col-resultado {

        width: 17%;
        text-align: center;
        font-weight: 600;
    }


    .col-unidad {

        width: 11%;
        text-align: center;
    }


    .col-referencia {

        width: 27%;
        text-align: center;
    }


    .col-metodo {

        width: 16%;
        text-align: center;
    }


    .cups {

        width: 100%;
        margin-top: 10px;
        padding: 5px 7px;
        background: #f8fafc;

        border:
            1px solid #d9e0e6;

        font-size: 9px;
        color: #444;
    }


    .profesional {

        width: 100%;
        margin-top: 24px;
        display: flex;
        justify-content: flex-end;
    }


    .profesional-contenido {

        width: 240px;
        text-align: center;
        padding-top: 25px;

        border-top:
            1px solid #555;
    }


    .profesional-nombre {

        font-weight: 600;
        color: #222;
        font-size: 9.5px;
    }


    .profesional-firma {

        font-size: 8.5px;
        color: #666;
        margin-top: 2px;
    }
	
	    /*
     * =====================================================
     * FIRMAS BACTERIÓLOGAS
     * =====================================================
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

        width: 50%;
        padding: 0 8px;

        text-align: center;
        vertical-align: top;

        page-break-inside: avoid;
        break-inside: avoid;
    }


    .firma-bacteriologa-imagen {

        height: 42px;
        margin-bottom: 2px;

        display: flex;
        align-items: flex-end;
        justify-content: center;
    }


    .firma-bacteriologa-imagen img {

        max-width: 130px;
        max-height: 40px;
        object-fit: contain;
    }


    .firma-bacteriologa-linea {

        width: 175px;
        margin: 0 auto 3px auto;

        border-top:
            1px solid #555;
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


    .firma-bacteriologa-area {

        font-size: 6px;
        color: #666;
        line-height: 1.2;
        margin-top: 1px;
    }


    /*
     * =====================================================
     * FIRMA GERENTE
     * =====================================================
     */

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

        display: flex;
        align-items: flex-end;
        justify-content: center;
    }


    .gerente-firma-imagen img {

        max-width: 150px;
        max-height: 40px;
        object-fit: contain;
    }


    .gerente-linea {

        width: 230px;
        margin: 0 auto 3px auto;

        border-top:
            1px solid #555;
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


    .pie {

        width: 100%;
        margin-top: 15px;
        padding-top: 6px;

        border-top:
            1px solid #d5dadd;

        text-align: center;
        color: #777;
        font-size: 7.5px;
        line-height: 1.3;
    }


    .acciones {

        max-width: 1100px;
        margin: 0 auto 10px auto;
        display: flex;
        justify-content: flex-end;
        gap: 5px;
    }


    .resultado-pdf {

        width: 100%;
        margin-top: 12px;
        padding: 10px;

        border:
            1px solid #cbd9e4;

        background: #f5faff;
        text-align: center;
        border-radius: 3px;
    }


    .resultado-pdf i {

        font-size: 24px;
        color: #dc3545;
        display: block;
        margin-bottom: 5px;
    }


    @media print {

        @page {

            size: Letter portrait;
            margin: 0;
        }
		
		.firmas-bacteriologas,
.gerente {

    page-break-inside: avoid;
    break-inside: avoid;
}

 .encabezado {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 0 10px 0 !important;
        border-bottom: 2px solid #1d5f91 !important;
    }

    .encabezado-tabla {
        width: 100% !important;
        border-collapse: collapse !important;
        table-layout: fixed !important;
    }


        html {

            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }


        body {

            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }


        .acciones {

            display: none !important;
        }


        
.resultado-container {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 3mm 8mm 3mm 12mm !important;
    background: #fff !important;
    box-shadow: none !important;
}



        


        .titulo {

            width: 100% !important;
            margin-top: 5px !important;
            margin-bottom: 7px !important;
        }


        .datos-paciente {

            width: 100% !important;
            margin-bottom: 7px !important;
        }


        .datos-contenido {

            grid-template-columns:
                minmax(0, 1fr)
                minmax(0, 1fr) !important;

            padding: 0 !important;
        }


        .dato {

            min-height: 23px !important;
            padding: 4px 6px !important;
        }


        .dato strong {

            flex-basis: 100px !important;
        }


        .dato.fecha-completa {

            grid-column: auto !important;
        }


        .informacion-examen {

            width: 100% !important;
            margin-bottom: 7px !important;
        }


        .procedimiento-titulo {

            width: 100% !important;
            margin-top: 5px !important;
            margin-bottom: 4px !important;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        .examen-autorizacion {

            width: 100% !important;
            page-break-inside: avoid;
            break-inside: avoid;
            margin-top: 10px !important;
        }


        .examen-autorizacion:not(:first-child) {

            page-break-before: auto;

            border-top:
                2px solid #1d5f91 !important;

            padding-top: 8px !important;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        .numero-examen {

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        .area {

            width: 100% !important;
            margin-top: 7px !important;
        }


        .area-titulo {

            width: 100% !important;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        .microscopia-subtitulo {

            width: 100% !important;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;

            page-break-after: avoid;
            break-after: avoid;
        }


        .tabla-resultados {

            width: 100% !important;
            max-width: 100% !important;
            table-layout: fixed !important;
        }


        .tabla-resultados thead th {

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        .tabla-resultados tbody tr {

            page-break-inside: avoid;
            break-inside: avoid;
        }


        .cups {

            width: 100% !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }


        .profesional {

            width: 100% !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }


        .pie {
        position: fixed !important;
        bottom: 3mm !important;
        left: 12mm !important;
        right: 8mm !important;
        width: auto !important;
        margin: 0 !important;
        padding-top: 3mm !important;
        background: #fff !important;
        text-align: center !important;
        border-top: 1px solid #d5dadd !important;
        z-index: 1000 !important;
    }

    body {
        padding-bottom: 15mm !important;
    }


        .resultado-pdf {

            width: 100% !important;
            page-break-inside: avoid;
            break-inside: avoid;
        }
    }


    @media (max-width: 768px) {

        body {

            padding: 7px;
        }


        

.resultado-container {
    width: calc(100% - 30px);
    max-width: 1000px;
    margin: 0 0 0 30px;
    background: #fff;
    padding: 18px 8px;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
}




        .encabezado {

            flex-direction: column;
            gap: 5px;
        }


        .laboratorio h1 {

            font-size: 15px;
        }


        .datos-contenido {

            grid-template-columns: 1fr;
        }


        .dato:nth-child(odd) {

            border-right: none;
        }


        .dato.fecha-completa {

            grid-column: auto;
        }


        .informacion-examen {

            grid-template-columns: 1fr;
        }


        .tabla-resultados {

            font-size: 8px;
        }


        .tabla-resultados thead th,
        .tabla-resultados tbody td {

            padding: 3px 2px;
            font-size: 9px;
        }
		
		.firmas-profesionales-autorizacion {
    width: 100%;
    margin-top: 20px;
    page-break-inside: avoid;
    break-inside: avoid;
    text-align: center;
}

.firmas-profesionales-tabla {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

.firma-profesional {
    width: 50%;
    padding: 0 8px;
    text-align: center;
    vertical-align: top;
    page-break-inside: avoid;
    break-inside: avoid;
}

.firma-profesional-imagen {
    height: 42px;
    margin-bottom: 2px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.firma-profesional-imagen img {
    max-width: 130px;
    max-height: 40px;
    width: auto;
    height: auto;
    object-fit: contain;
}

.firma-profesional-espacio {
    height: 42px;
}

.firma-profesional-linea {
    width: 175px;
    margin: 0 auto 3px auto;
    border-top: 1px solid #555;
}

.firma-profesional-nombre {
    font-size: 8px;
    font-weight: 600;
    color: #222;
    line-height: 1.2;
}

.firma-profesional-cargo {
    font-size: 6.5px;
    color: #555;
    line-height: 1.2;
    margin-top: 1px;
}
		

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
   CABECERA (LOGO Y TÍTULO) REPETIDA EN CADA HOJA
   ---------------------------------------------------------
   Todo el informe va dentro de una tabla con <thead>.
   Al imprimir, el navegador repite el <thead> arriba de cada
   hoja y empuja los resultados hacia abajo, así que la
   cabecera nunca se monta sobre los exámenes.
   ========================================================= */
.hoja-tabla {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
    table-layout: fixed;
}

.hoja-tabla > thead > tr > td,
.hoja-tabla > tbody > tr > td {
    padding: 0;
    border: 0;
    vertical-align: top;
}

@media print {

    .hoja-tabla > thead {
        display: table-header-group !important;
    }

    .hoja-tabla > tbody {
        display: table-row-group !important;
    }

    /* El pie de hoja y el espacio superior ahora van en la cabecera */
    .resultado-container {
        padding-top: 0 !important;
    }

    .hoja-tabla > thead > tr > td {
        padding: 3mm 0 2mm 0 !important;
        background: #fff !important;
    }

    .hoja-tabla > thead .encabezado {
        margin-bottom: 0 !important;
        break-inside: avoid;
        page-break-inside: avoid;
    }
}
</style>

</head>

<body>





<!-- =====================================================
     BOTONES
===================================================== -->

<div class="acciones">

    <button
        type="button"
        class="btn btn-primary btn-sm"
        onclick="window.print();"
    >

        <i class="bi bi-printer"></i>

        Imprimir

    </button>


    <button
        type="button"
        class="btn btn-secondary btn-sm"
        onclick="window.close();"
    >

        <i class="bi bi-x-circle"></i>

        Cerrar

    </button>

</div>


<!-- =====================================================
     CONTENEDOR PRINCIPAL
===================================================== -->

<div class="resultado-container">


<!-- =================================================
     ENCABEZADO
================================================= -->



<table class="hoja-tabla">

<thead>
<tr>
<td>

<div class="encabezado">

    <table class="encabezado-tabla">

        <tr>

            <td class="logo-celda">

                <?php if (!empty($logo)): ?>

                    <img
                        src="<?= e($logo) ?>"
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

</td>
</tr>
</thead>

<tbody>
<tr>
<td>



<!-- =================================================
     TÍTULO
================================================= -->



<!-- =================================================
     INFORMACIÓN DEL PACIENTE
================================================= -->

<div class="datos-paciente">


    <div class="datos-titulo">

        <i class="bi bi-person-vcard"></i>

        INFORMACIÓN DEL PACIENTE

    </div>


    <div class="datos-contenido">


        <div class="dato">

            <strong>

                Identificación:

            </strong>


            <span>

                <?php if ($tipoIdentificacion !== ''): ?>

                    <?= e($tipoIdentificacion) ?>

                <?php endif; ?>


                <?= e($identificacion) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Autorización:

            </strong>


            <span>

                <?= e(
                    $autorizacion !== ''
                        ? $autorizacion
                        : 'No registrada'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Nombres y Apellidos:

            </strong>


            <span>

                <?= e(
                    $pacienteNombre !== ''
                        ? $pacienteNombre
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Edad:

            </strong>


            <span>

                <?php if ($edadPaciente !== ''): ?>

                    <?= e($edadPaciente) ?> años

                <?php else: ?>

                    No registrada

                <?php endif; ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Sexo:

            </strong>


            <span>

                <?= e(
                    $sexoPacienteTexto !== ''
                        ? $sexoPacienteTexto
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Teléfono:

            </strong>


            <span>

                <?= e(
                    $telefonoPaciente !== ''
                        ? $telefonoPaciente
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Dirección:

            </strong>


            <span>

                <?= e(
                    $direccionPaciente !== ''
                        ? $direccionPaciente
                        : 'No registrada'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                EPS:

            </strong>


            <span>

                <?= e(
                    $epsPaciente !== ''
                        ? $epsPaciente
                        : 'No registrada'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Tipo paciente:

            </strong>


            <span>

                <?= e(
                    $tipoPacienteTexto !== ''
                        ? $tipoPacienteTexto
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Fecha Impresión:

            </strong>


            <span>

                <?= e(
                    $fechaMostrar !== ''
                        ? $fechaMostrar
                        : 'No registrada'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Contrato:

            </strong>


            <span>

                <?= e(
                    $contratoNombre !== ''
                        ? $contratoNombre
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="dato">

            <strong>

                Sede:

            </strong>


            <span>

                <?= e(
                    $sedeNombre !== ''
                        ? $sedeNombre
                        : 'No registrada'
                ) ?>

            </span>

        </div>


    </div>

</div>


<!-- =================================================
     MODO INDIVIDUAL
================================================= -->

<?php if (!$porAutorizacion): ?>


    <div class="informacion-examen">


        <div class="informacion-box">

            <strong>

                PROCEDIMIENTO

            </strong>


            <span>

                <?= e(
                    trim((string)(
                        $examen['nombre_procedimiento']
                        ?? $examen['procedimiento_nombre']
                        ?? $examen['procedimientoNombre']
                        ?? $examen['nombre_cups']
                        ?? ''
                    )) !== ''
                        ? trim((string)(
                            $examen['nombre_procedimiento']
                            ?? $examen['procedimiento_nombre']
                            ?? $examen['procedimientoNombre']
                            ?? $examen['nombre_cups']
                            ?? ''
                        ))
                        : 'No registrado'
                ) ?>

            </span>

        </div>


        <div class="informacion-box">

            <strong>

                CUPS

            </strong>


            <span>

                <?php if ($codigoCups !== ''): ?>

                    <?= e($codigoCups) ?>

                <?php else: ?>

                    No registrado

                <?php endif; ?>

            </span>

        </div>


        <?php if ($fechaMuestra !== ''): ?>

            <div class="informacion-box">

                <strong>

                    FECHA DE MUESTRA

                </strong>


                <span>

                    <?= e($fechaMuestra) ?>

                </span>

            </div>

        <?php endif; ?>


        <?php if ($profesional !== ''): ?>

            <div class="informacion-box">

                <strong>

                    PROFESIONAL

                </strong>


                <span>

                    <?= e($profesional) ?>

                </span>

            </div>

        <?php endif; ?>


    </div>


    <!-- =================================================
         RESULTADOS
    ================================================= -->

    <?php if (
        $usarResultadosPorTipo
        &&
        !empty($resultadosPorTipo)
    ): ?>


        <?php if ($nombreCups !== ''): ?>

            <div class="procedimiento-titulo">

                <i class="bi bi-clipboard2-pulse"></i>

                <?= e($nombreCups) ?>

            </div>

        <?php endif; ?>


        <?php

        $tiposMicroscopia = [];

        $tiposNormales = [];


        foreach (
            $resultadosPorTipo as $tipoId => $tipo
        ) {

            if (
                esTipoMicroscopiaVista(
                    $tipo
                )
            ) {

                $tiposMicroscopia[
                    $tipoId
                ] =
                    $tipo;

            } else {

                $tiposNormales[
                    $tipoId
                ] =
                    $tipo;
            }
        }


        if (
            empty($tiposMicroscopia)
            &&
            !empty($resultados)
        ) {

            $resultadosMicroscopiaRespaldo = [];


            foreach (
                $resultados as $resultado
            ) {

                if (
                    esResultadoMicroscopiaVista(
                        $resultado,
                        $examenesPorId
                    )
                ) {

                    $resultadosMicroscopiaRespaldo[] =
                        $resultado;
                }
            }


            if (
                !empty(
                    $resultadosMicroscopiaRespaldo
                )
            ) {

                foreach (
                    $tiposNormales as $claveNormal => $tipoNormal
                ) {

                    $resultadosNormal =
                        $tipoNormal[
                            'resultados'
                        ]
                        ?? [];


                    $resultadosFiltrados = [];


                    foreach (
                        $resultadosNormal as $resultadoNormal
                    ) {

                        $enMicroscopia =
                            false;


                        foreach (
                            $resultadosMicroscopiaRespaldo
                            as $resultadoMicro
                        ) {

                            if (
                                $resultadoNormal ===
                                $resultadoMicro
                            ) {

                                $enMicroscopia =
                                    true;

                                break;
                            }
                        }


                        if (
                            !$enMicroscopia
                        ) {

                            $resultadosFiltrados[] =
                                $resultadoNormal;
                        }
                    }


                    if (
                        empty(
                            $resultadosFiltrados
                        )
                    ) {

                        unset(
                            $tiposNormales[
                                $claveNormal
                            ]
                        );

                    } else {

                        $tiposNormales[
                            $claveNormal
                        ][
                            'resultados'
                        ] =
                            $resultadosFiltrados;
                    }
                }


                $tiposMicroscopia[
                    '__MICROSCOPIA_RESPALDO__'
                ] = [

                    'nombre' =>
                        'MICROSCOPIA',

                    'resultados' =>
                        $resultadosMicroscopiaRespaldo
                ];
            }
        }

        ?>


        <!-- =================================================
             RESULTADOS NORMALES
        ================================================= -->

        <?php foreach (
            $tiposNormales as $tipo
        ): ?>


            <?php

            $tipoNombre =
                obtenerNombreGrupoTipoVista(
                    $tipo
                );


            $resultadosTipo =
                $tipo['resultados']
                ?? [];

            ?>


            <?php if (!empty($resultadosTipo)): ?>


                <section class="area">


                    <div class="area-titulo">

                        <i class="bi bi-clipboard2-pulse"></i>

                        <?= e(
                            $tipoNombre !== ''
                                ? $tipoNombre
                                : 'RESULTADOS'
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
                                $resultadosTipo as $resultado
                            ): ?>


                                <tr>


                                    <td class="col-parametro">

                                        <?= e(
                                            $resultado[
                                                'parametro_nombre'
                                            ] ?? ''
                                        ) ?>

                                    </td>


                                    <td class="col-resultado">

                                        <?= e(
                                            $resultado[
                                                'resultado'
                                            ] ?? ''
                                        ) ?>

                                    </td>


                                    <td class="col-unidad">

                                        <?= e(
                                            mostrarValorResultadoVista(
                                                $resultado[
                                                    'unidad'
                                                ] ?? ''
                                            )
                                        ) ?>

                                    </td>


                                    <td class="col-referencia">

                                        <?= e(
                                            mostrarValorResultadoVista(
                                                $resultado[
                                                    'valor_referencia'
                                                ] ?? ''
                                            )
                                        ) ?>

                                    </td>


                                    <td class="col-metodo">

                                        <?= e(
                                            $resultado[
                                                'metodo'
                                            ] ?? ''
                                        ) ?>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>


                    </table>


                </section>


            <?php endif; ?>


        <?php endforeach; ?>


        <?php

        if (
            !empty($tiposMicroscopia)
        ) {

            $microscopiaAgrupada =
                agruparMicroscopiaVista(
                    $tiposMicroscopia,
                    $examenesPorId
                );

            $hayResultadosMicroscopia =
                false;


            foreach (
                $microscopiaAgrupada
                as $resultadosSubtitulo
            ) {

                if (
                    !empty(
                        $resultadosSubtitulo
                    )
                ) {

                    $hayResultadosMicroscopia =
                        true;

                    break;
                }
            }


            if (
                $hayResultadosMicroscopia
            ):

        ?>


                <section class="area">


                    <div class="area-titulo">

                        <i class="bi bi-clipboard2-pulse"></i>

                        MICROSCOPIA

                    </div>


                    <?php foreach (
                        $microscopiaAgrupada
                        as $subtituloMicroscopia =>
                        $resultadosSubtitulo
                    ): ?>


                        <?php if (
                            !empty(
                                $resultadosSubtitulo
                            )
                        ): ?>


                            <div
                                class="microscopia-subtitulo"
                            >

                                <i class="bi bi-caret-right-fill"></i>

                                <?= e(
                                    $subtituloMicroscopia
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
                                        $resultadosSubtitulo
                                        as $resultado
                                    ): ?>


                                        <tr>


                                            <td class="col-parametro">

                                                <?= e(
                                                    $resultado[
                                                        'parametro_nombre'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                            <td class="col-resultado">

                                                <?= e(
                                                    $resultado[
                                                        'resultado'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                            <td class="col-unidad">

                                                <?= e(
                                                    mostrarValorResultadoVista(
                                                        $resultado[
                                                            'unidad'
                                                        ] ?? ''
                                                    )
                                                ) ?>

                                            </td>


                                            <td class="col-referencia">

                                                <?= e(
                                                    mostrarValorResultadoVista(
                                                        $resultado[
                                                            'valor_referencia'
                                                        ] ?? ''
                                                    )
                                                ) ?>

                                            </td>


                                            <td class="col-metodo">

                                                <?= e(
                                                    $resultado[
                                                        'metodo'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                </tbody>


                            </table>


                        <?php endif; ?>


                    <?php endforeach; ?>


                </section>


            <?php

            endif;
        }

        ?>


    <?php elseif (!empty($resultadosPorArea)): ?>


        <?php foreach (
            $resultadosPorArea as $area => $resultadosArea
        ): ?>


            <section class="area">


                <div class="area-titulo">

                    <i class="bi bi-clipboard2-pulse"></i>

                    <?= e($area) ?>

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
                            $resultadosArea as $resultado
                        ): ?>


                            <tr>


                                <td class="col-parametro">

                                    <?= e(
                                        $resultado[
                                            'parametro_nombre'
                                        ] ?? ''
                                    ) ?>

                                </td>


                                <td class="col-resultado">

                                    <?= e(
                                        $resultado[
                                            'resultado'
                                        ] ?? ''
                                    ) ?>

                                </td>


                                <td class="col-unidad">

                                    <?= e(
                                        mostrarValorResultadoVista(
                                            $resultado[
                                                'unidad'
                                            ] ?? ''
                                        )
                                    ) ?>

                                </td>


                                <td class="col-referencia">

                                    <?= e(
                                        mostrarValorResultadoVista(
                                            $resultado[
                                                'valor_referencia'
                                            ] ?? ''
                                        )
                                    ) ?>

                                </td>


                                <td class="col-metodo">

                                    <?= e(
                                        $resultado[
                                            'metodo'
                                        ] ?? ''
                                    ) ?>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </section>


        <?php endforeach; ?>


   <?php elseif ($resultadoPdf !== ''): ?>


        <div class="resultado-pdf">

            <i class="bi bi-file-earmark-pdf"></i>


            <strong>

                Resultado disponible en archivo PDF

            </strong>


            <br>


            <a
                href="<?= e(
                    url(
                        'uploads/resultados/' .
                        $resultadoPdf
                    )
                ) ?>"
                target="_blank"
                class="btn btn-danger btn-sm mt-3"
            >

                <i class="bi bi-file-earmark-pdf"></i>

                Abrir resultado PDF

            </a>

        </div>


    <?php else: ?>


        <div class="alert alert-warning mt-3">

            No existen resultados registrados
            para este examen.

        </div>


    <?php endif; ?>


    <!-- =================================================
         INFORMACIÓN CUPS
    ================================================= -->

    <?php if (
        $codigoCups !== '' ||
        $nombreCups !== ''
    ): ?>


        <div class="cups">

            <strong>

                CUPS:

            </strong>


            <?= e($codigoCups) ?>


            <?php if (
                $codigoCups !== '' &&
                $nombreCups !== ''
            ): ?>

                -

            <?php endif; ?>


            <?= e($nombreCups) ?>

        </div>


    <?php endif; ?>


    <!-- =================================================
         PROFESIONAL RESPONSABLE
    ================================================= -->

    <?php if ($profesional !== ''): ?>


        <div class="profesional">


            <div class="profesional-contenido">


                <div class="profesional-nombre">

                    <?= e($profesional) ?>

                </div>


                <?php if ($firma !== ''): ?>

                    <div class="profesional-firma">

                        <?= e($firma) ?>

                    </div>

                <?php endif; ?>


                <div class="profesional-firma">

                    Profesional responsable

                </div>


            </div>


        </div>


    <?php endif; ?>


<?php else: ?>


    <!-- =================================================
         MODO POR AUTORIZACIÓN
    ================================================= -->

    <?php if (!empty($examenes)): ?>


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

                /*
                 * =================================================
                 * POR AUTORIZACIÓN:
                 * SEPARAR TRES TIPOS DE RESULTADOS
                 * =================================================
                 */

                $resultadosNormalesAutorizacion = [];

                $resultadosOrinaAutorizacion = [];

                $resultadosCoprologicoAutorizacion = [];


                foreach (
                    $resultadosAreaAutorizacion
                    as $resultadoAutorizacion
                ) {

                    /*
                     * -------------------------------------------------
                     * PARCIAL DE ORINA
                     * -------------------------------------------------
                     */

                    if (
                        esResultadoParcialOrinaVista(
                            $resultadoAutorizacion,
                            $examenesPorId
                        )
                    ) {

                        $resultadosOrinaAutorizacion[] =
                            $resultadoAutorizacion;

                        continue;
                    }


                    /*
                     * -------------------------------------------------
                     * COPROLÓGICO
                     * -------------------------------------------------
                     */

                    if (
                        esResultadoCoprologicoVista(
                            $resultadoAutorizacion,
                            $examenesPorId
                        )
                    ) {

                        $resultadosCoprologicoAutorizacion[] =
                            $resultadoAutorizacion;

                        continue;
                    }


                    /*
                     * -------------------------------------------------
                     * RESULTADO NORMAL
                     * -------------------------------------------------
                     */

                    $resultadosNormalesAutorizacion[] =
                        $resultadoAutorizacion;
                }


                /*
                 * =================================================
                 * PREPARAR MICROSCOPIA DE AUTORIZACIÓN
                 * =================================================
                 *
                 * AQUÍ ESTÁ LA CORRECCIÓN:
                 *
                 * Antes se dejaba este arreglo vacío y luego se
                 * intentaba recorrerlo en el HTML.
                 *
                 * Ahora los resultados de Parcial de Orina son
                 * enviados a agruparMicroscopiaVista().
                 *
                 * =================================================
                 */

                $microscopiaAgrupadaAutorizacion = [];


                if (
                    !empty(
                        $resultadosOrinaAutorizacion
                    )
                ) {

                    $microscopiaAgrupadaAutorizacion =
                        agruparMicroscopiaVista(
                            [
                                [
                                    'nombre' =>
                                        'MICROSCOPIA',

                                    'resultados' =>
                                        $resultadosOrinaAutorizacion
                                ]
                            ],
                            $examenesPorId
                        );
                }

                ?>


                <!-- =================================================
                     RESULTADOS NORMALES DEL ÁREA
                ================================================= -->

                <?php if (
                    !empty(
                        $resultadosNormalesAutorizacion
                    )
                ):

                ?>


                    <section class="area">


                        <div class="area-titulo">

                            <i class="bi bi-clipboard2-pulse"></i>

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
                                    $resultadosNormalesAutorizacion
                                    as $resultadoAutorizacion
                                ): ?>


                                    <tr>


                                        <td class="col-parametro">

                                            <?= e(
                                                $resultadoAutorizacion[
                                                    'parametro_nombre'
                                                ] ?? ''
                                            ) ?>

                                        </td>


                                        <td class="col-resultado">

                                            <?= e(
                                                $resultadoAutorizacion[
                                                    'resultado'
                                                ] ?? ''
                                            ) ?>

                                        </td>


                                        <td class="col-unidad">

                                            <?= e(
                                                mostrarDatoAutorizacionVista($resultadoAutorizacion, 'unidad')
                                            ) ?>

                                        </td>


                                        <td class="col-referencia">

                                            <?= e(
                                                mostrarDatoAutorizacionVista($resultadoAutorizacion, 'valor_referencia')
                                            ) ?>

                                        </td>


                                        <td class="col-metodo">

                                            <?= e(
                                                $resultadoAutorizacion[
                                                    'metodo'
                                                ] ?? ''
                                            ) ?>

                                        </td>


                                    </tr>


                                <?php endforeach; ?>


                            </tbody>


                        </table>


                    </section>


                <?php endif; ?>


                <!-- =================================================
                     MICROSCOPIA
                ================================================= -->

                <?php

                /*
                 * =================================================
                 * MICROSCOPIA:
                 * PARCIAL DE ORINA + COPROLÓGICO
                 * =================================================
                 */

                if (
                    !empty(
                        $resultadosOrinaAutorizacion
                    )
                    ||
                    !empty(
                        $resultadosCoprologicoAutorizacion
                    )
                ):

                ?>


                    <section class="area">


                        <div class="area-titulo">

                            <i class="bi bi-clipboard2-pulse"></i>

                            MICROSCOPIA

                        </div>


                        <!-- =========================================
                             COPROLÓGICO
                        ========================================== -->

                        <?php if (
                            !empty(
                                $resultadosCoprologicoAutorizacion
                            )
                        ): ?>


                            <div
                                class="microscopia-subtitulo"
                            >

                                <i class="bi bi-caret-right-fill"></i>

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
                                        $resultadosCoprologicoAutorizacion
                                        as $resultadoAutorizacion
                                    ): ?>


                                        <tr>


                                            <td class="col-parametro">

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'parametro_nombre'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                            <td class="col-resultado">

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'resultado'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                            <td class="col-unidad">

                                                <?= e(
                                                    mostrarDatoAutorizacionVista($resultadoAutorizacion, 'unidad')
                                                ) ?>

                                            </td>


                                            <td class="col-referencia">

                                                <?= e(
                                                    mostrarDatoAutorizacionVista($resultadoAutorizacion, 'valor_referencia')
                                                ) ?>

                                            </td>


                                            <td class="col-metodo">

                                                <?= e(
                                                    $resultadoAutorizacion[
                                                        'metodo'
                                                    ] ?? ''
                                                ) ?>

                                            </td>


                                        </tr>


                                    <?php endforeach; ?>


                                </tbody>


                            </table>


                        <?php endif; ?>


                        <!-- =========================================
                             PARCIAL DE ORINA
                        ========================================== -->

                        <?php if (
                            !empty(
                                $resultadosOrinaAutorizacion
                            )
                        ): ?>


                            <?php foreach (
                                $microscopiaAgrupadaAutorizacion
                                as $subtituloMicroscopiaAutorizacion =>
                                $resultadosSubtituloAutorizacion
                            ): ?>


                                <?php if (
                                    !empty(
                                        $resultadosSubtituloAutorizacion
                                    )
                                ): ?>


                                    <div
                                        class="microscopia-subtitulo"
                                    >

                                        <i class="bi bi-caret-right-fill"></i>

                                        <?= e(
                                            $subtituloMicroscopiaAutorizacion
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
                                                $resultadosSubtituloAutorizacion
                                                as $resultadoAutorizacion
                                            ): ?>


                                                <tr>


                                                    <td class="col-parametro">

                                                        <?= e(
                                                            $resultadoAutorizacion[
                                                                'parametro_nombre'
                                                            ] ?? ''
                                                        ) ?>

                                                    </td>


                                                    <td class="col-resultado">

                                                        <?= e(
                                                            $resultadoAutorizacion[
                                                                'resultado'
                                                            ] ?? ''
                                                        ) ?>

                                                    </td>


                                                    <td class="col-unidad">

                                                        <?= e(
                                                            mostrarDatoAutorizacionVista($resultadoAutorizacion, 'unidad')
                                                        ) ?>

                                                    </td>


                                                    <td class="col-referencia">

                                                        <?= e(
                                                            mostrarDatoAutorizacionVista($resultadoAutorizacion, 'valor_referencia')
                                                        ) ?>

                                                    </td>


                                                    <td class="col-metodo">

                                                        <?= e(
                                                            $resultadoAutorizacion[
                                                                'metodo'
                                                            ] ?? ''
                                                        ) ?>

                                                    </td>


                                                </tr>


                                            <?php endforeach; ?>


                                        </tbody>


                                    </table>


                                <?php endif; ?>


                            <?php endforeach; ?>


                        <?php endif; ?>


                    </section>


                <?php endif; ?>


            <?php endforeach; ?>


        <?php else: ?>


            <?php

            /*
             * =================================================
             * RESPALDO PARA PDF
             * =================================================
             */

            $pdfAutorizacion = '';


            foreach (
                $examenes as $examenPdf
            ) {

                $pdfTemporal =
                    trim(
                        (string)(
                            $examenPdf[
                                'resultado_pdf'
                            ] ?? ''
                        )
                    );


                if (
                    $pdfTemporal !== ''
                ) {

                    $pdfAutorizacion =
                        $pdfTemporal;

                    break;
                }
            }

            ?>


            <?php if (
                $pdfAutorizacion !== ''
            ): ?>


                <div class="resultado-pdf">

                    <i class="bi bi-file-earmark-pdf"></i>


                    <strong>

                        Resultado disponible en archivo PDF

                    </strong>


                    <br>


                    <a
                        href="<?= e(
                            url(
                                'uploads/resultados/' .
                                $pdfAutorizacion
                            )
                        ) ?>"
                        target="_blank"
                        class="btn btn-danger btn-sm mt-3"
                    >

                        <i class="bi bi-file-earmark-pdf"></i>

                        Abrir resultado PDF

                    </a>

                </div>


            <?php else: ?>


                <div class="alert alert-warning mt-3">

                    No existen resultados registrados
                    para esta autorización.

                </div>


            <?php endif; ?>


        <?php endif; ?>


       <!-- =================================================
     PROFESIONALES RESPONSABLES
================================================= -->

<?php

$profesionalesAutorizacion = [];


/*
 * Recorremos todos los exámenes de la autorización.
 *
 * Cada examen puede tener un profesional y una firma.
 * Se agrupan por profesional para no repetir firmas.
 */

foreach (
    $examenes as $examenProfesional
) {

    $profesionalTemporal =
        trim(
            (string)(
                $examenProfesional[
                    'profesional'
                ] ?? ''
            )
        );


    $firmaTemporal =
        trim(
            (string)(
                $examenProfesional[
                    'firma'
                ] ?? ''
            )
        );


    if (
        $profesionalTemporal === ''
    ) {

        continue;
    }


    /*
     * Identificador del profesional.
     */

    $claveProfesional =
        strtolower(
            preg_replace(
                '/\s+/',
                ' ',
                $profesionalTemporal
            )
        );


    /*
     * Si ya existe, no lo repetimos.
     */

    if (
        isset(
            $profesionalesAutorizacion[
                $claveProfesional
            ]
        )
    ) {

        /*
         * Si anteriormente no tenía firma
         * y este examen sí tiene una,
         * actualizamos la firma.
         */

        if (
            $profesionalesAutorizacion[
                $claveProfesional
            ]['firma'] === ''
            &&
            $firmaTemporal !== ''
        ) {

            $profesionalesAutorizacion[
                $claveProfesional
            ]['firma'] =
                $firmaTemporal;

            $profesionalesAutorizacion[
                $claveProfesional
            ]['firmaBase64'] =
                convertirFirmaBase64Imprimir(
                    $firmaTemporal
                );
        }

        continue;
    }


    /*
     * Convertimos la firma a Base64
     * para mostrarla como imagen.
     */

    $firmaBase64 =
        convertirFirmaBase64Imprimir(
            $firmaTemporal
        );


    $profesionalesAutorizacion[
        $claveProfesional
    ] = [

        'nombre' =>
            $profesionalTemporal,

        // La firma definitiva se obtiene de usuarios, no del examen.
        'firma' => '',

        'firmaBase64' => '',

        'identificacion' => '',

        'cargo' => 'BACTERIÓLOGO'

    ];
}

/*
 * =========================================================
 * OBTENER FIRMAS Y DATOS REALES DESDE USUARIOS
 * =========================================================
 * No usar examenes.firma: puede contener una firma ajena al
 * profesional que validó el resultado. Se relaciona por nombre
 * con usuarios activos cuyo cargo corresponde a bacteriología.
 */
try {
    if (!empty($profesionalesAutorizacion)) {
        $databaseProfesionalesFirma = new Database();
        $conexionProfesionalesFirma = $databaseProfesionalesFirma->conectar();

        if ($conexionProfesionalesFirma) {
            $sqlUsuariosBacteriologos = "
                SELECT identificacion, nombre, cargo, firma
                FROM usuarios
                WHERE estado = 'Activo'
                  AND LOWER(TRIM(cargo)) LIKE '%bacter%'
                ORDER BY id_usuario ASC
            ";
            $stmtUsuariosBacteriologos = $conexionProfesionalesFirma->prepare($sqlUsuariosBacteriologos);
            $stmtUsuariosBacteriologos->execute();
            $usuariosBacteriologosFirma = $stmtUsuariosBacteriologos->fetchAll(PDO::FETCH_ASSOC);

            $usuariosBacteriologosPorNombre = [];
            foreach ($usuariosBacteriologosFirma as $usuarioBacteriologoFirma) {
                $nombreUsuarioFirma = trim((string)($usuarioBacteriologoFirma['nombre'] ?? ''));
                if ($nombreUsuarioFirma === '') {
                    continue;
                }
                $claveUsuarioFirma = function_exists('mb_strtolower')
                    ? mb_strtolower($nombreUsuarioFirma, 'UTF-8')
                    : strtolower($nombreUsuarioFirma);
                $claveUsuarioFirma = preg_replace('/\s+/', ' ', trim($claveUsuarioFirma));
                $usuariosBacteriologosPorNombre[$claveUsuarioFirma] = $usuarioBacteriologoFirma;
            }

            foreach ($profesionalesAutorizacion as $claveProfesionalFirma => &$profesionalFirma) {
                $nombreProfesionalFirma = trim((string)($profesionalFirma['nombre'] ?? ''));
                $claveNombreProfesionalFirma = function_exists('mb_strtolower')
                    ? mb_strtolower($nombreProfesionalFirma, 'UTF-8')
                    : strtolower($nombreProfesionalFirma);
                $claveNombreProfesionalFirma = preg_replace('/\s+/', ' ', trim($claveNombreProfesionalFirma));

                if (!isset($usuariosBacteriologosPorNombre[$claveNombreProfesionalFirma])) {
                    // Si no corresponde a un usuario bacteriólogo activo, no se imprime como tal.
                    unset($profesionalesAutorizacion[$claveProfesionalFirma]);
                    continue;
                }

                $usuarioValidante = $usuariosBacteriologosPorNombre[$claveNombreProfesionalFirma];
                $profesionalFirma['nombre'] = trim((string)($usuarioValidante['nombre'] ?? $nombreProfesionalFirma));
                $profesionalFirma['identificacion'] = trim((string)($usuarioValidante['identificacion'] ?? ''));
                $profesionalFirma['cargo'] = trim((string)($usuarioValidante['cargo'] ?? '')) ?: 'BACTERIÓLOGO';
                $profesionalFirma['firma'] = trim((string)($usuarioValidante['firma'] ?? ''));
                $profesionalFirma['firmaBase64'] = convertirFirmaBase64Imprimir($profesionalFirma['firma']);
            }
            unset($profesionalFirma);
        }
    }
} catch (Throwable $e) {
    // La impresión continúa, pero nunca se usa la firma del examen como reemplazo.
}

?>


<?php if (
    $porAutorizacion &&
    !empty($profesionalesAutorizacion)
): ?>

    

<?php endif; ?>


<?php else: ?>


    <div class="alert alert-warning mt-3">

        No existen exámenes completos
        para esta autorización.

    </div>


<?php endif; ?>


<?php endif; ?>




<?php
$profesionalesAutorizacion =
    $profesionalesAutorizacion ?? [];
?>


<!-- =========================================================
     FIRMAS DE BACTERIÓLOGAS
========================================================= -->

<div class="firmas-bacteriologas">

    <table class="firmas-bacteriologas-tabla">

        <tr>

            <?php
            $cantidadProfesionales =
    count($profesionalesAutorizacion ?? []);
            ?>

            <?php foreach (
                $profesionalesAutorizacion
                as $profesional
            ): ?>

                <td class="firma-bacteriologa">

                    <?php if (
                        !empty(
                            $profesional[
                                'firmaBase64'
                            ]
                        )
                    ): ?>

                        <div
                            class="firma-bacteriologa-imagen"
                        >

                            <img
                                src="<?= e(
                                    $profesional[
                                        'firmaBase64'
                                    ]
                                ) ?>"
                                alt="Firma profesional"
                                style="
                                    display:block;
                                    width:130px;
                                    height:40px;
                                    max-width:130px;
                                    max-height:40px;
                                    margin:0 auto;
                                    object-fit:contain;
                                "
                            >

                        </div>

                    <?php else: ?>

                        <div
                            class="firma-bacteriologa-espacio"
                        ></div>

                    <?php endif; ?>


                    <div
                        class="firma-bacteriologa-linea"
                    ></div>


                    <div
                        class="firma-bacteriologa-nombre"
                    >

                        VALIDADO POR:
                        <?= e(
                            $profesional[
                                'nombre'
                            ]
                        ) ?>

                    </div>


                    <?php if (
                        !empty($profesional['identificacion'])
                    ): ?>

                        <div class="firma-bacteriologa-datos">
                            RP <?= e($profesional['identificacion']) ?>
                        </div>

                    <?php endif; ?>

                    <div class="firma-bacteriologa-cargo">
                        <?= e(
                            strtoupper(
                                trim((string)($profesional['cargo'] ?? 'BACTERIÓLOGO'))
                            ) ?: 'BACTERIÓLOGO'
                        ) ?>
                    </div>

                </td>

            <?php endforeach; ?>

        </tr>

    </table>

</div>


<!-- =========================================================
     FIRMA DE LA GERENTE
========================================================= -->

<?php if ($gerenteNombre !== ''): ?>

    <div class="gerente">

        <div class="gerente-contenido">

            <?php if ($gerenteFirmaBase64 !== ''): ?>

                <div class="gerente-firma-imagen">

                    <img
                        src="<?= e($gerenteFirmaBase64) ?>"
                        alt="Firma gerente"
                    >

                </div>

            <?php else: ?>

                <div class="gerente-firma-espacio"></div>

            <?php endif; ?>


            <div class="gerente-linea"></div>


            <div class="gerente-nombre">

                Verificado por:
                <?= e($gerenteNombre) ?>

            </div>


            <?php if ($gerenteIdentificacion !== ''): ?>

                <div class="gerente-datos">

                    <?= e(
                        $gerenteTipoIdentificacion !== ''
                            ? $gerenteTipoIdentificacion
                            : 'C.C.'
                    ) ?>

                    <?= e($gerenteIdentificacion) ?>

                </div>

            <?php endif; ?>


            <?php if ($gerenteCargo !== ''): ?>

                <div class="gerente-cargo">

                    <?= e($gerenteCargo) ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

</td>
</tr>
</tbody>

</table>

<!-- =================================================
     PIE
================================================= -->

<div class="pie">

    Documento generado por el sistema de laboratorio.

    <br>

    <?= e($nombreLaboratorio) ?>

    &nbsp; | &nbsp;

    <?= e($nitLaboratorio) ?>

</div>

</div>


<!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>

</html>