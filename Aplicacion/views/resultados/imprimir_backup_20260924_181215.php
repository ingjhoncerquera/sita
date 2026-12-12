<?php
/*
 * =========================================================
 * VISTA: IMPRIMIR RESULTADOS DE LABORATORIO
 * =========================================================
 *
 * Variables recibidas desde ResultadoController:
 *
 * $examen
 * $resultados
 * $resultadosPorArea
 * $resultadosPorTipo
 * $usarResultadosPorTipo
 *
 * Para impresión por autorización también puede recibir:
 *
 * $examenes
 * $porAutorizacion
 * $autorizacionInforme
 *
 * =========================================================
 */


/*
 * =========================================================
 * DETERMINAR MODO DE IMPRESIÓN
 * =========================================================
 */

$porAutorizacion =
    $porAutorizacion
    ?? false;


$examenes =
    $examenes
    ?? [];


$autorizacionInforme =
    $autorizacionInforme
    ?? '';


/*
 * =========================================================
 * SI ES IMPRESIÓN POR AUTORIZACIÓN
 * =========================================================
 */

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
 *
 * Se revisan los campos que normalmente pueden contener
 * el nombre del procedimiento/CUPS.
 *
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


    /*
     * -----------------------------------------------------
     * MODO PRINCIPAL:
     * EXAMEN ASOCIADO
     * -----------------------------------------------------
     */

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


        /*
         * Si el examen asociado existe pero no es orina,
         * NO lo clasificamos como orina por los IDs 1-7.
         */

        return false;
    }


    /*
     * -----------------------------------------------------
     * RESPALDO
     * -----------------------------------------------------
     */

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
 *
 * IMPORTANTE:
 *
 * Primero se revisa el examen asociado.
 *
 * Si el examen asociado tiene un nombre identificable y
 * NO corresponde a coprológico, no se utilizarán parámetros
 * aislados para convertirlo en coprológico.
 *
 * Esto evita que exámenes como GLICEMIA, TPT, TP, INR,
 * PRUEBA DE EMBARAZO u otros resultados terminen dentro
 * de MICROSCOPIA por coincidencias de parámetros.
 *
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


    /*
     * -----------------------------------------------------
     * MODO PRINCIPAL:
     * EXAMEN ASOCIADO
     * -----------------------------------------------------
     */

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


        /*
         * Si el examen está claramente identificado como
         * coprológico, se clasifica inmediatamente.
         */

        if (
            esExamenCoprologicoVista(
                $examenAsociado
            )
        ) {

            return true;
        }


        /*
         * Si es claramente orina, jamás debe clasificarse
         * como coprológico.
         */

        if (
            esExamenParcialOrinaVista(
                $examenAsociado
            )
        ) {

            return false;
        }


        /*
         * -------------------------------------------------
         * EXAMEN ASOCIADO NO COPROLÓGICO
         * -------------------------------------------------
         *
         * Si el examen asociado posee información textual
         * suficiente y no fue identificado como coprológico,
         * se considera un examen normal.
         *
         * Esto evita falsos positivos provocados por
         * parámetros aislados.
         */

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


    /*
     * -----------------------------------------------------
     * RESPALDO POR TEXTO
     * -----------------------------------------------------
     *
     * Solo se utiliza cuando no existe información suficiente
     * del examen asociado.
     * -----------------------------------------------------
     */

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


    /*
     * -----------------------------------------------------
     * RESPALDO POR PARÁMETROS CARACTERÍSTICOS
     * -----------------------------------------------------
     *
     * Se utiliza solamente cuando no existe información
     * textual del examen asociado.
     *
     * -----------------------------------------------------
     */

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


        /*
         * Tipo 1 y 4:
         * aspecto físico / parcial de orina.
         */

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


        /*
         * =================================================
         * ANÁLISIS QUÍMICO
         * =================================================
         */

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


        /*
         * =================================================
         * SEDIMENTO URINARIO
         * =================================================
         */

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


    /*
     * Parcial de orina por texto.
     */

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


    /*
     * Análisis químico.
     */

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


    /*
     * Sedimento urinario.
     */

    return
        'SEDIMENTO URINARIO';
}


/*
 * =========================================================
 * SABER SI UN TIPO PERTENECE A MICROSCOPIA
 * =========================================================
 *
 * Esta función se conserva para impresión INDIVIDUAL.
 *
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


    /*
     * =====================================================
     * POR AUTORIZACIÓN
     * =====================================================
     */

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


    /*
     * =====================================================
     * IMPRESIÓN INDIVIDUAL
     * =====================================================
     */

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


/*
 * =========================================================
 * PREPARAR MICROSCOPIA DE AUTORIZACIÓN
 * =========================================================
 *
 * IMPORTANTE:
 *
 * Esta preparación se hace ANTES del HTML para evitar
 * mezclar código PHP con la sintaxis alternativa de if.
 *
 * =========================================================
 */

$microscopiaAgrupadaAutorizacion = [];


if (
    $porAutorizacion
    &&
    !empty(
        $resultadosOrinaAutorizacion
    )
) {

    $tiposMicroscopiaAutorizacion = [

        '__MICROSCOPIA_AUTORIZACION__' => [

            'nombre' =>
                'MICROSCOPIA',

            'resultados' =>
                $resultadosOrinaAutorizacion
        ]
    ];


    $microscopiaAgrupadaAutorizacion =
        agruparMicroscopiaVista(
            $tiposMicroscopiaAutorizacion,
            $examenesPorId
        );
}


