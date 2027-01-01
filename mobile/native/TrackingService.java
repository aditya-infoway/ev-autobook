package com.evautobook.app;

import android.app.*;
import android.content.*;
import android.content.pm.PackageManager;
import android.location.*;
import android.os.*;
import android.webkit.CookieManager;
import androidx.core.app.NotificationCompat;
import androidx.core.app.NotificationManagerCompat;
import java.io.*;
import okhttp3.*;
import java.util.concurrent.*;
import org.json.JSONObject;

public class TrackingService extends Service implements LocationListener {
    static volatile boolean active;
    private static final String CHANNEL = "employee_location";
    private final Handler handler = new Handler(Looper.getMainLooper());
    private final ExecutorService worker = Executors.newSingleThreadExecutor();
    private volatile boolean closed;
    private String origin, shift;
    private long deadline, next;
    private LocationManager gps;
    private boolean waiting;
    private final Runnable timeout = () -> {
        cancelFix();
        update("No GPS fix. Retrying in 30 minutes.");
    };

    static boolean allowed(Context c) {
        return c.checkSelfPermission(android.Manifest.permission.ACCESS_COARSE_LOCATION)==PackageManager.PERMISSION_GRANTED;
    }

    private Notification notice(String text) {
        PendingIntent stop = PendingIntent.getService(this,0,new Intent(this,TrackingService.class)
            .setAction("stop"),PendingIntent.FLAG_IMMUTABLE);
        return new NotificationCompat.Builder(this,CHANNEL).setSmallIcon(android.R.drawable.ic_menu_mylocation)
            .setContentTitle("AutoBook • Location sharing ON").setContentText(text)
            .setOngoing(true).setOnlyAlertOnce(true).addAction(0,"Stop sharing",stop).build();
    }

    private void update(String text) {
        if (!closed) getSystemService(NotificationManager.class).notify(72,notice(text));
    }

    @Override public int onStartCommand(Intent intent,int flags,int id) {
        if (intent==null || "stop".equals(intent.getAction()) || !allowed(this)) {
            stopSelf(); return START_NOT_STICKY;
        }
        if (active) return START_NOT_STICKY;
        origin=intent.getStringExtra("origin");
        shift=intent.getStringExtra("shift");
        gps=getSystemService(LocationManager.class);
        if (Build.VERSION.SDK_INT>=26) getSystemService(NotificationManager.class).createNotificationChannel(
            new NotificationChannel(CHANNEL,"Location sharing",NotificationManager.IMPORTANCE_LOW));
        startForeground(72,notice("Checking attendance…"));
        active=true;
        deadline=SystemClock.elapsedRealtime()+TimeUnit.HOURS.toMillis(12);
        tick();
        return START_NOT_STICKY;
    }

    // Recheck the original attendance session even between samples.
    private void tick() {
        if (closed) return;
        if (SystemClock.elapsedRealtime()>=deadline || !allowed(this)
            || !NotificationManagerCompat.from(this).areNotificationsEnabled()
            || (Build.VERSION.SDK_INT>=26 && getSystemService(NotificationManager.class)
                .getNotificationChannel(CHANNEL).getImportance()==NotificationManager.IMPORTANCE_NONE)) {
            stopSelf(); return;
        }
        worker.execute(()->{
            try {
                checkShift();
                handler.post(()->{
                    if (closed) return;
                    if (SystemClock.elapsedRealtime()>=next) {
                        next=SystemClock.elapsedRealtime()+TimeUnit.MINUTES.toMillis(30);
                        findFix();
                    }
                    handler.postDelayed(this::tick,60000);
                });
            } catch (Exception e) { stopSelf(); }
        });
    }

    // No shared cookie jar: never let background responses replace the WebView login.
    private final OkHttpClient client = new OkHttpClient.Builder()
        .cookieJar(CookieJar.NO_COOKIES).followRedirects(false).followSslRedirects(false)
        .callTimeout(15, TimeUnit.SECONDS).retryOnConnectionFailure(false).build();

    private JSONObject request(String path, JSONObject payload, String csrf) throws Exception {
        String url = origin + "/employee/mobile-tracking/" + path;
        String cookie = CookieManager.getInstance().getCookie(url);
        if (closed || cookie == null || cookie.isEmpty()) throw new IOException("Login unavailable");
        Request.Builder req = new Request.Builder().url(url)
            .header("Cookie", cookie).header("User-Agent", "EVAutoBookAndroid/1")
            .header("Accept", "application/json");
        if (payload != null) {
            req.header("X-CSRF-TOKEN", csrf)
                .post(RequestBody.create(payload.toString(), MediaType.get("application/json")));
        }
        try (Response response = client.newCall(req.build()).execute()) {
            if (response.code()!=200 || response.body()==null) throw new IOException("HTTP "+response.code());
            return new JSONObject(response.body().string());
        }
    }

    private String checkShift() throws Exception {
        JSONObject status=request("status",null,null);
        if (!shift.equals(status.getString("shift")) || closed) throw new IOException();
        return status.getString("csrf");
    }

    private void findFix() {
        waiting=true;
        update("Getting your location for HR…");
        for (String provider:new String[]{LocationManager.NETWORK_PROVIDER,LocationManager.GPS_PROVIDER}) {
            try {
                if (gps.isProviderEnabled(provider)) gps.requestLocationUpdates(provider,0,0,this,Looper.getMainLooper());
            } catch (SecurityException | IllegalArgumentException ignored) {}
        }
        handler.postDelayed(timeout,60000);
    }

    private void cancelFix() {
        waiting=false;
        handler.removeCallbacks(timeout);
        if (gps!=null) gps.removeUpdates(this);
    }

    @Override public void onLocationChanged(Location fix) {
        if (!waiting || closed || SystemClock.elapsedRealtimeNanos()-fix.getElapsedRealtimeNanos()>30000000000L) return;
        cancelFix();
        worker.execute(()->{
            try {
                JSONObject body=new JSONObject().put("shift",shift).put("latitude",fix.getLatitude())
                    .put("longitude",fix.getLongitude()).put("accuracy",fix.getAccuracy());
                request("record",body,checkShift());
                update("Sharing with HR every 30 minutes");
            } catch (Exception e) { stopSelf(); }
        });
    }
    @Override public void onProviderEnabled(String p) {}
    @Override public void onProviderDisabled(String p) {}
    @Override public void onStatusChanged(String p,int s,Bundle extras) {}
    @Override public IBinder onBind(Intent i) { return null; }
    @Override public void onDestroy() {
        active=false;
        closed=true;
        handler.removeCallbacksAndMessages(null);
        cancelFix();
        client.dispatcher().cancelAll();
        worker.shutdownNow();
        stopForeground(true);
        super.onDestroy();
    }
}