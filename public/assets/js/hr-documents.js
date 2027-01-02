$(function () {
    const el = id => document.getElementById(id);
    const root = el('hrDocs');
    const {kind, url, salary: salaryUrl} = root.dataset;
    const salary = kind === 'salary';
    const paper = el('hdPaper'), form = el('hdForm');
    const fields = [...form.querySelectorAll('[data-field]')];
    const styles = [...form.querySelectorAll('[data-style]')];
    const text = (tag, value, cls='') => {
        const node = document.createElement(tag);
        node.textContent = value ?? '';
        node.className = cls;
        return node;
    };
    const formats = ['bold','italic','underline','strike','align','list','header','color','background','size','indent'];
    const editor = new Quill('#hdEditor',{theme:'snow',formats,modules:{toolbar:[
        [{header:[1,2,3,false]},{size:['small',false,'large','huge']}],
        ['bold','italic','underline','strike'],[{color:[]},{background:[]}],
        [{list:'ordered'},{list:'bullet'},{align:[]},{indent:'-1'},{indent:'+1'}],['clean']
    ]}});
    const output = new Quill('#hdText',{readOnly:true,formats,modules:{toolbar:false}});
    const presets = [
        'This is to certify that {{employee}} has been employed with {{company}} since {{joined}} as {{designation}}.\n\nThis certificate is issued at the employee’s request.',
        'This is to confirm that {{employee}} worked with {{company}} as {{designation}} from {{joined}} to [last working date].\n\nWe wish them success in their future endeavours.',
        'Dear team,\n\n[Enter notice details here.]\n\nRegards,\n{{company}}',
        '',
        'To,\n[Recipient name and address]\n\nSubject: [Subject]\n\n[Write your letter here.]\n\nYours sincerely,',
        'Dear {{employee}},\n\nWe are pleased to offer you the position of {{designation}} at {{company}}. Your proposed start date is {{joined}}.\n\nWork location: {{branch}}\nCompensation: [Enter amount and terms]\n\nPlease confirm your acceptance by [date]. We look forward to working with you.',
        'Dear {{employee}},\n\nWelcome to {{company}}! Your first day as {{designation}} is {{joined}}.\n\nPlease report to {{branch}} at [time] and ask for [contact name]. Bring [required documents] for onboarding.\n\nWe look forward to welcoming you to the team.'
    ];
    const amount = cents => (cents/100).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});
    function inWords(cents) {
        const units = 'zero one two three four five six seven eight nine ten eleven twelve thirteen fourteen fifteen sixteen seventeen eighteen nineteen'.split(' ');
        const tens = 'zero ten twenty thirty forty fifty sixty seventy eighty ninety'.split(' ');
        function spell(n) {
            if(n<20) return units[n];
            if(n<100) return tens[Math.floor(n/10)]+(n%10?' '+units[n%10]:'');
            for(const [factor,word] of [[10000000,'crore'],[100000,'lakh'],[1000,'thousand'],[100,'hundred']]) {
                if(n>=factor) return spell(Math.floor(n/factor))+' '+word+(n%factor?' '+spell(n%factor):'');
            }
        }
        return 'Rupees '+spell(Math.floor(cents/100))+(cents%100?' and '+spell(cents%100)+' paise':'')+' only';
    }
    const total = lines => lines.reduce((sum,line)=>sum+Math.round(Number(line.value)*100),0);
    const date = value => value && moment(value,'YYYY-MM-DD',true).isValid()?moment(value).format('DD MMM YYYY'):value;
    let dirty=false, current=null, busy=false, profileVersion=0, imported=null, ready=false;
    function alertUser(message,warning=false) {
        const box=el('hdAlert');
        box.classList.toggle('warn',warning);
        box.textContent=message;
        box.hidden=!message;
        if(message) box.scrollIntoView({block:'nearest'});
    }
    async function request(path,method='GET',data) {
        const res=await fetch(url+path,{method,cache:'no-store',headers:{
            Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':form.elements._token.value
        },body:data?JSON.stringify(data):undefined});
        if(res.redirected || [401,419].includes(res.status)) throw Error('Please sign in again.');
        if(res.status===204) return null;
        const result=await res.json().catch(()=>null);
        if(!res.ok || !result) throw Error(result?.errors?Object.values(result.errors)[0][0]:
            res.status===409?'This record changed. Reopen it from the library.':'Unable to complete your request. Try again.');
        return result;
    }
    function line(key,label='',value='') {
        const row=text('div','','hd-line');
        const title=document.createElement('input'), input=document.createElement('input');
        title.className=input.className='form-control';
        title.placeholder=key==='extra'?'Field name':'Item name';
        title.setAttribute('aria-label',title.placeholder);
        title.maxLength=70;
        title.required=true;
        title.value=label;
        input.value=value;
        input.placeholder=key==='extra'?'Value':'0.00';
        input.setAttribute('aria-label',key==='extra'?'Field value':'Amount in INR');
        if(key!=='extra') Object.assign(input,{type:'number',min:'0',max:'999999999.99',step:'0.01'});
        else input.maxLength=200;
        const remove=text('button','×');
        remove.type='button';
        remove.setAttribute('aria-label','Remove row');
        remove.onclick=()=>{row.remove();changed();};
        row.append(title,input,remove);
        el(key).append(row);
        return title;
    }
    function lines(key) {
        return [...(el(key)?.children||[])].map(row=>({
            label:row.children[0].value.trim(),value:row.children[1].value || (key==='extra'?'':'0')
        }));
    }
    const builder = new HRTemplateBuilder({paper, salary, tab, changed, alertUser});
    const removed=new Set();
    const restoreBox=el('hdRemoved');
    const controls=new Map();
    function updateVisibility(){
        restoreBox.replaceChildren();
        restoreBox.hidden=!removed.size;
        if(removed.size) restoreBox.append(text('strong','Restore fields'));
        for(const [key,{input,label,button}] of controls){
            const hidden=removed.has(key);
            if(key==='period') {
                button.hidden=hidden;
                input.title=hidden?'Used for payroll only. Hidden on the document.':'';
            } else {
                input.parentElement.hidden=hidden;
                input.disabled=hidden;
            }
            if(!hidden)continue;
            const restore=text('button','+ '+label);
            restore.type='button';
            restore.onclick=()=>{removed.delete(key);updateVisibility();changed();};
            restoreBox.append(restore);
        }
    }
    function removeField(key){
        if(!controls.has(key))return;
        removed.add(key);
        updateVisibility();
        changed();
    }
    for(const input of [...fields,...(salary?[el('hdPeriod')]:[])]){
        const key=input.dataset.field||'period';
        const label=input.parentElement.firstChild.textContent.trim();
        const button=text('button','×','hd-remove');
        button.type='button';
        button.title=key==='period'?'Hide pay period on slip':'Remove '+label;
        button.setAttribute('aria-label',button.title);
        button.onclick=e=>{e.preventDefault();removeField(key);};
        input.parentElement.classList.add('hd-removable');
        input.parentElement.append(button);
        controls.set(key,{input,label,button});
    }
    paper.addEventListener('click',event=>{
        const button=event.target.closest('[data-remove-field]');
        if(!button||builder.preview)return;
        event.stopImmediatePropagation();
        removeField(button.dataset.removeField);
    },true);
    let logo=null;
    function collect() {
        return {
            layout:builder.layout,removed:[...removed],logo,fields:Object.fromEntries(fields.map(input=>[input.dataset.field,input.value])),
            style:Object.fromEntries(styles.map(input=>[input.dataset.style,input.value])),
            earnings:lines('earnings'),deductions:lines('deductions'),extra:lines('extra')
        };
    }
    function renderPay(content,net) {
        const parent=el('hdPay');
        parent.replaceChildren();
        if(!salary) return;
        const {earnings,deductions}=content;
        const table=document.createElement('table');
        const head=table.createTHead().insertRow();
        for(const caption of ['Earnings','INR','Deductions','INR']) head.append(text('th',caption));
        const body=table.createTBody();
        for(let i=0;i<Math.max(earnings.length,deductions.length);i++){
            const tr=body.insertRow();
            for(const item of [earnings[i],deductions[i]]) {
                tr.insertCell().textContent=item?.label||'';
                tr.insertCell().textContent=item?amount(Math.round(Number(item.value)*100)):'';
            }
        }
        const foot=table.createTFoot().insertRow();
        for(const key of ['earnings','deductions']) {
            const sum=amount(total(content[key]));
            el('sum-'+key).textContent='₹ '+sum;
            foot.insertCell().textContent=key==='earnings'?'Gross pay':'Total deductions';
            foot.insertCell().textContent=sum;
        }
        const bar=text('div','','hd-net');
        bar.append(text('span','Net pay'),text('strong',net));
        parent.append(table,bar);
        const cents=total(earnings)-total(deductions);
        if(content.style.words==='Show' && cents>=0 && Number.isSafeInteger(cents)) parent.append(text('div',inWords(cents),'hd-words'));
    }
    function render() {
        const content=collect(), f=content.fields, style=content.style;
        const period=el('hdPeriod')?.value;
        f.period=period?moment(period,'YYYY-MM').format('MMMM YYYY'):'';
        f.net='₹ '+amount(total(content.earnings)-total(content.deductions));
        f.date=date(f.date);
        f.joined=date(f.joined);
        removed.forEach(key=>f[key]=null);
        paper.style.setProperty('--ink',style.accent);
        paper.style.fontFamily=style.font;
        paper.style.fontSize=Number(style.size)*(window.innerWidth<576?0.8:1)+'px';
        const top=el('hdTop');
        top.className=style.header;
        const title=text('div','','hd-title');
        if(f.heading)title.append(text('strong',f.heading));
        if(salary?f.period:f.date)title.append(text('span',salary?f.period:f.date));
        top.replaceChildren(text('div',f.company,'hd-company'),text('div',f.address,'hd-address'),title);
        if(logo && logo.startsWith('data:image/png;base64,')){
            const image=new Image();
            image.src=logo;
            image.alt='Company logo';
            top.prepend(image);
        }
        const info=el('hdInfo');
        info.replaceChildren();
        function detail(label,value,key){
            if(!value) return;
            const cell=document.createElement('div');
            cell.append(text('span',label),text('strong',value));
            if(key){
                const remove=text('button','×','hd-remove');
                remove.type='button';
                remove.dataset.removeField=key;
                remove.title='Remove '+label;
                remove.setAttribute('aria-label',remove.title);
                cell.append(remove);
            }
            info.append(cell);
        }
        for(const field of fields) {
            const key=field.dataset.field;
            if(['company','address','heading','signer','footer'].includes(key)||(!salary&&key==='date')) continue;
            detail(field.parentElement.firstChild.textContent.trim(),f[key],key);
        }
        content.extra.forEach(item=>detail(item.label,item.value));
        renderPay(content,f.net);
        const ops=editor.getContents().ops.filter(op=>typeof op.insert==='string').map(op=>({
            ...op,insert:op.insert.replace(/\{\{(\w+)\}\}/g,(_,key)=>removed.has(key)?'':Object.hasOwn(f,key)?f[key]||'—':'—')
        }));
        output.setContents(ops,'silent');
        el('hdText').hidden=!editor.getText().trim();
        for(const [id,key] of [['hdSign','signer'],['hdFoot','footer']]){
            el(id).textContent=f[key];el(id).hidden=!f[key];
        }
        f.gross='₹ '+amount(total(content.earnings));
        f.deductions='₹ '+amount(total(content.deductions));
        builder.draw(f,style);
    }
    function changed() {
        if(!ready) return;
        dirty=true;
        el('hdState').textContent='Unsaved changes';
        render();
    }
    function tab(name) {
        root.querySelectorAll('[data-tab]').forEach(b=>b.classList.toggle('chosen',b.dataset.tab===name));
        form.querySelectorAll('[data-pane]').forEach(p=>p.hidden=p.dataset.pane!==name);
    }
    root.querySelectorAll('[data-tab]').forEach(b=>b.onclick=()=>tab(b.dataset.tab));
    root.querySelectorAll('[data-add]').forEach(b=>b.onclick=()=>{line(b.dataset.add).focus();changed();});
    form.onsubmit=e=>e.preventDefault();
    form.addEventListener('input',changed);
    form.addEventListener('change',changed);
    editor.on('text-change',changed);
    el('hdInsert').onclick=()=>{
        const index=editor.getSelection(true)?.index??editor.getLength()-1;
        const value='{{'+el('hdMerge').value+'}}';
        editor.insertText(index,value,'user');
        editor.setSelection(index+value.length);
    };
    const category=el('hdCategory');
    const preset=el('hdPreset');
    let format=0;
    if(!salary){
        category.onchange=changed;
        preset.onchange=function(){
            if(editor.getText().trim()!==presets[format] && editor.getText().trim() &&
                !confirm('Replace the current heading and letter text?')){
                this.selectedIndex=format;
                return;
            }
            format=this.selectedIndex;
            form.querySelector('[data-field=heading]').value=this.value;
            editor.setText(presets[format]);
            changed();
        };
    }
    const initial=collect();
    let templateSource=null;
    function load(data, record=null, categoryId=null) {
        ready=false;
        profileVersion++;
        imported=null;
        current=record;
        templateSource=null;
        logo=data.logo||null;
        form.reset();
        if(!salary){
            category.value=categoryId||'';
            format=data.format??(data.ops?0:4);
            preset.selectedIndex=format;
            if(categoryId&&!category.value) category.selectedIndex=0;
        }
        removed.clear();
        (data.removed||[]).filter(key=>controls.has(key)).forEach(key=>removed.add(key));
        updateVisibility();
        $('#hdEmployee').val(record?.employee_id||'').trigger('change.select2');
        if(salary) {
            el('hdPeriod').value=record?.period||el('hdPeriod').defaultValue;
            el('hdSource').textContent='Choose an employee and period to check payroll.';
            el('hdImport').disabled=true;
        }
        for(const field of fields) field.value=data.fields[field.dataset.field]??initial.fields[field.dataset.field];
        for(const field of styles) field.value=data.style[field.dataset.style]||initial.style[field.dataset.style];
        for(const key of ['earnings','deductions','extra']){
            if(!el(key)) continue;
            el(key).replaceChildren();
            data[key].forEach(item=>line(key,item.label,item.value));
        }
        if(data.ops) editor.setContents(data.ops,'silent');
        else editor.setText(salary?'For payroll queries, please contact HR.':presets[format],'silent');
        editor.history.clear();
        el('hdState').textContent=record?'Saved · #'+record.id:'New draft';
        builder.load(data.layout);dirty=false;ready=true;tab('blocks');render();
        if(salary && record && window===window.top) profile(false);
    }
    el('hdRemoveLogo').onclick=()=>{logo=null;el('hdLogo').value='';changed();};
    el('hdLogo').onchange=async function(){
        const file=this.files[0];
        if(!file)return;
        if(!['image/png','image/jpeg','image/webp'].includes(file.type)||file.size>5242880){
            this.value='';return alertUser('Choose a PNG, JPEG or WebP logo up to 5 MB.',true);
        }
        try{
            const image=await createImageBitmap(file);
            const canvas=document.createElement('canvas');
            const scale=Math.min(1,320/image.width,150/image.height);
            canvas.width=Math.max(1,Math.round(image.width*scale));
            canvas.height=Math.max(1,Math.round(image.height*scale));
            canvas.getContext('2d').drawImage(image,0,0,canvas.width,canvas.height);
            image.close();
            if(this.files[0]!==file)return;
            logo=canvas.toDataURL('image/png');changed();
        }catch{alertUser('Unable to read this image.',true);}
    };
    function fresh(){
        load({...initial,earnings:['Basic pay','House rent allowance','Other allowance','Overtime'].map(label=>({label,value:'0'})),
            deductions:['Provident fund','Professional tax','Income tax','Late penalty'].map(label=>({label,value:'0'}))});
    }
    let loading=false;
    function clearPay() {
        for(const item of form.querySelectorAll('.hd-line input[type=number]')) item.value='0';
        for(const key of ['days','lop','ref']) form.querySelector('[data-field='+key+']').value='';
    }
    async function profile(fill) {
        const version=++profileVersion;
        const id=el('hdEmployee').value;
        const period=salary?el('hdPeriod').value:moment().format('YYYY-MM');
        imported=null;loading=false;
        if(salary){
            el('hdImport').disabled=true;
            el('hdSource').textContent='Choose an employee and period to check payroll.';
        }
        if(fill) {
            for(const input of fields) {
                if(!['company','address','heading','signer','footer','date'].includes(input.dataset.field)) input.value='';
            }
            for(const input of form.querySelectorAll('#extra .hd-line input:nth-child(2)')) input.value='';
            changed();
        }
        if(!id||!period) return;
        loading=fill;
        try {
            const result=await request('/profile/'+id+'?period='+encodeURIComponent(period));
            if(version!==profileVersion) return;
            if(fill) {
                for(const input of fields) if(Object.hasOwn(result.fields,input.dataset.field)) input.value=result.fields[input.dataset.field]??'';
                changed();
            }
            if(salary) {
                imported=result.pay;
                el('hdImport').disabled=!Number(imported.records);
                el('hdSource').textContent=Number(imported.records)?
                    imported.records+' finalized daily records · '+Number(imported.days)+' paid days. Review the period before importing.':
                    'No finalized records for this month. Enter amounts manually.';
            }
        } catch(e) {if(version===profileVersion) alertUser(e.message,true);}
        finally {if(version===profileVersion)loading=false;}
    }
    $('#hdEmployee').on('change',()=>{
        if(!ready) return;
        if(salary) clearPay();
        profile(true);
    });
    if(salary) {
        el('hdPeriod').onchange=()=>{clearPay();changed();profile(false);};
        el('hdImport').onclick=()=>{
            if(!imported||!confirm('Replace current pay items with finalized earnings, overtime and late penalties?'))return;
            el('earnings').replaceChildren();el('deductions').replaceChildren();
            line('earnings','Earned salary',Number(imported.earned).toFixed(2));
            line('earnings','Overtime',Number(imported.overtime).toFixed(2));
            line('deductions','Late penalty',Number(imported.penalty).toFixed(2));
            form.querySelector('[data-field=days]').value=Number(imported.days).toFixed(2);
            changed();
        };
    }
    async function save(mode) {
        if(busy||loading) return alertUser('Wait for the current request to finish.',true);
        if(!salary && !category.reportValidity()) return alertUser('Select an active document category before saving.',true);
        const invalid=form.querySelector(':invalid');
        if(invalid){
            tab(invalid.closest('[data-pane]').dataset.pane);
            invalid.reportValidity();return;
        }
        const template=mode==='template';
        const content=collect();
        if(!salary) content.format=format;
        if(builder.uploading)return alertUser('Wait for the image to finish processing.',true);
        if(JSON.stringify(content.layout).length>3500000) return alertUser('Images are too large together. Reduce the number or size of images.',true);
        if(builder.layout.some(block=>block.type==='image'&&!block.src)) {
            tab('blocks');return alertUser('Upload an image or remove the empty image block.',true);
        }
        for(const key of removed) delete content.fields[key];
        const employee=el('hdEmployee').value;
        if(salary&&!template&&(!employee||!el('hdPeriod').value)){
            tab('details');return alertUser('Select an employee and pay period.',true);
        }
        if(!template && salary && total(content.deductions)>total(content.earnings)) {
            tab('pay');return alertUser('Deductions exceed gross pay. Review pay items.',true);
        }
        if(!builder.layout.length) {tab('blocks');return alertUser('Add a block to your page first.',true);}
        if(!template && !salary && builder.layout.length===1 && builder.layout[0].type==='body' && !editor.getText().trim()){
            tab('body');return alertUser('Enter the document text.',true);
        }
        const title=template?prompt('Template name. Fixed text and images are kept. Use dynamic fields for personal details.',templateSource?.title||content.fields.heading||'New template'):(content.fields.heading || (salary?'Salary Slip':category.selectedOptions[0].textContent));
        if(!title?.trim()){if(!template){tab('design');alertUser('Enter a document heading.',true);}return;}
        const target=mode==='save'?current:(template && templateSource && templateSource.title===title.trim() &&
            confirm('Update this template? Choose Cancel to create a separate copy.') ? templateSource : null);
        if(!template && target && String(target.employee_id||'')!==employee && !confirm('Replace this saved record with the selected employee? Use Save a copy to keep both.'))return;
        busy=true;
        const lock=el('hdForm').parentElement;
        lock.inert=true;
        const button=el('hdSave');
        paper.inert=true;
        const before=button.innerHTML;
        button.innerHTML='<span class="spinner-border spinner-border-sm"></span>';
        try {
            const result=await request(target?'/'+target.id:'','POST',{
                title,kind,category_id:category?.value,employee_id:employee||null,period:el('hdPeriod')?.value||null,
                revision:target?.revision,is_template:template,content,body:JSON.stringify(editor.getContents().ops)
            });
            if(template) templateSource={...result,title:title.trim()};
            if(!template){
                current={...result,employee_id:employee};
                dirty=false;
                el('hdState').textContent='Saved · #'+result.id;
            }
            alertUser(template?'Template saved to the library.':'Saved to the document library.');
        } catch(e){alertUser(e.message,true);}
        finally {busy=false;paper.inert=false;lock.inert=false;button.innerHTML=before;}
    }
    async function open(id) {
        const row=await request('/'+id);
        if(row.kind!==kind){
            dirty=false;
            location.assign((row.kind==='salary'?salaryUrl:url)+'/create?open='+row.id);
            return;
        }
        const template=Number(row.is_template);
        load(row.content,template?null:row,row.category_id);
        loading=false;
        if(template) {templateSource=row;changed();alertUser('Template applied. Review personal details and amounts before saving.');}
        else alertUser('');
        root.scrollIntoView({block:'start'});
    }
    const discard=()=>!busy&&(!dirty||confirm('Discard unsaved changes?'));
    el('hdNew').onclick=()=>{if(discard()){loading=false;fresh();alertUser('');}};
    el('hdSave').onclick=()=>save('save');
    el('hdCopy').onclick=()=>save('copy');
    el('hdTemplate').onclick=()=>save('template');
    el('hdPrint').onclick=()=>{
        if(loading||busy||builder.uploading)return;
        document.activeElement.blur();
        document.body.classList.add('hd-print');
        document.body.append(paper);
        paper.style.fontSize=collect().style.size+'px';
        try {window.print();}
        finally {el('hdCanvas').append(paper);document.body.classList.remove('hd-print');render();}
    };
    window.addEventListener('beforeunload',e=>{if(dirty){e.preventDefault();e.returnValue='';}});
    window.addEventListener('resize',render);
    fresh();
    const id=new URLSearchParams(location.search).get('open');
    if(id&&/^\d+$/.test(id)) open(id).then(()=>{
        if(window!==window.top){
            dirty=false;
            paper.classList.add('tb-preview');
            paper.dataset.ready=id;
        }
    }).catch(e=>{paper.dataset.failed='true';alertUser(e.message,true);});
});