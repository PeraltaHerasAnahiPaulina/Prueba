const normalize = (value) => (value ?? '').toString().trim().toLowerCase();

const readComparable = (text, type) => {
    if (type === 'number') {
        const numeric = Number.parseFloat(text.toString().replace(/[^0-9.-]/g, ''));
        return Number.isNaN(numeric) ? Number.NEGATIVE_INFINITY : numeric;
    }

    return normalize(text);
};

const normalizeUppercaseFirst = (value) => {
    if (!value) {
        return value;
    }

    const first = value.charAt(0).toLocaleUpperCase('es-MX');
    return `${first}${value.slice(1)}`;
};

const initSidebarToggle = () => {
    const root = document.documentElement;
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    if (!toggle || !overlay) {
        return;
    }

    const closeSidebar = () => root.classList.remove('sidebar-open');

    toggle.addEventListener('click', () => root.classList.toggle('sidebar-open'));
    overlay.addEventListener('click', closeSidebar);
    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) {
            closeSidebar();
        }
    });
};

const initDynamicTables = () => {
    const tableRoots = document.querySelectorAll('[data-table-root]');

    tableRoots.forEach((root) => {
        const table = root.querySelector('table');
        const tbody = table?.querySelector('tbody');
        const searchInput = root.querySelector('[data-table-search]');
        const perPageSelect = root.querySelector('[data-table-per-page]');
        const prevButton = root.querySelector('[data-page-prev]');
        const nextButton = root.querySelector('[data-page-next]');
        const pageInfo = root.querySelector('[data-page-info]');
        const sortableHeaders = Array.from(root.querySelectorAll('th[data-sort]'));
        const sourceRows = Array.from(tbody?.querySelectorAll('tr[data-row]') ?? []);
        const emptyRow = tbody?.querySelector('[data-empty-row]');

        if (!table || !tbody || sourceRows.length === 0) {
            if (emptyRow) {
                emptyRow.hidden = false;
            }
            return;
        }

        let currentPage = 1;
        let rowsPerPage = Number.parseInt(perPageSelect?.value ?? '8', 10);
        let sortColumn = null;
        let sortDirection = 'asc';
        let searchQuery = '';

        const updateSortMarkers = () => {
            sortableHeaders.forEach((header) => {
                header.classList.remove('is-sort-asc', 'is-sort-desc');

                if (Number.parseInt(header.dataset.sort ?? '-1', 10) === sortColumn) {
                    header.classList.add(sortDirection === 'asc' ? 'is-sort-asc' : 'is-sort-desc');
                }
            });
        };

        const getProcessedRows = () => {
            let rows = sourceRows.filter((row) => normalize(row.dataset.search ?? row.textContent).includes(searchQuery));

            if (sortColumn !== null) {
                const type = sortableHeaders.find((header) => Number.parseInt(header.dataset.sort, 10) === sortColumn)?.dataset.type ?? 'text';

                rows.sort((a, b) => {
                    const cellA = a.children[sortColumn]?.textContent ?? '';
                    const cellB = b.children[sortColumn]?.textContent ?? '';
                    const valueA = readComparable(cellA, type);
                    const valueB = readComparable(cellB, type);

                    if (valueA < valueB) {
                        return sortDirection === 'asc' ? -1 : 1;
                    }
                    if (valueA > valueB) {
                        return sortDirection === 'asc' ? 1 : -1;
                    }
                    return 0;
                });
            }

            return rows;
        };

        const render = () => {
            const processed = getProcessedRows();
            const totalRows = processed.length;
            const totalPages = Math.max(1, Math.ceil(totalRows / rowsPerPage));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const visibleIds = new Set(processed.slice(start, end).map((row) => row.dataset.rowId));

            sourceRows.forEach((row) => {
                row.hidden = !visibleIds.has(row.dataset.rowId);
            });

            if (emptyRow) {
                emptyRow.hidden = totalRows !== 0;
            }

            if (pageInfo) {
                const from = totalRows === 0 ? 0 : start + 1;
                const to = totalRows === 0 ? 0 : Math.min(end, totalRows);
                pageInfo.textContent = `Mostrando ${from}-${to} de ${totalRows}`;
            }

            if (prevButton) {
                prevButton.disabled = currentPage <= 1;
            }
            if (nextButton) {
                nextButton.disabled = currentPage >= totalPages;
            }
        };

        sourceRows.forEach((row, index) => {
            row.dataset.rowId = String(index + 1);
            row.dataset.search = normalize(row.textContent);
        });

        searchInput?.addEventListener('input', (event) => {
            searchQuery = normalize(event.target.value);
            currentPage = 1;
            render();
        });

        perPageSelect?.addEventListener('change', (event) => {
            rowsPerPage = Number.parseInt(event.target.value, 10) || 8;
            currentPage = 1;
            render();
        });

        prevButton?.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage -= 1;
                render();
            }
        });

        nextButton?.addEventListener('click', () => {
            currentPage += 1;
            render();
        });

        sortableHeaders.forEach((header) => {
            header.addEventListener('click', () => {
                const selectedIndex = Number.parseInt(header.dataset.sort ?? '-1', 10);

                if (sortColumn === selectedIndex) {
                    sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    sortColumn = selectedIndex;
                    sortDirection = 'asc';
                }

                currentPage = 1;
                updateSortMarkers();
                render();
            });
        });

        updateSortMarkers();
        render();
    });
};

