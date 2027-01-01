package com.evautobook.app;

import android.os.Bundle;
import android.webkit.WebView;
import androidx.activity.OnBackPressedCallback;
import com.getcapacitor.BridgeActivity;

public class MainActivity extends BridgeActivity {
    @Override public void onCreate(Bundle state) {
        registerPlugin(EmployeeLocation.class);
        registerPlugin(AttendanceLocation.class);
        super.onCreate(state);
        if (bridge == null) return;
        ((EmployeeLocation) bridge.getPlugin("EmployeeLocation").getInstance()).attach();
        getOnBackPressedDispatcher().addCallback(this, new OnBackPressedCallback(true) {
            @Override public void handleOnBackPressed() {
                WebView web = bridge.getWebView();
                web.evaluateJavascript(
                    "(()=>{const dialog=document.querySelector('#ev-track[open]');"+
                    "if(dialog){dialog.close();return true;}"+
                    "const modal=document.querySelector('.modal.show');"+
                    "if(modal && window.bootstrap?.Modal){bootstrap.Modal.getOrCreateInstance(modal).hide();return true;}"+
                    "if(document.body.classList.contains('slide-nav') && document.querySelector('#mobile_btn')){"+
                    "document.querySelector('#mobile_btn').click();return true;}return false;})()",
                    result -> {
                        if ("true".equals(result)) return;
                        if (web.canGoBack()) web.goBack();
                        else moveTaskToBack(true);
                    });
            }
        });
    }
}