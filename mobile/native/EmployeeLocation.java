package com.evautobook.app;

import android.Manifest;
import android.app.NotificationChannel;
import android.app.NotificationManager;
import android.location.Address;
import android.location.Geocoder;
import android.location.LocationManager;
import androidx.core.app.NotificationCompat;
import androidx.core.location.LocationManagerCompat;
import java.util.List;
import java.util.Locale;
import android.app.AlertDialog;
import android.content.Intent;
import android.os.Build;
import android.webkit.WebView;
import androidx.core.app.NotificationManagerCompat;
import androidx.core.content.ContextCompat;
import com.getcapacitor.*;
import com.getcapacitor.annotation.*;
import java.io.*;
import org.json.JSONObject;

@CapacitorPlugin(name="EmployeeLocation", permissions={
    @Permission(alias="gps", strings={Manifest.permission.ACCESS_COARSE_LOCATION, Manifest.permission.ACCESS_FINE_LOCATION}),
    @Permission(alias="alerts", strings={Manifest.permission.POST_NOTIFICATIONS})
})
public class EmployeeLocation extends Plugin {
    private String origin;
    private String asset(String name) throws IOException {
        try (InputStream in = getContext().getAssets().open("public/"+name);
             ByteArrayOutputStream out = new ByteArrayOutputStream()) {
            byte[] buffer = new byte[8192];
            int n;
            while ((n=in.read(buffer))!=-1) out.write(buffer,0,n);
            return out.toString("UTF-8");
        }
    }

    void attach() {
        origin = bridge.getServerUrl();
        bridge.addWebViewListener(new WebViewListener() {
            @Override public void onPageLoaded(WebView view) {
                String url = view.getUrl();
                if (url == null || !url.startsWith(origin+"/")) return;
                if (url.equals(origin+"/employee") || url.startsWith(origin+"/employee/login") || url.startsWith(origin+"/signin") || url.contains("/logout")) stopSharing();
                if (!url.startsWith(origin+"/employee/")) return;
                try {
                    String css = asset("vendor/leaflet.css")+"\n"+asset("tracking.css");
                    view.evaluateJavascript("if(location.origin==="+JSONObject.quote(origin)+" && !window.evTracking){"
                        +"window.evTracking=true;document.head.appendChild(document.createElement('style')).textContent="+JSONObject.quote(css)+";\n"
                        +asset("vendor/leaflet.js")+"\n;"+asset("tracking.js")+"\n}",null);
                } catch (IOException e) { android.util.Log.e("AutoBook","Tracking assets missing", e); }
            }
        });
    }

    @PluginMethod public void address(PluginCall call) {
        Double lat = call.getDouble("lat"), lng = call.getDouble("lng");
        if (lat == null || lng == null || Math.abs(lat)>90 || Math.abs(lng)>180 || !Geocoder.isPresent()) {
            call.reject("Address unavailable");
            return;
        }
        new Thread(() -> {
            try {
                List<Address> results = new Geocoder(getContext(),Locale.ENGLISH).getFromLocation(lat,lng,1);
                if (results != null && !results.isEmpty()) {
                    JSObject result = new JSObject();
                    result.put("name",results.get(0).getAddressLine(0));
                    call.resolve(result);
                    return;
                }
            } catch (IOException | RuntimeException ignored) {}
            call.reject("Address unavailable");
        }, "AttendanceAddress").start();
    }

    @PluginMethod public void reminder(PluginCall call) {
        getActivity().runOnUiThread(() -> {
            LocationManager gps = getContext().getSystemService(LocationManager.class);
            if (TrackingService.active && TrackingService.allowed(getContext()) && LocationManagerCompat.isLocationEnabled(gps)) {
                call.resolve();
                return;
            }
            String message = "Please turn on Location and share your location with HR during your shift.";
            String channel = "hr_location_requests";
            NotificationManager manager = getContext().getSystemService(NotificationManager.class);
            if (Build.VERSION.SDK_INT >= 26) manager.createNotificationChannel(
                new NotificationChannel(channel,"HR location requests",NotificationManager.IMPORTANCE_DEFAULT));
            boolean enabled = NotificationManagerCompat.from(getContext()).areNotificationsEnabled()
                && (Build.VERSION.SDK_INT < 26 || manager.getNotificationChannel(channel).getImportance()!=0);
            if (enabled) {
                manager.notify(73,new NotificationCompat.Builder(getContext(),channel)
                    .setSmallIcon(android.R.drawable.ic_menu_mylocation).setContentTitle("HR location request")
                    .setContentText(message).setStyle(new NotificationCompat.BigTextStyle().bigText(message))
                    .setAutoCancel(true).build());
            } else if (!getActivity().isFinishing()) {
                new AlertDialog.Builder(getActivity()).setTitle("HR location request")
                    .setMessage(message).setPositiveButton("OK",null).show();
            }
            call.resolve();
        });
    }

    private void stopSharing() {
        getContext().stopService(new Intent(getContext(), TrackingService.class));
    }

    @PluginMethod public void stop(PluginCall call) { stopSharing(); call.resolve(); }
    @PluginMethod public void state(PluginCall call) {
        JSObject data = new JSObject();
        data.put("active", TrackingService.active);
        call.resolve(data);
    }

    @PluginMethod public void start(PluginCall call) {
        getActivity().runOnUiThread(() -> {
            String url = bridge.getWebView().getUrl();
            if (url == null || !url.startsWith(origin+"/employee/") || !call.getString("shift","").matches("[0-9]+")) {
                call.reject("Check in first."); return;
            }
            new AlertDialog.Builder(getActivity()).setTitle("Share your location with HR?")
                .setMessage("Your company HR can see your location now and every 30 minutes, including while the app is in the background. History is visible for 30 days. Stop anytime from the notification. Sharing requires an open check-in and ends within 12 hours.")
                .setNegativeButton("Cancel",(d,i)->call.resolve()).setOnCancelListener(d->call.resolve())
                .setPositiveButton("Share",(d,i)->requestPermissionForAliases(
                    Build.VERSION.SDK_INT>=33 ? new String[]{"gps","alerts"} : new String[]{"gps"},call,"ready")).show();
        });
    }

    @PermissionCallback private void ready(PluginCall call) {
        if (!TrackingService.allowed(getContext()) || !NotificationManagerCompat.from(getContext()).areNotificationsEnabled()) {
            call.reject("Enable location and notifications to share."); return;
        }
        try {
            ContextCompat.startForegroundService(getContext(),new Intent(getContext(),TrackingService.class)
                .putExtra("origin",origin).putExtra("shift",call.getString("shift")));
            call.resolve();
        } catch (RuntimeException e) { call.reject("Open the app and try again."); }
    }
}