// Typed blocks keep payroll bindings intact. No raw HTML is accepted from saved layouts.
class HRTemplateBuilder {
    constructor({paper,salary,tab,changed,alertUser}) {
        Object.assign(this,{paper,salary,tab,changed,alertUser});
        this.get=id=>document.getElementById(id);
        this.layout=[];
        this.active=-1;
        this.preview=false;
        this.panel=this.get('tbInspector');
        this.types={
            h1:['Heading 1','H1'],h2:['Heading 2','H2'],p:['Paragraph','P'],title:['Title','T'],
            description:['Description','≡'],image:['Image','photo'],divider:['Divider','minus'],space:['Spacer','arrows-vertical'],
            field:['Data field','braces'],table:['Table','table'],company:['Company','building'],heading:['Slip title','file-text'],
            info:['Employee','user'],body:['Rich text','typography'],signature:['Signature','writing'],footer:['Footer','align-center']
        };
        if(salary) Object.assign(this.types,{pay:['Pay table','table'],net:['Net pay','cash'],words:['In words','alphabet-latin']});
        else this.types.heading[0]='Letter title';
        this.editable=['h1','h2','p','title','description','field','table'];
        this.merge=[...this.get('hdMerge').options].map(o=>[o.value,o.text]);
        if(salary)this.merge.push(['gross','Gross pay'],['deductions','Total deductions']);
        this.presets={
            blank:[],
            classic:['company','heading','info',...(salary?['pay','net','words']:[]),'body','signature','footer'],
            modern:['company','divider','heading',...(salary?['net']:[]),'info',...(salary?['pay','words']:[]),'body','signature','footer']
        };
        const family=document.querySelector('[data-style=font]');
        this.fonts=['Inherit',...Array.from(family.options,o=>o.value)];
        for(const option of family.options)option.style.fontFamily=option.value;
        this.setupUpload();
        this.buildPalette();
        this.get('tbLayout').onchange=e=>{
            const preset=e.target.value;
            e.target.value='';
            if(!preset || (this.layout.length && !confirm('Replace the current layout? Your employee details and pay items will stay.')))return;
            this.commit(()=>{this.layout=this.preset(preset);this.active=-1;});
        };
        this.get('tbPreview').onclick=()=>this.togglePreview(!this.preview);
        this.get('tbUndo').onclick=()=>this.travel(this.past,this.future);
        this.get('tbRedo').onclick=()=>this.travel(this.future,this.past);
        this.get('tbControls').addEventListener('input',e=>e.stopPropagation());
        this.get('tbControls').addEventListener('change',e=>e.stopPropagation());
        paper.addEventListener('dragover',e=>{
            if(!this.drag || this.preview)return;
            e.preventDefault();
            e.dataTransfer.dropEffect=this.drag.type?'copy':'move';
            this.target(e.clientX,e.clientY);
        });
        paper.addEventListener('drop',e=>{
            if(!this.drag||this.preview)return;
            e.preventDefault();
            this.drop(this.target(e.clientX,e.clientY));
        });
        document.addEventListener('dragend',()=>this.endDrag());
        paper.onclick=e=>{
            if(this.preview || e.target.closest('[contenteditable=true]'))return;
            const row=e.target.closest('.tb-block');
            this.select(row?Number(row.dataset.index):-1);
            if(row && e.target.closest('.tb-choose'))this.get('tbFile')?.click();
        };
        paper.ondblclick=e=>{
            const row=e.target.closest('.tb-block');
            if(!row||this.preview)return;
            const i=Number(row.dataset.index), block=this.layout[i];
            if(block.type==='image')return;
            if(!this.editable.includes(block.type)||block.type==='table')return this.editSource(block.type);
            const entry=row.querySelector('.tb-text');
            entry.contentEditable='plaintext-only';
            entry.textContent=block.text;
            entry.focus();
            window.getSelection().selectAllChildren(entry);
            entry.onkeydown=ev=>{
                if(ev.key==='Escape'){entry.textContent=block.text;entry.blur();}
                if(ev.key==='Enter'&&!ev.shiftKey){ev.preventDefault();entry.blur();}
            };
            entry.onblur=()=>{
                entry.removeAttribute('contenteditable');
                const value=entry.innerText.slice(0,5000);
                if(value!==block.text)this.commit(()=>block.text=value);
                else entry.textContent=this.expand(value);
            };
        };
    }

