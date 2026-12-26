import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

const table = document.getElementById('survey-leads');

if (table) {
    const labels = JSON.parse(document.getElementById('survey-lead-labels').textContent);
    const error = document.getElementById('survey-leads-error');
    const locale = document.documentElement.lang;
    const number = new Intl.NumberFormat(locale, { maximumFractionDigits: 2 });
    const digits = new Intl.NumberFormat(locale, { useGrouping: false });
    const localizeDigits = value => value.replace(/[0-9]/g, digit => digits.format(Number(digit)));
    const text = DataTable.render.text();

    DataTable.ext.errMode = 'none';
    const leads = new DataTable(table, {
        processing: true,
        serverSide: true,
        ordering: false,
        searchDelay: 350,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        ajax: {
            url: table.dataset.url,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': table.dataset.csrf, Accept: 'application/json' },
        },
        language: {
            search: labels.search, lengthMenu: labels.lengthMenu, info: labels.info, infoEmpty: labels.infoEmpty,
            infoFiltered: labels.infoFiltered, emptyTable: labels.emptyTable, zeroRecords: labels.zeroRecords,
            processing: labels.processing,
            paginate: { first: labels.first, last: labels.last, next: labels.next, previous: labels.previous },
        },
        drawCallback() {
            const root = this.api().table().container();
            root.querySelector('input[type="search"]')?.setAttribute('maxLength', '120');
            if (locale === 'bn') {
                for (const control of root.querySelectorAll('.dt-info, .dt-paging-button .page-link')) {
                    control.textContent = localizeDigits(control.textContent);
                }
            }
        },
        columns: [
            { data: 'name', render: text },
            {
                data: 'phone', render(phone, type) {
                    if (type !== 'display') return phone;
                    if (!/^01[3-9][0-9]{8}$/.test(phone)) return '—';
                    const link = document.createElement('a');
                    link.href = 'tel:+88' + phone;
                    link.className = 'text-nowrap';
                    link.textContent = localizeDigits(phone);
                    link.setAttribute('aria-label', labels.call + ' ' + link.textContent);
                    return link;
                },
            },
            { data: 'category', render: text },
            { data: 'started_at', className: 'text-nowrap', render: value => localizeDigits(value) },
            {
                data: 'completed_at', render(date, type) {
                    if (type !== 'display') return date;
                    const badge = document.createElement('span');
                    badge.className = 'badge ' + (date ? 'text-bg-success' : 'text-bg-secondary');
                    badge.textContent = date ? labels.finished : labels.pending;
                    return badge;
                },
            },
            { data: 'score', render: value => value === null ? '—' : number.format(Number(value)) + '%' },
            { data: 'result', defaultContent: '—', render: text },
            { data: 'completed_at', className: 'text-nowrap', render: value => value ? localizeDigits(value) : '—' },
        ],
    });
    leads.on('dt-error', () => { error.hidden = false; });
    leads.on('xhr', (event, settings, json) => { if (json) error.hidden = true; });
}
