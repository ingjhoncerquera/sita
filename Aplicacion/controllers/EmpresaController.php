<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/EmpresaModel.php';
require_once __DIR__ . '/../models/ResultadoModel.php';
require_once __DIR__ . '/ResultadoEmpresaPDFController.php';
require_once __DIR__ . '/ResultadoController.php';


/*
|--------------------------------------------------------------------------
| DOMPDF
|--------------------------------------------------------------------------
*/

$dompdfAutoload =
    __DIR__ . '/../vendor/autoload.php';

if (file_exists($dompdfAutoload)) {

    require_once $dompdfAutoload;
}


use Dompdf\Dompdf;
use Dompdf\Options;


class EmpresaController extends Controller
{
    private $empresaModel;

    private $resultadoModel;


    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct()
    {
        $this->empresaModel =
            new EmpresaModel();

        $this->resultadoModel =
            new ResultadoModel();
    }


    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $empresas =
            $this->empresaModel->listar();

        $municipios =
            $this->empresaModel->listarMunicipios();


        $datos = [
            'titulo' =>
                'Empresas',

            'empresas' =>
                $empresas,

            'municipios' =>
                $municipios
        ];


        $this->view(
            'empresas/index',
            $datos
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREAR
    |--------------------------------------------------------------------------
    */

    public function crear()
    {
        $municipios =
            $this->empresaModel->listarMunicipios();


        $datos = [
            'titulo' =>
                'Nueva empresa',

            'municipios' =>
                $municipios
        ];


        $this->view(
            'empresas/crear',
            $datos
        );
    }


    /*
    |--------------------------------------------------------------------------
    | GUARDAR
    |--------------------------------------------------------------------------
    */

    public function guardar()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !==
            'POST'
        ) {

            $this->redirect(
                '/empresa'
            );
        }


        $datos = [

            'nit' =>
                trim(
                    $_POST['nit'] ?? ''
                ),

            'codigo' =>
                trim(
                    $_POST['codigo'] ?? ''
                ),

            'nombre' =>
                trim(
                    $_POST['nombre'] ?? ''
                ),

            'sigla' =>
                trim(
                    $_POST['sigla'] ?? ''
                ),

            'tipo' =>
                trim(
                    $_POST['tipo'] ?? ''
                ),

            'estado' =>
                trim(
                    $_POST['estado'] ??
                    'Activo'
                ),

            'municipioId' =>
                (int)(
                    $_POST['municipioId'] ??
                    0
                )
        ];


        if (
            $datos['nit'] === '' ||
            $datos['codigo'] === '' ||
            $datos['nombre'] === '' ||
            $datos['sigla'] === '' ||
            $datos['tipo'] === '' ||
            $datos['municipioId'] <= 0
        ) {

            $_SESSION['error'] =
                'Todos los campos obligatorios deben ser diligenciados.';

            $this->redirect(
                '/empresa/crear'
            );
        }


        try {

            $resultado =
                $this->empresaModel->crear(
                    $datos
                );


            if ($resultado) {

                $_SESSION['success'] =
                    'La empresa fue registrada correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible registrar la empresa.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error EmpresaController::guardar(): ' .
                $e->getMessage()
            );


            $_SESSION['error'] =
                'No fue posible registrar la empresa. ' .
                'Verifique que el NIT no esté registrado.';
        }


