import './bootstrap';

import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';
import select2Factory from 'select2';
import 'select2/dist/css/select2.css';
import '../css/datatables-ui.css';

window.Alpine = Alpine;
window.bootstrap = bootstrap;
window.$ = window.jQuery = $;

Alpine.start();

const registerSelect2 = () => {
    const factory = typeof select2Factory === 'function'
        ? select2Factory
        : select2Factory?.default;

    if (!$.fn.select2 && typeof factory === 'function') {
        factory(window, $);
    }
};

registerSelect2();

const whenReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
}

const initSelect2 = () => {
    if (!$.fn.select2) {
        console.warn('Select2 not loaded.');
        return;
    }

    const _i18n = window.SIPEER_I18N || {};

    // Quill consumes its toolbar selects to build its own picker UI. Select2
    // wrapping those controls leaves the editor pickers with empty choices.
    $('select:not([data-select2="false"])').not('.dt-container select, .ql-toolbar select').each(function () {
        const $select = $(this);

        if ($select.hasClass('select2-hidden-accessible')) {
            return;
        }

        const hasEmptyOption = $select.find('option[value=""]').length > 0;
        const isRequired = $select.prop('required');
        const isMultiple = $select.prop('multiple');

        // Give optional single selects the empty value Select2 needs for its
        // clear button. Keep required fields non-clearable.
        if (!hasEmptyOption && !isRequired && !isMultiple) {
            $select.prepend(new Option('', '', false, false));
        } else if (hasEmptyOption && !isMultiple) {
            $select.find('option[value=""]').first().prependTo($select);
        }

        $select.select2({
            allowClear: !isRequired && (hasEmptyOption || isMultiple),
            dropdownAutoWidth: false,
            placeholder: $select.find('option[value=""]').first().text() || _i18n.selectPlaceholder || 'Select',
            width: '100%',
        });
    });
};

const initDataTables = () => {
    document.querySelectorAll('table.js-data-table').forEach((table) => {
        if (DataTable.isDataTable(table)) {
            return;
        }

        const header = table.tHead?.rows[0];
        if (!header) {
            return;
        }

        const filterable = table.dataset.dtFilters !== 'false';
        if (filterable && !table.tHead.querySelector('.dt-column-filters')) {
            const filterRow = table.tHead.insertRow(1);
            filterRow.className = 'dt-column-filters';
            filterRow.hidden = true;

            Array.from(header.cells).forEach((cell) => {
                const filterCell = document.createElement('th');
                const columnIndex = filterRow.cells.length;

                if (cell.dataset.dtSearchable === 'false') {
                    filterCell.className = 'dt-filter-empty';
                } else {
                    const input = document.createElement('input');
                    input.type = 'search';
                    input.placeholder = 'Filter';
                    input.className = 'dt-column-filter';
                    input.dataset.columnIndex = columnIndex;
                    filterCell.appendChild(input);
                }

                filterRow.appendChild(filterCell);
            });
        }

        const columns = Array.from(header.cells).map((cell) => ({
            orderable: cell.dataset.dtOrderable !== 'false',
            searchable: cell.dataset.dtSearchable !== 'false',
        }));

        const _i18n = window.SIPEER_I18N || {};
        const serverSide = table.dataset.dtServerSide === 'true';

        const dataTable = new DataTable(table, {
            columns,
            ajax: serverSide ? table.dataset.dtAjax : undefined,
            language: {
                emptyTable:    _i18n.emptyTable    || 'No data.',
                info:          _i18n.info          || 'Showing _START_ to _END_ of _TOTAL_',
                infoEmpty:     _i18n.infoEmpty     || 'Showing 0 entries',
                infoFiltered:  _i18n.infoFiltered  || '(filtered from _MAX_)',
                lengthMenu:    _i18n.lengthMenu    || 'Show _MENU_',
                loadingRecords:_i18n.loadingRecords|| 'Loading...',
                paginate: {
                    first:    _i18n.paginate?.first    || 'First',
                    last:     _i18n.paginate?.last     || 'Last',
                    next:     _i18n.paginate?.next     || 'Next',
                    previous: _i18n.paginate?.previous || 'Previous',
                },
                search:      _i18n.search      || 'Search:',
                zeroRecords: _i18n.zeroRecords || 'No records found.',
            },
            orderCellsTop: true,
            order: table.dataset.dtOrderColumn !== undefined
                ? [[Number(table.dataset.dtOrderColumn), table.dataset.dtOrderDirection === 'asc' ? 'asc' : 'desc']]
                : undefined,
            pageLength: Number(table.dataset.dtPageLength || 10),
            lengthMenu: table.dataset.dtLengthMenu
                ? table.dataset.dtLengthMenu.split(',').map(Number).filter(Boolean)
                : undefined,
            processing: serverSide,
            responsive: false,
            serverSide,
        });

        dataTable.on('draw', () => {
            table.dispatchEvent(new CustomEvent('sipeer:datatable-draw'));
        });

        if (filterable) {
            const filterButton = document.createElement('button');
            filterButton.type = 'button';
            filterButton.className = 'dt-filter-toggle';
            filterButton.textContent = 'Filter';
            filterButton.addEventListener('click', () => {
                const filterRow = table.tHead.querySelector('.dt-column-filters');
                const isHidden = filterRow.hidden;

                filterRow.hidden = !isHidden;
                filterButton.classList.toggle('is-active', isHidden);
            });

            const container = table.closest('.dt-container');
            const startCell = container?.querySelector('.dt-layout-row:first-child .dt-layout-cell:first-child');
            startCell?.appendChild(filterButton);

            table.tHead.querySelectorAll('.dt-column-filter').forEach((input) => {
                input.addEventListener('click', (event) => event.stopPropagation());
                input.addEventListener('input', () => dataTable.column(Number(input.dataset.columnIndex)).search(input.value).draw());
            });
        }

        if (table.id) {
            document.querySelectorAll(`[data-export-table="#${table.id}"]`).forEach((link) => {
                link.addEventListener('click', () => {
                    const url = new URL(link.href, window.location.origin);
                    const globalSearch = dataTable.search();
                    const columnFilters = {};

                    if (globalSearch) {
                        url.searchParams.set('dt_search', globalSearch);
                    } else {
                        url.searchParams.delete('dt_search');
                    }

                    table.tHead.querySelectorAll('.dt-column-filter').forEach((input) => {
                        if (input.value) {
                            columnFilters[input.dataset.columnIndex] = input.value;
                        }
                    });

                    if (Object.keys(columnFilters).length) {
                        url.searchParams.set('dt_columns', JSON.stringify(columnFilters));
                    } else {
                        url.searchParams.delete('dt_columns');
                    }

                    link.href = url.toString();
                });
            });
        }
    });
};