    block(type) {
        const b={type,width:100};
        if(this.editable.includes(type)){
            b.text=({field:'{{employee}}',table:'Item | Amount\nBasic pay | 0.00',p:'Enter your paragraph here.',description:'Add a description.'})[type]||this.types[type][0];
            if(['title','h1','h2'].includes(type))b.bold=true;
            b.size=({title:24,h1:28,h2:20})[type]||14;
            b.color= b.bold?'#003399':'#162949';
            b.padding=6;
        }
        if(type==='space')b.height=24;
        if(type==='image')b.imageWidth=42;
        return b;
    }

    preset(name) {
        return this.presets[name].map(type=>{
            const b=this.block(type);
            if(name==='modern'&&type==='info'){b.bg='#f1f6ff';b.padding=12;b.radius=8;}
            return b;
        });
    }

    load(layout) {
        this.group='';
        this.get('hdCanvas').scrollTop=0;
        this.layout=layout?.length?structuredClone(layout):this.preset('classic');
        this.active=-1;
        this.past=[];this.future=[];
        this.togglePreview(false);
        this.inspect();
    }

    togglePreview(value) {
        this.preview=value;
        this.paper.classList.toggle('tb-preview',value);
        const button=this.get('tbPreview');
        button.textContent=value?'Edit canvas':'Preview';
        button.setAttribute('aria-pressed',String(value));
    }

    commit(fn,group='') {
        const now=Date.now();
        if(!group||group!==this.group||now-this.time>700){
            this.past.push(structuredClone(this.layout));
            if(this.past.length>40)this.past.shift();
        }
        this.time=now;this.group=group;
        this.future=[];
        this.togglePreview(false);
        fn();
        this.changed();
        if(!group)this.inspect();
    }

    travel(from,to) {
        if(!from.length)return;
        to.push(this.layout);
        this.layout=from.pop();this.group='';
        this.active=-1;this.togglePreview(false);
        this.changed();this.inspect();
    }

    buildPalette() {
        const host=this.get('tbPalette');
        for(const [type,[label,icon]] of Object.entries(this.types)){
            const button=document.createElement('button');
            button.type='button';button.dataset.block=type;
            const glyph=document.createElement('b');
            if(icon.length<=2)glyph.textContent=icon;
            else glyph.innerHTML='<i class="ti ti-'+icon+'"></i>';
            button.append(glyph,label);
            button.onclick=()=>this.insert(type,this.active<0?this.layout.length:this.active+1);
            this.draggable(button,{type});
            host.append(button);
        }
    }

    draggable(node,source) {
        node.draggable=true;
        node.ondragstart=e=>{
            this.drag=source;
            e.dataTransfer.setData('text/plain',source.type||'move');
            e.dataTransfer.effectAllowed=source.type?'copy':'move';
            this.togglePreview(false);
            this.paper.classList.add('tb-dropping');
        };
    }

    target(x,y) {
        const rows=[...this.paper.querySelectorAll('.tb-block')];
        let pos=rows.length;
        for(const [i,row] of rows.entries()){
            const rect=row.getBoundingClientRect();
            if(y<rect.top || (y<=rect.bottom && (rect.width<this.paper.clientWidth*.7?x<rect.left+rect.width/2:y<rect.top+rect.height/2))){
                pos=i;break;
            }
        }
        rows.forEach((row,i)=>row.classList.toggle('tb-before',i===pos));
        this.paper.classList.toggle('tb-end',pos===rows.length);
        return pos;
    }

    endDrag(){
        this.drag=null;
        this.paper.classList.remove('tb-dropping','tb-end');
        this.paper.querySelectorAll('.tb-before').forEach(n=>n.classList.remove('tb-before'));
    }

    drop(pos) {
        const {type,index}=this.drag;
        this.endDrag();
        if(type)this.insert(type,pos);
        else this.move(index,pos>index?pos-1:pos);
    }

    move(i,dest) {
        if(dest<0||dest>=this.layout.length||i===dest)return;
        this.commit(()=>{this.layout.splice(dest,0,this.layout.splice(i,1)[0]);this.active=dest;});
    }

    insert(type,pos,copy) {
        if(this.layout.length>=80)return this.alertUser('This layout already contains 80 blocks.',true);
        this.commit(()=>{this.layout.splice(pos,0,copy?structuredClone(copy):this.block(type));this.active=pos;});
        this.paper.children[pos]?.scrollIntoView({block:'nearest'});
    }