/*
 * =========================================================
 * FIN DEL BLOQUE PHP
 * =========================================================
 */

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
    *::before,
    *::after {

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
        max-width: 1100px;
        margin: 0 auto;
        background: #fff;
        padding: 18px 8px;

        box-shadow:
            0 3px 15px
            rgba(0, 0, 0, 0.08);
    }


    .encabezado {

        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 13px;
        padding-bottom: 10px;

        border-bottom:
            2px solid #1d5f91;

        margin-bottom: 10px;
    }


    .logo {

        width: 78px;
        height: 56px;
        object-fit: contain;
        flex-shrink: 0;
    }


    .laboratorio {

        text-align: center;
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

        page-break-inside: avoid;
        break-inside: avoid;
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

        border:
            1px solid #cfd8df;

        padding: 4px 3px;
        font-size: 8.5px;
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
        line-height: 1.15;
    }


    .tabla-resultados tbody td {

        border:
            1px solid #d9dfe4;

        padding: 4px 3px;
        font-size: 9px;
        vertical-align: middle;
        line-height: 1.2;
        word-break: break-word;
    }


    .tabla-resultados tbody tr:nth-child(even) {

        background: #fafcfd;
    }


    .col-parametro {

        width: 29%;
        font-weight: 600;
        text-align: left;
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

            padding:
                3mm 3mm 3mm 3mm !important;

            background: #fff !important;
            box-shadow: none !important;
        }


        .encabezado {

            width: 100% !important;
            margin-top: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 6px !important;
            margin-bottom: 6px !important;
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
            page-break-inside: avoid;
            break-inside: avoid;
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

            width: 100% !important;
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

            padding: 10px 5px;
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
            font-size: 8px;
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

<div class="encabezado">

    <img
        src="<?= e($logo) ?>"
        alt="Logo laboratorio"
        class="logo"
    >


    <div class="laboratorio">

        <h1>

            <?= e($nombreLaboratorio) ?>

        </h1>


        <div class="nit">

            <?= e($nitLaboratorio) ?>

        </div>

    </div>

</div>


<!-- =================================================
     TÍTULO
================================================= -->

<div class="titulo">

    RESULTADOS DE LABORATORIO

</div>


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

                Nombres:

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
                    $examen['nombre_cups']
                    ?? 'No registrado'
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
                 *
                 * 1. RESULTADOS NORMALES
                 *
                 * 2. PARCIAL DE ORINA
                 *
                 * 3. COPROLÓGICO
                 *
                 * =================================================
                 */

                $resultadosNormalesAutorizacion = [];

                $resultadosOrinaAutorizacion = [];

                $resultadosCoprologicoAutorizacion = [];


                foreach (
                    $resultadosAreaAutorizacion
                    as $resultadoAutorizacion
                ) 
				{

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
                                                mostrarValorResultadoVista(
                                                    $resultadoAutorizacion[
                                                        'unidad'
                                                    ] ?? ''
                                                )
                                            ) ?>

                                        </td>


                                        <td class="col-referencia">

                                            <?= e(
                                                mostrarValorResultadoVista(
                                                    $resultadoAutorizacion[
                                                        'valor_referencia'
                                                    ] ?? ''
                                                )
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
                                                    mostrarValorResultadoVista(
                                                        $resultadoAutorizacion[
                                                            'unidad'
                                                        ] ?? ''
                                                    )
                                                ) ?>

                                            </td>


                                            <td class="col-referencia">

                                                <?= e(
                                                    mostrarValorResultadoVista(
                                                        $resultadoAutorizacion[
                                                            'valor_referencia'
                                                        ] ?? ''
                                                    )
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
                                                            mostrarValorResultadoVista(
                                                                $resultadoAutorizacion[
                                                                    'unidad'
                                                                ] ?? ''
                                                            )
                                                        ) ?>

                                                    </td>


                                                    <td class="col-referencia">

                                                        <?= e(
                                                            mostrarValorResultadoVista(
                                                                $resultadoAutorizacion[
                                                                    'valor_referencia'
                                                                ] ?? ''
                                                            )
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
             PROFESIONAL RESPONSABLE
        ================================================= -->

        <?php

        $profesionalAutorizacion = '';

        $firmaAutorizacion = '';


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
                $profesionalTemporal !== ''
            ) {

                $profesionalAutorizacion =
                    $profesionalTemporal;

                $firmaAutorizacion =
                    $firmaTemporal;

                break;
            }
        }

        ?>


        <?php if (
            $profesionalAutorizacion !== ''
        ): ?>


            <div class="profesional">


                <div class="profesional-contenido">


                    <div class="profesional-nombre">

                        <?= e(
                            $profesionalAutorizacion
                        ) ?>

                    </div>


                    <?php if (
                        $firmaAutorizacion !== ''
                    ): ?>

                        <div class="profesional-firma">

                            <?= e(
                                $firmaAutorizacion
                            ) ?>

                        </div>

                    <?php endif; ?>


                    <div class="profesional-firma">

                        Profesional responsable

                    </div>


                </div>


            </div>


        <?php endif; ?>


    <?php else: ?>


        <div class="alert alert-warning mt-3">

            No existen exámenes completos
            para esta autorización.

        </div>


    <?php endif; ?>


<?php endif; ?>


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