const setFieldFeedback = (form, field, message) => {
    const fieldName = field.getAttribute('name');
    const errorNode = form.querySelector(`[data-error-for="${fieldName}"]`);

    field.classList.remove('is-valid', 'is-invalid');

    if (message) {
        field.classList.add('is-invalid');
    } else if (field.value.trim() !== '') {
        field.classList.add('is-valid');
    }

    if (errorNode) {
        errorNode.textContent = message;
    }
};

const setGroupError = (form, fieldName, message) => {
    const errorNode = form.querySelector(`[data-error-for="${fieldName}"]`);
    if (errorNode) {
        errorNode.textContent = message;
    }
};

const validateMaestroField = (fieldName, value) => {
    const cleanValue = value.trim();

    switch (fieldName) {
        case 'nombre':
            if (!cleanValue) {
                return 'Este campo es obligatorio.';
            }
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) {
                return 'La primera letra debe ser mayuscula.';
            }
            if (cleanValue.length < 3) {
                return 'Debe tener al menos 3 caracteres.';
            }
            if (!/^[\p{L}\s'.-]+$/u.test(cleanValue)) {
                return 'Solo se permiten letras y espacios.';
            }
            return '';
        case 'materia_id':
            return cleanValue ? '' : 'Debes seleccionar una materia.';
        case 'codigo_empleado':
            if (!cleanValue) {
                return 'El codigo de empleado es obligatorio.';
            }
            return /^[A-Z0-9]{8}$/.test(cleanValue)
                ? ''
                : 'Debe contener exactamente 8 caracteres en mayuscula (letras o numeros).';
        case 'correo_electronico':
            if (!cleanValue) {
                return 'El correo es obligatorio.';
            }
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(cleanValue)
                ? ''
                : 'Captura un correo electronico valido.';
        case 'telefono':
            if (!cleanValue) {
                return 'El telefono es obligatorio.';
            }
            return /^\d{10}$/.test(cleanValue)
                ? ''
                : 'El telefono debe tener exactamente 10 digitos.';
        case 'fecha_contratacion': {
            if (!cleanValue) {
                return 'La fecha de contratacion es obligatoria.';
            }
            const selectedDate = new Date(cleanValue);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            selectedDate.setHours(0, 0, 0, 0);
            return selectedDate > today ? 'La fecha no puede ser futura.' : '';
        }
        case 'estatus':
            return cleanValue ? '' : 'Debes seleccionar un estatus.';
        case 'biografia':
            if (!cleanValue) {
                return 'La biografia es obligatoria.';
            }
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) {
                return 'La biografia debe iniciar con mayuscula.';
            }
            return cleanValue.length >= 20 ? '' : 'La biografia debe tener al menos 20 caracteres.';
        default:
            return '';
    }
};

const applyMaestroMask = (field) => {
    const name = field.getAttribute('name');

    if (name === 'codigo_empleado') {
        field.value = field.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 8);
    }
    if (name === 'telefono') {
        field.value = field.value.replace(/\D+/g, '').slice(0, 10);
    }
    if (name === 'nombre' || name === 'biografia') {
        field.value = normalizeUppercaseFirst(field.value);
    }
};