const initResponsiveTables = () => {
    document.querySelectorAll('main table:not(.js-data-table)').forEach((table) => {
        if (table.closest('.dt-container, .sipeer-table-scroll')) {
            return;
        }

        const parent = table.parentElement;
        if (!parent) {
            return;
        }

        const parentOverflowX = window.getComputedStyle(parent).overflowX;
        if (parentOverflowX === 'auto' || parentOverflowX === 'scroll') {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'sipeer-table-scroll';
        parent.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });
};

const initBulkTables = () => {
    document.querySelectorAll('table[data-bulk-table="true"]').forEach((table) => {
        if (table.dataset.bulkBound === 'true') {
            return;
        }

        table.dataset.bulkBound = 'true';

        const wrapper = table.closest('.space-y-4') || document;
        const bar = wrapper.querySelector('.bulk-action-bar');
        const countNode = bar?.querySelector('[data-selected-count]');
        const selectAll = table.querySelector('.bulk-select-all');
        const editButton = bar?.querySelector('[data-bulk-edit]');
        const deleteButton = bar?.querySelector('[data-bulk-delete]');
        const clearButton = bar?.querySelector('[data-bulk-clear]');
        const deleteForm = bar?.querySelector('[data-bulk-delete-form]');
        const deleteIds = bar?.querySelector('[data-bulk-delete-ids]');

        if (!bar || !selectAll) {
            return;
        }

        const getChecked = () => Array.from(table.querySelectorAll('.bulk-row-checkbox:checked'));

        const updateBar = () => {
            const checked = getChecked();
            const count = checked.length;
            bar.classList.toggle('hidden', count === 0);
            bar.classList.toggle('flex', count > 0);
            if (countNode) {
                countNode.textContent = count;
            }

            const rowCheckboxes = Array.from(table.querySelectorAll('.bulk-row-checkbox'));
            selectAll.checked = rowCheckboxes.length > 0 && rowCheckboxes.every((checkbox) => checkbox.checked);
            selectAll.indeterminate = count > 0 && !selectAll.checked;
        };

        const clearSelection = () => {
            table.querySelectorAll('.bulk-row-checkbox').forEach((checkbox) => {
                checkbox.checked = false;
            });
            selectAll.checked = false;
            selectAll.indeterminate = false;
            updateBar();
        };

        selectAll.addEventListener('change', () => {
            table.querySelectorAll('.bulk-row-checkbox').forEach((checkbox) => {
                checkbox.checked = selectAll.checked;
            });
            updateBar();
        });

        table.addEventListener('change', (event) => {
            if (event.target.classList.contains('bulk-row-checkbox')) {
                updateBar();
            }
        });

        table.addEventListener('sipeer:datatable-draw', clearSelection);
        clearButton?.addEventListener('click', clearSelection);

        editButton?.addEventListener('click', () => {
            const ids = getChecked().map((checkbox) => checkbox.value);
            if (!ids.length) return;

            const url = new URL(bar.dataset.editUrl, window.location.origin);
            ids.forEach((id) => url.searchParams.append('ids[]', id));
            window.location.href = url.toString();
        });

        deleteButton?.addEventListener('click', () => {
            const ids = getChecked().map((checkbox) => checkbox.value);
            if (!ids.length || !deleteForm || !deleteIds) return;

            deleteIds.value = ids.join(',');
            const text = `Hapus ${ids.length} data terpilih?`;
            if (typeof window.swalConfirm === 'function') {
                window.swalConfirm(deleteForm, window.SIPEER_I18N?.confirmBulkDeleteTitle, text, window.SIPEER_I18N?.btnYesDeleteAll, '#dc2626');
            } else if (window.confirm(text)) {
                deleteForm.submit();
            }
        });

        updateBar();
    });
};

whenReady(() => {
    initSelect2();
    initDataTables();
    initResponsiveTables();
    initBulkTables();
    window.dispatchEvent(new CustomEvent('sipeer:ready'));
});

if (document.getElementById('email-body-editor')) {
    import('./newsletter-editor.js').catch((error) => {
        console.error('Newsletter editor could not be loaded.', error);
    });
}

if (document.getElementById('block-builder')) {
    import('./newsletter-block-builder.js').catch((error) => {
        console.error('Newsletter block builder could not be loaded.', error);
    });
}

if (document.getElementById('newsletter-header-editor')) {
    import('./newsletter-template-editor.js').catch((error) => {
        console.error('Newsletter template editor could not be loaded.', error);
    });
}
