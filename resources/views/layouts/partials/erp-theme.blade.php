<style>
    :root {
        --dp-bg: #F6F7F8;
        --dp-surface: #FFFFFF;
        --dp-surface-muted: #FAFAFA;
        --dp-border: #E4E4E7;
        --dp-border-strong: #D4D4D8;
        --dp-ink: #111827;
        --dp-ink-secondary: #52525B;
        --dp-ink-muted: #71717A;
        --dp-sidebar: #111315;
        --dp-accent: #18181B;
        --dp-accent-hover: #27272A;
    }

    body.dp-erp-body {
        font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
        background-color: var(--dp-bg);
        color: var(--dp-ink);
        -webkit-font-smoothing: antialiased;
    }

    .dp-mono {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        font-variant-numeric: tabular-nums;
    }

    .dp-tabular {
        font-variant-numeric: tabular-nums;
    }

    /* Superficies corporativas */
    .dp-card,
    .dp-kpi-card {
        background: var(--dp-surface);
        border: 1px solid var(--dp-border);
        border-radius: 0.625rem;
        box-shadow: 0 1px 2px rgba(17, 24, 39, 0.03);
    }

    .dp-kpi-card {
        padding: 1.15rem 1.25rem;
    }

    /* Botones estándar */
    .dp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        font-size: 0.8125rem;
        font-weight: 500;
        line-height: 1;
        padding: 0.6rem 0.95rem;
        border-radius: 0.5rem;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        cursor: pointer;
        white-space: nowrap;
    }

    .dp-btn-primary,
    .dp-btn-dark {
        background: var(--dp-accent);
        color: #FFFFFF;
        border: 1px solid var(--dp-accent);
    }

    .dp-btn-primary:hover,
    .dp-btn-dark:hover {
        background: var(--dp-accent-hover);
        border-color: var(--dp-accent-hover);
    }

    .dp-btn-secondary {
        background: #FFFFFF;
        color: #27272A;
        border: 1px solid var(--dp-border-strong);
    }

    .dp-btn-secondary:hover {
        background: #F4F4F5;
        color: #111827;
    }

    .dp-btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 0.45rem;
        border: 1px solid #E4E4E7;
        background: #FFFFFF;
        color: #3F3F46;
        transition: background-color 0.14s ease, color 0.14s ease, border-color 0.14s ease;
    }

    .dp-btn-icon:hover {
        background: #F4F4F5;
        border-color: #D4D4D8;
        color: #111827;
    }

    /* Etiquetas discretas */
    .dp-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.2rem 0.55rem;
        border-radius: 0.375rem;
        font-size: 0.72rem;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .dp-badge-dot {
        width: 5px;
        height: 5px;
        border-radius: 9999px;
        flex-shrink: 0;
    }

    .dp-badge-success { background: #F0FDF4; color: #166534; border-color: #BBF7D0; }
    .dp-badge-success .dp-badge-dot { background: #16A34A; }

    .dp-badge-info { background: #F4F4F5; color: #18181B; border-color: #D4D4D8; }
    .dp-badge-info .dp-badge-dot { background: #52525B; }

    .dp-badge-warning { background: #FFFBEB; color: #92400E; border-color: #FDE68A; }
    .dp-badge-warning .dp-badge-dot { background: #D97706; }

    .dp-badge-danger { background: #FEF2F2; color: #991B1B; border-color: #FECACA; }
    .dp-badge-danger .dp-badge-dot { background: #DC2626; }

    .dp-badge-neutral { background: #F4F4F5; color: #52525B; border-color: #E4E4E7; }
    .dp-badge-neutral .dp-badge-dot { background: #71717A; }

    /* Formularios */
    .dp-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #27272A;
        margin-bottom: 0.4rem;
    }

    .dp-input,
    .dp-select,
    .dp-textarea {
        width: 100%;
        background: #FFFFFF;
        border: 1px solid #D4D4D8;
        border-radius: 0.5rem;
        padding: 0.6rem 0.85rem;
        font-size: 0.875rem;
        color: #111827;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .dp-input::placeholder,
    .dp-textarea::placeholder {
        color: #A1A1AA;
    }

    .dp-input:focus,
    .dp-select:focus,
    .dp-textarea:focus {
        outline: none;
        border-color: #18181B;
        box-shadow: 0 0 0 2px rgba(24, 24, 27, 0.08);
    }

    /* Tablas corporativas unificadas */
    .dp-table,
    main table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.84rem;
    }

    .dp-table thead th,
    main table thead th {
        background: #FAFAFA !important;
        color: #52525B !important;
        font-size: 0.7rem !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.8rem 1.15rem !important;
        border-bottom: 1px solid #E4E4E7 !important;
        white-space: nowrap;
    }

    .dp-table tbody td,
    main table tbody td {
        padding: 0.85rem 1.15rem !important;
        border-bottom: 1px solid #F1F5F9 !important;
        color: #18181B;
        vertical-align: middle;
    }

    .dp-table tbody tr:hover,
    main table tbody tr:hover {
        background-color: #FAFAFA !important;
    }

    .dp-table tbody tr:last-child td,
    main table tbody tr:last-child td {
        border-bottom: none !important;
    }

    /* =========================================================================
       CORRECCIÓN GLOBAL DE UI/UX PARA ACCIONES EN TABLAS
       1) Elimina el ocultamiento con hover (opacity-0) en todos los módulos.
       2) Estandariza los botones de acción con borde limpio y alto contraste.
       ========================================================================= */
    main table tbody td:last-child,
    main table tbody td:last-child > div,
    main table tbody td:last-child [class*="opacity-"] {
        opacity: 1 !important;
        visibility: visible !important;
    }

    main table tbody td:last-child > div {
        display: inline-flex !important;
        align-items: center;
        justify-content: flex-end;
        gap: 0.4rem !important;
        flex-wrap: nowrap;
    }

    main table tbody td:last-child form {
        display: inline-flex;
        margin: 0;
    }

    /* Acciones con íconos (Secadero, Pacas, Pilones, Despalillo) */
    main table tbody td:last-child a:has(svg),
    main table tbody td:last-child button:has(svg) {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 2rem !important;
        height: 2rem !important;
        padding: 0 !important;
        border-radius: 0.45rem !important;
        border: 1px solid #E4E4E7 !important;
        background-color: #FFFFFF !important;
        color: #3F3F46 !important;
        box-shadow: 0 1px 2px rgba(17, 24, 39, 0.04);
        transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
    }

    main table tbody td:last-child a:has(svg):hover {
        background-color: #F4F4F5 !important;
        border-color: #D4D4D8 !important;
        color: #111827 !important;
    }

    main table tbody td:last-child form button:has(svg) {
        color: #71717A !important;
    }

    main table tbody td:last-child form button:has(svg):hover {
        background-color: #FEF2F2 !important;
        border-color: #FECACA !important;
        color: #DC2626 !important;
    }

    /* Acciones con texto (Empleados, Clases, Recepción, etc.) */
    main table tbody td:last-child a:not(:has(svg)):not(.dp-btn),
    main table tbody td:last-child button:not(:has(svg)):not(.dp-btn) {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.65rem !important;
        border-radius: 0.45rem !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        line-height: 1.1 !important;
        letter-spacing: 0.01em;
        border: 1px solid #E4E4E7 !important;
        background-color: #FFFFFF !important;
        color: #27272A !important;
        text-transform: none !important;
        transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
    }

    main table tbody td:last-child a:not(:has(svg)):not(.dp-btn):hover {
        background-color: #F4F4F5 !important;
        border-color: #D4D4D8 !important;
        color: #111827 !important;
    }

    main table tbody td:last-child form button:not(:has(svg)):not(.dp-btn) {
        color: #B91C1C !important;
        border-color: #FECACA !important;
        background-color: #FEF2F2 !important;
    }

    main table tbody td:last-child form button:not(:has(svg)):not(.dp-btn):hover {
        background-color: #FEE2E2 !important;
        border-color: #FCA5A5 !important;
        color: #991B1B !important;
    }

    /* Evita etiquetas estiradas a todo el ancho en celdas (ej. drawers_entrys) */
    main table tbody td [class*="bg-green-"],
    main table tbody td [class*="bg-emerald-"],
    main table tbody td [class*="bg-blue-"],
    main table tbody td [class*="bg-red-"],
    main table tbody td [class*="bg-rose-"],
    main table tbody td [class*="bg-amber-"] {
        display: inline-flex !important;
        align-items: center;
        width: fit-content !important;
        padding: 0.18rem 0.55rem !important;
        border-radius: 0.375rem !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
    }

    /* =========================================================================
       UNIFICACIÓN DE COLORES HEREDADOS EN MENÚS Y BOTONES DE HEADER
       ========================================================================= */
    .dp-page-header a[class*="bg-"],
    .dp-page-header button[class*="bg-"],
    main [style*="background-color: #284B39"],
    main [style*="background-color:#284B39"],
    main [style*="background-color: #2d5743"],
    main [style*="background-color: #3A5A40"],
    main [style*="background-color: #2F4F3B"],
    main [class*="#284B39" i],
    main [class*="#2d5743" i],
    main [class*="#3A5A40" i],
    main [class*="#2F4F3B" i],
    main a.bg-green-800,
    main a.bg-green-900,
    main a.bg-emerald-800,
    main a.bg-emerald-900,
    main button.bg-green-800,
    main button.bg-emerald-800 {
        background-color: #18181B !important;
        border-color: #18181B !important;
        color: #FFFFFF !important;
    }

    main [style*="background-color: #EDE0B8"],
    main [style*="background-color: #EEDCA6"],
    main [style*="background-color:#EDE0B8"],
    main [style*="background-color:#EEDCA6"] {
        background-color: #F6F7F8 !important;
    }

    main [style*="background-color: #FCF8EC"],
    main [style*="background-color:#FCF8EC"] {
        background-color: #FFFFFF !important;
    }

    main [style*="background-color: #F6EBCB"],
    main [style*="background-color:#F6EBCB"] {
        background-color: #F8FAFC !important;
    }

    main [style*="border-color: #DEC994"],
    main [style*="border-color: #C59B27"],
    main [style*="border-color:#DEC994"],
    main [style*="border-color:#C59B27"],
    main [class*="#DEC994" i],
    main [class*="#C59B27" i],
    main [class*="#EEDCA6" i] {
        border-color: #E4E4E7 !important;
    }

    main [style*="color: #8A7430"],
    main [style*="color: #6B5B28"],
    main [style*="color:#8A7430"],
    main [style*="color:#6B5B28"] {
        color: #71717A !important;
    }

    main .rounded-3xl {
        border-radius: 0.75rem !important;
    }

    main .shadow-lg,
    main .shadow-xl {
        box-shadow: 0 1px 3px rgba(17, 24, 39, 0.06), 0 1px 2px rgba(17, 24, 39, 0.04) !important;
    }

    .dp-sidebar-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .dp-sidebar-scroll::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.14);
        border-radius: 9999px;
    }
</style>
