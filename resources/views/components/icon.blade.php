@props(['name' => '', 'class' => ''])

@php
$map = [
    'dashboard' => 'dashboard',
    'pacientes' => 'group',
    'citas' => 'event',
    'historias' => 'clinical_notes',
    'diagnostico' => 'stethoscope',
    'tratamiento' => 'medication',
    'seguimiento' => 'monitoring',
    'rrhh' => 'badge',
    'finanzas' => 'payments',
    'administracion' => 'settings',
    'estrategicos' => 'strategy',
    'operativos' => 'medical_services',
    'calidad' => 'verified',
    'innovacion' => 'lightbulb',
    'planeamiento' => 'account_tree',
    'usuario' => 'person',
    'salir' => 'logout',
    'menu' => 'menu',
    'cerrar' => 'close',
    'calendario' => 'calendar_today',
    'reloj' => 'schedule',
    'buscar' => 'search',
    'mas' => 'add',
    'verificar' => 'check_circle',
    'cancelar' => 'cancel',
    'editar' => 'edit',
    'eliminar' => 'delete',
    'pago' => 'payments',
    'nota' => 'note',
    'historia' => 'history_edu',
    'tooth' => 'dentistry',
    'seleccionar' => 'select_check_box',
    'pdf' => 'picture_as_pdf',
    'excel' => 'table_chart',
    'filtro' => 'filter_list',
    'ordenar' => 'sort',
    'mas-opciones' => 'more_vert',
    'check' => 'check',
    'atras' => 'arrow_back',
    'adelante' => 'arrow_forward',
    'descargar' => 'download',
    'subir' => 'upload',
    'imprimir' => 'print',
    'email' => 'mail',
    'telefono' => 'phone',
    'direccion' => 'location_on',
    'web' => 'language',
    'info' => 'info',
    'advertencia' => 'warning',
    'error-icon' => 'error',
    'exito' => 'check_circle',
    'vacio' => 'inbox',
    'cargando' => 'sync',
    'configuracion' => 'settings',
    'notificacion' => 'notifications',
    'ayuda' => 'help_outline',
    'reporte' => 'description',
    'dashboard-icon' => 'grid_view',
    'tratamiento-icon' => 'healing',
];
$icono = $map[$name] ?? $name;
$archivo = 'components.icons.' . $icono;
$fallbackArchivo = 'components.icons.help_outline';
$claseSvg = trim('icono-svg ' . $class);
@endphp

<span class="{{ $claseSvg }}" {{ $attributes }}>
    @if (view()->exists($archivo))
        <x-dynamic-component :component="'icons.' . $icono" />
    @else
        <x-dynamic-component :component="'icons.help_outline'" />
    @endif
</span>
