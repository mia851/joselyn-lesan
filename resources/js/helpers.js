export function money(value) {
    const n = Number(value ?? 0);
    return 'S/ ' + n.toLocaleString('es-PE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

export function imagenUrl(ruta) {
    return ruta ? `/storage/${ruta}` : null;
}

export const estadoLabels = {
    pendiente_pago: 'Pendiente de pago',
    pagado: 'Pagado',
    preparando: 'Preparando',
    enviado: 'En camino',
    listo_retiro: 'Listo para retiro',
    entregado: 'Entregado',
    cancelado: 'Cancelado',
};

export const estadoColors = {
    pendiente_pago: 'bg-amber-100 text-amber-800',
    pagado: 'bg-blue-100 text-blue-800',
    preparando: 'bg-cyan-100 text-cyan-800',
    enviado: 'bg-indigo-100 text-indigo-800',
    listo_retiro: 'bg-purple-100 text-purple-800',
    entregado: 'bg-green-100 text-green-800',
    cancelado: 'bg-red-100 text-red-800',
};

export const reclamoLabels = {
    pendiente: 'Pendiente', en_revision: 'En revisión', aprobado: 'Aprobado', rechazado: 'Rechazado',
};
export const reclamoColors = {
    pendiente: 'bg-amber-100 text-amber-800', en_revision: 'bg-blue-100 text-blue-800',
    aprobado: 'bg-green-100 text-green-800', rechazado: 'bg-red-100 text-red-800',
};
export const tipoReclamoLabels = {
    falla_fabrica: 'Falla de fábrica', cambio_talla: 'Cambio de talla', otro: 'Otro',
};

// Couriers de Perú con su página de rastreo
export const couriers = {
    Olva: 'https://www.olvacourier.com/rastrea-tu-envio/',
    Shalom: 'https://rastrea.shalom.com.pe/',
    Servientrega: 'https://www.servientrega.com.pe/',
    Marvisur: 'https://www.marvisur.com/',
    'Otro': '',
};

/** Devuelve los pasos del seguimiento y cuál es el actual, según estado y tipo de entrega. */
export function pasosSeguimiento(pedido) {
    const esRecojo = pedido.tipo_entrega === 'recojo';
    const orden = { pendiente_pago: 1, pagado: 2, preparando: 3, enviado: 4, listo_retiro: 4, entregado: 5 };
    const actual = orden[pedido.estado] ?? 1;
    const pasos = [
        { n: 1, label: 'Pedido recibido', icon: '📝' },
        { n: 2, label: 'Pago confirmado', icon: '💳' },
        { n: 3, label: 'Preparando', icon: '📦' },
        { n: 4, label: esRecojo ? 'Listo para retiro' : 'En camino', icon: esRecojo ? '🏬' : '🚚' },
        { n: 5, label: esRecojo ? 'Recogido' : 'Entregado', icon: '✅' },
    ];
    return pasos.map((p) => ({ ...p, completado: actual >= p.n, activo: actual === p.n }));
}