const initMaestroFormValidation = () => {
    const forms = document.querySelectorAll('[data-maestro-form]');

    forms.forEach((form) => {
        const fields = Array.from(form.querySelectorAll('[data-validate]'));

        const validateField = (field) => {
            const message = validateMaestroField(field.getAttribute('name'), field.value);
            setFieldFeedback(form, field, message);
            return message === '';
        };

        fields.forEach((field) => {
            const eventType = field.tagName === 'SELECT' ? 'change' : 'input';

            field.addEventListener(eventType, () => {
                applyMaestroMask(field);
                validateField(field);
            });

            field.addEventListener('blur', () => {
                applyMaestroMask(field);
                validateField(field);
            });
        });

        form.addEventListener('submit', (event) => {
            let firstInvalidField = null;

            for (const field of fields) {
                applyMaestroMask(field);
                const isValid = validateField(field);
                if (!isValid && !firstInvalidField) {
                    firstInvalidField = field;
                }
            }

            if (firstInvalidField) {
                event.preventDefault();
                firstInvalidField.focus();
            }
        });
    });
};

const validateAlumnoField = (form, fieldName, value) => {
    const cleanValue = value.trim();

    switch (fieldName) {
        case 'nombre':
            if (!cleanValue) return 'El nombre es obligatorio.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'La primera letra debe ser mayuscula.';
            return /^[\p{L}\s'.-]{3,}$/u.test(cleanValue) ? '' : 'Solo se permiten letras y espacios.';
        case 'codigo_alumno':
            if (!cleanValue) return 'El codigo de alumno es obligatorio.';
            return /^[A-Z0-9]{8}$/.test(cleanValue) ? '' : 'Debe tener 8 caracteres en mayuscula (letras o numeros).';
        case 'grado':
            if (!cleanValue) return 'El grado es obligatorio.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return /^[\p{L}\d\s.-]+$/u.test(cleanValue) ? '' : 'Formato de grado invalido.';
        case 'edad': {
            const edad = Number.parseInt(cleanValue, 10);
            if (!cleanValue) return 'La edad es obligatoria.';
            return Number.isInteger(edad) && edad >= 3 && edad <= 120 ? '' : 'La edad debe estar entre 3 y 120.';
        }
        case 'fecha_nacimiento': {
            if (!cleanValue) return 'La fecha de nacimiento es obligatoria.';
            const fecha = new Date(cleanValue);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            fecha.setHours(0, 0, 0, 0);
            return fecha > hoy ? 'La fecha de nacimiento no puede ser futura.' : '';
        }
        case 'correo_electronico':
            if (!cleanValue) return 'El correo es obligatorio.';
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(cleanValue) ? '' : 'Correo electronico invalido.';
        case 'telefono':
            if (!cleanValue) return 'El telefono es obligatorio.';
            return /^\d{10}$/.test(cleanValue) ? '' : 'El telefono debe tener 10 digitos.';
        case 'fecha_inscripcion': {
            if (!cleanValue) return 'La fecha de inscripcion es obligatoria.';
            const fechaIns = new Date(cleanValue);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            fechaIns.setHours(0, 0, 0, 0);
            if (fechaIns > hoy) return 'La fecha de inscripcion no puede ser futura.';

            const fechaNacInput = form.querySelector('input[name="fecha_nacimiento"]');
            if (fechaNacInput?.value) {
                const fechaNac = new Date(fechaNacInput.value);
                fechaNac.setHours(0, 0, 0, 0);
                if (fechaIns < fechaNac) return 'No puede ser menor a la fecha de nacimiento.';
            }
            return '';
        }
        case 'estatus':
            return cleanValue ? '' : 'Debes seleccionar un estatus.';
        case 'direccion':
            if (!cleanValue) return 'La direccion es obligatoria.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return cleanValue.length >= 10 ? '' : 'Debe tener al menos 10 caracteres.';
        case 'notas':
            if (!cleanValue) return 'Las notas son obligatorias.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return cleanValue.length >= 10 ? '' : 'Debe tener al menos 10 caracteres.';
        default:
            return '';
    }
};

const applyAlumnoMask = (field) => {
    const name = field.getAttribute('name');

    if (name === 'codigo_alumno') {
        field.value = field.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 8);
    }
    if (name === 'telefono') {
        field.value = field.value.replace(/\D+/g, '').slice(0, 10);
    }
    if (name === 'edad') {
        field.value = field.value.replace(/\D+/g, '').slice(0, 3);
    }
    if (['nombre', 'grado', 'direccion', 'notas'].includes(name)) {
        field.value = normalizeUppercaseFirst(field.value);
    }
};

const validateAlumnoMaterias = (form) => {
    const checks = Array.from(form.querySelectorAll('[data-materia-check]'));
    const checked = checks.some((input) => input.checked);
    setGroupError(form, 'materia_ids', checked ? '' : 'Debes asignar al menos una materia.');
    return checked;
};

