$(function () {
    const spinner = '<span class="spinner-border spinner-border-sm" role="status" aria-label="Please wait"></span>';
    const text = $.fn.dataTable.render.text();
    const created = {
        data: 'created_at',
        render: (value, mode) => mode === 'display' || mode === 'filter'
            ? moment(value).format('DD MMM YYYY, hh:mm A') : value
    };

    function setupTable(selector, columns) {
        return $(selector).DataTable({
            ajax: $(selector).data('url'),
            columns,
            order: [[0, 'desc']],
            pageLength: 10,
            language: { loadingRecords: spinner, processing: spinner, searchPlaceholder: 'Search records', emptyTable: 'No records yet' }
        });
    }

    function bindSave(form, onSuccess) {
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const submit = form.querySelector('[type="submit"]');
            if (submit.disabled) return;
            const error = form.querySelector('[role="alert"]');
            error.classList.add('d-none');
            function showError(message) {
                error.textContent = message;
                error.classList.remove('d-none');
                error.scrollIntoView({block: 'nearest'});
            }
            const file = form.elements.namedItem('document')?.files[0];
            const maxSize = 'Select a file up to 10 MB.';
            const formats = 'Upload a valid PDF, DOC, DOCX, JPG, JPEG, PNG or WebP file.';
            if (file && file.size > 10 * 1024 * 1024) return showError(maxSize);
            if (file && !/\.(pdf|docx?|jpe?g|png|webp)$/i.test(file.name)) return showError(formats);

            const label = submit.innerHTML;
            submit.disabled = true;
            submit.innerHTML = spinner;
            try {
                let response;
                try {
                    response = await fetch(form.action, {
                        method: 'POST',
                        headers: {Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                        body: new FormData(form)
                    });
                } catch {
                    showError('Connection interrupted. Check the list before retrying.');
                    return;
                }

                if (response.redirected || [401, 419].includes(response.status)) {
                    showError('Session expired. Please sign in again.');
                } else if (response.status === 413) {
                    showError(maxSize);
                } else if (response.status === 422) {
                    const data = await response.json().catch(() => null);
                    const messages = Object.values(data?.errors || {}).flat();
                    showError(messages.join(' ') || data?.message ||
                        'Check the required fields and file format before saving.');
                } else if (response.status === 204) {
                    // The transaction committed. No JSON body is expected on success.
                    const message = form.id === 'policyForm' ? 'Policy saved and assigned.' : 'Category saved.';
                    onSuccess();
                    if (window.toastr) toastr.success(message);
                } else {
                    showError('Unable to save. Please try again.');
                }
            } finally {
                submit.innerHTML = label;
                submit.disabled = false;
            }
        });
    }

    const categoryForm = document.getElementById('categoryForm');
    if (categoryForm) {
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('categoryModal'));
        const table = setupTable('#categoryTable', [
            {data: 'id'}, {data: 'name', render: text},
            {data: 'status', render(value, mode) {
                const active = Number(value) === 1;
                const label = active ? 'Active' : 'Inactive';
                return mode === 'display'
                    ? '<span class="badge ' + (active ? 'bg-success' : 'bg-secondary') + '">' + label + '</span>'
                    : label;
            }},
            created,
            {data: null, searchable: false, orderable: false,
                defaultContent: '<button type="button" class="btn btn-sm btn-outline-primary edit-category"><i class="ti ti-edit me-1"></i>Edit</button>'}
        ]);
        $('#categoryFilter').on('change', function () {
            table.column(2).search(this.value ? '^' + this.value + '$' : '', true, false).draw();
        });
        function openCategory(row) {
            $('#categoryHeading').text((row ? 'Edit ' : 'Add ') + categoryForm.dataset.label);
            categoryForm.elements.namedItem('id').value = row?.id ?? '';
            $('#categoryName').val(row?.name ?? '');
            $('#categoryStatus').val(String(row?.status ?? 1)).trigger('change');
            $(categoryForm).find('[role="alert"]').addClass('d-none');
            modal.show();
        }
        $('#addCategory').on('click', () => openCategory());
        $('#categoryTable').on('click', '.edit-category', function () {
            openCategory(table.row($(this).closest('tr')).data());
        });
        bindSave(categoryForm, () => {
            modal.hide();
            $('#categoryFilter').val('').trigger('change.select2');
            table.search('').columns().search('');
            table.order([0, 'desc']).ajax.reload();
        });
        return;
    }

    const form = document.getElementById('policyForm');
    const view = $('#policyTable').data('view');
    const download = $('#policyTable').data('download');
    const policies = setupTable('#policyTable', [
        {data: 'id'}, {data: 'title', render: text}, {data: 'category', render: text},
        {data: 'recipients'}, created,
        {data: 'id', searchable: false, orderable: false, render: id =>
            '<div class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" title="View" aria-label="View" target="_blank" rel="noopener" href="' +
            view.replace('POLICY_ID', Number(id)) + '"><i class="ti ti-eye fs-16" aria-hidden="true"></i></a>' +
            '<a class="btn btn-sm btn-secondary" title="Download" aria-label="Download" href="' +
            download.replace('POLICY_ID', Number(id)) + '"><i class="ti ti-download fs-16" aria-hidden="true"></i></a></div>'}
    ]);
    $('#policyEmployees').on('change', function () {
        $('#employeeCount').text(this.selectedOptions.length + ' selected');
    });
    form.addEventListener('reset', () => {
        $(form).find('[role="alert"]').addClass('d-none');
        queueMicrotask(() => $(form).find('select').trigger('change'));
    });
    bindSave(form, () => {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('policyModal')).hide();
        form.reset();
        policies.search('').order([0, 'desc']).ajax.reload();
    });
});
