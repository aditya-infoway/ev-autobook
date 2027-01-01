$(function () {
    const table = $('#annTable');
    const category = table.data('mode') === 'category';
    const manage = table.data('mode') !== 'inbox';
    const form = document.getElementById('annForm');
    const spinner = '<span class="spinner-border spinner-border-sm" role="status" aria-label="Please wait"></span>';
    const escape = value => $('<span>').text(value ?? '').html();
    const short = (v, type) => type === 'display' ? '<span class="ann-short">'+escape(v)+'</span>' : v;
    const action = (name, icon, color = 'secondary') =>
        '<button type="button" data-act="'+name+'" class="btn btn-sm btn-outline-'+color+' me-1" title="'+name+'" aria-label="'+name+'"><i class="ti ti-'+icon+'"></i></button>';
    const people = Array.from(document.querySelectorAll('#annOptions input'));
    const names = new Map(people.map(input => [String(input.value), input.parentElement.textContent.trim()]));
    const person = id => names.get(String(id)) || 'Employee #'+id;
    const notice = (message, success = false) => $('#annNotice').attr('class','alert alert-'+(success?'success':'danger')).text(message);
    const columns = [{data:'id'}];
    if (category) {
        columns.push({data:'name', render:short}, {data:'active',render:v=>Number(v)
            ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'});
    } else {
        columns.push({data:'title',render:short},{data:'category',render:short},{data:'message',render:short},
            {data:'media',render:files=>files.length ? action('Media','paperclip')+files.length : '—'});
        if (manage) columns.push({data:'employees',render:(ids,type)=>type==='filter'?ids.map(person).join(' '):ids.length});
        columns.push({data:'publish_date',render:(v,type)=>type==='display'?moment(v).format('DD MMM YYYY'):v});
    }
    columns.push({data:'created_at',render:(v,type)=>type==='display'?moment(v).format('DD MMM YYYY, hh:mm A'):v},
        {data:null,orderable:false,searchable:false,render:()=>action('View','eye')+
            (manage ? action('Edit','edit')+action('Delete','trash','danger') : '')});
    const grid = table.DataTable({
        ajax:table.data('url'), columns, order:[[0,'desc']], pageLength:10,
        language:{loadingRecords:spinner,processing:spinner,searchPlaceholder:'Search records',emptyTable:'No records yet'}
    });
    const read = bootstrap.Modal.getOrCreateInstance(document.getElementById('annRead'));
    const editor = form && bootstrap.Modal.getOrCreateInstance(document.getElementById('annEditor'));
    const fileUrl = file => table.data('media').replace('FILE_ID',file.id);
    function attachment(file, editing) {
        const line = $('<div class="ann-file">').append($('<span>').text(file.name));
        for (const download of [false,true]) {
            const title = download ? 'Download' : 'View';
            const link = $('<a class="btn btn-sm btn-outline-secondary">').attr({
                href:fileUrl(file)+(download?'?download=1':''), title, 'aria-label':title
            }).append($('<i>').addClass(download?'ti ti-download':'ti ti-eye'));
            if (download) link.attr('download',file.name);
            else link.attr({target:'_blank',rel:'noopener'});
            line.append(link);
        }
        if (editing) line.append($('<label> Remove</label>').prepend($('<input type="checkbox" name="remove[]">').val(file.id)));
        return line;
    }
    function view(row) {
        $('#annSubject').text(category ? row.name : row.title);
        const body = $('#annRead .modal-body').empty();
        const tag = $('<span class="ann-tag">');
        if (category) {
            body.append(tag.text(Number(row.active) ? 'Active' : 'Inactive'));
        } else {
            body.append($('<div class="ann-meta">').append(tag.text(row.category),
                $('<span>').text('Publish date · '+moment(row.publish_date).format('DD MMM YYYY'))));
            body.append($('<p class="ann-message">').text(row.message));
            if (manage) {
                const list = $('<div class="ann-recipients">');
                row.employees.forEach(id => list.append($('<span>').text(person(id))));
                body.append($('<details class="ann-details">').append(
                    $('<summary>').text('Assigned employees ('+row.employees.length+')'), list));
            }
            if (row.media.length) {
                body.append($('<h6 class="mt-3 mb-2">').text('Attachments ('+row.media.length+')'));
                row.media.forEach(file=>body.append(attachment(file,false)));
            }
        }
        body.append($('<small class="ann-created">').text('Created '+moment(row.created_at).format('DD MMM YYYY, hh:mm A')));
        body.scrollTop(0);
        read.show();
    }
    function count() {
        const visible = people.filter(p=>!p.parentElement.hidden);
        const checked = visible.filter(p=>p.checked).length;
        $('#annAll').prop({checked:checked>0 && checked===visible.length,indeterminate:checked>0 && checked<visible.length,disabled:!visible.length});
        $('#annCount').text(people.filter(p=>p.checked).length+' of '+people.length+' selected');
    }
    $('#annSearch').on('input',function(){
        const term = this.value.trim().toLowerCase();
        people.forEach(p=>p.parentElement.hidden=!person(p.value).toLowerCase().includes(term));
        $('#annAll').parent().find('strong').text(term?'Select All Matches':'Select All');
        count();
    }).on('keydown',e=>{if(e.key==='Enter') e.preventDefault();});
    $('#annAll').on('change',function(){
        people.filter(p=>!p.parentElement.hidden).forEach(p=>p.checked=this.checked);
        count();
    });
    $('#annOptions').on('change',count);
    const date = document.getElementById('annDate');
    const picker = date && window.flatpickr && flatpickr(date,{dateFormat:'Y-m-d',altInput:true,altFormat:'d M Y',disableMobile:true});
    const urls = [];
    function clearPreview() {
        urls.splice(0).forEach(url=>URL.revokeObjectURL(url));
        $('#annPreview').empty();
    }
    $('#annEditor').on('hidden.bs.modal',clearPreview);
    $('#annFiles').on('change',function(){
        clearPreview();
        for (const file of this.files) {
            const card = $('<div class="mt-2">').text(file.name);
            if (/^image\/(jpeg|png|webp)$/.test(file.type)) {
                const url = URL.createObjectURL(file);
                urls.push(url);
                card.prepend($('<img class="me-1" alt="">').attr('src',url));
            }
            $('#annPreview').append(card);
        }
    });
    let editing;
    function edit(row) {
        form.reset();
        editing = row?.id;
        $('#annHeading').text((editing?'Edit ':'Create ')+(category?'Category':'Announcement'));
        $(form).find('[role=alert]').addClass('d-none');
        if (category) {
            $('#annName').val(row?.name || '');
            $('#annActive').val(row?.active ?? 1).trigger('change');
        } else {
            $('#annCategory option[data-active="0"]').each(function(){this.disabled=Number(this.value)!==Number(row?.category_id);});
            $('#annCategory').val(row?.category_id || '').trigger('change');
            $('#annTitle').val(row?.title || '');
            $('#annMessage').val(row?.message || '');
            const day = row?.publish_date || date.defaultValue;
            if (picker) picker.setDate(day); else date.value=day;
            $('#annExisting').empty();
            row?.media.forEach(file=>$('#annExisting').append(attachment(file,true)));
            const ids = new Set((row?.employees || []).map(String));
            people.forEach(p=>p.checked=ids.has(p.value));
            $('#annPicker').prop('open',false);
            $('#annSearch').val('').trigger('input');
        }
        editor.show();
    }
    $('#annAdd').on('click',()=>edit());
    async function save(id, remove, button) {
        const data = new FormData(form);
        if (remove) {
            for (const key of Array.from(data.keys())) if (key!=='_token') data.delete(key);
            data.set('_method','DELETE');
        } else if (!category) {
            if (!people.some(p=>p.checked)) throw Error('Select at least one employee.');
            const files = Array.from($('#annFiles')[0].files);
            if (!files.length) data.delete('media[]');
            if (files.some(f=>f.size>10485760) || files.reduce((size,f)=>size+f.size,0)>35*1048576)
                throw Error('Choose files up to 10 MB each and 35 MB total.');
        }
        const label = button.innerHTML;
        button.disabled=true;
        button.innerHTML=spinner;
        try {
            const response = await fetch(form.action+(id?'/'+id:''),{method:'POST',body:data,headers:{Accept:'application/json'}});
            if (response.redirected || [401,419].includes(response.status)) throw Error('Session expired. Sign in again.');
            if (response.status===422) {
                const json = await response.json();
                throw Error(Object.values(json.errors)[0][0]);
            }
            if (response.status!==204) throw Error('Unable to save. Check your connection and try again.');
            if (!remove) editor.hide();
            notice(remove?'Deleted successfully.':'Saved successfully.',true);
            if (!id) grid.search('').order([0,'desc']);
            if (remove && grid.rows({page:'current'}).count()===1 && grid.page()>0) grid.page('previous');
            grid.ajax.reload(null,!id);
        } finally {
            button.disabled=false;
            button.innerHTML=label;
        }
    }
    $(form).on('submit',function(e){
        e.preventDefault();
        const button = form.querySelector('[type=submit]');
        if (button.disabled) return;
        const error = $(form).find('[role=alert]').addClass('d-none');
        save(editing,false,button).catch(err=>{
            error.text(err.message).removeClass('d-none');
            error[0].scrollIntoView({block:'nearest'});
        });
    });
    table.on('click','[data-act]',async function(){
        const row = grid.row($(this).closest('tr')).data();
        if (this.dataset.act==='Edit') return edit(row);
        if (this.dataset.act==='Delete') {
            const question = 'Delete “'+(row.title || row.name)+'”?';
            const confirmed = window.Swal ? (await Swal.fire({
                text:question,icon:'warning',showCancelButton:true,confirmButtonText:'Delete',
                confirmButtonColor:'#e30613',cancelButtonColor:'#003399'
            })).isConfirmed : confirm(question);
            if (confirmed) save(row.id,true,this).catch(err=>notice(err.message));
        } else view(row);
    });
});