<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Guía de Estilo (CSS Modular)</h2>
  </x-slot>

  <div class="py-12">
    <div class="l-container l-stack">

      <!-- Controles de tema y marca -->
      <section class="c-event-card u-mb-sm">
        <h3 class="c-event-card__title">Tema y Marca</h3>
        <div class="l-grid l-grid--cols-1 l-grid--md-cols-3 l-grid--gap-sm">
          <div>
            <label class="c-form__label" for="themeSelect">Tema</label>
            <select id="themeSelect" class="form-input">
              <option value="light">Claro</option>
              <option value="dark">Oscuro</option>
            </select>
          </div>
          <div>
            <label class="c-form__label" for="brandSelect">Marca</label>
            <select id="brandSelect" class="form-input">
              <option value="default">Default</option>
              <option value="amorprimerizo">Amor Primerizo</option>
              <option value="brandX">Brand X</option>
            </select>
          </div>
          <div class="u-mt-sm">
            <button id="resetThemeBrand" class="c-btn c-btn--secondary">Restablecer</button>
          </div>
        </div>
        <p class="u-text-muted u-mt-sm">Estos controles aplican <code>data-theme</code> y <code>data-brand</code> en <code>&lt;html&gt;</code> para previsualizar variables y estilos.</p>
      </section>

      <script>
        (function(){
          const root = document.documentElement;
          const themeSel = document.getElementById('themeSelect');
          const brandSel = document.getElementById('brandSelect');
          const resetBtn = document.getElementById('resetThemeBrand');

          function applyThemeBrand() {
            if (themeSel && themeSel.value) root.setAttribute('data-theme', themeSel.value);
            if (brandSel && brandSel.value) root.setAttribute('data-brand', brandSel.value);
          }

          function resetThemeBrand() {
            root.removeAttribute('data-theme');
            root.removeAttribute('data-brand');
            if (themeSel) themeSel.value = 'light';
            if (brandSel) brandSel.value = 'default';
            applyThemeBrand();
          }

          themeSel && themeSel.addEventListener('change', applyThemeBrand);
          brandSel && brandSel.addEventListener('change', applyThemeBrand);
          resetBtn && resetBtn.addEventListener('click', resetThemeBrand);
          // Inicializar estado por defecto
          resetThemeBrand();
        })();
      </script>

      <!-- Paleta y tipografía -->
      <section class="c-event-card c-anim-fade-in">
        <h3 class="c-event-card__title">Colores y Tipografía</h3>
        <div class="l-grid l-grid--md-cols-3 l-grid--gap-sm">
          <div class="u-p-sm u-rounded-sm" style="background: var(--color-1); color: var(--on-color-1)">
            <div class="u-text-strong">color-1</div>
            <div class="u-text-muted">Fondos y áreas destacadas</div>
          </div>
          <div class="u-p-sm u-rounded-sm" style="background: var(--color-2); color: var(--on-color-2)">
            <div class="u-text-strong">color-2</div>
            <div class="u-text-muted">Bordes y elementos secundarios</div>
          </div>
          <div class="u-p-sm u-rounded-sm" style="background: var(--color-3); color: var(--on-color-3)">
            <div class="u-text-strong">color-3</div>
            <div class="u-text-muted">Botones y acciones principales</div>
          </div>
          <div class="u-p-sm u-rounded-sm" style="background: var(--color-4); color: var(--on-color-4)">
            <div class="u-text-strong">color-4</div>
            <div class="u-text-muted">Textos importantes y encabezados</div>
          </div>
          <div class="u-p-sm u-rounded-sm" style="background: var(--color-5); color: var(--on-color-5)">
            <div class="u-text-strong">color-5</div>
            <div class="u-text-muted">Barras de navegación y estructura</div>
          </div>
        </div>
        <div class="u-mt-sm">
          <p style="font-size: var(--font-size-200)">Texto base (1rem). <span class="u-text-muted">Subtexto y descripciones.</span></p>
          <p style="font-size: var(--font-size-400)" class="u-text-strong">Encabezado intermedio</p>
        </div>
      </section>

      <!-- Grid responsivo -->
      <section class="c-event-card c-anim-slide-up">
        <h3 class="c-event-card__title">Sistema de Grid y Espaciado</h3>
        <div class="l-grid l-grid--cols-1 l-grid--md-cols-3 l-grid--gap-sm">
          <div class="u-p-sm u-rounded-sm u-shadow-sm" style="background: #fff">Bloque 1</div>
          <div class="u-p-sm u-rounded-sm u-shadow-sm" style="background: #fff">Bloque 2</div>
          <div class="u-p-sm u-rounded-sm u-shadow-sm" style="background: #fff">Bloque 3</div>
        </div>
        <div class="l-row u-mt-sm">
          <div class="l-row__col u-p-sm u-rounded-sm u-shadow-sm" style="background: #fff">Col A</div>
          <div class="l-row__col u-p-sm u-rounded-sm u-shadow-sm" style="background: #fff">Col B</div>
        </div>
      </section>

      <!-- Tarjeta de evento -->
      <section>
        <div class="event-card">
          <div class="c-event-card__title">Tarjeta de Evento</div>
          <div class="c-event-card__meta">Fecha • Ubicación • Organizador</div>
          <p class="u-mt-sm">Uso: <code>.event-card</code> o <code>.c-event-card</code> con hover y sombra.
            El texto mantiene contraste accesible según variables <code>--on-color-*</code>.</p>
        </div>
      </section>

      <!-- Formularios -->
      <section class="c-event-card">
        <h3 class="c-event-card__title">Formularios</h3>
        <label class="c-form__label" for="nombre">Nombre</label>
        <input id="nombre" class="form-input" type="text" placeholder="Tu nombre" />
        <p class="c-form__help">Ayuda contextual para el campo.</p>

        <label class="c-form__label u-mt-sm" for="email">Email</label>
        <input id="email" class="form-input form-error" type="email" placeholder="email@ejemplo.com" />
        <p class="c-form__help" style="color: var(--color-danger)">Error: formato inválido.</p>

        <div class="u-mt-sm">
          <a href="#" class="c-btn c-btn--primary">Guardar</a>
          <a href="#" class="c-btn c-btn--secondary u-ml-sm">Cancelar</a>
        </div>
      </section>

      <!-- Navbar -->
      <section class="c-event-card">
        <h3 class="c-event-card__title">Barra de Navegación</h3>
        <nav class="c-navbar navbar u-rounded-md">
          <div class="c-navbar__brand">Amor Primerizo</div>
          <div class="c-navbar__items">
            <a href="#" class="c-navbar__item is-active">Inicio</a>
            <a href="#" class="c-navbar__item">Eventos</a>
            <a href="#" class="c-navbar__item">Invitados</a>
          </div>
        </nav>
      </section>

      <!-- Accesibilidad y alto contraste -->
      <section class="c-event-card">
        <h3 class="c-event-card__title">Accesibilidad</h3>
        <ul>
          <li>Focus visible: usa <code>:focus-visible</code> y <code>.u-ring-focus</code>.</li>
          <li>Tamaños relativos en <code>rem</code> para tipografía.</li>
          <li>Alternativas visuales: <code>.c-badge--pattern</code> añade textura además del color.</li>
          <li>Alto contraste: <code>.u-hc-show</code>/<code>.u-hc-hide</code> alternan contenido con <code>@media (forced-colors)</code>.</li>
        </ul>
        <div class="u-mt-sm">
          <span class="c-badge c-badge--primary">Primario</span>
          <span class="c-badge c-badge--info c-badge--pattern u-ml-sm">Info con patrón</span>
        </div>
      </section>

      <!-- Utilidades clave -->
      <section class="c-event-card">
        <h3 class="c-event-card__title">Utilidades</h3>
        <p>Espaciado: <code>.u-m-*</code>, <code>.u-p-*</code>, ejes <code>.u-mx-*</code>, <code>.u-my-*</code>, etc.</p>
        <p>Sombras y bordes: <code>.u-shadow-*</code>, <code>.u-rounded-*</code>.</p>
        <p>Visibilidad: <code>.u-visually-hidden</code> para contenido sólo accesible.</p>
      </section>

    </div>
  </div>
</x-app-layout>