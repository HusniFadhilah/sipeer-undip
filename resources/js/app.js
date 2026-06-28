import './bootstrap';

import Alpine from 'alpinejs';
import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.css';
import select2Factory from 'select2';
import 'select2/dist/css/select2.css';
import '../css/datatables-ui.css';

window.Alpine = Alpine;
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

    // Exclude DataTables-generated selects (.dt-container select)
    $('select:not([data-select2="false"])').not('.dt-container select').each(function () {
        const $select = $(this);

        if ($select.hasClass('select2-hidden-accessible')) {
            return;
        }

        const hasEmptyOption = $select.find('option[value=""]').length > 0;

        $select.select2({
            allowClear: hasEmptyOption,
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
            pageLength: Number(table.dataset.dtPageLength || 10),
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

whenReady(() => {
    initSelect2();
    initDataTables();
    window.dispatchEvent(new CustomEvent('sipeer:ready'));
});
