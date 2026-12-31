// Página de venta: se adapta al rubro elegido. Las páginas del demo no usan nada de esto.
const venta = document.getElementById('venta');
if (venta) iniciarVenta();

function iniciarVenta() {
    const $ = (sel, base = document) => base.querySelector(sel);
    const $$ = (sel, base = document) => [...base.querySelectorAll(sel)];
    const quieto = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const pesos = (n) => '$' + Math.round(n).toLocaleString('es-CL');
    const slugs = $$('.miniatura').map((b) => b.dataset.elegir);
    const portada = $('#portada');

    // ---------- Portada ----------
    const DURACION = 5500;
    let enPortada = venta.dataset.activo;
    let elegido = Boolean(venta.dataset.elegido);
    let turno = 0;

    const cargar = (slug) => {
        const fotos = $$(`[data-foto="${slug}"] img`).map((foto) => {
            if (!foto.src) foto.src = foto.dataset.src;
            return foto.decode().catch(() => {});
        });
        // Si una foto no carga, se cambia igual para no dejar la portada pegada.
        return Promise.race([Promise.all(fotos), new Promise((r) => setTimeout(r, 2500))]);
    };

    async function mostrarEnPortada(slug) {
        const mio = ++turno;
        await cargar(slug);
        if (mio !== turno) return;
        enPortada = slug;
        $$('[data-foto]').forEach((f) => {
            const activa = f.dataset.foto === slug;
            f.classList.toggle('activa', activa);
            f.toggleAttribute('aria-hidden', !activa);
        });
        $$('[data-panel]').forEach((p) => { p.hidden = p.dataset.panel !== slug; });
        $$('.miniatura').forEach((b) => {
            const activa = b.dataset.elegir === slug;
            b.setAttribute('aria-pressed', activa);
            $('.avance', b).style.transform = activa && elegido ? 'scaleX(1)' : '';
            // En celular la tira se desplaza: deja a la vista el rubro activo.
            if (activa) b.parentElement.scrollTo({ left: b.offsetLeft - (b.parentElement.clientWidth - b.offsetWidth) / 2, behavior: 'smooth' });
        });
        const textos = $(`[data-textos="${slug}"]`).content;
        const palabra = $('[data-portada="palabra"]');
        palabra.textContent = $('b', textos).textContent;
        $('[data-portada="gancho"]').textContent = $('i', textos).textContent;
        palabra.classList.toggle('larga', palabra.textContent.length > 18); // nombres largos, letra más chica
        palabra.classList.remove('cambia');
        void palabra.offsetWidth; // reinicia la animación
        palabra.classList.add('cambia');
        cargar(slugs[(slugs.indexOf(slug) + 1) % slugs.length]);
    }

    // Avanza solo mientras nadie haya elegido un rubro y la portada esté a la vista.
    const pausa = $('#pausa');
    let pausado = quieto, aLaVista = true, encima = false, pasado = 0, antes = performance.now();
    const mostrarPausa = () => {
        pausa.setAttribute('aria-pressed', pausado);
        pausa.setAttribute('aria-label', pausado ? 'Reanudar el cambio de rubros' : 'Pausar el cambio de rubros');
        pausa.hidden = elegido;
    };
    pausa.addEventListener('click', () => { pausado = !pausado; mostrarPausa(); });
    portada.addEventListener('pointerenter', (e) => { encima = e.pointerType === 'mouse'; });
    portada.addEventListener('pointerleave', () => { encima = false; });
    new IntersectionObserver(([e]) => {
        aLaVista = e.isIntersecting;
        document.getElementById('barra-rubro').classList.toggle('pasada-portada', !e.isIntersecting);
    }).observe(portada);
    const avanzar = (ahora) => {
        const paso = Math.min(ahora - antes, 100);
        antes = ahora;
        if (elegido) return;
        if (!pausado && !encima && aLaVista && !document.hidden) {
            pasado += paso;
            const barra = $(`.miniatura[data-elegir="${enPortada}"] .avance`);
            barra.style.transform = `scaleX(${Math.min(pasado / DURACION, 1)})`;
            if (pasado >= DURACION) {
                pasado = 0;
                mostrarEnPortada(slugs[(slugs.indexOf(enPortada) + 1) % slugs.length]);
            }
        }
        requestAnimationFrame(avanzar);
    };
    mostrarPausa();
    if (elegido) mostrarEnPortada(enPortada);
    requestAnimationFrame(avanzar);

    // ---------- Elegir rubro: cambia toda la página ----------
    function elegir(slug) {
        elegido = true;
        mostrarPausa();
        mostrarEnPortada(slug);
        $$('[data-para]').forEach((b) => { b.hidden = b.dataset.para !== slug; });
        $('#selector-rubro').value = slug;
        const palabra = $('b', $(`[data-textos="${slug}"]`).content).textContent;
        $$('[data-texto="palabra"]').forEach((t) => { t.textContent = palabra; });
        $(`#campo-rubro option[data-slug="${slug}"]`).selected = true;
        actualizarEnlaces();
        const url = new URL(location.href);
        url.searchParams.set('rubro', slug);
        url.hash = '';
        history.replaceState(null, '', url);
    }
    $$('[data-elegir]').forEach((b) => b.addEventListener('click', (e) => {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        elegir(b.dataset.elegir);
        if (b.dataset.ir) $(b.dataset.ir).scrollIntoView();
    }));
    $('#selector-rubro').addEventListener('change', (e) => elegir(e.target.value));
    $$('[data-plan]').forEach((a) => a.addEventListener('click', () => { $('#campo-paquete').value = a.dataset.plan; }));
    // Los enlaces a "Pruébalo" desde la portada abren el rubro que se está viendo.
    $$('#portada a[href="#simulador"]').forEach((a) => a.addEventListener('click', () => { if (!elegido) elegir(enPortada); }));

    // ---------- Simulador ----------
    const contar = (nodo, desde, hasta, formato) => {
        if (quieto) { nodo.textContent = formato(hasta); return; }
        const inicio = performance.now();
        const tic = (t) => {
            const k = Math.min((t - inicio) / 900, 1);
            nodo.textContent = formato(desde + (hasta - desde) * (1 - (1 - k) ** 3));
            if (k < 1) requestAnimationFrame(tic);
        };
        requestAnimationFrame(tic);
    };
    $$('[data-simulador]').forEach((sim) => {
        const reservar = $('[data-reservar]', sim);
        const marcar = (grupo, boton) => $$(grupo, sim).forEach((b) => b.setAttribute('aria-pressed', b === boton));
        const marcado = (grupo) => $(`${grupo}[aria-pressed="true"]`, sim);
        let cantidad = +sim.dataset.cantidad, total = +sim.dataset.total;
        const paso = (cual) => $$('[data-paso]', sim).forEach((p) => { p.hidden = p.dataset.paso !== cual; });

        $$('[data-servicio]', sim).forEach((b) => b.addEventListener('click', () => marcar('[data-servicio]', b)));
        $$('[data-hora]', sim).forEach((b) => b.addEventListener('click', () => { marcar('[data-hora]', b); reservar.disabled = false; }));
        reservar.addEventListener('click', () => {
            const servicio = marcado('[data-servicio]'), hora = marcado('[data-hora]').dataset.hora, precio = +servicio.dataset.precio;
            $('[data-listo="servicio"]', sim).textContent = servicio.dataset.servicio;
            $('[data-listo="hora"]', sim).textContent = hora;
            paso('listo');
            $('[data-otra]', sim).focus({ preventScroll: true });

            const fila = document.createElement('li');
            fila.className = 'fila-nueva flex min-h-14 items-center gap-2.5 rounded-xl bg-emerald-100 px-3 py-2 sm:gap-4 sm:px-4 sm:py-3 text-emerald-950';
            const cuando = document.createElement('span'), que = document.createElement('span'), nueva = document.createElement('span');
            cuando.className = 'w-[4.4rem] shrink-0 text-sm sm:w-20 font-bold tabular-nums';
            que.className = 'min-w-0 flex-1 leading-tight font-semibold';
            nueva.className = 'shrink-0 rounded-full bg-emerald-700 px-2.5 py-1 text-xs font-bold text-white';
            cuando.textContent = hora; que.textContent = servicio.dataset.servicio; nueva.textContent = 'Nueva';
            fila.append(cuando, que, nueva);
            const filas = $('[data-filas]', sim);
            filas.prepend(fila);
            while (filas.children.length > 4) filas.lastElementChild.remove();

            contar($('[data-cifra="cantidad"]', sim), cantidad, ++cantidad, (n) => String(Math.round(n)));
            contar($('[data-cifra="total"]', sim), total, total += precio, pesos);
        });
        $('[data-otra]', sim).addEventListener('click', () => {
            marcar('[data-hora]', null);
            reservar.disabled = true;
            paso('elegir');
            $('[data-servicio]', sim).focus({ preventScroll: true });
        });
    });

    // ---------- A tu medida: lo marcado va en el mensaje de WhatsApp y en el formulario ----------
    const marcados = () => $$('[data-modulo][aria-pressed="true"]').map((b) => b.dataset.modulo);
    function actualizarEnlaces() {
        const rubro = elegido ? $('#campo-rubro').selectedOptions[0].textContent : '';
        const saludo = 'Hola, quiero información para mi negocio' + (rubro ? `. Rubro: ${rubro}` : '');
        const lista = marcados();
        $$('[data-whatsapp]').forEach((a) => {
            const mensaje = 'conModulos' in a.dataset && lista.length ? `${saludo}. Necesito: ${lista.join(', ')}` : saludo;
            a.href = `https://wa.me/${venta.dataset.telefono}?text=${encodeURIComponent(mensaje)}`;
        });
    }
    const listaModulos = $('[data-lista]'), modeloLista = $('li', listaModulos).cloneNode(true);
    $$('[data-modulo]').forEach((b) => b.addEventListener('click', () => {
        b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') !== 'true');
        listaModulos.replaceChildren(...marcados().map((nombre) => {
            const li = modeloLista.cloneNode(true);
            $('span', li).textContent = nombre;
            return li;
        }));
        $('[data-lista-vacia]').hidden = listaModulos.children.length > 0;
        actualizarEnlaces();
    }));
    $('[data-llevar-modulos]').addEventListener('click', () => {
        const mensaje = $('#contacto [name="mensaje"]');
        // No pisa lo que la persona ya haya escrito.
        if (marcados().length && (!mensaje.value || mensaje.value.startsWith('Necesito: '))) mensaje.value = `Necesito: ${marcados().join(', ')}`;
    });
    actualizarEnlaces();

    // ---------- Entradas al hacer scroll ----------
    const observador = new IntersectionObserver((entradas) => entradas.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add('visto');
        observador.unobserve(e.target);
    }), { threshold: 0.15 });
    $$('.revelar').forEach((el) => observador.observe(el));
}