        $this->redirect(
            '/empresa'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDITAR
    |--------------------------------------------------------------------------
    */

    public function editar($id)
    {
        $empresa =
            $this->empresaModel->obtener(
                (int)$id
            );


        if (!$empresa) {

            $_SESSION['error'] =
                'La empresa no existe.';

            $this->redirect(
                '/empresa'
            );
        }


        $municipios =
            $this->empresaModel->listarMunicipios();


        $datos = [

            'titulo' =>
                'Editar empresa',

            'empresa' =>
                $empresa,

            'municipios' =>
                $municipios
        ];


        $this->view(
            'empresas/editar',
            $datos
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR
    |--------------------------------------------------------------------------
    */

    public function actualizar($id)
    {
        if (
            $_SERVER['REQUEST_METHOD'] !==
            'POST'
        ) {

            $this->redirect(
                '/empresa'
            );
        }


        $id =
            (int)$id;


        $empresa =
            $this->empresaModel->obtener(
                $id
            );


        if (!$empresa) {

            $_SESSION['error'] =
                'La empresa no existe.';

            $this->redirect(
                '/empresa'
            );
        }


        $datos = [

            'nit' =>
                trim(
                    $_POST['nit'] ?? ''
                ),

            'codigo' =>
                trim(
                    $_POST['codigo'] ?? ''
                ),

            'nombre' =>
                trim(
                    $_POST['nombre'] ?? ''
                ),

            'sigla' =>
                trim(
                    $_POST['sigla'] ?? ''
                ),

            'tipo' =>
                trim(
                    $_POST['tipo'] ?? ''
                ),

            'estado' =>
                trim(
                    $_POST['estado'] ??
                    'Activo'
                ),

            'municipioId' =>
                (int)(
                    $_POST['municipioId'] ??
                    0
                )
        ];


        if (
            $datos['nit'] === '' ||
            $datos['codigo'] === '' ||
            $datos['nombre'] === '' ||
            $datos['sigla'] === '' ||
            $datos['tipo'] === '' ||
            $datos['municipioId'] <= 0
        ) {

            $_SESSION['error'] =
                'Todos los campos obligatorios deben ser diligenciados.';

            $this->redirect(
                '/empresa/editar/' .
                $id
            );
        }


        try {

            $resultado =
                $this->empresaModel->actualizar(
                    $id,
                    $datos
                );


            if ($resultado) {

                $_SESSION['success'] =
                    'La empresa fue actualizada correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible actualizar la empresa.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error EmpresaController::actualizar(): ' .
                $e->getMessage()
            );


            $_SESSION['error'] =
                'No fue posible actualizar la empresa. ' .
                'Verifique que el NIT no esté registrado por otra empresa.';
        }


        $this->redirect(
            '/empresa'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ELIMINAR
    |--------------------------------------------------------------------------
    */

    public function eliminar($id)
    {
        $id =
            (int)$id;


        $empresa =
            $this->empresaModel->obtener(
                $id
            );


        if (!$empresa) {

            $_SESSION['error'] =
                'La empresa no existe.';

            $this->redirect(
                '/empresa'
            );
        }


        try {

            $resultado =
                $this->empresaModel->eliminar(
                    $id
                );


            if ($resultado) {

                $_SESSION['success'] =
                    'La empresa fue eliminada correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible eliminar la empresa.';
            }

        } catch (PDOException $e) {

            error_log(
                'Error EmpresaController::eliminar(): ' .
                $e->getMessage()
            );


            $_SESSION['error'] =
                'No se puede eliminar la empresa porque tiene información relacionada.';
        }


        $this->redirect(
            '/empresa'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PORTAL EMPRESARIAL
    |--------------------------------------------------------------------------
    |
    | LÓGICA:
    |
    | 1. El portal principal trabaja únicamente con el contrato vigente.
    |
    | 2. Las autorizaciones de contratos anteriores no desaparecen.
    |
    | 3. Los contratos anteriores se muestran en el histórico.
    |
    | 4. Mediante ?contrato=ID se puede consultar una vigencia anterior.
    |
    |--------------------------------------------------------------------------
    */

    public function portal()
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR SESIÓN
        |--------------------------------------------------------------------------
        */

        if (
            !Auth::estaAutenticado()
        ) {

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR ROL
        |--------------------------------------------------------------------------
        */

        if (
            Auth::rol() !==
            'Invitado'
        ) {

            $this->redirect(
                '/dashboard'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | EMPRESA AUTENTICADA
        |--------------------------------------------------------------------------
        */

        $idEmpresa =
            isset(
                $_SESSION['portal_empresa_id']
            )
                ? (int)
                    $_SESSION[
                        'portal_empresa_id'
                    ]
                : 0;


        if (
            $idEmpresa <= 0
        ) {

            $_SESSION['error'] =
                'No se encontró la empresa asociada a la sesión.';

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | INFORMACIÓN EMPRESA
        |--------------------------------------------------------------------------
        */

        $empresa =
            $this->empresaModel
                ->obtenerPortalEmpresa(
                    $idEmpresa
                );


        if (!$empresa) {

            $_SESSION['error'] =
                'No fue posible encontrar la empresa.';

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | TODOS LOS CONTRATOS DE LA EMPRESA
        |--------------------------------------------------------------------------
        */

        $contratos =
            $this->empresaModel
                ->listarContratosPortal(
                    $idEmpresa
                );


        /*
        |--------------------------------------------------------------------------
        | CONTRATO VIGENTE ACTUAL
        |--------------------------------------------------------------------------
        */

        $contratoVigente =
            $this->empresaModel
                ->obtenerContratoVigentePortal(
                    $idEmpresa
                );


        /*
        |--------------------------------------------------------------------------
        | CONTRATO SOLICITADO
        |--------------------------------------------------------------------------
        |
        | Si no se envía contrato:
        |
        |   Se muestra la vigencia actual.
        |
        | Si se envía contrato:
        |
        |   Se valida que pertenezca a la empresa.
        |
        | Esto permite consultar posteriormente el histórico.
        |
        |--------------------------------------------------------------------------
        */

        $idContratoConsulta =
            isset(
                $_GET['contrato']
            )
                ? (int)
                    $_GET['contrato']
                : 0;


        $contratoConsulta =
            null;


        $esHistorico =
            false;


        /*
        |--------------------------------------------------------------------------
        | VALIDAR CONTRATO SOLICITADO
        |--------------------------------------------------------------------------
        */

        if (
            $idContratoConsulta > 0
        ) {

            foreach (
                $contratos as $contrato
            ) {

                if (
                    (int)(
                        $contrato[
                            'id_contrato'
                        ] ?? 0
                    ) ===
                    $idContratoConsulta
                ) {

                    $contratoConsulta =
                        $contrato;

                    break;
                }
            }


            /*
            |--------------------------------------------------------------------------
            | SI NO PERTENECE A LA EMPRESA
            |--------------------------------------------------------------------------
            */

            if (
                !$contratoConsulta
            ) {

                $_SESSION['error'] =
                    'El contrato solicitado no pertenece a la empresa autenticada.';

                $this->redirect(
                    '/empresa/portal'
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | DETERMINAR SI ES HISTÓRICO
            |--------------------------------------------------------------------------
            */

            if (
                !$contratoVigente ||
                (int)(
                    $contratoVigente[
                        'id_contrato'
                    ] ?? 0
                ) !==
                (int)(
                    $contratoConsulta[
                        'id_contrato'
                    ] ?? 0
                )
            ) {

                $esHistorico =
                    true;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CONTRATO QUE SE MOSTRARÁ
        |--------------------------------------------------------------------------
        */

        if (
            $contratoConsulta
        ) {

            $contratoMostrado =
                $contratoConsulta;

        } else {

            $contratoMostrado =
                $contratoVigente;
        }


        /*
        |--------------------------------------------------------------------------
        | FACTURAS / AUTORIZACIONES
        |--------------------------------------------------------------------------
        |
        | IMPORTANTE:
        |
        | Si existe contrato vigente, el portal principal solamente consulta
        | las autorizaciones de ese contrato.
        |
        | Por lo tanto, las autorizaciones de contratos anteriores no
        | contaminan los totales actuales.
        |
        |--------------------------------------------------------------------------
        */

        $facturas = [];


        if (
            $contratoMostrado &&
            !empty(
                $contratoMostrado[
                    'id_contrato'
                ]
            )
        ) {

            $facturas =
                $this->empresaModel
                    ->listarFacturasPortalPorContrato(
                        $idEmpresa,
                        (int)(
                            $contratoMostrado[
                                'id_contrato'
                            ]
                        )
                    );
        }


        /*
        |--------------------------------------------------------------------------
        | AGRUPAR EXÁMENES POR FACTURA
        |--------------------------------------------------------------------------
        */

        $facturasAgrupadas = [];


        foreach (
            $facturas as $fila
        ) {

            $idFactura =
                (int)(
                    $fila['id_factura']
                    ?? 0
                );


            if (
                !isset(
                    $facturasAgrupadas[
                        $idFactura
                    ]
                )
            ) {

                $facturasAgrupadas[
                    $idFactura
                ] = $fila;


                $facturasAgrupadas[
                    $idFactura
                ]['examenes'] = [];
            }


            if (
                !empty(
                    $fila['id_examen']
                )
            ) {

                $facturasAgrupadas[
                    $idFactura
                ]['examenes'][] =
                    $fila;
            }
        }


        $facturas =
            array_values(
                $facturasAgrupadas
            );


        /*
        |--------------------------------------------------------------------------
        | TOTALES DE LA VIGENCIA MOSTRADA
        |--------------------------------------------------------------------------
        */

        $totalFacturas =
            count(
                $facturas
            );


        $totalExamenes =
            0;


        foreach (
            $facturas as $factura
        ) {

            $totalExamenes +=
                count(
                    $factura['examenes']
                    ?? []
                );
        }


        /*
        |--------------------------------------------------------------------------
        | HISTÓRICO
        |--------------------------------------------------------------------------
        |
        | Se prepara solamente con contratos diferentes al contrato vigente.
        |
        | No se eliminan datos.
        |
        | Cada contrato conserva sus propias autorizaciones.
        |
        |--------------------------------------------------------------------------
        */

        $historico = [];


        foreach (
            $contratos as $contrato
        ) {

            $idContrato =
                (int)(
                    $contrato[
                        'id_contrato'
                    ] ?? 0
                );


            if (
                $idContrato <= 0
            ) {

                continue;
            }


            /*
            |--------------------------------------------------------------------------
            | NO REPETIR LA VIGENCIA ACTUAL
            |--------------------------------------------------------------------------
            */

            if (
                $contratoVigente &&
                $idContrato ===
                (int)(
                    $contratoVigente[
                        'id_contrato'
                    ] ?? 0
                )
            ) {

                continue;
            }


            /*
            |--------------------------------------------------------------------------
            | CONSULTAR AUTORIZACIONES DEL CONTRATO
            |--------------------------------------------------------------------------
            */

            $facturasHistoricas =
                $this->empresaModel
                    ->listarFacturasPortalPorContrato(
                        $idEmpresa,
                        $idContrato
                    );


            /*
            |--------------------------------------------------------------------------
            | AGRUPAR AUTORIZACIONES
            |--------------------------------------------------------------------------
            */

            $facturasHistoricasAgrupadas =
                [];


            foreach (
                $facturasHistoricas as $filaHistorica
            ) {

                $idFacturaHistorica =
                    (int)(
                        $filaHistorica[
                            'id_factura'
                        ] ?? 0
                    );


                if (
                    !isset(
                        $facturasHistoricasAgrupadas[
                            $idFacturaHistorica
                        ]
                    )
                ) {

                    $facturasHistoricasAgrupadas[
                        $idFacturaHistorica
                    ] =
                        $filaHistorica;


                    $facturasHistoricasAgrupadas[
                        $idFacturaHistorica
                    ]['examenes'] = [];
                }


                if (
                    !empty(
                        $filaHistorica[
                            'id_examen'
                        ]
                    )
                ) {

                    $facturasHistoricasAgrupadas[
                        $idFacturaHistorica
                    ]['examenes'][] =
                        $filaHistorica;
                }
            }


            $facturasHistoricas =
                array_values(
                    $facturasHistoricasAgrupadas
                );


            /*
            |--------------------------------------------------------------------------
            | CONTAR EXÁMENES HISTÓRICOS
            |--------------------------------------------------------------------------
            */

            $totalExamenesHistoricos =
                0;


            foreach (
                $facturasHistoricas as $facturaHistorica
            ) {

                $totalExamenesHistoricos +=
                    count(
                        $facturaHistorica[
                            'examenes'
                        ] ?? []
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | GUARDAR INFORMACIÓN DEL HISTÓRICO
            |--------------------------------------------------------------------------
            */

            $historico[] = [

                'contrato' =>
                    $contrato,

                'facturas' =>
                    $facturasHistoricas,

                'totalFacturas' =>
                    count(
                        $facturasHistoricas
                    ),

                'totalExamenes' =>
                    $totalExamenesHistoricos
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | VISTA
        |--------------------------------------------------------------------------
        */

        $datos = [

            'titulo' =>
                'Portal empresarial',

            'empresa' =>
                $empresa,

            'contratos' =>
                $contratos,

            'contratoVigente' =>
                $contratoVigente,

            'contratoMostrado' =>
                $contratoMostrado,

            'contratoConsulta' =>
                $contratoConsulta,

            'esHistorico' =>
                $esHistorico,

            'historico' =>
                $historico,

            'facturas' =>
                $facturas,

            'totalFacturas' =>
                $totalFacturas,

            'totalExamenes' =>
                $totalExamenes
        ];


        $this->view(
            'empresas/portal',
            $datos
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DESCARGAR PDF DE UNA AUTORIZACIÓN
    |--------------------------------------------------------------------------
    |
    | Esta acción:
    |
    | 1. Verifica que exista una sesión empresarial.
    | 2. Obtiene la empresa autenticada.
    | 3. Valida opcionalmente el contrato solicitado.
    | 4. Busca las facturas pertenecientes a esa empresa.
    | 5. Busca exclusivamente la autorización solicitada.
    | 6. Una vez validada, delega la generación al nuevo controlador
    |    ResultadoEmpresaPDFController.
    |
    |--------------------------------------------------------------------------
    */

    public function descargarAutorizacionPdf()
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR SESIÓN
        |--------------------------------------------------------------------------
        */

        if (
            !Auth::estaAutenticado()
        ) {

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR ROL
        |--------------------------------------------------------------------------
        */

        if (
            Auth::rol() !==
            'Invitado'
        ) {

            $this->redirect(
                '/dashboard'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | EMPRESA DE LA SESIÓN
        |--------------------------------------------------------------------------
        */

        $idEmpresa =
            isset(
                $_SESSION['portal_empresa_id']
            )
                ? (int)
                    $_SESSION[
                        'portal_empresa_id'
                    ]
                : 0;


        if (
            $idEmpresa <= 0
        ) {

            $_SESSION['error'] =
                'No se encontró la empresa asociada a la sesión.';

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | AUTORIZACIÓN SOLICITADA
        |--------------------------------------------------------------------------
        */

        $autorizacion =
            trim(
                (string)(
                    $_GET['autorizacion']
                    ?? ''
                )
            );


        if (
            $autorizacion === ''
        ) {

            $_SESSION['error'] =
                'No se indicó una autorización válida.';

            $this->redirect(
                '/empresa/portal'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | CONTRATO SOLICITADO
        |--------------------------------------------------------------------------
        |
        | Se recibe desde el portal para evitar ambigüedades cuando una misma
        | autorización pudiera existir en diferentes vigencias.
        |
        |--------------------------------------------------------------------------
        */

        $idContrato =
            isset(
                $_GET['contrato']
            )
                ? (int)
                    $_GET['contrato']
                : 0;


        /*
        |--------------------------------------------------------------------------
        | OBTENER FACTURAS DE LA EMPRESA
        |--------------------------------------------------------------------------
        */

        if (
            $idContrato > 0
        ) {

            /*
            |--------------------------------------------------------------------------
            | VALIDAR QUE EL CONTRATO PERTENEZCA A LA EMPRESA
            |--------------------------------------------------------------------------
            */

            $contratos =
                $this->empresaModel
                    ->listarContratosPortal(
                        $idEmpresa
                    );


            $contratoValido =
                false;


            foreach (
                $contratos as $contrato
            ) {

                if (
                    (int)(
                        $contrato[
                            'id_contrato'
                        ] ?? 0
                    ) ===
                    $idContrato
                ) {

                    $contratoValido =
                        true;

                    break;
                }
            }


            if (
                !$contratoValido
            ) {

                $_SESSION['error'] =
                    'El contrato no pertenece a la empresa autenticada.';

                $this->redirect(
                    '/empresa/portal'
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | CONSULTAR SOLAMENTE ESE CONTRATO
            |--------------------------------------------------------------------------
            */

            $facturas =
                $this->empresaModel
                    ->listarFacturasPortalPorContrato(
                        $idEmpresa,
                        $idContrato
                    );

        } else {

            /*
            |--------------------------------------------------------------------------
            | COMPATIBILIDAD CON ENLACES ANTERIORES
            |--------------------------------------------------------------------------
            |
            | Si por alguna razón llega una URL antigua sin contrato, seguimos
            | validando contra todas las facturas de la empresa.
            |
            |--------------------------------------------------------------------------
            */

            $facturas =
                $this->empresaModel
                    ->listarFacturasPortal(
                        $idEmpresa
                    );
        }


        /*
        |--------------------------------------------------------------------------
        | COMPROBACIÓN PUNTUAL DE PROFESIONAL
        |--------------------------------------------------------------------------
        |
        | Esta comprobación solamente registra en el log lo que devuelve
        | EmpresaModel::listarFacturasPortalPorContrato().
        |
        | NO modifica los datos.
        | NO altera la consulta.
        | NO altera la vista.
        | NO altera la agrupación.
        |
        |--------------------------------------------------------------------------
        */

        foreach ($facturas as $filaComprobacion) {

            if (!empty($filaComprobacion['id_examen'])) {

                error_log(
                    'EMPRESA PORTAL - EXAMEN ' .
                    (int)$filaComprobacion['id_examen'] .
                    ' - AUTORIZACION ' .
                    (string)($filaComprobacion['autorizacion'] ?? '') .
                    ' - PROFESIONAL: ' .
                    (
                        isset($filaComprobacion['profesional'])
                            ? (string)$filaComprobacion['profesional']
                            : 'CAMPO NO EXISTE'
                    )
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | BUSCAR AUTORIZACIÓN
        |--------------------------------------------------------------------------
        */

        $facturaSeleccionada =
            null;


        foreach (
            $facturas as $fila
        ) {

            $autorizacionFila =
                trim(
                    (string)(
                        $fila['autorizacion']
                        ?? ''
                    )
                );


            if (
                $autorizacionFila ===
                $autorizacion
            ) {

                if (
                    $facturaSeleccionada ===
                    null
                ) {

                    $facturaSeleccionada =
                        $fila;

                    $facturaSeleccionada[
                        'examenes'
                    ] = [];
                }


                if (
                    !empty(
                        $fila['id_examen']
                    )
                ) {

                    $facturaSeleccionada[
                        'examenes'
                    ][] =
                        $fila;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR AUTORIZACIÓN
        |--------------------------------------------------------------------------
        */

        if (
            $facturaSeleccionada ===
            null
        ) {

            $_SESSION['error'] =
                'La autorización no pertenece a la empresa autenticada o al contrato solicitado.';

            $this->redirect(
                '/empresa/portal'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | AUTORIZACIÓN VALIDADA
        |--------------------------------------------------------------------------
        |
        | Toda la seguridad y pertenencia de la autorización ya fue comprobada
        | por EmpresaController.
        |
        | Ahora la generación del PDF queda exclusivamente en:
        |
        | ResultadoEmpresaPDFController
        |
        | y su vista:
        |
        | views/resultados/imprimirEmpresaPDF.php
        |
        |--------------------------------------------------------------------------
        */

        $controladorPdf =
            new ResultadoEmpresaPDFController();

        return $controladorPdf->generar();
    }


    /*
    |--------------------------------------------------------------------------
    | VER RESULTADO INDIVIDUAL DESDE EL PORTAL EMPRESARIAL
    |--------------------------------------------------------------------------
    |
    | IMPORTANTE:
    |
    | Esta acción NO genera ni abre directamente un PDF.
    |
    | El examen se valida primero contra las facturas de la empresa
    | autenticada. Después se obtiene su autorización y se utiliza
    | exactamente el mismo flujo que utiliza el Administrador:
    |
    | ResultadoController::imprimir()
    |
    | De esta manera Empresa y Administrador utilizan la misma vista,
    | la misma lógica de resultados, las mismas firmas y las mismas
    | imágenes de firma.
    |
    |--------------------------------------------------------------------------
    */

    public function verResultado()
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAR SESIÓN
        |--------------------------------------------------------------------------
        */

        if (
            !Auth::estaAutenticado()
        ) {

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR ROL
        |--------------------------------------------------------------------------
        */

        if (
            Auth::rol() !==
            'Invitado'
        ) {

            $this->redirect(
                '/dashboard'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | EMPRESA AUTENTICADA
        |--------------------------------------------------------------------------
        */

        $idEmpresa =
            isset(
                $_SESSION['portal_empresa_id']
            )
                ? (int)
                    $_SESSION[
                        'portal_empresa_id'
                    ]
                : 0;


        if (
            $idEmpresa <= 0
        ) {

            $_SESSION['error'] =
                'No se encontró la empresa asociada a la sesión.';

            $this->redirect(
                '/auth/login'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | ID DEL EXAMEN
        |--------------------------------------------------------------------------
        */

        $idExamen =
            isset(
                $_GET['id_examen']
            )
                ? (int)
                    $_GET['id_examen']
                : 0;


        if (
            $idExamen <= 0
        ) {

            $_SESSION['error'] =
                'El examen solicitado no es válido.';

            $this->redirect(
                '/empresa/portal'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR QUE EL EXAMEN PERTENEZCA A LA EMPRESA
        |--------------------------------------------------------------------------
        |
        | No utilizamos solamente obtenerExamen(), porque esa consulta
        | obtiene el examen por ID pero no necesariamente valida la
        | pertenencia de la empresa autenticada.
        |
        | listarFacturasPortal() ya devuelve únicamente información
        | perteneciente a la empresa indicada.
        |
        |--------------------------------------------------------------------------
        */

        $facturasEmpresa =
            $this->empresaModel
                ->listarFacturasPortal(
                    $idEmpresa
                );


        /*
        |--------------------------------------------------------------------------
        | BUSCAR EL EXAMEN DENTRO DE LA EMPRESA
        |--------------------------------------------------------------------------
        */

        $examenEmpresa =
            null;


        foreach (
            $facturasEmpresa as $fila
        ) {

            if (
                (int)(
                    $fila['id_examen']
                    ?? 0
                ) ===
                $idExamen
            ) {

                $examenEmpresa =
                    $fila;

                break;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | EXAMEN NO PERTENECE A LA EMPRESA
        |--------------------------------------------------------------------------
        */

        if (
            !$examenEmpresa
        ) {

            $_SESSION['error'] =
                'El examen solicitado no pertenece a la empresa autenticada.';

            $this->redirect(
                '/empresa/portal'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | OBTENER AUTORIZACIÓN DEL EXAMEN
        |--------------------------------------------------------------------------
        */

        $autorizacion =
            trim(
                (string)(
                    $examenEmpresa['autorizacion']
                    ?? ''
                )
            );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR AUTORIZACIÓN
        |--------------------------------------------------------------------------
        */

        if (
            $autorizacion === ''
        ) {

            $_SESSION['error'] =
                'No se encontró la autorización asociada al examen.';

            $this->redirect(
                '/empresa/portal'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | REDIRIGIR AL MISMO FLUJO DEL ADMINISTRADOR
        |--------------------------------------------------------------------------
        |
        | Administrador utiliza:
        |
        | ResultadoController
        |      ↓
        | imprimir
        |      ↓
        | autorización
        |      ↓
        | resultados/imprimir.php
        |
        | Empresa utilizará exactamente el mismo flujo.
        |
        |--------------------------------------------------------------------------
        */

        header(
            'Location: index.php?controller=resultado&action=imprimir&autorizacion=' .
            urlencode(
                $autorizacion
            )
        );

        exit;
    }
}

?>