<?php

// Datos de contacto de la página de venta. Se cambian en el archivo .env.
return [
    'nombre' => env('NEGOCIO_NOMBRE', 'Mostrador Digital'),
    'whatsapp' => env('NEGOCIO_WHATSAPP', '56900000000'), // formato internacional sin "+"
    'email' => env('NEGOCIO_EMAIL', 'contacto@mostradordigital.cl'),
    'ciudad' => env('NEGOCIO_CIUDAD', 'Chillán, Ñuble'),

    // Paquetes que aparecen en la página. Precios en CLP, sin IVA.
    'paquetes' => [
        [
            'nombre' => 'Web informativa',
            'para' => 'Para que te encuentren en Google y te escriban.',
            'desde' => 250000,
            'mensual' => 25000,
            'destacado' => false,
            'incluye' => [
                'Hasta 5 secciones adaptadas a celular',
                'Botón de WhatsApp y formulario de contacto',
                'Ubicación en Google Maps',
                'Dominio .cl y correo con tu nombre',
            ],
        ],
        [
            'nombre' => 'Web con reservas o pedidos',
            'para' => 'Para recibir horas, pedidos o cotizaciones en línea.',
            'desde' => 600000,
            'mensual' => 50000,
            'destacado' => true,
            'incluye' => [
                'Todo lo de la web informativa',
                'Agenda de horas o pedidos en línea',
                'Catálogo de productos o servicios',
                'Cotizador simple',
                'Panel para editar tus contenidos',
            ],
        ],
        [
            'nombre' => 'Plataforma con gestión',
            'para' => 'Para ordenar clientes, equipo y operación en un solo lugar.',
            'desde' => 1500000,
            'mensual' => 100000,
            'destacado' => false,
            'incluye' => [
                'Todo lo de la web con reservas',
                'Gestión de clientes y trabajadores',
                'Cotizaciones en PDF',
                'Calendario de eventos y turnos',
                'Reportes y módulos a tu medida',
            ],
        ],
    ],

    // Lo que hacemos (tarjetas de servicios).
    'servicios' => [
        ['icono' => 'monitor', 'titulo' => 'Página web profesional', 'texto' => 'Rápida, adaptada a celular y lista para aparecer en Google.'],
        ['icono' => 'whatsapp', 'titulo' => 'WhatsApp automático', 'texto' => 'Confirmaciones, recordatorios y avisos que salen solos. Menos inasistencias.'],
        ['icono' => 'carrito', 'titulo' => 'Tienda y pedidos en línea', 'texto' => 'Catálogo con precios, carrito y pedidos que llegan ordenados.'],
        ['icono' => 'calendario', 'titulo' => 'Reservas y agenda', 'texto' => 'Tus clientes eligen día y hora; tú ves la agenda de todo el equipo.'],
        ['icono' => 'documento', 'titulo' => 'Cotizaciones en PDF', 'texto' => 'Crea, envía y sigue cotizaciones con tu logo en minutos.'],
        ['icono' => 'usuarios', 'titulo' => 'Clientes y trabajadores', 'texto' => 'Fichas, historial, turnos y permisos para cada persona.'],
        ['icono' => 'grafico', 'titulo' => 'Reportes del negocio', 'texto' => 'Ventas, reservas y pendientes del mes, sin planillas.'],
    ],

    // Pasos para trabajar juntos.
    'proceso' => [
        ['icono' => 'mensaje', 'titulo' => 'Conversamos', 'texto' => 'Reunión gratis para entender tu negocio y lo que necesitas.'],
        ['icono' => 'lapiz', 'titulo' => 'Diseñamos', 'texto' => 'Te mostramos cómo se verá antes de construir nada.'],
        ['icono' => 'rayo', 'titulo' => 'Construimos', 'texto' => 'Avances semanales que puedes revisar desde tu celular.'],
        ['icono' => 'cohete', 'titulo' => 'Lanzamos y te acompañamos', 'texto' => 'Te enseñamos a usarlo y seguimos mejorándolo cada mes.'],
    ],

    // Qué incluye la mensualidad.
    'mensualidad' => ['Hosting y dominio', 'Certificado de seguridad (candado)', 'Respaldos diarios', 'Soporte por WhatsApp', 'Horas de cambios y mejoras', 'Actualizaciones de seguridad'],

    // Garantías.
    'garantias' => [
        ['icono' => 'escudo', 'titulo' => 'Tus datos son tuyos', 'texto' => 'Si algún día te vas, te entregamos todo.'],
        ['icono' => 'mensaje', 'titulo' => 'Soporte cercano', 'texto' => 'Por WhatsApp, con alguien de la zona.'],
        ['icono' => 'documento', 'titulo' => 'Precio claro', 'texto' => 'Cotización por escrito, sin letra chica.'],
        ['icono' => 'lapiz', 'titulo' => 'Apruebas el diseño', 'texto' => 'No construimos hasta que te guste.'],
    ],

    // Preguntas de la sección "¿Tu negocio ya está en internet?". Edítalas aquí.
    'preguntas' => [
        ['icono' => 'celular', 'pregunta' => '¿Todavía no tienes tu tienda en línea?', 'respuesta' => 'Vende las 24 horas, aunque tu local esté cerrado.'],
        ['icono' => 'hoja', 'pregunta' => '¿Te buscan en Google y no encuentran tus productos ni servicios?', 'respuesta' => 'Muéstralos con fotos, precios y un botón directo a tu WhatsApp.'],
        ['icono' => 'documento', 'pregunta' => '¿Las cotizaciones te llegan por todos lados y algunas se pierden?', 'respuesta' => 'Tus clientes cotizan en tu web y tú las respondes desde un solo panel.'],
        ['icono' => 'check', 'pregunta' => '¿Anotas los pedidos en un cuaderno o en el chat?', 'respuesta' => 'Recibe, ordena y sigue cada pedido hasta la entrega.'],
        ['icono' => 'calendario', 'pregunta' => '¿Tus clientes tienen que llamarte para pedir una hora?', 'respuesta' => 'Que reserven en línea y reciban su confirmación al instante.'],
        ['icono' => 'usuarios', 'pregunta' => '¿No sabes cuánto vendiste este mes sin sacar la calculadora?', 'respuesta' => 'Mira ventas, clientes y pendientes en reportes simples.'],
    ],

    // Los rubros (fotos, simulador, calculadora, chat y "antes y después") están en config/rubros.php.
];
