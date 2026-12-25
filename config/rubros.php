<?php

// Un bloque por rubro. Todo lo que la página de venta muestra de un rubro sale de aquí:
// portada, simulador, calculadora, chat de WhatsApp y "antes y después".
//
// - La llave (por ejemplo 'veterinarias') es también el enlace directo para anuncios: /?rubro=veterinarias
// - 'foto' es la grande de la portada y 'foto_tarjeta' la de la sección Rubros. Cada una puede ser el ID
//   de una foto de Pexels (número) o una ruta dentro de public/, por ejemplo 'img/rubros/salud.webp'
//   (con su versión liviana 'salud-chica.webp' para celulares). 'salud-compartir.jpg' es la que se ve al
//   compartir el enlace del rubro por WhatsApp.
// - 'foco' y 'foco_tarjeta' indican qué parte de la foto no se debe cortar (horizontal vertical).
// - Los negocios, personas y precios del simulador y del chat son de ejemplo.
return [

    'salud' => [
        'nombre' => 'Salud y kinesiología', 'corto' => 'Salud', 'palabra' => 'centros de salud', 'icono' => 'salud',
        'foto' => 'img/rubros/salud.webp', 'foco' => '62% 50%', // Pexels 20860624
        'foto_tarjeta' => 'img/rubros/salud-tarjeta.webp', 'foco_tarjeta' => '50% 18%', // Pexels 20860588
        'alt' => 'Kinesiólogo ayudando a un paciente con un ejercicio de pierna',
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
        'perdida' => ['pregunta' => 'Horas que se pierden a la semana', 'unidad' => ['hora', 'horas'], 'cantidad' => 4, 'max' => 20, 'pregunta_valor' => 'Valor de una sesión', 'valor' => 25000, 'valor_max' => 80000, 'paso' => 1000],
        'chat' => ['Hola, ¿tienen hora con kinesiólogo mañana?', '¡Hola! Mañana quedan las 09:45, 11:30 y 16:00. ¿Cuál te acomoda?', 'A las 11:30', 'Listo: sesión de kinesiología, mañana a las 11:30. Te recuerdo dos horas antes.'],
        'antes' => ['Recepción todo el día al teléfono', 'Pacientes que no llegan y dejan horas vacías', 'Fichas en papel o repartidas en planillas'],
        'ahora' => ['Reservas desde la web las 24 horas', 'Recordatorio al paciente antes de su hora', 'La ficha de cada paciente en un solo lugar'],
        'resultado' => 'Agenda más llena y recepción libre para atender.',
    ],

    'dental' => [
        'nombre' => 'Clínicas dentales', 'corto' => 'Dental', 'palabra' => 'clínicas dentales', 'icono' => 'diente',
        'foto' => 'img/rubros/dental.webp', 'foco' => '58% 40%', // Pexels 5622233
        'foto_tarjeta' => 'img/rubros/dental-tarjeta.webp', 'foco_tarjeta' => '85% 50%', // Pexels 3845983
        'alt' => 'Paciente sonriendo en el sillón dental junto a su dentista',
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
        'perdida' => ['pregunta' => 'Pacientes que no llegan a la semana', 'unidad' => ['paciente', 'pacientes'], 'cantidad' => 3, 'max' => 20, 'pregunta_valor' => 'Valor de una atención', 'valor' => 40000, 'valor_max' => 200000, 'paso' => 5000],
        'chat' => ['Hola, quiero una limpieza dental esta semana', '¡Hola! Tengo jueves 10:00 o viernes 15:30. ¿Cuál prefieres?', 'Viernes 15:30', 'Listo: limpieza dental, viernes a las 15:30. El jueves te escribo para confirmar.'],
        'antes' => ['Presupuestos en papel que el paciente pierde', 'Nadie confirma la hora y el sillón queda vacío', 'Abonos y saldos anotados en un cuaderno'],
        'ahora' => ['Presupuesto en PDF por etapas, listo para enviar', 'Confirmación por WhatsApp el día antes', 'Saldo de cada paciente siempre al día'],
        'resultado' => 'Menos inasistencias y pacientes que terminan su tratamiento.',
    ],

    'veterinarias' => [
        'nombre' => 'Veterinarias', 'corto' => 'Veterinarias', 'palabra' => 'veterinarias', 'icono' => 'huella',
        'foto' => 'img/rubros/veterinarias.webp', 'foco' => '48% 40%', // Pexels 6234633
        'foto_tarjeta' => 'img/rubros/veterinarias-tarjeta.webp', 'foco_tarjeta' => '64% 40%', // Pexels 7469229
        'alt' => 'Veterinario sonriendo junto a un perro en la camilla',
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
        'perdida' => ['pregunta' => 'Horas perdidas y controles olvidados a la semana', 'unidad' => ['atención', 'atenciones'], 'cantidad' => 5, 'max' => 25, 'pregunta_valor' => 'Valor de una atención', 'valor' => 22000, 'valor_max' => 100000, 'paso' => 1000],
        'chat' => ['Hola, necesito hora para mi perrita mañana', '¡Hola! Mañana tengo 10:00, 12:30 y 17:30. ¿Cuál prefieres?', 'A las 10, porfa', 'Listo: control para Luna, mañana a las 10:00. Te recuerdo dos horas antes.'],
        'antes' => ['Fichas en papel que se pierden', 'Vacunas que el dueño olvida', 'Consulta y peluquería mezcladas en un cuaderno'],
        'ahora' => ['Historia clínica de cada mascota con sus exámenes', 'Aviso automático de vacunas y controles', 'Agenda separada para consulta y peluquería'],
        'resultado' => 'Mascotas al día y dueños que vuelven sin que los llames.',
    ],

    'panaderias' => [
        'nombre' => 'Panaderías y pastelerías', 'corto' => 'Panaderías y pastelerías', 'palabra' => 'panaderías y pastelerías', 'icono' => 'pan',
        'foto' => 'img/rubros/panaderias.webp', 'foco' => '62% 40%', // Pexels 7447277
        'foto_tarjeta' => 'img/rubros/panaderias-tarjeta.webp', 'foco_tarjeta' => '50% 60%', // Pexels 7966072
        'alt' => 'Pastelero ordenando la vitrina de su local',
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
        'perdida' => ['pregunta' => 'Encargos que no alcanzas a contestar a la semana', 'unidad' => ['encargo', 'encargos'], 'cantidad' => 4, 'max' => 25, 'pregunta_valor' => 'Valor de un encargo', 'valor' => 22000, 'valor_max' => 100000, 'paso' => 1000],
        'chat' => ['Hola, ¿hacen torta selva negra para 20 personas?', '¡Hola! Sí, sale $32.000. ¿Para qué día la necesitas?', 'Para el sábado a las 10', 'Listo: torta selva negra para 20, sábado a las 10:00. Te aviso cuando esté lista.'],
        'antes' => ['Encargos en un cuaderno o en el WhatsApp personal', 'Pedidos olvidados el día del evento', 'Llamadas para preguntar precios y sabores'],
        'ahora' => ['Catálogo con precios y fecha de entrega', 'Lista de producción del día armada sola', 'Aviso al cliente cuando su pedido está listo'],
        'resultado' => 'Más encargos para eventos y cero sorpresas el sábado.',
    ],

    'buses' => [
        'nombre' => 'Buses, taxibuses y minibuses', 'corto' => 'Buses', 'palabra' => 'buses y transfers', 'icono' => 'bus',
        'foto' => 'img/rubros/buses.webp', 'foco' => '50% 50%', // Pexels 18029614
        'foto_tarjeta' => 'img/rubros/buses-tarjeta.webp', 'foco_tarjeta' => '56% 50%', // Pexels 3973944
        'alt' => 'Bus de pasajeros moderno estacionado',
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
        'perdida' => ['pregunta' => 'Viajes especiales que no alcanzas a cotizar al mes', 'unidad' => ['viaje', 'viajes'], 'cantidad' => 3, 'max' => 20, 'pregunta_valor' => 'Valor de un viaje especial', 'valor' => 180000, 'valor_max' => 1000000, 'paso' => 10000, 'mensual' => true],
        'chat' => ['Hola, necesito un bus para 40 personas a Termas el sábado', '¡Hola! ¿A qué hora salen y desde dónde?', 'A las 8, desde la plaza de Chillán', 'Listo: te envío la cotización en PDF. Si la aceptas, el bus queda reservado al tiro.'],
        'antes' => ['Cotizaciones hechas a mano y enviadas tarde', 'Buses que salen con asientos vacíos', 'Turnos de conductores en planillas de papel'],
        'ahora' => ['Cotización en PDF en minutos, por correo o WhatsApp', 'Venta de pasajes en línea con cupos al instante', 'Conductores, flota y pagos en el mismo panel'],
        'resultado' => 'Más viajes especiales cerrados y buses más llenos.',
    ],

    'talleres' => [
        'nombre' => 'Talleres y servicios técnicos', 'corto' => 'Talleres', 'palabra' => 'talleres', 'icono' => 'herramienta',
        'foto' => 'img/rubros/talleres.webp', 'foco' => '55% 35%', // Pexels 6870309
        'foto_tarjeta' => 'img/rubros/talleres-tarjeta.webp', 'foco_tarjeta' => '70% 35%', // Pexels 6870332
        'alt' => 'Mecánico sonriendo mientras revisa una orden en su tablet',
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
        'perdida' => ['pregunta' => 'Cotizaciones que quedan sin respuesta a la semana', 'unidad' => ['trabajo', 'trabajos'], 'cantidad' => 3, 'max' => 20, 'pregunta_valor' => 'Valor de un trabajo', 'valor' => 60000, 'valor_max' => 500000, 'paso' => 5000],
        'chat' => ['Hola, ¿cuánto sale la mantención de 30 mil de un Kia Rio?', '¡Hola! Desde $120.000 con filtros. ¿Quieres que te agende?', 'Sí, el lunes a las 9', 'Listo: lunes a las 09:00. Te aviso por aquí cuando el auto esté listo.'],
        'antes' => ['Presupuestos en papel que se pierden', 'Clientes que llaman a preguntar si su auto está listo', 'Sin historial de lo que se le hizo a cada vehículo'],
        'ahora' => ['Cotización en PDF enviada por WhatsApp', 'Estado de cada orden y aviso de retiro', 'Historial completo por patente'],
        'resultado' => 'Clientes que vuelven y menos tiempo al teléfono.',
    ],

    'lavado' => [
        'nombre' => 'Lavado de autos', 'corto' => 'Lavado', 'palabra' => 'lavados de autos', 'icono' => 'gota',
        'foto' => 'img/rubros/lavado.webp', 'foco' => '60% 40%', // Pexels 6872580
        'foto_tarjeta' => 'img/rubros/lavado-tarjeta.webp', 'foco_tarjeta' => '60% 50%', // Pexels 6873174
        'alt' => 'Trabajador lavando un auto cubierto de espuma',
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
        'perdida' => ['pregunta' => 'Autos que se van por la fila a la semana', 'unidad' => ['lavado', 'lavados'], 'cantidad' => 8, 'max' => 40, 'pregunta_valor' => 'Valor de un lavado', 'valor' => 12000, 'valor_max' => 60000, 'paso' => 1000],
        'chat' => ['Hola, ¿puedo llevar el auto hoy en la tarde?', '¡Hola! Quedan los bloques de 15:30 y 17:00. ¿Cuál tomas?', '15:30, lavado completo', 'Listo: lavado completo hoy a las 15:30. Te aviso cuando puedas retirarlo.'],
        'antes' => ['Filas los sábados y clientes que se van', 'Días de semana con el local vacío', 'Nadie sabe quién es cliente frecuente'],
        'ahora' => ['Reserva por bloque y tipo de lavado', 'Promociones para llenar los días tranquilos', 'Planes mensuales con cobro y registro'],
        'resultado' => 'Trabajo parejo toda la semana.',
    ],

    'barberias' => [
        'nombre' => 'Barberías y peluquerías', 'corto' => 'Barberías', 'palabra' => 'barberías', 'icono' => 'tijera',
        'foto' => 'img/rubros/barberias.webp', 'foco' => '50% 40%', // Pexels 7518732
        'foto_tarjeta' => 'img/rubros/barberias-tarjeta.webp', 'foco_tarjeta' => '50% 35%', // Pexels 2076930
        'alt' => 'Barbero arreglando la barba de un cliente',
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
        'perdida' => ['pregunta' => 'Clientes que no llegan a la semana', 'unidad' => ['corte', 'cortes'], 'cantidad' => 6, 'max' => 30, 'pregunta_valor' => 'Valor de un corte', 'valor' => 12000, 'valor_max' => 50000, 'paso' => 1000],
        'chat' => ['Buena, ¿hay hora con el Matías hoy?', '¡Hola! Matías tiene 17:30 y 19:00. ¿Cuál te sirve?', '19:00, corte y barba', 'Listo: corte y barba con Matías, hoy a las 19:00. Te esperamos.'],
        'antes' => ['Horas pedidas por Instagram a cualquier hora', 'Clientes que no llegan y nadie lo anota', 'Cada barbero con su propia libreta'],
        'ahora' => ['Reserva eligiendo barbero, servicio y hora', 'Recordatorio por WhatsApp', 'Agenda y comisiones de todo el equipo'],
        'resultado' => 'Menos horas perdidas y cuentas claras con el equipo.',
    ],

    'estetica' => [
        'nombre' => 'Estética y spa', 'corto' => 'Estética', 'palabra' => 'estética y spa', 'icono' => 'brillo',
        'foto' => 'img/rubros/estetica.webp', 'foco' => '62% 35%', // Pexels 25642668
        'foto_tarjeta' => 'img/rubros/estetica-tarjeta.webp', 'foco_tarjeta' => '50% 45%', // Pexels 12115016
        'alt' => 'Esteticista realizando un tratamiento facial',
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
        'perdida' => ['pregunta' => 'Horas que se pierden a la semana', 'unidad' => ['hora', 'horas'], 'cantidad' => 4, 'max' => 20, 'pregunta_valor' => 'Valor de una atención', 'valor' => 28000, 'valor_max' => 120000, 'paso' => 1000],
        'chat' => ['Hola, ¿cuánto sale la limpieza facial?', '¡Hola! Sale $32.000 y dura una hora. ¿Te muestro las horas libres?', 'Sí, para el viernes', 'Viernes tengo 11:00 y 16:30. Elige una y queda reservada al tiro.'],
        'antes' => ['Horas pedidas por mensaje y anotadas en papel', 'Packs que nadie sabe cuántas sesiones llevan', 'Una agenda que solo ve una persona'],
        'ahora' => ['Reserva en línea con servicios y precios', 'Sesiones usadas y pendientes de cada pack', 'Agenda por sala que ve todo el equipo'],
        'resultado' => 'Salas ocupadas y más packs vendidos.',
    ],

    'cabanas' => [
        'nombre' => 'Cabañas y turismo rural', 'corto' => 'Cabañas', 'palabra' => 'cabañas', 'icono' => 'hoja',
        'foto' => 'img/rubros/cabanas.webp', 'foco' => '75% 50%', // Pexels 9956964
        'foto_tarjeta' => 'img/rubros/cabanas-tarjeta.webp', 'foco_tarjeta' => '50% 50%', // Pexels 28625655
        'alt' => 'Terraza de una cabaña de madera frente a un lago con montañas',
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
        'perdida' => ['pregunta' => 'Consultas que no alcanzas a contestar a la semana', 'unidad' => ['reserva', 'reservas'], 'cantidad' => 2, 'max' => 15, 'pregunta_valor' => 'Valor de una noche', 'valor' => 75000, 'valor_max' => 300000, 'paso' => 5000],
        'chat' => ['Hola, ¿tienen cabaña para 4 del 15 al 17?', '¡Hola! Sí, queda una con tinaja a $75.000 la noche. ¿La reservo?', 'Sí, por favor', 'Listo: del 15 al 17 para 4 personas. Con el abono queda confirmada.'],
        'antes' => ['Reservas por teléfono y transferencias que revisar', 'Dos familias para la misma fecha', 'Temporada baja sin cómo ofrecer promociones'],
        'ahora' => ['Calendario de disponibilidad en la web', 'Reserva con abono y confirmación', 'Lista de clientes para avisar promociones'],
        'resultado' => 'Más noches ocupadas, también en temporada baja.',
    ],
];