    select(i) {
        this.active=i;this.group='';
        this.tab('blocks');
        this.paper.querySelectorAll('.tb-block').forEach((node,index)=>node.classList.toggle('tb-active',index===i));
        this.inspect();
    }

    editSource(type) {
        this.tab(({info:'details',pay:'pay',net:'pay',body:'body'})[type]||'design');
    }

    inspect() {
        const i=this.active,b=this.layout[i],panel=this.panel;
        panel.hidden=!b;panel.replaceChildren();
        const button=(label,fn,parent=panel)=>{
            const node=document.createElement('button');
            node.type='button';node.textContent=label;node.onclick=fn;
            parent.append(node);
            return node;
        };
        const layers=this.get('tbLayers').querySelector('div');
        layers.replaceChildren();
        this.layout.forEach((block,index)=>{
            const row=button((index+1)+'. '+this.types[block.type][0],()=>{
                this.select(index);this.paper.children[index].scrollIntoView({block:'nearest'});
            },layers);
            this.draggable(row,{index});
            row.ondragover=e=>{if(this.drag)e.preventDefault();};
            row.ondrop=e=>{if(this.drag){e.preventDefault();this.drop(index);}};
        });
        if(!b)return;
        const bar=document.createElement('div');
        bar.className='tb-bar';
        const name=document.createElement('strong');
        name.textContent=this.types[b.type][0];bar.append(name);panel.append(bar);
        button('↑',()=>this.move(i,i-1),bar).disabled=i===0;
        button('↓',()=>this.move(i,i+1),bar).disabled=i===this.layout.length-1;
        button('Copy',()=>this.insert(b.type,i+1,b),bar);
        button('Delete',()=>this.commit(()=>{this.layout.splice(i,1);this.active=-1;}),bar);
        button('×',()=>this.select(-1),bar).setAttribute('aria-label','Close properties');
        const grid=document.createElement('div');
        grid.className='tb-props';panel.append(grid);
        const control=(key,label,type,defaultValue,options)=>{
            const wrap=document.createElement('label');
            wrap.textContent=label;
            const node=document.createElement(options?'select':type==='textarea'?'textarea':'input');
            node.className=options?'form-select':'form-control';
            if(options)options.forEach(opt=>node.add(new Option(opt,opt)));
            else if(type!=='textarea')node.type=type;
            if(type==='number'){
                node.min=key==='size'?8:key==='imageWidth'||key==='height'?1:0;
                node.max=key==='imageWidth'?100:key==='height'?350:80;
            }
            if(['opacity','corners'].includes(key))node.max=100;
            node.value=b[key]??defaultValue;
            node.dataset.prop=key;
            node.oninput=()=>this.commit(()=>b[key]=type==='number'?Math.max(+node.min,Math.min(+node.max,Math.round(+node.value))):node.value,i+key);
            if(type==='number')node.onblur=()=>node.value=b[key]??defaultValue;
            wrap.append(node);grid.append(wrap);
            return node;
        };
        if(this.editable.includes(b.type)){
            if(b.type==='table')this.tableEditor(b,grid,button);
            else {
            const field=control('text','Text','textarea','');
            field.parentElement.className='tb-wide';
            field.maxLength=5000;
            const merge=document.createElement('select');
            merge.className='form-select tb-wide';
            merge.add(new Option('Insert dynamic field…',''));
            this.merge.forEach(([key,label])=>merge.add(new Option(label,key)));
            merge.onchange=()=>{
                if(!merge.value)return;
                field.setRangeText('{{'+merge.value+'}}',field.selectionStart,field.selectionEnd,'end');
                field.oninput();merge.value='';field.focus();
            };
            grid.append(merge);
            }
            control('size','Size (px)','number',14).min=8;
            control('color','Text','color','#162949');
            control('leading','Line height','',1.45,[1,1.15,1.25,1.45,1.5,1.75,2,2.5,3]);
            control('tracking','Letter spacing','',0,[-1,0,0.5,1,1.5,2,3,4,5]);
            control('transform','Text case','', 'none',['none','uppercase','lowercase','capitalize']);
            const toggles=document.createElement('div');
            toggles.className='tb-bar tb-wide';
            for(const [key,label] of [['bold','Bold'],['italic','Italic'],['underline','Underline']]){
                const btn=button(label,()=>this.commit(()=>b[key]=!b[key]),toggles);
                btn.classList.toggle('tb-on',!!b[key]);
            }
            grid.append(toggles);
        } else if(b.type==='image'){
            this.imageControls(grid,b,control,button);
        } else if(b.type==='space') control('height','Height','number',24);
        else if(b.type==='divider')control('color','Line','color','#003399');
        else button('Edit '+this.types[b.type][0].toLowerCase(),()=>this.editSource(b.type),grid).className='tb-wide';
        if(!['image','space','divider'].includes(b.type)){
            const family=control('font','Font family','', 'Inherit',this.fonts);
            family.parentElement.className='tb-wide';
            for(const option of family.options)option.style.fontFamily=option.value;
            grid.prepend(family.parentElement);
        }
        control('width','Width %','',100,[25,33,50,66,75,100]);
        control('align','Align','', 'left',['left','center','right','justify']);
        control('bg','Fill','color','#ffffff');
        control('padding','Padding','number',0);
        control('gap','Gap below','number',0);
        control('radius','Radius','number',0);
        control('border','Border','',0,[0,1,2,3,4]);
        control('edge','Outline','color','#cbd8e9');
        button('Clear fill',()=>this.commit(()=>delete b.bg),grid);
    }

