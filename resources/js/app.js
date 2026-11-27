import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import DataTable from 'datatables.net-bs5';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.data-table').forEach((table) => {
        new DataTable(table, {
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            pagingType: 'simple_numbers',
            ordering: true,
            searching: true,
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
                infoFiltered: '(filtered from _MAX_ total entries)',
                zeroRecords: 'No matching records found',
                emptyTable: 'No data available in table',
                paginate: {
                    next: 'Next',
                    previous: 'Previous'
                }
            }
        });
    });
});
