$(function () {
    const form=document.getElementById('hrDocs');
    const {url, editor, kind}=form.dataset;
    const alert=document.getElementById('hdAlert');
    function alertUser(message,error=false){
        alert.hidden=!message;
        alert.classList.toggle('warn',error);
        alert.textContent=message;
    }
    async function request(path,method='GET',data) {
        const res=await fetch(url+path,{method,cache:'no-store',headers:{
            Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':form.querySelector("[name=_token]").value
        },body:data?JSON.stringify(data):undefined});
        if(res.redirected || [401,419].includes(res.status)) throw Error('Please sign in again.');
        if(res.status===204) return null;
        const result=await res.json().catch(()=>null);
        if(!res.ok || !result) throw Error(result?.errors?Object.values(result.errors)[0][0]:
            res.status===409?'This record changed. Reopen it from the library.':'Unable to complete your request. Try again.');
        return result;
    }
    const safe=$.fn.dataTable.render.text();
    const grid=$('#hdTable').DataTable({
        pagingType:'simple_numbers',
        language:{paginate:{
            previous:'<i class="ti ti-chevron-left" aria-label="Previous"></i>',
            next:'<i class="ti ti-chevron-right" aria-label="Next"></i>'
        }},
        ajax:url+'/data?kind='+kind,order:[[5,'desc'],[0,'desc']],pageLength:10,
        columns:[
            {data:'id'},{data:'title',render:safe},
            {data:null,render:r=>(r.kind==='salary'?'Salary slip':safe.display(r.category||'Uncategorized'))+(Number(r.is_template)?' template':'')},
            {data:'employee',render:safe,defaultContent:'-',visible:true},
            {data:'period',visible:kind==='salary',defaultContent:'—'},
            {data:'updated_at',render:(v,t)=>t==='display'?moment(v).format('DD MMM YYYY, HH:mm'):v},
            {data:null,orderable:false,searchable:false,render:r=>
                '<button class="btn btn-sm btn-outline-secondary" data-open>'+ (Number(r.is_template)?'Use template':'Open')+'</button> '+
                '<button class="btn btn-sm btn-outline-primary" data-pdf title="Download PDF" aria-label="Download PDF"><i class="ti ti-download"></i></button> '+
                '<button class="btn btn-sm btn-outline-danger" data-delete aria-label="Delete"><i class="ti ti-trash"></i></button>'}
        ]
    });

    async function download(row) {
        const frame=document.createElement('iframe');
        frame.className='hd-export-frame';
        frame.setAttribute('aria-hidden','true');
        frame.tabIndex=-1;
        frame.src=editor+'?open='+row.id;
        document.body.append(frame);
        try {
            // Reuse the editor renderer at a fixed desktop width, even on mobile.
            const deadline=Date.now()+30000;
            let paper;
            do {
                await new Promise(resolve=>setTimeout(resolve,100));
                paper=frame.contentDocument?.getElementById('hdPaper');
                if(paper?.dataset.failed || Date.now()>deadline) throw Error('Unable to open this record. Refresh the list and try again.');
            } while(paper?.dataset.ready!==String(row.id));
            const doc=frame.contentDocument;
            doc.body.append(paper);
            Object.assign(paper.style,{width:'794px',minHeight:'0',padding:'0 44px',boxShadow:'none',margin:'0'});
            await Promise.all([...paper.querySelectorAll('img')].map(image=>image.decode()));
            await doc.fonts.ready;
            const height=Math.ceil(paper.getBoundingClientRect().height);
            if(!height) throw Error('This document is empty.');
            const pdf=new window.jspdf.jsPDF({unit:'mm',format:'a4',compress:true});
            const top=paper.getBoundingClientRect().top;
            const rows=[...paper.querySelectorAll('tr,img,.hdInfo>div,.tb-block')].map(node=>node.getBoundingClientRect());
            const range=doc.createRange();
            const walker=doc.createTreeWalker(paper,NodeFilter.SHOW_TEXT);
            while(walker.nextNode()){
                range.selectNodeContents(walker.currentNode);
                rows.push(...range.getClientRects());
            }
            const pageHeight=1034;
            const spans=rows.filter(rect=>rect.height && rect.height<pageHeight)
                .map(rect=>[Math.floor(rect.top-top),Math.ceil(rect.bottom-top)]).sort((a,b)=>b[0]-a[0]);
            for(let y=0;y<height;){
                let end=Math.min(height,y+pageHeight);
                if(end<height){
                    for(const [start,stop] of spans){
                        if(start>y && start<end && stop>end) end=start;
                    }
                }
                const canvas=await html2canvas(paper,{scale:2,y,width:794,height:end-y,logging:false,
                    ignoreElements:node=>node.tagName==='BUTTON'});
                if(y) pdf.addPage();
                pdf.addImage(canvas.toDataURL('image/jpeg',0.96),'JPEG',0,11,210,(end-y)*210/794);
                canvas.width=0;
                y=end;
            }
            pdf.save(row.title.replace(/[^\p{L}\p{N} ._-]/gu,'_')+'-'+row.id+'.pdf');
        } finally {
            frame.remove();
        }
    }

    let exporting=false;
    $('#hdTable').on('click','button',async function(){
        const row=grid.row($(this).closest('tr')).data();
        if(this.hasAttribute('data-open')) return location.assign(editor+'?open='+row.id);
        if(exporting) return;
        alertUser('');
        const icon=this.innerHTML;
        this.disabled=true;
        try {
            if(this.hasAttribute('data-delete')){
                if(!confirm('Delete “'+row.title+'” from the library?')) return;
                await request('/'+row.id,'DELETE',{revision:row.revision});
                grid.ajax.reload(null,false);
                alertUser('Record deleted.');
            } else {
                exporting=true;
                this.innerHTML='<span class="spinner-border spinner-border-sm" role="status"></span>';
                await download(row);
            }
        } catch(error){
            alertUser(error.message,true);
        } finally {
            exporting=false;
            this.disabled=false;
            this.innerHTML=icon;
        }
    });
});