const initAlumnoFormValidation = () => {
    const forms = document.querySelectorAll('[data-alumno-form]');

    forms.forEach((form) => {
        const fields = Array.from(form.querySelectorAll('[data-validate]'));
        const materiaChecks = Array.from(form.querySelectorAll('[data-materia-check]'));

        const validateField = (field) => {
            const message = validateAlumnoField(form, field.getAttribute('name'), field.value);
            setFieldFeedback(form, field, message);
            return message === '';
        };

        fields.forEach((field) => {
            const eventType = field.tagName === 'SELECT' ? 'change' : 'input';
            field.addEventListener(eventType, () => {
                applyAlumnoMask(field);
                validateField(field);
                if (field.getAttribute('name') === 'fecha_nacimiento') {
                    const fechaIns = form.querySelector('input[name="fecha_inscripcion"]');
                    if (fechaIns) validateField(fechaIns);
                }
            });
            field.addEventListener('blur', () => {
                applyAlumnoMask(field);
                validateField(field);
            });
        });

        materiaChecks.forEach((check) => {
            check.addEventListener('change', () => validateAlumnoMaterias(form));
        });

        form.addEventListener('submit', (event) => {
            let firstInvalidField = null;

            for (const field of fields) {
                applyAlumnoMask(field);
                const valid = validateField(field);
                if (!valid && !firstInvalidField) firstInvalidField = field;
            }

            const materiasValid = validateAlumnoMaterias(form);

            if (!materiasValid || firstInvalidField) {
                event.preventDefault();
                if (firstInvalidField) firstInvalidField.focus();
            }
        });
    });
};

const validateMateriaField = (form, fieldName, value) => {
    const cleanValue = value.trim();

    switch (fieldName) {
        case 'nombre':
            if (!cleanValue) return 'El nombre es obligatorio.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return /^[\p{L}\s'.-]{3,}$/u.test(cleanValue) ? '' : 'Solo se permiten letras y espacios.';
        case 'codigo':
            if (!cleanValue) return 'El codigo es obligatorio.';
            return /^[A-Z0-9_-]{4,12}$/.test(cleanValue) ? '' : 'Debe usar mayusculas, numeros, guion o guion bajo.';
        case 'aula':
            if (!cleanValue) return 'El aula es obligatoria.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return /^[\p{L}\d\s#.-]+$/u.test(cleanValue) ? '' : 'Formato de aula invalido.';
        case 'turno':
            return cleanValue ? '' : 'Debes seleccionar un turno.';
        case 'hora_inicio':
            return cleanValue ? '' : 'La hora de inicio es obligatoria.';
        case 'hora_fin':
            if (!cleanValue) return 'La hora de fin es obligatoria.';
            {
                const horaInicio = form.querySelector('input[name="hora_inicio"]')?.value;
                if (horaInicio && cleanValue <= horaInicio) return 'Debe ser mayor que la hora de inicio.';
            }
            return '';
        case 'cupo_maximo': {
            if (!cleanValue) return 'El cupo maximo es obligatorio.';
            const cupo = Number.parseInt(cleanValue, 10);
            return Number.isInteger(cupo) && cupo >= 1 && cupo <= 200 ? '' : 'El cupo debe estar entre 1 y 200.';
        }
        case 'descripcion':
            if (!cleanValue) return 'La descripcion es obligatoria.';
            if (cleanValue.charAt(0) !== cleanValue.charAt(0).toLocaleUpperCase('es-MX')) return 'Debe iniciar con mayuscula.';
            return cleanValue.length >= 20 ? '' : 'Debe tener al menos 20 caracteres.';
        default:
            return '';
    }
};

const applyMateriaMask = (field) => {
    const name = field.getAttribute('name');

    if (name === 'codigo') {
        field.value = field.value.toUpperCase().replace(/[^A-Z0-9_-]/g, '').slice(0, 12);
    }
    if (name === 'cupo_maximo') {
        field.value = field.value.replace(/\D+/g, '').slice(0, 3);
    }
    if (['nombre', 'aula', 'descripcion'].includes(name)) {
        field.value = normalizeUppercaseFirst(field.value);
    }
};

