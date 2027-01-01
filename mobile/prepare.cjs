const fs = require('node:fs');
const { execFileSync } = require('node:child_process');
const config = require('../capacitor.config.json');
const origin = new URL(config.server.url);
if (origin.origin !== config.server.url) throw Error('Set server.url to the origin only');
const cap = (...args) => execFileSync(process.execPath, ['node_modules/@capacitor/cli/bin/capacitor', ...args], {stdio:'inherit'});
fs.mkdirSync('mobile/www/vendor', {recursive:true});
for (const name of ['leaflet.js','leaflet.css']) {
    fs.copyFileSync('node_modules/leaflet/dist/'+name,'mobile/www/vendor/'+name);
}
fs.copyFileSync('node_modules/leaflet/LICENSE','mobile/www/vendor/leaflet-license.txt');
if (!fs.existsSync('android/app')) cap('add','android');
cap('sync','android');
const main = 'android/app/src/main/';
const java = main+'java/com/evautobook/app/';
fs.cpSync('mobile/native',java,{recursive:true});
const edit = (file, transform) => fs.writeFileSync(file,transform(fs.readFileSync(file,'utf8')));
edit('android/app/build.gradle', s=>s.replace(/versionCode +[0-9]+/, 'versionCode 5').replace('applicationId "com.evautobook.app"', 'applicationId "com.evautobook.app.local"'));
fs.writeFileSync(main+'res/xml/network_security_config.xml',
    '<network-security-config><base-config cleartextTrafficPermitted="false"/>'+
    (origin.protocol==='http:' ? '<domain-config cleartextTrafficPermitted="true"><domain>'+origin.hostname+'</domain></domain-config>' : '')+
    '</network-security-config>');
edit(main+'AndroidManifest.xml', s=>{
    if (!s.includes('android.media.action.IMAGE_CAPTURE')) {
        s = s.replace('<application', '<queries><intent><action android:name="android.media.action.IMAGE_CAPTURE"/></intent></queries>\n    <application');
    }
    if (s.includes('.TrackingService')) return s;
    const permissions = ['ACCESS_COARSE_LOCATION','ACCESS_FINE_LOCATION','POST_NOTIFICATIONS','FOREGROUND_SERVICE','FOREGROUND_SERVICE_LOCATION'];
    return s.replace('android:allowBackup="true"', 'android:allowBackup="false" android:networkSecurityConfig="@xml/network_security_config"')
        .replace('</application>', '<service android:name=".TrackingService" android:exported="false" android:foregroundServiceType="location"/></application>')
        .replace('</manifest>',permissions.map(p=>'<uses-permission android:name="android.permission.'+p+'"/>').join('\n')+'\n</manifest>');
});
edit('android/app/build.gradle', s => s.includes('com.squareup.okhttp3:okhttp:') ? s : s + '\ndependencies { implementation "com.squareup.okhttp3:okhttp:4.12.0" }\n');
