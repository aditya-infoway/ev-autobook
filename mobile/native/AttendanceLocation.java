package com.evautobook.app;

import android.Manifest;
import android.app.AlertDialog;
import android.content.Intent;
import android.location.Location;
import android.location.LocationListener;
import android.location.LocationManager;
import android.net.Uri;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.os.SystemClock;
import android.provider.Settings;
import com.getcapacitor.JSObject;
import com.getcapacitor.Plugin;
import com.getcapacitor.PluginCall;
import com.getcapacitor.PluginMethod;
import com.getcapacitor.annotation.CapacitorPlugin;
import com.getcapacitor.annotation.Permission;
import com.getcapacitor.annotation.PermissionCallback;

@CapacitorPlugin(name="AttendanceLocation", permissions={
    @Permission(alias="gps", strings={Manifest.permission.ACCESS_COARSE_LOCATION, Manifest.permission.ACCESS_FINE_LOCATION})
})
public class AttendanceLocation extends Plugin implements LocationListener {
    private final Handler main = new Handler(Looper.getMainLooper());
    private PluginCall pending;
    private LocationManager manager;
    private Location best;
    private String page;
    private final Runnable timeout = () -> finish("No location fix. Move to an open area and retry.");

    private boolean validPage() {
        String url = bridge.getWebView().getUrl();
        return url != null && url.equals(page) && url.startsWith(bridge.getServerUrl()+"/employee/")
            && Uri.parse(url).getPath().matches("/employee/(attendance|hr/attendance-(day|add))/?");
    }

    @PluginMethod public void locate(PluginCall call) {
        main.post(() -> {
            if (pending != null) {
                call.reject("Location request in progress. Please wait.");
                return;
            }
            page = bridge.getWebView().getUrl();
            if (!validPage()) {
                call.reject("Open Attendance to request location.");
                return;
            }
            pending = call;
            if (TrackingService.allowed(getContext())) permitted(call);
            else requestPermissionForAlias("gps",call,"permitted");
        });
    }

    @PermissionCallback private void permitted(PluginCall call) {
        if (pending == null || !validPage()) {
            finish("Attendance page changed.");
            return;
        }
        if (!TrackingService.allowed(getContext())) {
            settings("Allow Location in App permissions, then retry attendance.",
                new Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS, Uri.parse("package:"+getContext().getPackageName())));
            return;
        }
        manager = getContext().getSystemService(LocationManager.class);
        boolean started = false;
        for (String provider : new String[]{LocationManager.GPS_PROVIDER,LocationManager.NETWORK_PROVIDER}) {
            try {
                if (!manager.isProviderEnabled(provider)) continue;
                manager.requestLocationUpdates(provider,1000,0,this,Looper.getMainLooper());
                started = true;
            } catch (SecurityException | IllegalArgumentException ignored) {
                // Approximate permission may allow only the network provider.
            }
        }
        if (!started) {
            settings("Turn on device Location and enable precise access, then retry.",
                new Intent(Settings.ACTION_LOCATION_SOURCE_SETTINGS));
            return;
        }
        main.postDelayed(timeout,30000);
    }

    private void settings(String message, Intent intent) {
        finish(message);
        new AlertDialog.Builder(getActivity()).setTitle("Attendance location").setMessage(message)
            .setNegativeButton("Cancel",null)
            .setPositiveButton("Open settings",(dialog,button)->getActivity().startActivity(intent)).show();
    }

    @Override public void onLocationChanged(Location location) {
        if (pending == null || !location.hasAccuracy()
            || SystemClock.elapsedRealtimeNanos()-location.getElapsedRealtimeNanos()>15000000000L) return;
        if (best == null) {
            main.removeCallbacks(timeout);
            main.postDelayed(timeout,5000);
        }
        if (best == null || location.getAccuracy()<best.getAccuracy()) best=location;
        if (best.getAccuracy()<=30) finish(null);
    }

    private void finish(String error) {
        main.removeCallbacks(timeout);
        if (manager != null) manager.removeUpdates(this);
        PluginCall call = pending;
        pending = null;
        Location fix = best;
        best = null;
        if (call == null) return;
        if (fix == null || !validPage() || !TrackingService.allowed(getContext())) {
            call.reject(error != null ? error : "Location unavailable. Please retry.");
            return;
        }
        JSObject coords = new JSObject();
        coords.put("latitude",fix.getLatitude());
        coords.put("longitude",fix.getLongitude());
        coords.put("accuracy",fix.getAccuracy());
        call.resolve(coords);
    }

    @Override protected void handleOnDestroy() {
        best = null;
        finish("Attendance closed.");
    }
    @Override public void onProviderEnabled(String provider) {}
    @Override public void onProviderDisabled(String provider) {}
    @Override public void onStatusChanged(String provider,int status,Bundle extras) {}
}