    tableEditor(b,grid,button) {
        const cells=structuredClone(b.cells)||(b.text||'').split('\n').map(line=>line.split('|').map(v=>v.trim()));
        const host=document.createElement('div');
        host.className='tb-cells tb-wide';
        grid.append(host);
        const bar=document.createElement('div');
        bar.className='tb-bar tb-wide';
        grid.append(bar);
        const resize=fn=>this.commit(()=>{fn();b.cells=cells;delete b.text;});
        const merge=document.createElement('select');
        merge.className='form-select tb-wide';
        merge.add(new Option('Insert into selected cell…',''));
        this.merge.forEach(([key,label])=>merge.add(new Option(label,key)));
        grid.append(merge);
        let current;
        cells.forEach((row,i)=>{
            const line=document.createElement('div');
            row.forEach((cell,j)=>{
                const input=document.createElement('input');
                input.className='form-control';
                input.placeholder=(i?'Cell ':'Heading ')+(j+1);
                input.setAttribute('aria-label','Row '+(i+1)+' column '+(j+1));
                input.maxLength=250;
                input.value=cell||'';
                input.onfocus=()=>current=input;
                input.oninput=()=>this.commit(()=>{
                    b.cells=cells;delete b.text;
                    cells[i][j]=input.value;
                },'cell-'+i+'-'+j);
                line.append(input);
            });
            button('×',()=>resize(()=>cells.splice(i,1)),line).disabled=cells.length===1;
            host.append(line);
        });
        merge.onchange=()=>{
            current ||= host.querySelector('input');
            current.setRangeText('{{'+merge.value+'}}',current.selectionStart,current.selectionEnd,'end');
            current.oninput();merge.value='';current.focus();
        };
        button('+ Row',()=>resize(()=>cells.push(Array(cells[0].length).fill(''))),bar).disabled=cells.length>=25;
        button('+ Column',()=>resize(()=>cells.forEach(row=>row.push(''))),bar).disabled=cells[0].length>=8;
        button('− Column',()=>resize(()=>cells.forEach(row=>row.pop())),bar).disabled=cells[0].length<2;
    }

    resizeHandle(block,index,b) {
        const handle=document.createElement('button');
        handle.type='button';handle.className='tb-resize';
        handle.title='Drag to change width';
        handle.setAttribute('aria-label',handle.title);
        handle.onpointerdown=e=>{
            e.preventDefault();
            e.stopPropagation();
            const start=e.clientX;
            const width=Number(b.width);
            const full=block.getBoundingClientRect().width*100/width;
            let result=width;
            handle.setPointerCapture(e.pointerId);
            handle.onpointermove=event=>{
                const target=width+(event.clientX-start)*100/full;
                result=[25,33,50,66,75,100].reduce((prev,n)=>Math.abs(n-target)<Math.abs(prev-target)?n:prev);
                block.style.flexBasis=block.style.width=result+'%';
                handle.dataset.size=result+'%';
            };
            handle.onlostpointercapture=()=>{
                handle.onpointermove=null;delete handle.dataset.size;
                if(result!==width)this.commit(()=>{b.width=result;this.active=index;});
            };
        };
        block.append(handle);
    }

