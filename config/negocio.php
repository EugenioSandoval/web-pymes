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

    // Lo que el visitante puede marcar en "Tú dices qué necesitas" (el primero parte marcado).
    'modulos' => [
        ['icono' => 'monitor', 'titulo' => 'Página web', 'texto' => 'Rápida, para celular y para Google.'],
        ['icono' => 'calendario', 'titulo' => 'Reservas y agenda', 'texto' => 'Tus clientes eligen día y hora.'],
        ['icono' => 'carrito', 'titulo' => 'Tienda y pedidos', 'texto' => 'Catálogo con precios y carrito.'],
        ['icono' => 'documento', 'titulo' => 'Cotizaciones en PDF', 'texto' => 'Con tu logo y en minutos.'],
        ['icono' => 'whatsapp', 'titulo' => 'Avisos por WhatsApp', 'texto' => 'Confirmaciones y recordatorios solos.'],
        ['icono' => 'usuarios', 'titulo' => 'Clientes y equipo', 'texto' => 'Fichas, turnos y permisos.'],
        ['icono' => 'grafico', 'titulo' => 'Reportes', 'texto' => 'Ventas y pendientes del mes.'],
        ['icono' => 'chispa', 'titulo' => 'Algo propio de mi negocio', 'texto' => 'Nos cuentas y lo construimos.'],
    ],

    // Pasos para trabajar juntos.
    'proceso' => [
        ['icono' => 'mensaje', 'titulo' => 'Conversamos', 'texto' => 'Reunión gratis para entender tu negocio y lo que necesitas.'],
        ['icono' => 'lapiz', 'titulo' => 'Diseñamos', 'texto' => 'Te mostramos cómo se verá antes de construir nada.'],
        ['icono' => 'rayo', 'titulo' => 'Construimos', 'texto' => 'Avances semanales que puedes revisar desde tu celular.'],
        ['icono' => 'cohete', 'titulo' => 'Lanzamos y te acompañamos', 'texto' => 'Te enseñamos a usarlo y seguimos mejorándolo cada mes.'],
    ],

    // Garantías.
    'garantias' => [
        ['icono' => 'escudo', 'titulo' => 'Tus datos son tuyos', 'texto' => 'Si algún día te vas, te entregamos todo.'],
        ['icono' => 'mensaje', 'titulo' => 'Soporte cercano', 'texto' => 'Por WhatsApp, con alguien de la zona.'],
        ['icono' => 'documento', 'titulo' => 'Precio claro', 'texto' => 'Cotización por escrito, sin letra chica.'],
        ['icono' => 'lapiz', 'titulo' => 'Apruebas el diseño', 'texto' => 'No construimos hasta que te guste.'],
    ],

    // Preguntas de la sección "¿Tu negocio ya está en internet?". Edítalas aquí.
    'preguntas' => [
        ['pregunta' => '¿Todavía no tienes tu tienda en línea?', 'respuesta' => 'Vende las 24 horas, aunque tu local esté cerrado.'],
        ['pregunta' => '¿Te buscan en Google y no encuentran tus productos ni servicios?', 'respuesta' => 'Muéstralos con fotos, precios y un botón directo a tu WhatsApp.'],
        ['pregunta' => '¿Las cotizaciones te llegan por todos lados y algunas se pierden?', 'respuesta' => 'Tus clientes cotizan en tu web y tú las respondes desde un solo panel.'],
        ['pregunta' => '¿Anotas los pedidos en un cuaderno o en el chat?', 'respuesta' => 'Recibe, ordena y sigue cada pedido hasta la entrega.'],
        ['pregunta' => '¿Tus clientes tienen que llamarte para pedir una hora?', 'respuesta' => 'Que reserven en línea y reciban su confirmación al instante.'],
        ['pregunta' => '¿No sabes cuánto vendiste este mes sin sacar la calculadora?', 'respuesta' => 'Mira ventas, clientes y pendientes en reportes simples.'],
    ],

    // Los rubros (fotos, simulador y "antes y después") están en config/rubros.php.
];
