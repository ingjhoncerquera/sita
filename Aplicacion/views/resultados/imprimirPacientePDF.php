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
 * DETECTAR PDF ADJUNTO EN LA AUTORIZACIÓN
 * =========================================================
 */

$hayPdfAutorizacion = false;


if (
    $porAutorizacion
    &&
    !empty($examenes)
) {

    foreach (
        $examenes as $examenAdjunto
    ) {

        $resultadoPdfAutorizacion =
            trim(
                (string)(
                    $examenAdjunto['resultado_pdf']
                    ?? ''
                )
            );


        if (
            $resultadoPdfAutorizacion !== ''
        ) {

            $hayPdfAutorizacion =
                true;

            break;
        }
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
 * La firma de bacteriología NO se toma de todas las
 * bacteriólogas activas del sistema.
 *
 * Se toman exclusivamente los profesionales registrados
 * en examenes.profesional y examenes.firma para los exámenes
 * que hacen parte de este informe/autorización.
 *
 * Si valida 1 profesional: aparece 1 firma centrada.
 * Si validan 2: aparecen las 2 firmas.
 * Si validan 3: aparecen las 3 firmas.
 * La firma de la gerente se mantiene aparte y siempre va abajo.
 * =========================================================
 */

$gerenteNombre = '';
$gerenteTipoIdentificacion = '';
$gerenteIdentificacion = '';
$gerenteCargo = '';
$gerenteFirma = '';
$gerenteFirmaBase64 = '';

$bacteriologasFirmas = [];


try {

    $databaseFirmas =
        new Database();

    $conexionFirmas =
        $databaseFirmas->conectar();

    if ($conexionFirmas) {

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
              AND LOWER(TRIM(cargo)) LIKE '%gerente%'
            ORDER BY id_usuario ASC
            LIMIT 1
        ";

        $stmtGerente =
            $conexionFirmas->prepare($sqlGerente);

        $stmtGerente->execute();

        $datosGerente =
            $stmtGerente->fetch(PDO::FETCH_ASSOC);

        if (is_array($datosGerente)) {

            $gerenteNombre =
                trim((string)($datosGerente['nombre'] ?? ''));

            $gerenteTipoIdentificacion =
                trim((string)($datosGerente['tipo_identificacion'] ?? ''));

            $gerenteIdentificacion =
                trim((string)($datosGerente['identificacion'] ?? ''));

            $gerenteCargo =
                trim((string)($datosGerente['cargo'] ?? ''));

            $gerenteFirma =
                trim((string)($datosGerente['firma'] ?? ''));
        }


        /*
         * =================================================
         * BACTERIÓLOGOS QUE REALMENTE VALIDARON
         * =================================================
         *
         * Para una autorización se revisan TODOS sus exámenes.
         * Para un examen individual se revisa únicamente ese examen.
         */

        $examenesParaFirmas = [];

        if (
            isset($porAutorizacion)
            &&
            $porAutorizacion
            &&
            !empty($examenes)
        ) {
            $examenesParaFirmas = $examenes;

        } elseif (
            isset($examen)
            &&
            is_array($examen)
            &&
            !empty($examen)
        ) {
            $examenesParaFirmas = [$examen];
        }


        $profesionalesProcesados = [];

        foreach ($examenesParaFirmas as $examenFirma) {

            if (!is_array($examenFirma)) {
                continue;
            }

            $profesionalValidador =
                trim((string)($examenFirma['profesional'] ?? ''));

            $firmaValidador =
                trim((string)($examenFirma['firma'] ?? ''));

            /*
             * Sin profesional registrado no existe una firma
             * de bacteriología que podamos atribuir a este examen.
             */
            if ($profesionalValidador === '') {
                continue;
            }

            $claveProfesional =
                function_exists('mb_strtolower')
                    ? mb_strtolower($profesionalValidador, 'UTF-8')
                    : strtolower($profesionalValidador);

            $claveProfesional =
                preg_replace('/\s+/', ' ', trim($claveProfesional));

            /*
             * Si el mismo profesional validó varios exámenes,
             * su firma aparece una sola vez en el bloque final.
             */
            if (isset($profesionalesProcesados[$claveProfesional])) {
                continue;
            }

            /*
             * La firma que quedó guardada en el examen tiene prioridad,
             * porque corresponde a la firma utilizada al momento de validar.
             * Si no está disponible, se toma la firma actual del usuario.
             */
            $sqlProfesional = "
                SELECT
                    id_usuario,
                    tipo_identificacion,
                    identificacion,
                    nombre,
                    cargo,
                    firma
                FROM usuarios
                WHERE estado = 'Activo'
                  AND LOWER(TRIM(nombre)) = LOWER(TRIM(:nombre))
                LIMIT 1
            ";

            $stmtProfesional =
                $conexionFirmas->prepare($sqlProfesional);

            $stmtProfesional->execute([
                ':nombre' => $profesionalValidador
            ]);

            $datosProfesional =
                $stmtProfesional->fetch(PDO::FETCH_ASSOC);

            if (!is_array($datosProfesional)) {
                /*
                 * No inventar otra bacterióloga si el profesional
                 * registrado en el examen no existe en usuarios.
                 */
                continue;
            }

            $nombreProfesional =
                trim((string)($datosProfesional['nombre'] ?? $profesionalValidador));

            $identificacionProfesional =
                trim((string)($datosProfesional['identificacion'] ?? ''));

            $tipoIdentificacionProfesional =
                trim((string)($datosProfesional['tipo_identificacion'] ?? ''));

            $cargoProfesional =
                trim((string)($datosProfesional['cargo'] ?? ''));

            $firmaProfesional =
                $firmaValidador !== ''
                    ? $firmaValidador
                    : trim((string)($datosProfesional['firma'] ?? ''));

            if ($firmaProfesional === '') {
                continue;
            }

            /*
             * Área informativa según la identificación registrada.
             * Si posteriormente existe otra identificación, se muestra
             * el cargo pero no se inventa un área.
             */
            $areaProfesional = '';

            if ($identificacionProfesional === '40847919') {
                $areaProfesional =
                    'Área: Microscopía-Hematología-Microbiología';

            } elseif ($identificacionProfesional === '1117496664') {
                $areaProfesional =
                    'Área: Química-Inmunología-Pruebas Especiales';
            }

            $bacteriologasFirmas[] = [
                'nombre' => $nombreProfesional,
                'tipo_identificacion' => $tipoIdentificacionProfesional,
                'identificacion' => $identificacionProfesional,
                'cargo' => $cargoProfesional !== ''
                    ? $cargoProfesional
                    : 'Profesional responsable',
                'area' => $areaProfesional,
                'firma' => $firmaProfesional,
                'firma_base64' => ''
            ];

            $profesionalesProcesados[$claveProfesional] = true;
        }
    }

} catch (Throwable $e) {

    /*
     * No interrumpir la generación del PDF si falla la consulta.
     */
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


    if ($firma === '') {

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
 * CONVERTIR FIRMAS
 * =========================================================
 */

$gerenteFirmaBase64 =
    convertirFirmaBase64PDF(
        $gerenteFirma
    );

foreach ($bacteriologasFirmas as $indice => $bacteriologaFirma) {

    $bacteriologasFirmas[$indice]['firma_base64'] =
        convertirFirmaBase64PDF(
            $bacteriologaFirma['firma'] ?? ''
        );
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
        none;

    margin-bottom: 8px;

}


.datos-titulo {

    background:
        #DCEEFF;

    border-bottom:
        none;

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
        none;

}


.dato-paciente {

    padding:
        3px 0;

    border-bottom:
        none;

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
        none;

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
        #DCEEFF;

    border:
        1px solid #8FAFC7;

    padding: 4px;

    font-weight: bold;

    margin-bottom: 3px;

}


.microscopia-subtitulo {

    background:
        #DCEEFF;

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
        #DCEEFF;

    border:
        1px solid #8FAFC7;

    padding: 3px;

    font-size: 7px;

    text-align: left;

}


.tabla-resultados td {

    border:
        none;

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
 * FIRMAS BACTERIÓLOGAS
 * =========================================================
 */

.firmas-bacteriologas {

    width: 100%;

    margin-top: 35px;

    page-break-inside:
        avoid;

    text-align:
        center;

}


.firmas-bacteriologas-tabla {

    width: 100%;

    table-layout:
        fixed;

}


.firma-bacteriologa {

    width: 50%;

    padding:
        0 8px;

    vertical-align:
        top;

    text-align:
        center;

}


.firma-bacteriologa-contenido {

    width: 100%;

    text-align:
        center;

}


.firma-bacteriologa-imagen {

    height: 42px;

    margin-bottom: 2px;

    text-align:
        center;

}


.firma-bacteriologa-imagen img {

    max-width: 130px;

    max-height: 40px;

}


.firma-bacteriologa-linea {

    width: 175px;

    border-top:
        1px solid #555;

    margin:
        0 auto 3px auto;

}


.firma-bacteriologa-nombre {

    font-size: 7px;

    font-weight:
        bold;

    line-height:
        10px;

}


.firma-bacteriologa-datos {

    font-size: 6.5px;

    line-height:
        9px;

    margin-top: 1px;

}


.firma-bacteriologa-cargo {

    font-size: 6.5px;

    font-weight:
        bold;

    line-height:
        9px;

    margin-top: 1px;

}


.firma-bacteriologa-area {

    font-size: 6px;

    line-height:
        8px;

    margin-top: 1px;

}


/*
 * =========================================================
 * FIRMA GERENTE
 * =========================================================
 */

.gerente {

    margin-top: 20px;

    text-align:
        center;

    page-break-inside:
        avoid;

}


.gerente-contenido {

    width: 230px;

    margin:
        0 auto;

    text-align:
        center;

}


.gerente-firma-imagen {

    height: 42px;

    margin-bottom: 2px;

}


.gerente-firma-imagen img {

    max-width: 150px;

    max-height: 40px;

}


.gerente-linea {

    width: 230px;

    border-top:
        1px solid #555;

    margin:
        0 auto 3px auto;

}


.gerente-nombre {

    font-size: 8px;

    font-weight:
        bold;

    line-height:
        11px;

}


.gerente-datos {

    font-size: 6.5px;

    line-height:
        9px;

    margin-top: 1px;

}


.gerente-cargo {

    font-size: 6.5px;

    font-weight:
        bold;

    line-height:
        9px;

}


.alerta {

    border:
        none;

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

    bottom: -15mm;

    width: 100%;

    height: 11mm;

    border-top:
        1px solid #999;

    padding-top: 3px;

    text-align:
        center;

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


        <!-- =================================================
     FIRMAS DE BACTERIÓLOGOS
================================================= -->

<?php if (!empty($bacteriologasFirmas)): ?>

    <?php
    $cantidadBacteriologos = count($bacteriologasFirmas);
    $anchoFirma =
        $cantidadBacteriologos > 0
            ? (100 / $cantidadBacteriologos)
            : 100;
    ?>

    <div class="firmas-bacteriologas">

        <table class="firmas-bacteriologas-tabla">

            <tr>

                <?php foreach ($bacteriologasFirmas as $bacteriologa): ?>

                    <td
                        class="firma-bacteriologa"
                        style="width: <?= $anchoFirma ?>%;"
                    >

                        <div class="firma-bacteriologa-contenido">

                            <?php if (
                                !empty($bacteriologa['firma_base64'])
                            ): ?>

                                <div class="firma-bacteriologa-imagen">

                                    <img
                                        src="<?= $bacteriologa['firma_base64'] ?>"
                                        alt="Firma profesional responsable"
                                    >

                                </div>

                            <?php else: ?>

                                <div class="firma-bacteriologa-imagen">
                                    &nbsp;
                                </div>

                            <?php endif; ?>

                            <div class="firma-bacteriologa-linea">
                            </div>

                            <div class="firma-bacteriologa-nombre">

                                Validado por:

                                <?= e(
                                    $bacteriologa['nombre'] ?? ''
                                ) ?>

                            </div>

                            <div class="firma-bacteriologa-datos">

                                <?= e(
                                    trim(
                                        ($bacteriologa['tipo_identificacion'] ?? '') !== ''
                                            ? ($bacteriologa['tipo_identificacion'] ?? '')
                                                . ' '
                                                . ($bacteriologa['identificacion'] ?? '')
                                            : 'CC '
                                                . ($bacteriologa['identificacion'] ?? '')
                                    )
                                ) ?>

                            </div>

                            <div class="firma-bacteriologa-cargo">

                                Profesional responsable

                            </div>

                            <?php if (
                                trim((string)($bacteriologa['area'] ?? '')) !== ''
                            ): ?>

                                <div class="firma-bacteriologa-area">

                                    <?= e(
                                        $bacteriologa['area']
                                    ) ?>

                                </div>

                            <?php endif; ?>

                        </div>

                    </td>

                <?php endforeach; ?>

            </tr>

        </table>

    </div>

<?php endif; ?>


<!-- =================================================
     FIRMA DE LA GERENTE
================================================= -->


        <?php if (
            $gerenteNombre !== ''
        ): ?>


            <div class="gerente">

                <div class="gerente-contenido">


                    <?php if (
                        $gerenteFirmaBase64 !== ''
                    ): ?>

                        <div class="gerente-firma-imagen">

                            <img
                                src="<?= $gerenteFirmaBase64 ?>"
                                alt="Firma gerente"
                            >

                        </div>

                    <?php else: ?>

                        <div class="gerente-firma-imagen">

                            &nbsp;

                        </div>

                    <?php endif; ?>


                    <div class="gerente-linea">

                    </div>


                    <div class="gerente-nombre">

                        <?= e(
                            $gerenteNombre
                        ) ?>

                    </div>


                    <div class="gerente-datos">

                        <?php if (
                            $gerenteTipoIdentificacion !== ''
                            ||
                            $gerenteIdentificacion !== ''
                        ): ?>

                            <?= e(
                                trim(
                                    $gerenteTipoIdentificacion
                                    . ' '
                                    . $gerenteIdentificacion
                                )
                            ) ?>

                        <?php endif; ?>

                    </div>


                    <?php if (
                        $gerenteCargo !== ''
                    ): ?>

                        <div class="gerente-cargo">

                            <?= e(
                                $gerenteCargo
                            ) ?>

                        </div>

                    <?php endif; ?>


                </div>

            </div>


        <?php endif; ?>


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


                <?php if (
                    $hayPdfAutorizacion
                ): ?>


                    <div class="alerta">

                        Algunos resultados de esta autorización
                        se encuentran disponibles como archivos PDF adjuntos.
                        Consulte los archivos adjuntos para visualizar
                        dichos resultados.

                    </div>


                <?php endif; ?>


            <?php elseif (
                $hayPdfAutorizacion
            ): ?>


                <div class="alerta">

                    Los resultados de los exámenes de esta autorización
                    fueron entregados mediante archivos PDF adjuntos.
                    Consulte los archivos adjuntos para visualizar
                    los resultados.

                </div>


            <?php else: ?>


                <div class="alerta">

                    No existen resultados registrados
                    para esta autorización.

                </div>


            <?php endif; ?>


            <!-- =================================================
     FIRMAS DE BACTERIÓLOGOS
================================================= -->

<?php if (!empty($bacteriologasFirmas)): ?>

    <?php
    $cantidadBacteriologos = count($bacteriologasFirmas);
    $anchoFirma =
        $cantidadBacteriologos > 0
            ? (100 / $cantidadBacteriologos)
            : 100;
    ?>

    <div class="firmas-bacteriologas">

        <table class="firmas-bacteriologas-tabla">

            <tr>

                <?php foreach ($bacteriologasFirmas as $bacteriologa): ?>

                    <td
                        class="firma-bacteriologa"
                        style="width: <?= $anchoFirma ?>%;"
                    >

                        <div class="firma-bacteriologa-contenido">

                            <?php if (
                                !empty($bacteriologa['firma_base64'])
                            ): ?>

                                <div class="firma-bacteriologa-imagen">

                                    <img
                                        src="<?= $bacteriologa['firma_base64'] ?>"
                                        alt="Firma profesional responsable"
                                    >

                                </div>

                            <?php else: ?>

                                <div class="firma-bacteriologa-imagen">
                                    &nbsp;
                                </div>

                            <?php endif; ?>

                            <div class="firma-bacteriologa-linea">
                            </div>

                            <div class="firma-bacteriologa-nombre">

                                Validado por:

                                <?= e(
                                    $bacteriologa['nombre'] ?? ''
                                ) ?>

                            </div>

                            <div class="firma-bacteriologa-datos">

                                <?= e(
                                    trim(
                                        ($bacteriologa['tipo_identificacion'] ?? '') !== ''
                                            ? ($bacteriologa['tipo_identificacion'] ?? '')
                                                . ' '
                                                . ($bacteriologa['identificacion'] ?? '')
                                            : 'CC '
                                                . ($bacteriologa['identificacion'] ?? '')
                                    )
                                ) ?>

                            </div>

                            <div class="firma-bacteriologa-cargo">

                                Profesional responsable

                            </div>

                            <?php if (
                                trim((string)($bacteriologa['area'] ?? '')) !== ''
                            ): ?>

                                <div class="firma-bacteriologa-area">

                                    <?= e(
                                        $bacteriologa['area']
                                    ) ?>

                                </div>

                            <?php endif; ?>

                        </div>

                    </td>

                <?php endforeach; ?>

            </tr>

        </table>

    </div>

<?php endif; ?>


<!-- =================================================
     FIRMA DE LA GERENTE
================================================= -->


            <?php if (
                $gerenteNombre !== ''
            ): ?>


                <div class="gerente">

                    <div class="gerente-contenido">


                        <?php if (
                            $gerenteFirmaBase64 !== ''
                        ): ?>

                            <div class="gerente-firma-imagen">

                                <img
                                    src="<?= $gerenteFirmaBase64 ?>"
                                    alt="Firma gerente"
                                >

                            </div>

                        <?php else: ?>

                            <div class="gerente-firma-imagen">

                                &nbsp;

                            </div>

                        <?php endif; ?>


                        <div class="gerente-linea">

                        </div>


                        <div class="gerente-nombre">

                            Verificado por:

                            <?= e(
                                $gerenteNombre
                            ) ?>

                        </div>


                        <div class="gerente-datos">

                            <?php if (
                                $gerenteTipoIdentificacion !== ''
                                ||
                                $gerenteIdentificacion !== ''
                            ): ?>

                                <?= e(
                                    trim(
                                        $gerenteTipoIdentificacion
                                        . ' '
                                        . $gerenteIdentificacion
                                    )
                                ) ?>

                            <?php endif; ?>

                        </div>


                        <?php if (
                            $gerenteCargo !== ''
                        ): ?>

                            <div class="gerente-cargo">

                                <?= e(
                                    $gerenteCargo
                                ) ?>

                            </div>

                        <?php endif; ?>


                    </div>

                </div>


            <?php endif; ?>


        <?php else: ?>


            <div class="alerta">

                No existen exámenes registrados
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