(() => {
    'use strict';
    const fontBase = new URL('../fonts/happy-customers/', document.currentScript.src);
    const fontsReady = Promise.all(['cinzel','anton','dancing-script','lobster','caveat','playfair-display','pacifico','bebas-neue','righteous'].map(async (family,index) => {
        const face = new FontFace('HC'+index, 'url("'+new URL(family+'.woff2',fontBase)+'")');
        try { document.fonts.add(await face.load()); }
        catch { console.warn('Using fallback for '+family); }
    }));

    document.querySelectorAll('.hc[data-group]').forEach(setup);
    function setup(root) {
        const group=root.dataset.group;
        const get = id => root.querySelector('#' + group + '-' + id);
        const {company, city, phone, logo, sample} = root.dataset;
        const cards = [...root.querySelectorAll('article')];
        const name = get('name'), fit = get('fit'), position = get('position');
        const status = get('status'), file = get('file');
        let photo, badge, custom = false, revision = 0, frame;
        const load = async url => {
            const image = new Image();
            image.src = url;
            await image.decode();
            return image;
        };

        // Both previews and exports use the same 1080 × 1350 coordinate system.
        function draw(canvas, theme, artwork) {
            const c = canvas.getContext('2d');
            const scale = canvas.width / 1080;
            c.setTransform(scale, 0, 0, scale, 0, 0);
            const white = '#ffffff', ink = '#102340', gold = '#ffda89';
            const sans = 'Arial, sans-serif', serif = 'Georgia, serif';
            const customer = name?.value.trim() || '';
            function rect(x,y,w,h,color,r=0) {
                c.beginPath(); c.roundRect(x,y,w,h,r); c.fillStyle=color; c.fill();
            }
            function path(d,color,stroke=0) {
                const p = new Path2D(d);
                if (stroke) { c.lineWidth=stroke; c.strokeStyle=color; c.stroke(p); }
                else { c.fillStyle=color; c.fill(p); }
            }
            function gradient(a,b) {
                const g=c.createLinearGradient(0,120,1080,1200);
                g.addColorStop(0,a); g.addColorStop(1,b); return g;
            }
            function text(value,x,y,size,color,max=965,font=sans,weight='bold',align='center') {
                if (!value) return;
                c.font=weight+' '+size+'px '+font;
                const width=c.measureText(value).width;
                if(width>max) c.font=weight+' '+Math.floor(size*max/width)+'px '+font;
                c.fillStyle=color; c.textAlign=align; c.textBaseline='middle'; c.fillText(value,x,y,max);
            }
            function star(x,y,r,color) {
                c.save(); c.translate(x,y); c.scale(r/20,r/20);
                path('M0 -20 Q2 -2 18 0 Q2 2 0 20 Q-2 2 -18 0 Q-2 -2 0 -20',color);
                c.restore();
            }
            function picture(x,y,w,h,r=0) {
                c.save(); c.beginPath(); c.roundRect(x,y,w,h,r); c.clip();
                const ratio = (fit.value==='fit'?Math.min:Math.max)(w/photo.width,h/photo.height);
                const dw=photo.width*ratio, dh=photo.height*ratio;
                const pos=fit.value==='fit'?0.5:Number(position.value)/100;
                if(fit.value==='fit'){
                    c.drawImage(photo,x,y,w,h);
                    rect(x,y,w,h,'#08152ede');
                }
                c.drawImage(photo,x+(w-dw)*pos,y+(h-dh)*pos,dw,dh);
                c.restore();
            }
            function flower(x,y,r,petals,center) {
                c.save(); c.translate(x,y);
                for(let i=0;i<8;i++){
                    c.rotate(Math.PI/4);
                    c.beginPath(); c.ellipse(0,-r*.55,r*.26,r*.5,0,0,Math.PI*2);
                    c.fillStyle=petals; c.fill();
                }
                rect(-r*.24,-r*.24,r*.48,r*.48,center,r);
                c.restore();
            }
            function confetti(y,color) {
                for(let i=0;i<24;i++){
                    c.save(); c.translate(i%2?40+i*5:1040-i*5,y+(i*53)%240);
                    c.rotate(i*2); rect(-5,-12,10,24,i%3?color:white,3); c.restore();
                }
            }
            const type = 'HC' + theme + ', Georgia, serif';
            const details=[city,phone].filter(Boolean).join('   •   ');
            const title=company || 'Delivery Day';
            function mark(x,y,w,h,fallback=ink) {
                if(!badge) return text(title,x+w/2,y+h/2,37,fallback,w-18);
                const k=Math.min((w-24)/badge.width,(h-16)/badge.height);
                c.drawImage(badge,x+(w-badge.width*k)/2,y+(h-badge.height*k)/2,badge.width*k,badge.height*k);
            }
            if (group === 'ny') {
                c.drawImage(artwork,0,0,1080,1350);
                if (theme === 0) {
                    mark(372,66,336,120,white);
                    rect(0,1160,1080,190,'#090704ca');
                    rect(116,1160,848,2,gold);
                    text(company,540,details?1228:1255,52,gold,970,'HC0, Georgia','normal');
                    text(details,540,1300,35,white,945,sans,'normal');
                } else if (theme === 1) {
                    mark(58,59,312,116,white);
                    path('M0 1178 H690 L790 1130 H1080 V1350 H0Z','#0b032ce8');
                    path('M0 1178 H690 L790 1130 H1080',gradient('#ff31cb','#53ecff'),6);
                    text(company,54,details?1234:1262,53,white,968,'HC8, Arial','normal','left');
                    text(details,54,1301,35,'#85f6ff',950,sans,'bold','left');
                } else {
                    mark(703,55,318,112);
                    rect(45,1158,990,158,'#ffffffeb',79);
                    star(109,1237,30,'#dd4892');
                    star(971,1237,30,'#7263cc');
                    text(company,540,details?1209:1237,48,'#281361',796,serif);
                    text(details,540,1270,33,'#67377f',820);
                }
                return;
            }
            function heading(label,x,y,size,color,w) {
                text(label,x,y,size,color,w,type,'normal');
            }
            function ribbon(x,y,color) {
                c.save(); c.translate(x,y);
                path('M-28 -19 H28 V19 H-28 L-15 0Z',color);
                c.restore();
            }
            function celebration() {
                function titleLine(str,y,size,color,font,max=960) {
                    text(str,540,y,size,color,max,'HC'+font+', Georgia, serif','normal');
                }
                function signature(bg,fg,accent) {
                    rect(0,1204,1080,146,bg);
                    mark(38,1230,246,92,fg);
                    rect(316,1234,3,86,accent);
                    text(company,352,details?1254:1277,39,fg,687,sans,'bold','left');
                    text(details,352,1303,30,fg,680,sans,'normal','left');
                }
                function bouquet(x,y,angle) {
                    c.save(); c.translate(x,y); c.rotate(angle);
                    for(let j=0;j<12;j++){
                        c.rotate(Math.PI/6);
                        path('M0 0 Q-46 -111 12 -161 Q43 -76 0 0',j%2?'#587d63':'#93ad86');
                    }
                    flower(-54,-18,65,'#faab9d','#ae3853');
                    flower(47,-44,68,'#b93756','#ffcf87');
                    flower(20,50,78,'#ffdbbb','#ce8155');
                    flower(-53,64,31,'#fff7ec','#e99f55');
                    c.restore();
                }
                function balloon(x,y,r,base,light,tilt) {
                    c.save(); c.translate(x,y); c.rotate(tilt); c.scale(r/100,r/100);
                    path('M0 120 Q35 181 0 219 T10 348','#ffffffba',3);
                    path('M0 107 L-12 137 H12Z',base);
                    const shine=c.createRadialGradient(-37,-55,7,0,0,128);
                    shine.addColorStop(0,white);shine.addColorStop(.28,light);shine.addColorStop(1,base);
                    c.beginPath();c.ellipse(0,0,98,118,0,0,Math.PI*2);c.fillStyle=shine;c.fill();
                    c.restore();
                }
                if(group==='ann') {
                    switch(theme) {
                        case 0:
                            rect(0,0,1080,1350,gradient('#fff8ec','#ffd8d3'));
                            rect(99,78,882,752,'#b57852',[360,360,35,35]);
                            rect(104,83,872,742,'#fff3e6',[356,356,32,32]);
                            picture(121,100,838,707,[339,339,23,23]);
                            bouquet(138,747,-.5); bouquet(931,205,.6);
                            titleLine('Happy Anniversary',917,111,'#872640',2);
                            text(customer || 'To a wonderful couple',540,1031,54,'#7e263c',940,serif,'italic bold');
                            text('May you always make each other smile.',540,1121,40,'#734c4e',970,serif,'normal');
                            signature('#702239',white,'#fbb5a5');
                            break;
                        case 1:
                            rect(0,0,1080,1350,gradient('#103e38','#021e21'));
                            for(let j=0;j<6;j++){
                                const n=20+j*16;
                                path('M'+n+' 390 V'+n+' H340 M740 '+n+' H'+(1080-n)+' V390','#cfa96e77',2);
                            }
                            for(const x of [508,572]){
                                c.beginPath();c.arc(x,87,46,0,Math.PI*2);c.lineWidth=6;c.strokeStyle=gold;c.stroke();
                            }
                            star(612,49,22,white);
                            titleLine('Happy Anniversary',218,81,gold,0);
                            rect(55,320,970,631,gold,9);
                            picture(62,327,956,617,5);
                            for(const x of [58,1022]) for(const y of [324,946])star(x,y,39,gold);
                            titleLine(customer || 'Together, always',1035,72,white,2);
                            text('Here’s to another year of love and laughter.',540,1140,39,gold,980,serif,'normal');
                            signature('#082a28',gold,'#b3955e');
                            break;
                        case 2:
                            rect(0,0,1080,1350,'#f7ebd9');
                            for(let j=0;j<10;j++){
                                c.beginPath();c.arc(540,568,396+j*15,0,Math.PI*2);c.strokeStyle='#bc8a525e';c.lineWidth=2;c.stroke();
                            }
                            c.save();c.translate(540,495);c.rotate(-.058);
                            rect(-437,-374,902,798,'#ceae88',5);
                            rect(-451,-399,902,798,white,5);
                            picture(-425,-373,850,689,4);
                            text(customer || 'Still falling for each other',0,354,55,'#843634',798,'HC4, Georgia','normal');
                            c.restore();
                            path('M462 38 H660 L637 140 H450Z','#d2ac79b5');
                            titleLine('Happy Anniversary',1012,98,'#803838',5);
                            text('With warm wishes for the years ahead',540,1130,42,'#795332',966,serif,'italic');
                            signature('#fffaf1','#733834','#bd915c');
                            break;
                    }
                } else {
                    switch(theme) {
                        case 0:
                            rect(0,0,1080,1350,gradient('#ffeaf8','#ae96eb'));
                            rect(144,88,792,792,white,396);
                            picture(160,104,760,760,380);
                            balloon(104,518,90,'#7b51d8','#ebccff',-.2);
                            balloon(205,650,72,'#bd6192','#ffd2e6',.13);
                            balloon(936,230,102,'#ac7134','#ffedac',.24);
                            balloon(964,420,70,'#9059dc','#ead3ff',.21);
                            for(const x of [92,985]) for(const y of [96,791])star(x,y,39,white);
                            titleLine('Happy Birthday',949,111,'#49216c',6);
                            text(customer || 'Make a wish!',540,1116,61,'#442059',935,serif,'italic bold');
                            // Pearl wave with a centered logo.
                            path('M0 1192 Q165 1254 380 1195 Q540 1135 700 1195 Q915 1254 1080 1192 V1350 H0Z','#ffdfaa');
                            path('M0 1200 Q165 1262 380 1203 Q540 1143 700 1203 Q915 1262 1080 1200 V1350 H0Z','#fff8fa');
                            mark(414,1210,252,98);
                            star(364,1243,17,'#a568ce');
                            star(716,1243,17,'#a568ce');
                            text(company,192,1281,39,'#49216c',332,serif);
                            text(phone||city,889,phone&&city?1259:1281,34,'#49216c',326);
                            if(phone&&city) text(city,889,1303,30,'#754d89',316,sans,'normal');
                            break;
                        case 1:
                            rect(0,0,1080,1350,gradient('#170d42','#431159'));
                            for(let j=0;j<60;j++)star((j*173)%1080,(j*67)%1200,4+j%11,'#ffffffad');
                            c.save();c.shadowColor='#ff49bc';c.shadowBlur=35;
                            titleLine('HAPPY BIRTHDAY',145,140,'#ff9fdb',7);
                            c.restore();
                            rect(112,271,856,707,'#33eceb',64);
                            rect(92,249,856,707,'#fd64cb',64);
                            picture(101,258,838,689,56);
                            star(937,295,75,white);star(100,925,54,'#88ffff');
                            titleLine(customer || 'Time to celebrate!',1088,75,'#a3fff6',8);
                            // Neon stage with a stepped equalizer and a right-hand logo.
                            path('M0 1178 H674 L732 1147 H1080 V1350 H0Z','#110a2d');
                            c.save();
                            c.shadowBlur=14; c.shadowColor='#ff36bc';
                            path('M0 1178 H674 L732 1147 H1080',gradient('#fc4bda','#4cfffa'),5);
                            c.restore();
                            for(const [j,h] of [32,72,104,54,83,40].entries()){
                                rect(38+j*16,1262-h/2,9,h,j%2?'#ff69d8':'#69fff7',5);
                            }
                            text(company,163,details?1238:1262,45,white,540,'HC8, Arial','normal','left');
                            text(details,163,1297,32,'#83fff5',540,sans,'bold','left');
                            mark(744,1201,287,121,white);
                            break;
                        case 2:
                            rect(0,0,1080,1350,'#ffd64a');
                            for(let j=0;j<20;j++){
                                c.save();c.translate(540,542);c.rotate(j*Math.PI/10);
                                path('M0 0 L-70 -890 H70Z','#fff2ae88');c.restore();
                            }
                            rect(90,97,930,739,'#112c60',42);
                            rect(60,67,930,739,white,42);
                            picture(79,86,892,701,25);
                            confetti(22,'#df3469');
                            c.save();c.translate(540,897);c.rotate(-.055);
                            rect(-507,-92,1014,184,'#18347a',28);
                            text('HAPPY BIRTHDAY!',0,0,106,'#ffe856',945,'HC1, Arial','normal');
                            c.restore();
                            star(86,1043,39,'#e33159');star(1014,787,47,'#ec375b');
                            titleLine(customer || 'Have a brilliant day!',1100,79,'#14295c',4,863);
                            // Pop-art ticket with punch holes and a perforated logo stub.
                            rect(377,1191,672,149,'#162e64',22);
                            rect(369,1178,669,149,'#162e64',22);
                            path('M375 1184 H1014 Q1032 1184 1032 1202 V1303 Q1032 1321 1014 1321 H375Z','#df204b');
                            mark(58,1197,279,111);
                            for(let y=1205;y<1310;y+=19) rect(357,y,4,10,'#162e64');
                            for(const y of [1180,1327]){
                                rect(342,y-17,34,34,'#162e64',17);
                                rect(347,y-12,24,24,'#ffd64a',12);
                            }
                            star(425,1254,26,'#ffec72');
                            text(company,732,details?1230:1253,44,white,531,sans,'italic 900');
                            text(details,732,1284,32,white,531);
                            break;
                    }
                }
            }
            if(group!=='hc') { celebration(); return; }

            // Each masthead and signature is drawn beyond the photo clipping area.
            function stationery() {
                switch(theme) {
                    case 0:
                        rect(0,0,1080,146,'#122949');
                        mark(50,26,266,96,white);
                        heading('Happy Customers',680,78,54,gold,628);
                        star(1020,74,19,gold);
                        rect(0,1201,1080,149,'#061025');
                        rect(60,1207,960,3,gold);
                        text(title,540,1260,42,gold,890,serif);
                        text(details,540,1310,31,white,950,sans,'normal');
                        break;
                    case 1:
                        rect(0,0,1080,146,'#161921');
                        path('M0 0 H745 L645 146 H0Z','#ed2239');
                        path('M777 0 H800 L700 146 H677Z',white);
                        heading('HAPPY CUSTOMERS',340,77,73,white,604);
                        mark(810,24,248,96,white);
                        rect(0,1201,1080,149,'#e51d34');
                        path('M0 1201 H605 L519 1350 H0Z','#11161e');
                        text(title,42,1273,45,white,463,sans,'italic bold','left');
                        text(phone||city,828,city&&phone?1253:1275,39,white,413);
                        if(city&&phone) text(city,828,1304,31,white,405);
                        break;
                    case 2:
                        rect(0,0,1080,146,'#ffede5');
                        mark(46,22,259,100);
                        heading('Happy Customers',666,72,75,'#8f2042',580);
                        flower(1012,68,39,'#e55b77','#ffbd56');
                        rect(0,1201,1080,149,'#ffede5');
                        rect(36,1205,1008,127,'#902844',64);
                        flower(117,1268,37,'#ffbbc1','#ffca68');
                        flower(963,1268,37,'#ffbbc1','#ffca68');
                        text(title,540,1246,40,white,730,serif);
                        text(details,540,1293,31,'#ffe2cd',740);
                        break;
                    case 3:
                        rect(0,0,1080,146,'#004e55');
                        heading('Happy Customers',325,72,74,'#adffe4',588);
                        path('M653 0 H1080 V146 H612 Q745 84 653 0','#84efcf');
                        mark(757,24,273,96);
                        rect(0,1201,1080,149,'#004e55');
                        path('M0 1222 Q210 1170 535 1230 T1080 1210 V1350 H0Z','#9df7df');
                        text(title,42,1285,42,'#004047',474,sans,'bold','left');
                        text(details,1035,1295,34,'#004047',491,sans,'bold','right');
                        break;
                    case 4:
                        rect(0,0,1080,146,'#f7bc39');
                        mark(49,27,260,94);
                        c.save();c.translate(692,75);c.rotate(-.045);
                        rect(-318,-53,636,110,ink,9);
                        heading('Happy Customers!',0,0,84,white,596);c.restore();
                        rect(0,1201,1080,149,'#f7bc39');
                        rect(38,1202,1004,126,'#fffdf5',8);
                        for(let j=0;j<16;j++)rect(51+j*64,1201,13,13,'#f7bc39',7);
                        text(title,70,1267,46,ink,490,serif,'italic bold','left');
                        text(details,1012,1269,34,ink,420,sans,'bold','right');
                        break;
                    case 5:
                        rect(0,0,1080,146,'#641339');
                        star(46,77,25,gold);
                        heading('Happy Customers',396,68,66,'#ffecbc',602);
                        mark(772,23,260,98,white);
                        rect(0,1201,1080,149,'#721239');
                        path('M0 1201 H1080 V1350 H0Z','#4c0929');
                        for(let j=0;j<9;j++){
                            star(38+j*15,1218+j*13,9,gold);
                            star(1042-j*15,1218+j*13,9,gold);
                        }
                        text(title,540,1248,42,white,782,serif);
                        text(details,540,1301,34,gold,795);
                        break;
                    case 6:
                        rect(0,0,1080,146,'#ffe5b2');
                        mark(42,23,270,99);
                        heading('Happy Customers',686,64,62,'#702045',623);
                        rect(0,1201,1080,149,'#341d3c');
                        for(let j=0;j<3;j++)rect(0,1215+j*42,18+j*18,32,['#ffb653','#fa7754','#fa4d54'][j]);
                        text(title,89,1273,43,'#ffe287',448,serif,'bold','left');
                        rect(575,1229,467,94,'#ffaf66',47);
                        text(details,808,1276,36,'#341d3c',422);
                        break;
                    case 7:
                        rect(0,0,1080,146,'#eeefe8');
                        heading('HAPPY CUSTOMERS',357,76,96,'#14291f',625);
                        mark(765,20,271,99);
                        rect(47,139,986,5,'#14291f');
                        rect(0,1201,1080,149,'#14291f');
                        rect(47,1232,8,83,'#ff513d');
                        text(title,81,1273,48,white,515,serif,'bold','left');
                        text(city,1028,1252,29,'#cadacf',396,sans,'normal','right');
                        text(phone,1028,1300,38,white,396,sans,'bold','right');
                        break;
                    case 8:
                        rect(0,0,1080,146,'#1829b8');
                        mark(43,22,272,101,white);
                        heading('Happy Customers',693,74,68,'#b4ffde',584);
                        star(1020,54,26,'#ffec62');
                        rect(0,1201,1080,149,'#062495');
                        path('M0 1201 H1080 V1219 H0Z','#89ffdd');
                        ribbon(47,1279,'#ffec62');
                        text(title,99,1280,42,white,450,sans,'bold','left');
                        text(details,1033,1280,34,'#adffef',445,sans,'bold','right');
                        break;
                }
            }
            rect(0,0,1080,1350,white);

            c.save(); c.beginPath(); c.rect(0,145,1080,1057); c.clip();
            switch(theme) {
                case 0: // Art deco
                    rect(0,145,1080,1057,gradient('#162f52','#050e23'));
                    for(let i=0;i<6;i++) {
                        const d=20+i*18;
                        path('M0 '+(930+d)+' L'+(160+d)+' 1200 M1080 '+(930+d)+' L'+(920-d)+' 1200','#cda35f80',2);
                    }
                    rect(42,192,996,664,gold,26);
                    picture(48,198,984,652,21);
                    star(540,864,46,gold); star(476,868,15,gold); star(604,868,15,gold);
                    text('Congratulations!',540,973,107,gold,940,serif,'italic bold');
                    text(customer || 'Wishing you miles of happiness',540,1090,47,white,805,sans,'500');
                    break;
                case 1: // Motorsport
                    rect(0,145,1080,1057,'#12151c');
                    picture(0,145,1080,750);
                    path('M0 890 L1080 777 V1202 H0Z','#ee263c');
                    path('M0 908 L1080 795 V1202 H0Z','#161921');
                    for(let i=0;i<13;i++) for(let j=0;j<3;j++) if((i+j)%2===0)
                        rect(728+i*28,1120+j*28,28,28,'#ffffff55');
                    c.save(); c.translate(60,967); c.rotate(-.095);
                    text('READY TO ROLL',0,0,121,white,975,sans,'italic 900','left');
                    text(customer || 'Your next adventure starts now.',0,112,50,'#ff5565',910,sans,'bold','left');
                    c.restore(); break;
                case 2: // Florals
                    rect(0,145,1080,1057,'#ffede5');
                    text('A beautiful beginning',540,270,86,'#81243e',965,serif,'italic bold');
                    picture(57,370,966,625,[130,24,130,24]);
                    flower(98,405,81,'#eb7084','#ffd57a'); flower(182,367,45,'#ffc265','#8a293f');
                    flower(986,946,87,'#dd4762','#ffc459'); flower(897,993,42,'#ffac76','#90263c');
                    text(customer || 'Here’s to many happy journeys!',540,1098,51,'#81243e',955,serif);
                    break;
                case 3: // Waves
                    rect(0,145,1080,1057,'#004e55');
                    picture(0,145,1080,760);
                    path('M0 806 Q280 955 570 825 T1080 821 V1202 H0Z','#84efcf');
                    path('M0 842 Q280 988 570 862 T1080 857 V1202 H0Z','#007a78');
                    path('M0 885 Q280 1020 570 898 T1080 900 V1202 H0Z','#004e55');
                    text('Enjoy the ride!',540,1010,105,white,955,serif);
                    text(customer || 'New keys. New places. New memories.',540,1121,43,'#96f6d8');
                    break;
                case 4: // Instant print
                    rect(0,145,1080,1057,'#f7bc39');
                    for(let i=0;i<14;i++) path('M540 650 L'+(i*170-560)+' 145','#ffdb74',18);
                    c.save(); c.translate(540,653); c.rotate(-.047);
                    c.shadowColor='#6a320852'; c.shadowBlur=24; c.shadowOffsetY=12;
                    rect(-470,-407,940,845,white);
                    c.shadowColor='transparent'; picture(-440,-377,880,594);
                    text('Delivery Day!',0,294,90,'#192540',850,serif,'italic bold');
                    text(customer || 'A moment worth keeping',0,380,40,'#b34813',830);
                    rect(-125,-433,250,60,'#ffedb0dc'); c.restore();
                    star(75,1080,46,ink); star(1010,237,43,ink); break;
                case 5: // Festive arch
                    rect(0,145,1080,1057,gradient('#561035','#a62348'));
                    for(const x of [0,1080]) for(let i=0;i<12;i++){
                        c.beginPath(); c.arc(x,145,60+i*26,0,Math.PI*2);
                        c.strokeStyle='#efc47266'; c.lineWidth=3; c.stroke();
                    }
                    text('Best wishes',540,278,111,gold,760,serif,'italic bold');
                    rect(50,380,980,652,gold,[204,204,18,18]);
                    picture(57,387,966,638,[198,198,12,12]);
                    star(128,344,28,gold);star(952,344,28,gold);
                    text(customer || 'May every journey bring you joy',540,1113,48,white,960,serif);
                    break;
                case 6: // Sunset highway
                    rect(0,145,1080,1057,gradient('#ff9b47','#e6443a'));
                    picture(0,145,1080,657);
                    rect(753,723,253,253,'#ffe287',128);
                    path('M0 767 L250 833 L528 801 L803 882 L1080 790 V1202 H0Z','#943545');
                    path('M0 845 Q490 1010 1080 843 V1202 H0Z','#341d3c');
                    text('New horizons',540,998,111,'#ffe287',970,serif);
                    text(customer || 'The open road is yours.',540,1104,47,white,955,sans,'500');
                    for(let i=0;i<11;i++) rect(i*105,1171,64,5,'#ffae58');
                    break;
                case 7: // Editorial
                    rect(0,145,1080,1057,'#eeefe8');
                    rect(47,196,13,162,'#e33822');
                    text('THE FIRST MILE',90,255,106,'#14291f',937,sans,'900','left');
                    text(customer || 'A new chapter starts today.',94,338,43,'#234536',920,serif,'italic','left');
                    picture(47,402,986,686);
                    text('D E L I V E R Y    D I A R Y',47,1146,26,'#14291f',540,sans,'bold','left');
                    for(let i=0;i<24;i++)rect(760+i*11,1124,i%3?3:8,42,'#14291f');
                    break;
                case 8: // Celebration
                    rect(0,145,1080,1057,gradient('#1829b8','#006bff'));
                    confetti(153,'#95ffdd');
                    text('CHEERS!',540,290,154,white,775,sans,'italic 900');
                    rect(52,414,992,653,'#8cffe1',44);
                    picture(32,391,992,653,44);
                    star(975,425,64,'#fff17b'); star(70,1000,61,'#fff17b');
                    text(customer || 'Congratulations on your new ride!',540,1130,48,white);
                    break;
            }
            c.restore();
            stationery();
        }

        function render() {
            if(!photo) return;
            cards.forEach((card,i) => {
                draw(card.querySelector('canvas'),i);
                card.querySelector('.hc-download').disabled=!custom;
            });
        }
        function queue() {
            cancelAnimationFrame(frame);
            frame=requestAnimationFrame(render);
        }
        const logoReady = logo ? load(logo).then(img=>badge=img).catch(()=>null) : Promise.resolve();
        async function change(selected) {
            const id=++revision;
            custom=false;
            cards.forEach(card=>card.querySelector('.hc-download').disabled=true);
            const url=selected ? URL.createObjectURL(selected) : sample;
            status.textContent='Preparing previews…';
            try {
                const [image]=await Promise.all([load(url),logoReady,fontsReady]);
                if(id!==revision) return;
                if (!selected && group!=='hc') {
                    const half = Math.floor(image.width/2);
                    photo = document.createElement('canvas');
                    photo.width = half-4;
                    photo.height = image.height;
                    photo.getContext('2d').drawImage(image,group==='ann'?0:half+4,0,photo.width,photo.height,0,0,photo.width,photo.height);
                } else photo=image;
                custom=!!selected;
                position.value=50;
                status.textContent=custom ? 'Ready to download · Your photo stays on this device.' :
                    'Sample preview · Choose a photo to enable downloads.';
                if(logo && !badge) status.textContent+=' Logo unavailable. Using company name.';
                if (selected) fit.value=image.height>image.width ? 'fit' : 'fill';
                position.disabled=fit.value==='fit';
                render();
            } catch {
                if(id===revision) status.textContent='Could not open this photo. Choose a JPG, PNG or WebP image.';
            } finally {
                if(selected) URL.revokeObjectURL(url);
            }
        }
        function download(canvas,card) {
            canvas.toBlob(blob=>{
                if(!blob) {status.textContent='PNG export failed. Please try again.';return;}
                const link=document.createElement('a');
                link.download=root.id+'-'+card.querySelector('strong').textContent.replaceAll(' ','-')+'.png';
                link.href=URL.createObjectURL(blob);
                link.click();
                setTimeout(()=>URL.revokeObjectURL(link.href),30000);
            },'image/png');
        }
        if (group==='ny') {
            cards.forEach(async (card,i)=>{
                const canvas=card.querySelector('canvas');
                const button=card.querySelector('.hc-download');
                try {
                    const [art]=await Promise.all([load(canvas.dataset.art),logoReady,fontsReady]);
                    canvas.width=1080;
                    canvas.height=1350;
                    draw(canvas,i,art);
                    button.onclick=()=>download(canvas,card);
                    button.disabled=false;
                } catch {
                    status.textContent='Artwork could not load. Refresh to retry.';
                }
            });
            return;
        }
        root.querySelectorAll('.hc-upload').forEach(button=>button.onclick=()=>file.click());
        file.onchange=()=>{
            const image=file.files[0];

            if(image) { change(image); root.scrollIntoView({block:'start'}); }
        };
        get('reset').onclick=()=>{
            file.value=''; name.value=''; fit.value='fill'; position.disabled=false;
            change(null);
        };
        fit.onchange=()=>{position.disabled=fit.value==='fit';queue();};
        name.oninput=position.oninput=queue;
        cards.forEach((card,i)=>{
            card.querySelector('.hc-download').onclick=()=>{
                if(!custom) return;
                const output=document.createElement('canvas');
                output.width=1080; output.height=1350;
                draw(output,i);
                download(output,card);
            };
        });
        change(null);
    }
})();
