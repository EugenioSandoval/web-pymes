<?php

// Un bloque por rubro. Todo lo que la página de venta muestra de un rubro sale de aquí:
// portada, simulador y "antes y después".
//
// - La llave (por ejemplo 'veterinarias') es también el enlace directo para anuncios: /?rubro=veterinarias
// - 'foto' es la grande de la portada y 'foto_tarjeta' la de la sección Rubros. Cada una puede ser el ID
//   de una foto de Pexels (número) o una ruta dentro de public/, por ejemplo 'img/rubros/salud.webp'
//   (con su versión liviana 'salud-chica.webp' para celulares). 'salud-compartir.jpg' es la que se ve al
//   compartir el enlace del rubro por WhatsApp.
// - 'foco' y 'foco_tarjeta' indican qué parte de la foto no se debe cortar (horizontal vertical).
// - 'foto_fondo' es opcional: divide la portada en diagonal, con esa segunda foto detrás de la principal.
//   Lleva también 'foco_fondo' y 'alt_fondo'. Con 'foco_dividida' se corre la foto principal para que
//   el corte no tape a la persona, y con 'foto_dividida' se usa otra versión de ella solo en la portada.
// - El orden de los bloques es el orden en que se muestran; el primero es el que abre la página.
// - Los negocios, personas y precios del simulador son de ejemplo.
return [

    'panaderias' => [
        'nombre' => 'Panaderías y pastelerías', 'corto' => 'Panaderías y pastelerías', 'palabra' => 'panaderías y pastelerías', 'icono' => 'pan',
        'foto' => 'img/rubros/panaderias.webp', 'foco' => '70% 20%', // Pexels 8477963
        'foto_tarjeta' => 'img/rubros/panaderias-tarjeta.webp', 'foco_tarjeta' => '50% 25%', // Pexels 8478178
        'alt' => 'Pastelero sonriendo mientras decora una torta',
        'foto_fondo' => 'img/rubros/panaderias-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 19029378
        'alt_fondo' => 'Panadero que trae dos bandejas llenas de pan',
        'gancho' => 'Encargos ordenados y ninguna torta olvidada.',
        'detalle' => 'Catálogo con precios, encargos por fecha de entrega y despacho.',
        'funciones' => [['carrito', 'Pedidos en línea'], ['calendario', 'Entregas por día'], ['grafico', 'Ventas por producto']],
        'simulador' => [
            'negocio' => 'Pastelería La Nogalina', 'accion' => 'Encargar', 'pregunta_hora' => '¿Cuándo lo retiras?',
            'servicios' => [['Torta selva negra, 20 personas', 32000], ['Kuchen de nuez', 14000], ['24 berlines de crema', 19000]],
            'horas' => ['Vie 17:00', 'Sáb 10:00', 'Sáb 13:00', 'Dom 11:00'],
            'panel' => 'Encargos de la semana', 'contador' => 'Encargos', 'cantidad' => 18, 'total' => 438000,
            'filas' => [['Jue 12:00', 'Torta de mil hojas · 15 pers.'], ['Vie 16:00', '30 empanadas de pino'], ['Sáb 11:00', 'Torta de novios · 60 pers.']],
        ],
        'antes' => ['Encargos en un cuaderno o en el WhatsApp personal', 'Pedidos olvidados el día del evento', 'Llamadas para preguntar precios y sabores'],
        'ahora' => ['Catálogo con precios y fecha de entrega', 'Lista de producción del día armada sola', 'Aviso al cliente cuando su pedido está listo'],
        'resultado' => 'Más encargos para eventos y cero sorpresas el sábado.',
    ],

    'veterinarias' => [
        'nombre' => 'Veterinarias', 'corto' => 'Veterinarias', 'palabra' => 'veterinarias', 'icono' => 'huella',
        'foto' => 'img/rubros/veterinarias.webp', 'foco' => '40% 20%', // Pexels 6235650
        'foto_tarjeta' => 'img/rubros/veterinarias-tarjeta.webp', 'foco_tarjeta' => '45% 48%', // Pexels 6235664
        'alt' => 'Veterinario revisando a un perro pomerania en la consulta',
        'foto_fondo' => 'img/rubros/veterinarias-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 39550296
        'foco_dividida' => '6vw 20%',
        'alt_fondo' => 'Veterinaria sonriendo con un gatito en brazos',
        'gancho' => 'Vacunas al día y dueños que vuelven.',
        'detalle' => 'Historia clínica por mascota, agenda, vacunas y peluquería.',
        'funciones' => [['documento', 'Historia clínica'], ['calendario', 'Agenda de citas'], ['campana', 'Aviso de vacunas']],
        'simulador' => [
            'negocio' => 'Veterinaria Patitas', 'accion' => 'Reservar hora', 'pregunta_hora' => 'Elige tu hora',
            'servicios' => [['Control general', 22000], ['Vacuna antirrábica', 18000], ['Baño y peluquería', 25000]],
            'horas' => ['10:00', '12:30', '16:15', '17:30'],
            'panel' => 'Pacientes de hoy', 'contador' => 'Mascotas de hoy', 'cantidad' => 12, 'total' => 264000,
            'filas' => [['09:30', 'Luna · Control'], ['11:00', 'Rocky · Vacuna'], ['15:30', 'Michi · Peluquería']],
        ],
        'antes' => ['Fichas en papel que se pierden', 'Vacunas que el dueño olvida', 'Consulta y peluquería mezcladas en un cuaderno'],
        'ahora' => ['Historia clínica de cada mascota con sus exámenes', 'Aviso automático de vacunas y controles', 'Agenda separada para consulta y peluquería'],
        'resultado' => 'Mascotas al día y dueños que vuelven sin que los llames.',
    ],

    'talleres' => [
        'nombre' => 'Talleres y servicios técnicos', 'corto' => 'Talleres', 'palabra' => 'talleres', 'icono' => 'herramienta',
        'foto' => 'img/rubros/talleres.webp', 'foco' => '55% 35%', // Pexels 6870309
        'foto_tarjeta' => 'img/rubros/talleres-tarjeta.webp', 'foco_tarjeta' => '55% 0%', // Pexels 6870320
        'alt' => 'Mecánico sonriendo mientras revisa una orden en su tablet',
        'foto_fondo' => 'img/rubros/talleres-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 6870302
        'foco_dividida' => '4vw 35%',
        'alt_fondo' => 'El mismo mecánico revisando los frenos de un auto',
        'gancho' => 'Cotiza rápido, entrega a tiempo y que vuelvan.',
        'detalle' => 'Cotizaciones, órdenes de trabajo e historial por patente.',
        'funciones' => [['documento', 'Órdenes de trabajo'], ['auto', 'Historial por patente'], ['whatsapp', 'Aviso de retiro']],
        'simulador' => [
            'negocio' => 'Taller Los Robles', 'accion' => 'Agendar', 'pregunta_hora' => '¿Cuándo lo traes?',
            'servicios' => [['Cambio de aceite y filtro', 45000], ['Revisión de frenos', 25000], ['Mantención 30.000 km', 120000]],
            'horas' => ['Lun 09:00', 'Lun 15:00', 'Mar 10:30', 'Mié 09:00'],
            'panel' => 'Órdenes de trabajo', 'contador' => 'Autos en agenda', 'cantidad' => 8, 'total' => 640000,
            'filas' => [['En taller', 'Toyota Yaris · Frenos'], ['Listo', 'Kia Rio · Mantención'], ['Cotizado', 'Hyundai Accent · Embrague']],
        ],
        'antes' => ['Presupuestos en papel que se pierden', 'Clientes que llaman a preguntar si su auto está listo', 'Sin historial de lo que se le hizo a cada vehículo'],
        'ahora' => ['Cotización en PDF enviada por WhatsApp', 'Estado de cada orden y aviso de retiro', 'Historial completo por patente'],
        'resultado' => 'Clientes que vuelven y menos tiempo al teléfono.',
    ],

    'cabanas' => [
        'nombre' => 'Cabañas y turismo rural', 'corto' => 'Cabañas', 'palabra' => 'cabañas', 'icono' => 'hoja',
        'foto' => 'img/rubros/cabanas.webp', 'foco' => '75% 50%', // Pexels 9956964
        'foto_tarjeta' => 'img/rubros/cabanas-tarjeta.webp', 'foco_tarjeta' => '45% 50%', // otro recorte de la misma foto
        'alt' => 'Terraza de una cabaña de madera frente a un lago con montañas',
        'foto_fondo' => 'img/rubros/cabanas-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 17318561
        'alt_fondo' => 'Pareja tomando café en la terraza de una cabaña',
        'gancho' => 'Reservas con abono y sin fechas cruzadas.',
        'detalle' => 'Calendario de disponibilidad, abonos y promociones.',
        'funciones' => [['calendario', 'Disponibilidad'], ['tarjeta', 'Reserva con abono'], ['mensaje', 'Promociones']],
        'simulador' => [
            'negocio' => 'Cabañas Las Trancas', 'accion' => 'Reservar', 'pregunta_hora' => 'Elige tus fechas',
            'servicios' => [['Cabaña para 4, por noche', 75000], ['Cabaña para 6, por noche', 95000], ['Domo con tinaja, por noche', 110000]],
            'horas' => ['8 al 10', '15 al 17', '22 al 24', '29 al 31'],
            'panel' => 'Reservas del mes', 'contador' => 'Reservas', 'cantidad' => 13, 'total' => 1840000,
            'filas' => [['1 al 3', 'Cabaña 2 · Familia Soto'], ['5 al 7', 'Domo 1 · Paula y Andrés'], ['8 al 10', 'Cabaña 4 · Abono pagado']],
        ],
        'antes' => ['Reservas por teléfono y transferencias que revisar', 'Dos familias para la misma fecha', 'Temporada baja sin cómo ofrecer promociones'],
        'ahora' => ['Calendario de disponibilidad en la web', 'Reserva con abono y confirmación', 'Lista de clientes para avisar promociones'],
        'resultado' => 'Más noches ocupadas, también en temporada baja.',
    ],

    'dental' => [
        'nombre' => 'Clínicas dentales', 'corto' => 'Dental', 'palabra' => 'clínicas dentales', 'icono' => 'diente',
        'foto' => 'img/rubros/dental.webp', 'foco' => '55% 20%', // Pexels 5622001
        'foto_tarjeta' => 'img/rubros/dental-tarjeta.webp', 'foco_tarjeta' => '30% 15%', // Pexels 5622003
        'alt' => 'Paciente sonriendo mientras la atiende su dentista',
        'gancho' => 'Más tratamientos aceptados, menos sillones vacíos.',
        'detalle' => 'Agenda por sillón, presupuestos por etapas y control de abonos.',
        'funciones' => [['calendario', 'Agenda por sillón'], ['documento', 'Presupuesto por etapas'], ['tarjeta', 'Control de abonos']],
        'simulador' => [
            'negocio' => 'Clínica Dental Ñuble', 'accion' => 'Reservar hora', 'pregunta_hora' => 'Elige tu hora',
            'servicios' => [['Limpieza dental', 35000], ['Evaluación de ortodoncia', 20000], ['Blanqueamiento', 90000]],
            'horas' => ['10:00', '12:15', '15:30', '18:00'],
            'panel' => 'Sillones de hoy', 'contador' => 'Pacientes de hoy', 'cantidad' => 9, 'total' => 412000,
            'filas' => [['09:30', 'Marcela T. · Limpieza'], ['11:00', 'Diego V. · Ortodoncia'], ['16:30', 'Rosa L. · Control']],
        ],
        'antes' => ['Presupuestos en papel que el paciente pierde', 'Nadie confirma la hora y el sillón queda vacío', 'Abonos y saldos anotados en un cuaderno'],
        'ahora' => ['Presupuesto en PDF por etapas, listo para enviar', 'Confirmación por WhatsApp el día antes', 'Saldo de cada paciente siempre al día'],
        'resultado' => 'Menos inasistencias y pacientes que terminan su tratamiento.',
    ],

    'salud' => [
        'nombre' => 'Salud y kinesiología', 'corto' => 'Salud', 'palabra' => 'centros de salud', 'icono' => 'salud',
        'foto' => 'img/rubros/salud.webp', 'foco' => '50% 20%', // Pexels 8460414
        'foto_tarjeta' => 'img/rubros/salud-tarjeta.webp', 'foco_tarjeta' => '40% 0%', // Pexels 8460412
        'alt' => 'Profesional de la salud junto a una paciente sonriendo',
        'foto_fondo' => 'img/rubros/salud-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 8460373
        'foto_dividida' => 'img/rubros/salud-dividida.webp', 'foco_dividida' => '45% 20%', // la misma foto, alargada a la izquierda
        'alt_fondo' => 'La misma profesional recibiendo en la puerta del centro de salud',
        'gancho' => 'Tu agenda llena, sin vivir al teléfono.',
        'detalle' => 'Reserva de horas, ficha digital y recordatorios para consultas y centros de salud.',
        'funciones' => [['calendario', 'Reservas en línea'], ['documento', 'Ficha digital'], ['campana', 'Recordatorios']],
        'simulador' => [
            'negocio' => 'Centro Kine Sur', 'accion' => 'Reservar hora', 'pregunta_hora' => 'Elige tu hora',
            'servicios' => [['Sesión de kinesiología', 25000], ['Evaluación inicial', 30000], ['Masaje descontracturante', 28000]],
            'horas' => ['09:45', '11:30', '16:00', '17:15'],
            'panel' => 'Agenda de hoy', 'contador' => 'Horas de hoy', 'cantidad' => 11, 'total' => 286000,
            'filas' => [['09:00', 'Camila R. · Kinesiología'], ['10:30', 'Jorge M. · Evaluación'], ['15:00', 'Ana P. · Masaje']],
        ],
        'antes' => ['Recepción todo el día al teléfono', 'Pacientes que no llegan y dejan horas vacías', 'Fichas en papel o repartidas en planillas'],
        'ahora' => ['Reservas desde la web las 24 horas', 'Recordatorio al paciente antes de su hora', 'La ficha de cada paciente en un solo lugar'],
        'resultado' => 'Agenda más llena y recepción libre para atender.',
    ],

    'buses' => [
        'nombre' => 'Buses, taxibuses y minibuses', 'corto' => 'Buses', 'palabra' => 'buses y transfers', 'icono' => 'bus',
        'foto' => 'img/rubros/buses.webp', 'foco' => '60% 50%', // imagen propia retocada; volcán Osorno Pexels 11928751, asfalto Pexels 9734784
        'foto_tarjeta' => 'img/rubros/buses-tarjeta.webp', 'foco_tarjeta' => '16% 50%', // el mismo bus, más cerca
        'alt' => 'Bus moderno blanco frente al volcán Osorno, en el sur de Chile',
        'foto_fondo' => 'img/rubros/buses-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 28038589
        'foto_dividida' => 'img/rubros/buses-dividida.webp', 'foco_dividida' => 'calc(50% + 4vw) 50%', // el mismo bus, con más cielo y suelo
        'alt_fondo' => 'Pasajero contento a bordo del bus',
        'gancho' => 'Cotiza viajes en minutos y sal con los asientos llenos.',
        'detalle' => 'Pasajes, cotización de viajes especiales, flota, conductores y pagos.',
        'funciones' => [['documento', 'Cotizador de viajes'], ['bus', 'Flota y conductores'], ['calendario', 'Salidas del día']],
        'simulador' => [
            'negocio' => 'Buses Valle Ñuble', 'accion' => 'Reservar asiento', 'pregunta_hora' => 'Elige tu salida',
            'servicios' => [['Chillán → Concepción', 5000], ['Chillán → Talca', 7500], ['Paseo a Termas, ida y vuelta', 15000]],
            'horas' => ['07:30', '10:00', '14:30', '18:00'],
            'panel' => 'Salidas de hoy', 'contador' => 'Asientos vendidos', 'cantidad' => 87, 'total' => 512000,
            'filas' => [['07:30', 'Concepción · 38 de 44 asientos'], ['12:00', 'Paseo de curso · Cotización aceptada'], ['18:00', 'Talca · 21 de 44 asientos']],
        ],
        'antes' => ['Cotizaciones hechas a mano y enviadas tarde', 'Buses que salen con asientos vacíos', 'Turnos de conductores en planillas de papel'],
        'ahora' => ['Cotización en PDF en minutos, por correo o WhatsApp', 'Venta de pasajes en línea con cupos al instante', 'Conductores, flota y pagos en el mismo panel'],
        'resultado' => 'Más viajes especiales cerrados y buses más llenos.',
    ],

    'lavado' => [
        'nombre' => 'Lavado de autos', 'corto' => 'Lavado', 'palabra' => 'lavados de autos', 'icono' => 'gota',
        'foto' => 'img/rubros/lavado.webp', 'foco' => '50% 25%', // Pexels 31389834
        'foto_tarjeta' => 'img/rubros/lavado-tarjeta.webp', 'foco_tarjeta' => '0% 15%', // Pexels 31389836
        'alt' => 'Trabajador lavando una camioneta blanca con hidrolavadora',
        'gancho' => 'Llena también los lunes, no solo los sábados.',
        'detalle' => 'Reserva por bloque, planes mensuales y aviso de auto listo.',
        'funciones' => [['calendario', 'Reserva por bloque'], ['tarjeta', 'Planes mensuales'], ['whatsapp', 'Aviso de auto listo']],
        'simulador' => [
            'negocio' => 'Lavado Espuma Sur', 'accion' => 'Reservar bloque', 'pregunta_hora' => 'Elige tu bloque',
            'servicios' => [['Lavado completo', 12000], ['Lavado y encerado', 22000], ['Limpieza de interior', 28000]],
            'horas' => ['10:00', '11:00', '15:30', '17:00'],
            'panel' => 'Lavados de hoy', 'contador' => 'Autos de hoy', 'cantidad' => 14, 'total' => 236000,
            'filas' => [['09:00', 'Mazda CX-5 · Completo'], ['09:30', 'Suzuki Swift · Encerado'], ['12:00', 'Ford Ranger · Interior']],
        ],
        'antes' => ['Filas los sábados y clientes que se van', 'Días de semana con el local vacío', 'Nadie sabe quién es cliente frecuente'],
        'ahora' => ['Reserva por bloque y tipo de lavado', 'Promociones para llenar los días tranquilos', 'Planes mensuales con cobro y registro'],
        'resultado' => 'Trabajo parejo toda la semana.',
    ],

    'barberias' => [
        'nombre' => 'Barberías y peluquerías', 'corto' => 'Barberías', 'palabra' => 'barberías', 'icono' => 'tijera',
        'foto' => 'img/rubros/barberias.webp', 'foco' => '70% 30%', // Pexels 7518732
        'foto_tarjeta' => 'img/rubros/barberias-tarjeta.webp', 'foco_tarjeta' => '40% 0%', // otro recorte de la misma foto
        'alt' => 'Barbero atendiendo a un cliente en su barbería',
        'gancho' => 'Sillones ocupados y cero mensajes a medianoche.',
        'detalle' => 'Agenda por barbero, reservas en segundos y comisiones.',
        'funciones' => [['calendario', 'Agenda por barbero'], ['campana', 'Recordatorios'], ['grafico', 'Comisiones']],
        'simulador' => [
            'negocio' => 'Barbería Central', 'accion' => 'Reservar hora', 'pregunta_hora' => 'Elige tu hora',
            'servicios' => [['Corte y barba', 15000], ['Corte clásico', 10000], ['Perfilado de barba', 7000]],
            'horas' => ['11:45', '13:00', '17:30', '19:00'],
            'panel' => 'Agenda por barbero', 'contador' => 'Cortes de hoy', 'cantidad' => 16, 'total' => 198000,
            'filas' => [['10:00', 'Matías · Corte y barba'], ['10:45', 'Diego · Corte clásico'], ['16:00', 'Matías · Corte niño']],
        ],
        'antes' => ['Horas pedidas por Instagram a cualquier hora', 'Clientes que no llegan y nadie lo anota', 'Cada barbero con su propia libreta'],
        'ahora' => ['Reserva eligiendo barbero, servicio y hora', 'Recordatorio por WhatsApp', 'Agenda y comisiones de todo el equipo'],
        'resultado' => 'Menos horas perdidas y cuentas claras con el equipo.',
    ],

    'estetica' => [
        'nombre' => 'Estética y spa', 'corto' => 'Estética', 'palabra' => 'estética y spa', 'icono' => 'brillo',
        'foto' => 'img/rubros/estetica.webp', 'foco' => '62% 35%', // Pexels 25642668
        'foto_tarjeta' => 'img/rubros/estetica-tarjeta.webp', 'foco_tarjeta' => '90% 0%', // otro recorte de la misma foto
        'alt' => 'Esteticista realizando un tratamiento facial',
        'foto_fondo' => 'img/rubros/estetica-fondo.webp', 'foco_fondo' => '100% 0%', // Pexels 25642676
        'alt_fondo' => 'Esteticista mostrando productos en su salón',
        'gancho' => 'Vende más packs y olvídate del cuaderno.',
        'detalle' => 'Reservas por sala, packs de sesiones y catálogo con precios.',
        'funciones' => [['calendario', 'Reservas por sala'], ['tarjeta', 'Packs de sesiones'], ['campana', 'Recordatorios']],
        'simulador' => [
            'negocio' => 'Estética Amapola', 'accion' => 'Reservar hora', 'pregunta_hora' => 'Elige tu hora',
            'servicios' => [['Limpieza facial profunda', 32000], ['Masaje de relajación', 30000], ['Manicure permanente', 18000]],
            'horas' => ['11:00', '12:30', '16:30', '18:00'],
            'panel' => 'Agenda por sala', 'contador' => 'Reservas de hoy', 'cantidad' => 10, 'total' => 274000,
            'filas' => [['10:00', 'Sala 1 · Limpieza facial'], ['11:30', 'Sala 2 · Manicure'], ['15:00', 'Sala 1 · Pack, sesión 3 de 6']],
        ],
        'antes' => ['Horas pedidas por mensaje y anotadas en papel', 'Packs que nadie sabe cuántas sesiones llevan', 'Una agenda que solo ve una persona'],
        'ahora' => ['Reserva en línea con servicios y precios', 'Sesiones usadas y pendientes de cada pack', 'Agenda por sala que ve todo el equipo'],
        'resultado' => 'Salas ocupadas y más packs vendidos.',
    ],
];