    setupUpload() {
        const files = e => Array.from(e.dataTransfer?.types || []).includes('Files');
        const isImage = e => e.target.closest('[data-image-zone]');
        const clear = () => this.paper.querySelectorAll('.tb-file-over').forEach(node=>node.classList.remove('tb-file-over'));
        this.paper.addEventListener('dragover', e=>{
            if(!files(e))return;
            e.preventDefault();
            clear();
            if(!this.preview)isImage(e)?.classList.add('tb-file-over');
        });
        this.paper.addEventListener('dragleave',clear);
        this.paper.addEventListener('drop',e=>{
            if(!files(e))return;
            e.preventDefault();clear();
            if(this.preview)return;
            const row=isImage(e);
            const file=e.dataTransfer.files[0];
            if(!file || !file.type.startsWith('image/'))return this.alertUser('Drop a PNG, JPEG or WebP image.',true);
            if(row)this.select(Number(row.dataset.index));
            else {
                if(this.layout.length>=80)return this.alertUser('Remove a block before adding an image.',true);
                this.tab('blocks');
                this.insert('image',this.target(e.clientX,e.clientY));this.endDrag();
            }
            this.image(file,this.layout[this.active]);
        });
        document.addEventListener('paste',e=>{
            const b=this.layout[this.active];
            if(this.preview || b?.type!=='image' || e.target.closest('input,textarea,[contenteditable=true]'))return;
            const file=Array.from(e.clipboardData?.files||[]).find(f=>f.type.startsWith('image/'));
            if(file){e.preventDefault();this.image(file,b);}
        });
    }

    imageControls(grid,b,control,button) {
        const box=document.createElement('div');
        box.className='tb-upload tb-wide';
        const input=document.createElement('input');
        input.type='file';input.accept='image/png,image/jpeg,image/webp';input.hidden=true;input.id='tbFile';
        input.onchange=()=>this.image(input.files[0],b);
        box.append(input);
        if(b.src){
            const thumb=new Image();
            thumb.src=b.src;thumb.alt='Selected image';box.append(thumb);
        }
        button(b.src?'Replace image':'Upload image',()=>input.click(),box).className='tb-upload-button';
        if(b.src)button('Remove image',()=>this.commit(()=>delete b.src),box);
        const note=document.createElement('small');
        note.textContent='PNG, JPG or WebP · Up to 5 MB. Drop on the canvas or paste an image here.';
        box.append(note);grid.append(box);
        control('imageWidth','Image width %','number',42);
        control('aspect','Aspect ratio','', 'Original',['Original','1:1','4:3','16:9','3:4','2:1']);
        control('fit','Image fit','', 'cover',['cover','contain']);
        control('position','Focal point','', 'center',['center','top','bottom','left','right']);
        control('opacity','Opacity %','number',100);
        control('corners','Corners (px)','number',0);
    }

    async image(file,b) {
        if(!file||this.uploading)return;
        if(!['image/png','image/jpeg','image/webp'].includes(file.type)||file.size>5242880)
            return this.alertUser('Choose a JPEG, PNG or WebP image up to 5 MB.',true);
        try {
            this.uploading=true;
            const input=this.get('tbFile');
            if(input)input.value='';
            const bitmap=await createImageBitmap(file);
            const canvas=document.createElement('canvas');
            const scale=Math.min(1,1000/bitmap.width,800/bitmap.height);
            canvas.width=Math.max(1,Math.round(bitmap.width*scale));
            canvas.height=Math.max(1,Math.round(bitmap.height*scale));
            canvas.getContext('2d').drawImage(bitmap,0,0,canvas.width,canvas.height);
            bitmap.close();
            const src=canvas.toDataURL('image/webp',.85);
            if(src.length>700000)throw Error();
            if(this.layout.includes(b)){this.commit(()=>b.src=src);this.alertUser('');}
        } catch { this.alertUser('Image could not be inserted. Try a smaller image.',true); } finally { this.uploading=false; }
    }

    expand(value) {
        return (value||'').replace(/\{\{(\w+)\}\}/g,(_,key)=>this.fields[key]===null?'':Object.hasOwn(this.fields,key)?this.fields[key]||'—':'—');
    }

