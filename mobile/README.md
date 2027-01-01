# EV AutoBook Android (local debug)

Use Node 24, JDK 21 and Android SDK 36 on Windows. Set ANDROID_HOME to the SDK directory.
Run `npm ci` and `npm run apk` from ev-autobook. The generated android/ directory is ignored.
Edit mobile/native and mobile/www for tracking changes. The prepare script syncs them before each build.
The APK is android/app/build/outputs/apk/debug/app-debug.apk (com.evautobook.app.local).

Set server.url in capacitor.config.json to the Laravel origin before building. Keep appStartPath as /signin.
The included LAN address uses HTTP for local testing only. Use test accounts and simulated coordinates.
Use a trusted HTTPS origin for real employee data and browser camera/geolocation during attendance.
Apply the employee_locations migration and run the Laravel scheduler daily for retention cleanup.

After check-in, employees choose Share my location in the APK sidebar and confirm permissions.
The location notification offers Stop sharing. Sharing stops on session loss, checkout, loss of
server connectivity, or after 12 hours. Start again manually if interrupted. Android power saving
and unavailable GPS can delay or skip reports. No boot restart or automatic employee enrollment.
HR opens Employee Tracking and selects a name or code. History is limited to the last 30 days.
The map downloads tiles from OpenStreetMap, revealing the viewed map area to the tile provider.
The mobile user agent is a UI hint, not proof of device identity. Laravel session and role checks
control access. Use release signing and HTTPS before any production rollout.