const initMateriaFormValidation = () => {
    const forms = document.querySelectorAll('[data-materia-form]');

    forms.forEach((form) => {
        const fields = Array.from(form.querySelectorAll('[data-validate]'));

        const validateField = (field) => {
            const message = validateMateriaField(form, field.getAttribute('name'), field.value);
            setFieldFeedback(form, field, message);
            return message === '';
        };

        fields.forEach((field) => {
            const eventType = field.tagName === 'SELECT' || field.type === 'checkbox' ? 'change' : 'input';
            field.addEventListener(eventType, () => {
                applyMateriaMask(field);
                validateField(field);
                if (field.getAttribute('name') === 'hora_inicio') {
                    const horaFin = form.querySelector('input[name="hora_fin"]');
                    if (horaFin) validateField(horaFin);
                }
            });
            field.addEventListener('blur', () => {
                applyMateriaMask(field);
                validateField(field);
            });
        });

        form.addEventListener('submit', (event) => {
            let firstInvalidField = null;

            for (const field of fields) {
                applyMateriaMask(field);
                const valid = validateField(field);
                if (!valid && !firstInvalidField) firstInvalidField = field;
            }

            if (firstInvalidField) {
                event.preventDefault();
                firstInvalidField.focus();
            }
        });
    });
};

const buildDeleteConfirmModal = () => {
    const existing = document.querySelector('[data-delete-modal]');
    if (existing) {
        return existing;
    }

    const backdrop = document.createElement('div');
    backdrop.className = 'panel-confirm-backdrop';
    backdrop.dataset.deleteModal = 'true';
    backdrop.hidden = true;
    backdrop.innerHTML = `
        <section class="panel-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="panel-confirm-title" aria-describedby="panel-confirm-text">
            <div class="panel-confirm-icon" aria-hidden="true">!</div>
            <h3 id="panel-confirm-title" class="panel-confirm-title">Confirmar eliminacion</h3>
            <p id="panel-confirm-text" class="panel-confirm-text" data-confirm-text></p>
            <p class="panel-confirm-note">Esta accion no se puede deshacer.</p>
            <div class="panel-confirm-actions">
                <button type="button" class="btn btn-secondary" data-confirm-cancel>Cancelar</button>
                <button type="button" class="btn btn-danger" data-confirm-accept>Si, eliminar</button>
            </div>
        </section>
    `;

    document.body.appendChild(backdrop);
    return backdrop;
};

const openDeleteConfirmModal = (message) => new Promise((resolve) => {
    const backdrop = buildDeleteConfirmModal();
    const messageNode = backdrop.querySelector('[data-confirm-text], #panel-confirm-text');
    const cancelButton = backdrop.querySelector('[data-confirm-cancel]');
    const acceptButton = backdrop.querySelector('[data-confirm-accept]');
    const previouslyFocused = document.activeElement;

    if (!messageNode || !cancelButton || !acceptButton) {
        resolve(window.confirm(message));
        return;
    }

    let finished = false;

    const handleBackdropClick = (event) => {
        if (event.target === backdrop) {
            finish(false);
        }
    };

    const handleEscape = (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            finish(false);
        }
    };

    const handleCancel = () => finish(false);
    const handleAccept = () => finish(true);

    const finish = (result) => {
        if (finished) {
            return;
        }
        finished = true;

        backdrop.classList.remove('is-visible');
        document.body.classList.remove('panel-modal-open');

        backdrop.removeEventListener('click', handleBackdropClick);
        cancelButton.removeEventListener('click', handleCancel);
        acceptButton.removeEventListener('click', handleAccept);
        document.removeEventListener('keydown', handleEscape);

        setTimeout(() => {
            backdrop.hidden = true;
            if (previouslyFocused instanceof HTMLElement) {
                previouslyFocused.focus();
            }
            resolve(result);
        }, 150);
    };

    messageNode.textContent = message;
    backdrop.hidden = false;
    document.body.classList.add('panel-modal-open');
    requestAnimationFrame(() => backdrop.classList.add('is-visible'));

    backdrop.addEventListener('click', handleBackdropClick);
    cancelButton.addEventListener('click', handleCancel);
    acceptButton.addEventListener('click', handleAccept);
    document.addEventListener('keydown', handleEscape);

    cancelButton.focus();
});

const initDeleteConfirmations = () => {
    const deleteForms = document.querySelectorAll('form[data-confirm-delete]');

    deleteForms.forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (form.dataset.confirmBypass === '1') {
                return;
            }

            event.preventDefault();
            const message = form.dataset.confirmMessage || 'Estas seguro de eliminar este registro?';
            const confirmed = await openDeleteConfirmModal(message);

            if (confirmed) {
                form.dataset.confirmBypass = '1';
                form.submit();
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initSidebarToggle();
    initDynamicTables();
    initMaestroFormValidation();
    initAlumnoFormValidation();
    initMateriaFormValidation();
    initDeleteConfirmations();
});