    content(b,style) {
        const element=(tag,cls='',text='')=>{
            const node=document.createElement(tag);
            node.className=cls;node.textContent=text;return node;
        };
        const part=(id,cls=id)=>{
            const node=this.get(id).cloneNode(true);
            node.removeAttribute('id');node.classList.add(cls);return node;
        };
        const n=(value,min,max)=>Math.min(max,Math.max(min,Number(value)||0));
        if(this.editable.includes(b.type)){
            const table=b.type==='table';
            const tag=table?'table':b.type==='title'?'h1':['h1','h2'].includes(b.type)?b.type:'p';
            const body=element(tag,'tb-text',table?'':this.expand(b.text));
            if(table){
                (b.cells||(b.text||'').split('\n').map(line=>line.split('|'))).forEach((line,i)=>{
                    const row=body.insertRow();
                    for(const cell of line)row.append(element(i?'td':'th','',this.expand((cell||'').trim())));
                });
            }
            Object.assign(body.style,{fontSize:n(b.size,8,80)+'px',color:b.color||'inherit',
                fontFamily:b.font==='Inherit'?'inherit':b.font||'inherit',fontWeight:b.bold?'700':'400',
                fontStyle:b.italic?'italic':'normal',textDecoration:b.underline?'underline':'none'});
            body.style.lineHeight=b.leading||1.45;
            body.style.letterSpacing=(b.tracking||0)+'px';
            body.style.textTransform=b.transform||'none';
            return body;
        }
        if(b.type==='company'||b.type==='heading'){
            const top=part('hdTop');
            if(b.type==='company')top.querySelector('.hd-title').remove();
            else {top.replaceChildren(top.querySelector('.hd-title'));top.classList.add('tb-heading');}
            return top;
        }
        if(b.type==='info')return part('hdInfo');
        if(b.type==='body')return part('hdText');
        if(b.type==='signature')return part('hdSign');
        if(b.type==='footer')return part('hdFoot');
        if(['pay','net','words'].includes(b.type)){
            const pay=element('div','hdPay');
            const node=this.get('hdPay').querySelector(({pay:'table',net:'.hd-net',words:'.hd-words'})[b.type]);
            if(node)pay.append(node.cloneNode(true));
            return pay;
        }
        if(b.type==='image'){
            const box=element('div','tb-image');
            const pick=element('button','tb-choose',b.src?'Replace':'Upload image');
            pick.type='button';
            if(!b.src){
                box.classList.add('tb-placeholder');
                box.append(pick,element('small','','or drop an image here'));
                return box;
            }
            const img=element('img','tb-img');
            img.src=b.src;img.alt='Document image';img.draggable=false;
            Object.assign(img.style,{width:n(b.imageWidth,1,100)+'%',height:'auto',
                aspectRatio:b.aspect && b.aspect!=='Original'?b.aspect.replace(':',' / '):'auto',
                objectFit:b.fit||'cover',objectPosition:b.position||'center',
                borderRadius:(b.corners||0)+'px',opacity:(b.opacity??100)/100});
            box.append(img,pick);
            return box;
        }
        const box=element('div');
        if(b.type==='divider')box.style.borderTop='2px solid '+(b.color||style.accent);
        else box.style.height=n(b.height,1,350)+'px';
        return box;
    }

    draw(fields,style) {
        this.fields=fields;
        this.get('tbUndo').disabled=!this.past.length;
        this.get('tbRedo').disabled=!this.future.length;
        const nodes=this.layout.map((b,index)=>{
            const block=document.createElement('div');
            block.dataset.index=index;
            if(b.type==='image')block.dataset.imageZone='true';
            if(b.font && b.font!=='Inherit')block.style.fontFamily=b.font;
            block.className='tb-block'+(index===this.active?' tb-active':'');
            const fit=value=>Math.min(80,Math.max(0,Number(value)||0))+'px';
            Object.assign(block.style,{
                flexBasis:b.width+'%',width:b.width+'%',backgroundColor:b.bg||'',
                padding:fit(b.padding),marginBottom:fit(b.gap),borderRadius:fit(b.radius),
                border:b.border?fit(b.border)+' solid '+(b.edge||'#cbd8e9'):'',
                textAlign:b.align||''
            });
            const body=this.content(b,style);
            if(body.hidden || (!body.textContent.trim() && !body.querySelector('img') && !['image','space','divider'].includes(b.type))){
                block.classList.add('tb-empty');
                block.dataset.empty=this.types[b.type][0];
            }
            const grip=document.createElement('button');
            grip.className='tb-grip';
            grip.type='button';
            grip.title='Move '+this.types[b.type][0];
            grip.setAttribute('aria-label',grip.title);
            grip.innerHTML='<i class="ti ti-grip-vertical"></i>';
            this.draggable(grip,{index});
            block.append(body,grip);
            this.resizeHandle(block,index,b);
            return block;
        });
        this.paper.replaceChildren(...nodes);
    }
}
